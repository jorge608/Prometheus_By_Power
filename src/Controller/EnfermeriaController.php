<?php
declare(strict_types=1);

namespace App\Controller;

use App\Service\NotificationService;
use Cake\Datasource\Exception\RecordNotFoundException;
use Cake\Event\EventInterface;
use Cake\Http\Exception\RedirectException;
use Cake\I18n\DateTime;

/**
 * Enfermeria Controller
 *
 * @property \Authentication\Controller\Component\AuthenticationComponent $Authentication
 */
class EnfermeriaController extends AppController
{
    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);

        $redirect = $this->checkRole(['enfermeria', 'admin']);
        if ($redirect) {
            $event->stopPropagation();
            $this->response = $redirect;

            $location = $redirect->getHeaderLine('Location');
            if ($location !== '') {
                throw new RedirectException($location);
            }

            throw new RedirectException('/');
        }
    }

    /**
     * Devuelve el ID numérico del usuario autenticado o null si no es válido.
     */
    private function obtenerIdUsuarioActual(): ?int
    {
        $identity = $this->Authentication->getIdentity();
        if ($identity === null) {
            return null;
        }

        $datos = $identity->getOriginalData();
        $candidatos = [
            $identity->getIdentifier(),
            is_array($datos) ? ($datos['id_usuario'] ?? null) : ($datos->id_usuario ?? null),
            is_array($datos) ? ($datos['idusuario'] ?? null) : ($datos->idusuario ?? null),
            is_array($datos) ? ($datos['id'] ?? null) : ($datos->id ?? null),
        ];

        foreach ($candidatos as $valor) {
            if (is_numeric($valor) && (int)$valor > 0) {
                return (int)$valor;
            }
        }

        return null;
    }

    public function index()
    {
        $citas = $this->fetchTable('Cita')->find()
            ->contain(['Paciente', 'Medico'])
            ->where([
                'Cita.estado IN' => ['Reservada', 'Confirmada'],
            ])
            ->orderBy(['Cita.fecha_cita' => 'DESC', 'Cita.hora_cita' => 'DESC'])
            ->all();

        $citasChat = [];
        $historiasClinicas = [];
        $triajesPorCita = [];

        $fichasTable = $this->fetchTable('FichasAtencion');
        $fkHistoria = $fichasTable->hasField('idhistoria')
            ? 'idhistoria'
            : ($fichasTable->hasField('id_historia') ? 'id_historia' : null);

        $triajesTable = $this->fetchTable('Triaje');

        foreach ($citas as $cita) {
            if (!$this->citaDisponibleEnEnfermeria($cita)) {
                continue;
            }

            $citasChat[] = $cita;

            $idCita = (int)($cita->id_cita ?? $cita->id ?? 0);
            if ($idCita > 0) {
                $triajesPorCita[$idCita] = $triajesTable->find()
                    ->where(['Triaje.idcita' => $idCita])
                    ->first();
            }

            $dniKey = trim((string)($cita->dni ?? $cita->paciente->dni ?? ''));
            if ($dniKey !== '' && !isset($historiasClinicas[$dniKey])) {
                $historia = $this->fetchTable('HistoriaClinica')->find()
                    ->where(['HistoriaClinica.dni' => $dniKey])
                    ->first();

                if ($historia !== null) {
                    $idHistoria = $historia->id_historia ?? $historia->id ?? null;
                    $cantidadFichas = 0;

                    if ($idHistoria !== null && $fkHistoria !== null) {
                        $cantidadFichas = $fichasTable->find()
                            ->where(["FichasAtencion.{$fkHistoria}" => $idHistoria])
                            ->count();
                    }

                    $historia->set('cantidad_fichas', $cantidadFichas);
                }

                $historiasClinicas[$dniKey] = $historia;
            }
        }

        $this->set([
            'perfilUsuario' => $this->Authentication->getIdentity(),
            'citasChat' => $citasChat,
            'historiasClinicas' => $historiasClinicas,
            'triajesPorCita' => $triajesPorCita,
        ]);
    }

    private function citaDisponibleEnEnfermeria(object $cita): bool
    {
        $estado = strtolower(trim((string)($cita->estado ?? '')));

        if (in_array($estado, ['cancelada', 'anulada', 'no asistio', 'no asistió'], true)) {
            return false;
        }

        return true;
    }

    public function perfil()
    {
        $this->set('perfilUsuario', $this->Authentication->getIdentity());
    }

    public function triajeChat($id = null)
    {
        $this->viewBuilder()->setLayout('admin');

        $candidato = $id
            ?? $this->request->getParam('pass.0')
            ?? $this->request->getParam('id')
            ?? $this->request->getQuery('id')
            ?? $this->request->getQuery('idCita');

        if (is_array($candidato)) {
            $candidato = reset($candidato);
        }

        if (!is_scalar($candidato) || !preg_match('/^\d+$/', (string)$candidato)) {
            $this->Flash->error(__('No se especificó una cita válida para el chat.'));
            return $this->redirect(['action' => 'index']);
        }

        try {
            $cita = $this->fetchTable('Cita')->get((int)$candidato, [
                'contain' => ['Paciente', 'Medico'],
            ]);
        } catch (RecordNotFoundException) {
            $this->Flash->error(__('La cita no existe.'));
            return $this->redirect(['action' => 'index']);
        }

        if ($this->request->is('post') && $this->request->getData('registrar_triaje')) {
            if (!$this->registrarTriaje($cita)) {
                $this->Flash->error(__('No se pudo registrar el triaje. Revisa los datos.'));
            } else {
                $this->Flash->success(__('Triaje registrado y enviado al médico asignado.'));
                return $this->redirect(['action' => 'triajeChat', $cita->id_cita]);
            }
        } elseif ($this->request->is('post')) {
            $mensaje = trim((string)$this->request->getData('mensaje'));

            if ($mensaje === '') {
                $this->Flash->error(__('Escribe un mensaje antes de enviarlo.'));
            } else {
                $mensajesTable = $this->fetchTable('TriajeMensaje');
                $mensajeEntity = $mensajesTable->newEmptyEntity();

                $mensajeEntity->idcita = (int)$cita->id_cita;
                $mensajeEntity->dni = trim((string)($cita->dni ?? $cita->paciente->dni ?? ''));
                $mensajeEntity->idusuario_remitente = $this->obtenerIdUsuarioActual();
                $mensajeEntity->remitente = 'enfermeria';
                $mensajeEntity->tipo = 'mensaje';
                $mensajeEntity->mensaje = $mensaje;

                if ($mensajesTable->save($mensajeEntity)) {
                    $this->Flash->success(__('Respuesta enviada al paciente.'));
                    return $this->redirect(['action' => 'triajeChat', $cita->id_cita]);
                }

                $this->Flash->error(__('No se pudo enviar la respuesta.'));
            }
        }

        $dniPaciente = trim((string)($cita->dni ?? $cita->paciente->dni ?? ''));

        $historiaClinica = null;
        if ($dniPaciente !== '') {
            $historiaClinica = $this->fetchTable('HistoriaClinica')->find()
                ->contain(['FichasAtencion'])
                ->where(['HistoriaClinica.dni' => $dniPaciente])
                ->first();
        }

        $mensajes = $this->fetchTable('TriajeMensaje')->find()
            ->where(['TriajeMensaje.idcita' => $cita->id_cita])
            ->orderBy(['TriajeMensaje.creado_en' => 'ASC'])
            ->all();

        $triaje = $this->fetchTable('Triaje')->find()
            ->where(['Triaje.idcita' => $cita->id_cita])
            ->first();

        $this->set([
            'cita' => $cita,
            'paciente' => $cita->paciente,
            'historiaClinica' => $historiaClinica,
            'mensajes' => $mensajes,
            'triaje' => $triaje,
        ]);
    }

    public function confirmarTriaje($idCita = null)
    {
        $this->request->allowMethod(['post']);

        $idCita = $idCita
            ?? $this->request->getData('idcita')
            ?? $this->request->getParam('pass.0');

        if (!$idCita || !is_numeric($idCita)) {
            $this->Flash->error(__('Cita inválida.'));
            return $this->redirect(['action' => 'index']);
        }

        try {
            $cita = $this->fetchTable('Cita')->get((int)$idCita, [
                'contain' => ['Paciente', 'Medico'],
            ]);
        } catch (RecordNotFoundException) {
            $this->Flash->error(__('La cita no existe.'));
            return $this->redirect(['action' => 'index']);
        }

        $triajesTable = $this->fetchTable('Triaje');
        $triaje = $triajesTable->find()
            ->where(['Triaje.idcita' => $cita->id_cita])
            ->first();

        if ($triaje === null) {
            $this->Flash->error(__('El paciente aún no ha registrado un triaje para esta cita.'));
            return $this->redirect(['action' => 'triajeChat', $cita->id_cita]);
        }

        $triaje->estado = 'completado';
        $triaje->completado_en = DateTime::now();
        $triaje->idusuario_enfermera = $this->obtenerIdUsuarioActual();

        if (!$triajesTable->save($triaje)) {
            $this->Flash->error(__('No se pudo confirmar el triaje.'));
            return $this->redirect(['action' => 'triajeChat', $cita->id_cita]);
        }

        $mensajesTable = $this->fetchTable('TriajeMensaje');
        $evento = $mensajesTable->newEmptyEntity();
        $evento->idcita = (int)$cita->id_cita;
        $evento->dni = trim((string)($cita->dni ?? $cita->paciente->dni ?? ''));
        $evento->idusuario_remitente = $this->obtenerIdUsuarioActual();
        $evento->remitente = 'enfermeria';
        $evento->tipo = 'evento';
        $evento->mensaje = 'Triaje confirmado por enfermería y enviado al médico.';
        $mensajesTable->save($evento);

        $this->notificarMedicoTriaje($cita);

        $this->Flash->success(__('Triaje confirmado. El médico asignado ha sido notificado.'));
        return $this->redirect(['action' => 'triajeChat', $cita->id_cita]);
    }

    private function registrarTriaje(object $cita): bool
    {
        $idUsuarioEnfermera = $this->obtenerIdUsuarioActual();
        if ($idUsuarioEnfermera === null) {
            return false;
        }

        $data = (array)$this->request->getData();
        unset(
            $data['registrar_triaje'],
            $data['idcita'],
            $data['dni'],
            $data['idusuario_enfermera'],
            $data['estado'],
            $data['completado_en'],
            $data['fecha_llegada'],
        );

        $triajesTable = $this->fetchTable('Triaje');
        $triaje = $triajesTable->find()
            ->where(['Triaje.idcita' => $cita->id_cita])
            ->first();

        if ($triaje === null) {
            $triaje = $triajesTable->newEmptyEntity();
        }

        $triaje = $triajesTable->patchEntity($triaje, $data);
        $triaje->idcita = (int)$cita->id_cita;
        $triaje->dni = trim((string)($cita->dni ?? $cita->paciente->dni ?? ''));
        $triaje->idusuario_enfermera = $idUsuarioEnfermera;
        $triaje->fecha_llegada = DateTime::now();
        $triaje->estado = 'completado';
        $triaje->completado_en = DateTime::now();

        if (!$triajesTable->save($triaje)) {
            return false;
        }

        $this->notificarMedicoTriaje($cita);

        return true;
    }

    private function notificarMedicoTriaje(object $cita): void
    {
        $medico = $cita->medico;
        if (!$medico) {
            $this->log('No se encontró médico asignado para notificar el triaje.', 'warning');
            return;
        }

        $idUsuarioMedico = $medico->idusuario ?? $medico->id_usuario ?? null;
        $emailMedico = trim((string)($medico->email ?? ''));
        $emailValido = filter_var($emailMedico, FILTER_VALIDATE_EMAIL) ? $emailMedico : null;

        if ($idUsuarioMedico === null && $emailValido === null) {
            $this->log('Médico sin usuario ni email válido para recibir el triaje.', 'warning');
            return;
        }

        $idCita = (int)$cita->id_cita;
        $tipo = 'triaje_disponible';
        $clave = 'triaje_disponible:' . $idCita;

        if (
            $idUsuarioMedico !== null
            && $this->fetchTable('Notificacion')->find()
                ->where([
                    'Notificacion.idusuario_destino' => (int)$idUsuarioMedico,
                    'Notificacion.idcita' => $idCita,
                    'Notificacion.tipo_notificacion' => $tipo,
                    'Notificacion.clave_evento' => $clave,
                ])
                ->count() > 0
        ) {
            return;
        }

        $nombrePaciente = trim(
            ($cita->paciente->nombre ?? '') . ' '
            . ($cita->paciente->a_paterno ?? '') . ' '
            . ($cita->paciente->a_materno ?? ''),
        );

        (new NotificationService())->enviarAContacto(
            $idUsuarioMedico !== null ? (int)$idUsuarioMedico : null,
            $emailValido,
            'Triaje disponible',
            "El triaje del paciente {$nombrePaciente} está disponible."
                . ' Ingresa a tu perfil para revisar el chat.',
            null,
            $emailValido !== null ? ['db', 'email'] : ['db'],
            $idCita,
            $tipo,
            $clave,
        );
    }
}