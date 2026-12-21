<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Datasource\Exception\RecordNotFoundException;
use Cake\Event\EventInterface;
use Cake\Http\Exception\RedirectException;

/**
 * Paciente Controller
 *
 * @property \App\Model\Table\PacienteTable $Paciente
 */
class PacienteController extends AppController
{
    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);

        $action = (string)$this->request->getParam('action');

        if (in_array($action, ['index', 'view', 'add', 'triajeChat', 'documentos', 'edit'], true)) {
            $redirect = $this->checkRole(['paciente', 'admin', 'medico', 'recepcionista']);
            if ($redirect) {
                $this->abortRedirect($event, $redirect);
            }
            return;
        }

        if ($action === 'delete') {
            $redirect = $this->checkRole(['admin']);
            if ($redirect) {
                $this->abortRedirect($event, $redirect);
            }
            return;
        }

        $redirect = $this->checkRole(['admin', 'medico', 'recepcionista']);
        if ($redirect) {
            $this->abortRedirect($event, $redirect);
        }
    }

    private function abortRedirect(EventInterface $event, \Cake\Http\Response $redirect): void
    {
        $event->stopPropagation();
        $this->response = $redirect;

        $location = method_exists($redirect, 'getHeaderLine')
            ? $redirect->getHeaderLine('Location')
            : '';

        throw new RedirectException($location !== '' ? $location : '/');
    }

    public function index()
    {
        $identity = $this->Authentication->getIdentity();
        $rol = strtolower(trim((string)($identity?->get('rol') ?? '')));

        if ($rol === 'paciente') {
            $idUsuario = $identity?->get('id_usuario') ?? $identity?->get('idusuario') ?? $identity?->get('id');
            $emailUsuario = strtolower(trim((string)($identity?->get('email') ?? '')));

            $paciente = null;
            if ($idUsuario !== null) {
                $paciente = $this->fetchTable('Paciente')->find()
                    ->where(['Paciente.idusuario' => (int)$idUsuario])
                    ->first();
            }

            if ($paciente === null && $emailUsuario !== '') {
                $paciente = $this->fetchTable('Paciente')->find()
                    ->where(['LOWER(TRIM(Paciente.email))' => $emailUsuario])
                    ->first();

                if ($paciente !== null && $idUsuario !== null && empty($paciente->idusuario)) {
                    $paciente->idusuario = (int)$idUsuario;
                    $this->fetchTable('Paciente')->save($paciente);
                    $this->asegurarHistoriaClinica(trim((string)$paciente->dni));
                }
            }

            if ($paciente === null) {
                $this->Flash->info(__('Aún no tienes una ficha de paciente registrada. Completa tus datos para continuar.'));
                return $this->redirect(['action' => 'add']);
            }

            $dniLimpio = trim((string)$paciente->dni);

            // Buscar todas las citas del paciente normalizando el DNI
            $citasQuery = $this->fetchTable('Cita')->find()
                ->contain(['Medico'])
                ->where(['TRIM(Cita.dni) =' => $dniLimpio])
                ->orderBy(['Cita.fecha_cita' => 'DESC', 'Cita.hora_cita' => 'DESC'])
                ->all();

            $citas = [];
            $citasChat = [];
            $triajesPorCita = [];
            $triajesTable = $this->fetchTable('Triaje');

            foreach ($citasQuery as $cita) {
                $estado = strtolower(trim((string)($cita->estado ?? '')));

                // Solo ocultar canceladas/anuladas/no asistió
                if (in_array($estado, ['cancelada', 'anulada', 'no asistio', 'no asistió'], true)) {
                    continue;
                }

                $citas[] = $cita;

                $idCita = (int)($cita->id_cita ?? $cita->id ?? 0);
                if ($idCita > 0) {
                    $triajesPorCita[$idCita] = $triajesTable->find()
                        ->where(['Triaje.idcita' => $idCita])
                        ->first();
                }

                // Cualquier cita activa (Reservada/Confirmada/Atendida) permite acceso al chat
                if ($this->citaDisponibleParaChat($cita)) {
                    $citasChat[] = $cita;
                }
            }

            $historiaClinica = $this->fetchTable('HistoriaClinica')->find()
                ->contain(['FichasAtencion'])
                ->where(['TRIM(HistoriaClinica.dni) =' => $dniLimpio])
                ->first();

            $this->set([
                'esPacientePropiosDatos' => true,
                'pacienteActual' => $paciente,
                'citas' => $citas,
                'citasChat' => $citasChat,
                'triajesPorCita' => $triajesPorCita,
                'historiaClinica' => $historiaClinica,
            ]);
            return;
        }

        $query = $this->fetchTable('Paciente')->find()
            ->contain(['Usuarios'])
            ->orderBy(['Paciente.a_paterno' => 'ASC', 'Paciente.a_materno' => 'ASC']);
        $paciente = $this->paginate($query);

        $this->set([
            'esPacientePropiosDatos' => false,
            'paciente' => $paciente,
        ]);
    }

    public function triajeChat($idCita = null)
    {
        $identity = $this->Authentication->getIdentity();
        $rol = strtolower(trim((string)($identity?->get('rol') ?? '')));

        if (in_array($rol, ['enfermeria', 'admin', 'medico'], true)) {
            return $this->redirect(['controller' => 'Enfermeria', 'action' => 'triajeChat', $idCita]);
        }

        if ($idCita === null) {
            $idCita = $this->request->getParam('idCita')
                ?? $this->request->getParam('pass.0')
                ?? $this->request->getQuery('idCita')
                ?? $this->request->getQuery('id_cita');
        }

        $idUsuario = $identity?->get('id_usuario') ?? $identity?->get('idusuario') ?? $identity?->get('id');
        $paciente = $this->fetchTable('Paciente')->find()
            ->where(['Paciente.idusuario' => $idUsuario])
            ->first();

        if (!$paciente) {
            $this->Flash->error(__('No se encontró tu ficha de paciente.'));
            return $this->redirect(['action' => 'index']);
        }

        if (!$idCita) {
            $this->Flash->error(__('No se especificó la cita para el chat.'));
            return $this->redirect(['action' => 'index']);
        }

        try {
            $cita = $this->fetchTable('Cita')->get($idCita, contain: ['Paciente']);
        } catch (RecordNotFoundException) {
            $this->Flash->error(__('La cita no existe.'));
            return $this->redirect(['action' => 'index']);
        }

        $dniCita = trim((string)($cita->dni ?? ''));
        if ($dniCita === '') {
            $dniCita = trim((string)($cita->paciente->dni ?? ''));
        }

        if ($dniCita !== trim((string)$paciente->dni)) {
            $this->Flash->error(__('Esta cita no te pertenece.'));
            return $this->redirect(['action' => 'index']);
        }

        if (!$this->citaDisponibleParaChat($cita)) {
            $this->Flash->info(__('El chat de triaje estará disponible al llegar la hora de tu cita.'));
            return $this->redirect(['action' => 'index']);
        }

        if ($this->request->is('post')) {
            $mensaje = trim((string)$this->request->getData('mensaje'));
            if ($mensaje === '') {
                $this->Flash->error(__('Escribe un mensaje antes de enviarlo.'));
            } else {
                $mensajesTable = $this->fetchTable('TriajeMensaje');
                $mensajeEntity = $mensajesTable->newEmptyEntity();
                $mensajeEntity->idcita = (int)$cita->id_cita;
                $mensajeEntity->dni = (string)$paciente->dni;
                $mensajeEntity->idusuario_remitente = $idUsuario !== null ? (int)$idUsuario : null;
                $mensajeEntity->remitente = 'paciente';
                $mensajeEntity->mensaje = $mensaje;

                if ($mensajesTable->save($mensajeEntity)) {
                    $this->Flash->success(__('Mensaje enviado a enfermería.'));
                    return $this->redirect(['action' => 'triajeChat', $cita->id_cita]);
                }

                $this->Flash->error(__('No se pudo enviar el mensaje.'));
            }
        }

        $mensajes = $this->fetchTable('TriajeMensaje')->find()
            ->where(['TriajeMensaje.idcita' => $cita->id_cita])
            ->orderBy(['TriajeMensaje.creado_en' => 'ASC'])
            ->all();

        $this->set(compact('cita', 'paciente', 'mensajes'));
    }

    public function documentos($idCita = null)
    {
        $identity = $this->Authentication->getIdentity();
        $idUsuario = $identity?->get('id_usuario') ?? $identity?->get('idusuario') ?? $identity?->get('id');
        $paciente = $this->fetchTable('Paciente')->find()
            ->where(['Paciente.idusuario' => $idUsuario])
            ->first();

        if (!$paciente) {
            $this->Flash->error(__('No se encontró tu ficha de paciente.'));
            return $this->redirect(['action' => 'index']);
        }

        try {
            $cita = $this->fetchTable('Cita')->get($idCita, ['contain' => ['Paciente']]);
        } catch (RecordNotFoundException) {
            $this->Flash->error(__('La cita no existe.'));
            return $this->redirect(['action' => 'index']);
        }

        $dniCita = trim((string)($cita->dni ?? $cita->paciente->dni ?? ''));
        if ($dniCita !== trim((string)$paciente->dni)) {
            $this->Flash->error(__('Esta cita no te pertenece.'));
            return $this->redirect(['action' => 'index']);
        }

        $ficha = $this->fetchTable('FichasAtencion')->find()
            ->where(['FichasAtencion.idcita' => $cita->id_cita])
            ->first();
        $receta = null;
        $detalleReceta = [];
        $orden = null;
        $resultado = null;
        $procedimiento = null;

        if ($ficha !== null) {
            $receta = $this->fetchTable('RecetaMedica')->find()
                ->where(['RecetaMedica.idficha' => $ficha->id_ficha])
                ->orderByDesc('RecetaMedica.fecha_emision')
                ->first();
            if ($receta !== null) {
                $detalleReceta = $this->fetchTable('DetalleReceta')->find()
                    ->contain(['Medicamento'])
                    ->where(['DetalleReceta.idreceta' => $receta->id_receta])
                    ->all()
                    ->toArray();
            }

            $orden = $this->fetchTable('OrdenExamen')->find()
                ->where(['OrdenExamen.idficha' => $ficha->id_ficha])
                ->orderByDesc('OrdenExamen.fecha_solicitud')
                ->first();
            if ($orden !== null) {
                $resultado = $this->fetchTable('ResultadoLaboratorio')->find()
                    ->where(['ResultadoLaboratorio.idorden' => $orden->id_orden])
                    ->orderByDesc('ResultadoLaboratorio.fecha_entrega')
                    ->first();
            }

            $procedimiento = $this->fetchTable('IndicacionProcedimiento')->find()
                ->where(['IndicacionProcedimiento.idficha' => $ficha->id_ficha])
                ->orderByDesc('IndicacionProcedimiento.fecha_indicacion')
                ->first();
        }

        $this->set(compact(
            'cita',
            'paciente',
            'ficha',
            'receta',
            'detalleReceta',
            'orden',
            'resultado',
            'procedimiento',
        ));
    }

    public function view($id = null)
    {
        try {
            $paciente = $this->fetchTable('Paciente')->get($id, [
                'contain' => ['Usuarios'],
            ]);
        } catch (RecordNotFoundException) {
            $this->Flash->error(__('El paciente no existe.'));
            return $this->redirect(['action' => 'index']);
        }

        $identity = $this->Authentication->getIdentity();
        $rol = strtolower(trim((string)($identity?->get('rol') ?? '')));

        if ($rol === 'paciente'
            && (int)$paciente->idusuario !== (int)$identity?->get('id_usuario')
        ) {
            $this->Flash->error(__('Solo puedes consultar tu propio perfil.'));
            return $this->redirect(['action' => 'index']);
        }

        $citas = $this->fetchTable('Cita')->find()
            ->where(['TRIM(Cita.dni) =' => trim((string)$paciente->dni)])
            ->orderBy(['Cita.fecha_cita' => 'DESC', 'Cita.hora_cita' => 'DESC'])
            ->all();

        $historiaClinica = $this->fetchTable('HistoriaClinica')->find()
            ->contain(['FichasAtencion'])
            ->where(['TRIM(HistoriaClinica.dni) =' => trim((string)$paciente->dni)])
            ->first();

        $this->set(compact('paciente', 'citas', 'historiaClinica'));
    }

    public function add()
    {
        $paciente = $this->fetchTable('Paciente')->newEmptyEntity();

        $identity = $this->Authentication->getIdentity();
        $rol = strtolower(trim((string)($identity?->get('rol') ?? '')));
        $idUsuario = $identity?->get('id_usuario') ?? $identity?->get('idusuario') ?? $identity?->get('id');
        $emailUsuario = (string)($identity?->get('email') ?? '');

        if ($rol === 'paciente' && $idUsuario !== null) {
            $existente = $this->fetchTable('Paciente')->find()
                ->where(['Paciente.idusuario' => (int)$idUsuario])
                ->first();

            if ($existente !== null) {
                $this->Flash->info(__('Tu ficha de paciente ya está registrada.'));
                return $this->redirect(['action' => 'index']);
            }

            if ($emailUsuario !== '') {
                $pacienteHuerfano = $this->fetchTable('Paciente')->find()
                    ->where([
                        'LOWER(TRIM(Paciente.email))' => strtolower(trim($emailUsuario)),
                        'Paciente.idusuario IS' => null,
                    ])
                    ->first();

                if ($pacienteHuerfano !== null) {
                    $pacienteHuerfano->idusuario = (int)$idUsuario;
                    $this->fetchTable('Paciente')->save($pacienteHuerfano);
                    $this->asegurarHistoriaClinica(trim((string)$pacienteHuerfano->dni));
                    $this->Flash->success(__('Encontramos tu ficha por correo electrónico y la vinculamos a tu cuenta.'));
                    return $this->redirect(['action' => 'index']);
                }
            }
        }

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $dniIngresado = trim((string)($data['dni'] ?? ''));

            if ($dniIngresado !== '') {
                $pacientePorDni = $this->fetchTable('Paciente')->find()
                    ->where(['TRIM(Paciente.dni) =' => $dniIngresado])
                    ->first();

                if ($pacientePorDni !== null) {
                    if ($rol === 'paciente' && $idUsuario !== null && empty($pacientePorDni->idusuario)) {
                        $pacientePorDni->idusuario = (int)$idUsuario;
                        $this->fetchTable('Paciente')->save($pacientePorDni);
                        $this->asegurarHistoriaClinica(trim((string)$pacientePorDni->dni));
                        $this->Flash->success(__('Encontramos tu ficha por DNI y la vinculamos a tu cuenta.'));
                        return $this->redirect(['action' => 'index']);
                    }

                    $this->Flash->warning(__('Ya existe un paciente registrado con el DNI {0}.', $dniIngresado));
                    $this->set(compact('paciente'));
                    return null;
                }
            }

            if ($rol === 'paciente' && $idUsuario !== null) {
                $data['idusuario'] = (int)$idUsuario;
                if (empty($data['email']) && !empty($emailUsuario)) {
                    $data['email'] = $emailUsuario;
                }
            }

            $paciente = $this->fetchTable('Paciente')->patchEntity($paciente, $data);

            if (empty($paciente->dni) && !empty($dniIngresado)) {
                $paciente->dni = $dniIngresado;
            }

            try {
                $guardado = $this->fetchTable('Paciente')->getConnection()->transactional(
                    function () use ($paciente) {
                        if (!$this->fetchTable('Paciente')->save($paciente)) {
                            return false;
                        }
                        return $this->asegurarHistoriaClinica(trim((string)$paciente->dni));
                    }
                );

                if ($guardado) {
                    $this->Flash->success(__('Paciente registrado y su historia clínica fue creada automáticamente.'));
                    return $this->redirect(['action' => 'index']);
                }

                $this->Flash->error(__('No se pudo guardar el registro. Revisa los datos.'));
            } catch (\Throwable $e) {
                $this->log('Error al guardar paciente: ' . $e->getMessage(), 'error');
                $this->Flash->error(__('Error de Base de Datos: ') . $e->getMessage());
            }
        }

        $this->set(compact('paciente'));
        return null;
    }

    public function edit($id = null)
    {
        try {
            $paciente = $this->fetchTable('Paciente')->get($id);
        } catch (RecordNotFoundException) {
            $this->Flash->error(__('El paciente no existe.'));
            return $this->redirect(['action' => 'index']);
        }

        $identity = $this->Authentication->getIdentity();
        $rol = strtolower(trim((string)($identity?->get('rol') ?? '')));

        if ($rol === 'paciente'
            && (int)$paciente->idusuario !== (int)$identity?->get('id_usuario')
        ) {
            $this->Flash->error(__('No tienes permiso para editar esta ficha.'));
            return $this->redirect(['action' => 'index']);
        }

        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
            if ($rol === 'paciente') {
                unset($data['idusuario'], $data['dni']);
            }

            $paciente = $this->fetchTable('Paciente')->patchEntity($paciente, $data);
            if ($this->fetchTable('Paciente')->save($paciente)) {
                $this->Flash->success(__('Los datos se actualizaron correctamente.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('No se pudieron guardar los cambios.'));
        }

        $this->set(compact('paciente'));
    }

    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);

        try {
            $paciente = $this->fetchTable('Paciente')->get($id);
        } catch (RecordNotFoundException) {
            $this->Flash->error(__('El paciente no existe.'));
            return $this->redirect(['action' => 'index']);
        }

        if ($this->fetchTable('Paciente')->delete($paciente)) {
            $this->Flash->success(__('El paciente fue eliminado.'));
        } else {
            $this->Flash->error(__('No se pudo eliminar al paciente.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    public function perfil()
    {
        $identity = $this->Authentication->getIdentity();
        $idUsuario = $identity?->get('id_usuario') ?? $identity?->get('idusuario') ?? $identity?->get('id');

        $paciente = $this->Paciente->find()
            ->where(['Paciente.idusuario' => $idUsuario])
            ->first();

        if (!$paciente) {
            $this->Flash->error(__('No tienes ficha de paciente.'));
            return $this->redirect(['action' => 'index']);
        }

        $this->set(compact('paciente'));
    }

    private function asegurarHistoriaClinica(string $dni): bool
    {
        $dni = trim($dni);
        $historiasTable = $this->fetchTable('HistoriaClinica');
        $historiaExistente = $historiasTable->find()
            ->where(['TRIM(HistoriaClinica.dni) =' => $dni])
            ->first();

        if ($historiaExistente !== null) {
            return true;
        }

        $historia = $historiasTable->newEmptyEntity();
        $historia->dni = $dni;
        $codigo = 'HC-' . date('Y') . '-' . $dni;
        $historia->codigo_historia = substr($codigo, 0, 20);

        return (bool)$historiasTable->save($historia);
    }

    /**
     * Permite el chat de triaje para cualquier cita activa (Reservada / Confirmada / Atendida)
     * que no esté cancelada, anulada o marcada como no asistió.
     * Si quieres restringir por hora, cambia este método; pero para que aparezca en el perfil
     * se permite desde que la cita está activa.
     */
    private function citaDisponibleParaChat(object $cita): bool
    {
        $estado = strtolower(trim((string)($cita->estado ?? '')));

        if (in_array($estado, ['cancelada', 'anulada', 'no asistio', 'no asistió'], true)) {
            return false;
        }

        return true;
    }
}