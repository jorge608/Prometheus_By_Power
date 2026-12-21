<?php
declare(strict_types=1);

namespace App\Controller;

use App\Service\NotificationService;
use Cake\Event\EventInterface;
use Cake\Datasource\Exception\RecordNotFoundException;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

/**
 * Medico Controller
 *
 * @property \App\Model\Table\MedicoTable $Medico
 */
class MedicoController extends AppController
{
    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);

        $action = (string)$this->request->getParam('action');

        if (in_array($action, ['triajeChat', 'finalizarConsulta', 'revisarResultados'], true)) {
            $redirect = $this->checkRole(['medico', 'admin']);
            if ($redirect) {
                $this->response = $redirect;
                $event->stopPropagation();
            }
            return;
        }

        // Eliminar estrictamente solo admin
        if ($action === 'delete') {
            $redirect = $this->checkRole(['admin']);
            if ($redirect) {
                $this->response = $redirect;
                $event->stopPropagation();
            }
            return;
        }

        // Crear o editar el admin (CRUD) y Médico (su propio perfil)
        if (in_array($action, ['add', 'edit'], true)) {
            $redirect = $this->checkRole(['admin', 'medico']);
            if ($redirect) {
                $this->response = $redirect;
                $event->stopPropagation();
            }
            return;
        }

        // Ver listado o detalle admin, Médico (su perfil) y Recepcionista (lectura)
        $redirect = $this->checkRole(['admin', 'medico', 'recepcionista']);
        if ($redirect) {
            $this->response = $redirect;
            $event->stopPropagation();
        }
    }

    public function index()
    {
        $identity = $this->Authentication->getIdentity();
        $rol = strtolower(trim((string)($identity?->get('rol') ?? '')));

        if ($rol === 'medico') {
            $idUsuario = $identity?->get('id_usuario');
            $emailUsuario = (string)($identity?->get('email') ?? '');

            // Buscar perfil vinculado a su idusuario
            $medicoActual = $this->Medico->find()
                ->contain(['Especialidades', 'Usuarios'])
                ->where(['Medico.idusuario' => $idUsuario])
                ->first();

            // Si no está vinculado, intentar vincularlo por correo (si idusuario era NULL)
            if ($medicoActual === null && $emailUsuario !== '' && $idUsuario !== null) {
                $medicoActual = $this->Medico->find()
                    ->contain(['Especialidades', 'Usuarios'])
                    ->where([
                        'LOWER(Medico.email)' => strtolower(trim($emailUsuario)),
                        'Medico.idusuario IS' => null,
                    ])
                    ->first();

                if ($medicoActual !== null) {
                    $medicoActual->idusuario = (int)$idUsuario;
                    $this->Medico->save($medicoActual);
                    $this->Flash->success(__('Encontramos tu perfil médico por correo y lo vinculamos a tu cuenta.'));
                }
            }

            // Si no existe en la tabla 'medico', enviarlo a registrar su ficha
            if ($medicoActual === null) {
                $this->Flash->info(__('Aún no tienes un perfil médico registrado. Completa tus datos para continuar.'));
                return $this->redirect(['action' => 'add']);
            }

            // Si existe, cargar su agenda (citas)
            $citas = $this->fetchTable('Cita')->find()
                ->contain(['Paciente'])
                ->where(['Cita.idmedico' => $medicoActual->id_medico])
                ->orderBy(['Cita.fecha_cita' => 'ASC', 'Cita.hora_cita' => 'ASC'])
                ->all()
                ->toArray();

            $idsCitas = array_map(
                static fn(object $cita): int => (int)$cita->id_cita,
                $citas,
            );
            $triajesPorCita = [];
            if ($idsCitas !== []) {
                $triajes = $this->fetchTable('Triaje')->find()
                    ->where([
                        'Triaje.idcita IN' => $idsCitas,
                        'Triaje.estado' => 'completado',
                    ])
                    ->all();

                foreach ($triajes as $triaje) {
                    $triajesPorCita[(int)$triaje->idcita] = $triaje;
                }
            }

            $citasChat = [];
            foreach ($citas as $cita) {
                if (
                    isset($triajesPorCita[(int)$cita->id_cita])
                    && $this->citaDisponibleParaChat($cita)
                ) {
                    $citasChat[] = $cita;
                }
            }

            $citasConResultados = [];
            if ($idsCitas !== []) {
                $fichas = $this->fetchTable('FichasAtencion')->find()
                    ->where(['FichasAtencion.idcita IN' => $idsCitas])
                    ->all();
                $idsFichas = [];
                foreach ($fichas as $ficha) {
                    $idsFichas[] = (int)$ficha->id_ficha;
                }
                if ($idsFichas !== []) {
                    $ordenes = $this->fetchTable('OrdenExamen')->find()
                        ->where(['OrdenExamen.idficha IN' => $idsFichas])
                        ->all();
                    $idsOrdenes = array_map(
                        static fn(object $orden): int => (int)$orden->id_orden,
                        $ordenes->toArray(),
                    );
                    if ($idsOrdenes !== []) {
                        $resultados = $this->fetchTable('ResultadoLaboratorio')->find()
                            ->where(['ResultadoLaboratorio.idorden IN' => $idsOrdenes])
                            ->all();
                        foreach ($resultados as $resultado) {
                            foreach ($ordenes as $orden) {
                                if ((int)$orden->id_orden === (int)$resultado->idorden) {
                                    foreach ($fichas as $ficha) {
                                        if ((int)$ficha->id_ficha === (int)$orden->idficha) {
                                            $citasConResultados[(int)$ficha->idcita] = true;
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }

            $this->set([
                'esMedicoPropioPerfil' => true,
                'medicoActual' => $medicoActual,
                'citas' => $citas,
                'citasChat' => $citasChat,
                'triajesPorCita' => $triajesPorCita,
                'citasConResultados' => $citasConResultados,
            ]);
            return;
        }

        // ==========================================
        // VISTA GENERAL (ADMIN, RECEPCIONISTA)
        // ==========================================
        $query = $this->Medico->find()
            ->contain(['Especialidades', 'Usuarios'])
            ->orderBy(['Medico.a_paterno' => 'ASC', 'Medico.a_materno' => 'ASC']);
        $medico = $this->paginate($query);

        $this->set([
            'esMedicoPropioPerfil' => false,
            'medico' => $medico,
        ]);
    }

    public function view($id = null)
    {
        try {
            $medicoEntity = $this->Medico->get($id, contain: ['Especialidades', 'Usuarios']);
        } catch (RecordNotFoundException) {
            $this->Flash->error(__('El médico no existe.'));
            return $this->redirect(['action' => 'index']);
        }

        // Seguridad extra: un médico no puede ver la ficha de otro
        $identity = $this->Authentication->getIdentity();
        $rol = strtolower(trim((string)($identity?->get('rol') ?? '')));
        if ($rol === 'medico' && (int)$medicoEntity->idusuario !== (int)$identity?->get('id_usuario')) {
            $this->Flash->error(__('Solo puedes consultar tu propio perfil médico.'));
            return $this->redirect(['action' => 'index']);
        }

        // Cargar citas de este médico
        $citas = $this->fetchTable('Cita')->find()
            ->contain(['Paciente'])
            ->where(['Cita.idmedico' => $medicoEntity->id_medico])
            ->orderBy(['Cita.fecha_cita' => 'DESC', 'Cita.hora_cita' => 'DESC'])
            ->all();

        $this->set(compact('medicoEntity', 'citas'));
    }

    public function triajeChat($idCita = null)
    {
        $identity = $this->Authentication->getIdentity();
        $rol = strtolower(trim((string)($identity?->get('rol') ?? '')));
        $idUsuario = $identity?->get('id_usuario');

        $medicoActual = null;
        if ($rol === 'medico') {
            $medicoActual = $this->Medico->find()
                ->where(['Medico.idusuario' => $idUsuario])
                ->first();

            if ($medicoActual === null) {
                $this->Flash->error(__('No se encontró tu perfil médico.'));
                return $this->redirect(['action' => 'index']);
            }
        }

        if ($idCita === null || !preg_match('/^\d+$/', (string)$idCita)) {
            $idCita = $this->request->getParam('pass.0')
                ?? $this->request->getQuery('idCita')
                ?? $this->request->getQuery('id_cita');
        }

        if ($idCita === null || !preg_match('/^\d+$/', (string)$idCita)) {
            $this->Flash->error(__('No se especificó una cita válida para el chat.'));
            return $this->redirect(['action' => 'index']);
        }

        try {
            $cita = $this->fetchTable('Cita')->get($idCita, [
                'contain' => ['Paciente', 'Medico' => ['Especialidades']],
            ]);
        } catch (RecordNotFoundException) {
            $this->Flash->error(__('La cita no existe.'));
            return $this->redirect(['action' => 'index']);
        }

        if (
            $medicoActual !== null
            && (int)$cita->idmedico !== (int)$medicoActual->id_medico
        ) {
            $this->Flash->error(__('No puedes abrir el chat de una cita que no te fue asignada.'));
            return $this->redirect(['action' => 'index']);
        }

        if (!$this->citaDisponibleParaChat($cita)) {
            $this->Flash->info(__('El chat estará disponible al llegar la hora de la cita.'));
            return $this->redirect(['action' => 'index']);
        }

        $triaje = $this->fetchTable('Triaje')->find()
            ->where([
                'Triaje.idcita' => $cita->id_cita,
                'Triaje.estado' => 'completado',
            ])
            ->first();

        if ($triaje === null) {
            $this->Flash->info(__('El triaje aún no está disponible.'));
            return $this->redirect(['action' => 'index']);
        }

        $dniPaciente = trim((string)($cita->dni ?? $cita->paciente->dni ?? ''));

        $mensajesTable = $this->fetchTable('TriajeMensaje');
        $eventoIngreso = $mensajesTable->find()
            ->where([
                'TriajeMensaje.idcita' => $cita->id_cita,
                'TriajeMensaje.remitente' => 'medico',
                'TriajeMensaje.tipo' => 'evento',
                'TriajeMensaje.mensaje' => 'medico_ingreso',
            ])
            ->first();

        if ($eventoIngreso === null) {
            $evento = $mensajesTable->newEmptyEntity();
            $evento->idcita = (int)$cita->id_cita;
            $evento->dni = (string)$cita->dni;
            $evento->idusuario_remitente = $idUsuario !== null ? (int)$idUsuario : null;
            $evento->remitente = 'medico';
            $evento->tipo = 'evento';
            $evento->mensaje = 'medico_ingreso';
            if (!$mensajesTable->save($evento)) {
                $this->log(
                    'No se pudo registrar el ingreso del médico a la cita #' . $cita->id_cita,
                    'error',
                );
            }
        }

        if ($this->request->is('post')) {
            if ($this->request->getData('finalizar_chat')) {
                $eventoSalida = $mensajesTable->find()
                    ->where([
                        'TriajeMensaje.idcita' => $cita->id_cita,
                        'TriajeMensaje.remitente' => 'medico',
                        'TriajeMensaje.tipo' => 'evento',
                        'TriajeMensaje.mensaje' => 'medico_salida',
                    ])
                    ->first();

                if ($eventoSalida === null) {
                    $eventoSalida = $mensajesTable->newEmptyEntity();
                    $eventoSalida->idcita = (int)$cita->id_cita;
                    $eventoSalida->dni = (string)$cita->dni;
                    $eventoSalida->idusuario_remitente = $idUsuario !== null ? (int)$idUsuario : null;
                    $eventoSalida->remitente = 'medico';
                    $eventoSalida->tipo = 'evento';
                    $eventoSalida->mensaje = 'medico_salida';
                    if (!$mensajesTable->save($eventoSalida)) {
                        $this->Flash->error(__('No se pudo cerrar el chat.'));
                        return $this->redirect(['action' => 'triajeChat', $cita->id_cita]);
                    }
                    $this->registrarAuditoria(
                        $idUsuario !== null ? (int)$idUsuario : null,
                        'UPDATE',
                        'triaje_mensajes',
                        (string)$eventoSalida->id_mensaje,
                        ['evento' => 'medico_salida', 'idcita' => $cita->id_cita],
                    );
                }

                return $this->redirect(['action' => 'finalizarConsulta', $cita->id_cita]);
            }

            $mensaje = trim((string)$this->request->getData('mensaje'));
            if ($mensaje === '') {
                $this->Flash->error(__('Escribe un mensaje antes de enviarlo.'));
            } else {
                $mensajeEntity = $mensajesTable->newEmptyEntity();
                $mensajeEntity->idcita = (int)$cita->id_cita;
                $mensajeEntity->dni = (string)$cita->dni;
                $mensajeEntity->idusuario_remitente = $idUsuario !== null ? (int)$idUsuario : null;
                $mensajeEntity->remitente = 'medico';
                $mensajeEntity->tipo = 'mensaje';
                $mensajeEntity->mensaje = $mensaje;

                if ($mensajesTable->save($mensajeEntity)) {
                    $this->Flash->success(__('Mensaje enviado.'));
                    return $this->redirect(['action' => 'triajeChat', $cita->id_cita]);
                }

                $this->Flash->error(__('No se pudo enviar el mensaje.'));
            }
        }

        $historiaClinica = null;
        if ($dniPaciente !== '') {
            $historiaClinica = $this->fetchTable('HistoriaClinica')->find()
                ->contain([
                    'FichasAtencion' => function ($q) {
                        return $q->orderBy(['FichasAtencion.fecha_hora' => 'DESC']);
                    },
                ])
                ->where(['TRIM(HistoriaClinica.dni) =' => $dniPaciente])
                ->first();
        }

        $mensajes = $mensajesTable->find()
            ->where(['TriajeMensaje.idcita' => $cita->id_cita])
            ->orderBy(['TriajeMensaje.creado_en' => 'ASC'])
            ->all();

        $this->set([
            'cita' => $cita,
            'paciente' => $cita->paciente,
            'triaje' => $triaje,
            'historiaClinica' => $historiaClinica,
            'mensajes' => $mensajes,
        ]);
    }

    public function finalizarConsulta($idCita = null)
    {
        $identity = $this->Authentication->getIdentity();
        $idUsuario = $identity?->get('id_usuario');
        $medicoActual = $this->Medico->find()
            ->where(['Medico.idusuario' => $idUsuario])
            ->first();

        if ($medicoActual === null) {
            $this->Flash->error(__('No se encontró tu perfil médico.'));
            return $this->redirect(['action' => 'index']);
        }

        try {
            $cita = $this->fetchTable('Cita')->get($idCita, [
                'contain' => ['Paciente', 'Medico'],
            ]);
        } catch (RecordNotFoundException) {
            $this->Flash->error(__('La cita no existe.'));
            return $this->redirect(['action' => 'index']);
        }

        if ((int)$cita->idmedico !== (int)$medicoActual->id_medico) {
            $this->Flash->error(__('Esta cita no te fue asignada.'));
            return $this->redirect(['action' => 'index']);
        }

        $dni = trim((string)($cita->dni ?? $cita->paciente->dni ?? ''));
        $triaje = $this->fetchTable('Triaje')->find()
            ->where(['Triaje.idcita' => $cita->id_cita])
            ->first();
        $historia = $this->fetchTable('HistoriaClinica')->find()
            ->where(['HistoriaClinica.dni' => $dni])
            ->first();

        if ($historia === null) {
            $historia = $this->fetchTable('HistoriaClinica')->newEmptyEntity();
            $historia->dni = $dni;
            $historia->codigo_historia = 'HC-' . $dni;
            if (!$this->fetchTable('HistoriaClinica')->save($historia)) {
                $this->Flash->error(__('No se pudo preparar la historia clínica.'));
                return $this->redirect(['action' => 'index']);
            }
        }

        $fichasTable = $this->fetchTable('FichasAtencion');
        $ficha = $fichasTable->find()
            ->where(['FichasAtencion.idcita' => $cita->id_cita])
            ->first();
        if ($ficha === null) {
            $ficha = $fichasTable->newEmptyEntity();
        }

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $tipoDocumento = (string)($data['tipo_documento'] ?? '');
            if (!in_array($tipoDocumento, ['receta', 'orden_examen', 'procedimiento'], true)) {
                $this->Flash->error(__('Selecciona receta, orden de examen o indicación de procedimiento.'));
            } else {
                try {
                    $resultado = $this->fetchTable('FichasAtencion')->getConnection()->transactional(
                        function () use (
                            $data,
                            $tipoDocumento,
                            $ficha,
                            $historia,
                            $cita,
                            $triaje,
                            $medicoActual,
                            $dni,
                            $idUsuario,
                        ): array {
                            $fichasTable = $this->fetchTable('FichasAtencion');
                            $ficha = $fichasTable->patchEntity($ficha, [
                                'idhistoria' => (int)$historia->id_historia,
                                'idmedico' => (int)$medicoActual->id_medico,
                                'idcita' => (int)$cita->id_cita,
                                'idtriaje' => $triaje?->id_triaje,
                                'fecha_hora' => \Cake\I18n\DateTime::now(),
                                'subjetivo' => trim((string)($data['subjetivo'] ?? '')),
                                'objetivo' => trim((string)($data['objetivo'] ?? '')),
                                'diagnostico_cie10' => trim((string)($data['diagnostico_cie10'] ?? '')),
                                'plan_trabajo' => trim((string)($data['plan_trabajo'] ?? '')),
                            ]);
                            if (!$fichasTable->save($ficha)) {
                                throw new RuntimeException('No se pudo guardar la ficha de atención.');
                            }

                            $documento = null;
                            if ($tipoDocumento === 'receta') {
                                $medicamentos = $data['medicamentos'] ?? [];
                                if (!is_array($medicamentos) || $medicamentos === []) {
                                    throw new InvalidArgumentException('Añade al menos un medicamento.');
                                }

                                $receta = $this->fetchTable('RecetaMedica')->newEmptyEntity();
                                $receta->idficha = (int)$ficha->id_ficha;
                                $receta->dni = $dni;
                                $receta->idmedico = (int)$medicoActual->id_medico;
                                $receta->indicaciones_generales = trim((string)($data['indicaciones_generales'] ?? ''));
                                if (!$this->fetchTable('RecetaMedica')->save($receta)) {
                                    throw new RuntimeException('No se pudo guardar la receta.');
                                }

                                foreach ($medicamentos as $detalleData) {
                                    if (!is_array($detalleData)) {
                                        continue;
                                    }
                                    $detalle = $this->fetchTable('DetalleReceta')->newEmptyEntity();
                                    $detalle->idreceta = (int)$receta->id_receta;
                                    $detalle->idmedicamento = (int)($detalleData['idmedicamento'] ?? 0);
                                    $detalle->dosis = trim((string)($detalleData['dosis'] ?? ''));
                                    $detalle->frecuencia = trim((string)($detalleData['frecuencia'] ?? ''));
                                    $detalle->duracion_dias = (int)($detalleData['duracion_dias'] ?? 0);
                                    if (
                                        $detalle->idmedicamento <= 0
                                        || $detalle->dosis === ''
                                        || $detalle->frecuencia === ''
                                        || $detalle->duracion_dias <= 0
                                        || !$this->fetchTable('DetalleReceta')->save($detalle)
                                    ) {
                                        throw new InvalidArgumentException('Completa todos los datos de los medicamentos.');
                                    }
                                }
                                $documento = ['tipo' => 'receta', 'id' => (int)$receta->id_receta];
                            } elseif ($tipoDocumento === 'orden_examen') {
                                $orden = $this->fetchTable('OrdenExamen')->newEmptyEntity();
                                $orden->idficha = (int)$ficha->id_ficha;
                                $orden->dni = $dni;
                                $orden->idmedico = (int)$medicoActual->id_medico;
                                $orden->idtipo_examen = (int)($data['idtipo_examen'] ?? 0);
                                $orden->observaciones = trim((string)($data['observaciones_orden'] ?? ''));
                                $orden->estado = 'Pendiente';
                                if ($orden->idtipo_examen <= 0 || !$this->fetchTable('OrdenExamen')->save($orden)) {
                                    throw new InvalidArgumentException('Selecciona el tipo de examen.');
                                }
                                $documento = ['tipo' => 'orden_examen', 'id' => (int)$orden->id_orden];
                            } else {
                                $procedimiento = $this->fetchTable('IndicacionProcedimiento')->newEmptyEntity();
                                $procedimiento->idficha = (int)$ficha->id_ficha;
                                $procedimiento->dni = $dni;
                                $procedimiento->idmedico = (int)$medicoActual->id_medico;
                                $procedimiento->nombre_procedimiento = trim((string)($data['nombre_procedimiento'] ?? ''));
                                $procedimiento->indicaciones = trim((string)($data['indicaciones_procedimiento'] ?? ''));
                                $procedimiento->estado = 'Pendiente';
                                if (
                                    $procedimiento->nombre_procedimiento === ''
                                    || $procedimiento->indicaciones === ''
                                    || !$this->fetchTable('IndicacionProcedimiento')->save($procedimiento)
                                ) {
                                    throw new InvalidArgumentException('Completa el procedimiento indicado.');
                                }
                                $documento = ['tipo' => 'procedimiento', 'id' => (int)$procedimiento->id_procedimiento];
                            }

                            $this->registrarAuditoria(
                                $idUsuario,
                                'INSERT',
                                'fichas_atencion',
                                (string)$ficha->id_ficha,
                                ['tipo_documento' => $tipoDocumento, 'documento' => $documento],
                            );

                            return ['ficha' => $ficha, 'documento' => $documento];
                        },
                    );

                    $this->notificarFinalizacion(
                        $cita,
                        $triaje,
                        $tipoDocumento,
                        $resultado['documento'],
                    );
                    $this->Flash->success(__('Consulta finalizada y documentos enviados.'));
                    return $this->redirect(['action' => 'index']);
                } catch (Throwable $e) {
                    $this->log('Error al finalizar consulta #' . $cita->id_cita . ': ' . $e->getMessage(), 'error');
                    $this->Flash->error($e->getMessage());
                }
            }
        }

        $this->set([
            'cita' => $cita,
            'paciente' => $cita->paciente,
            'ficha' => $ficha,
            'medicamentos' => $this->fetchTable('Medicamento')
                ->find('list', keyField: 'id_medicamento', valueField: 'nombre_comercial')
                ->orderBy(['Medicamento.nombre_comercial' => 'ASC'])
                ->toArray(),
            'tipoExamenes' => $this->fetchTable('TipoExamen')
                ->find('list', keyField: 'id_tipo_examen', valueField: 'nombre_examen')
                ->orderBy(['TipoExamen.nombre_examen' => 'ASC'])
                ->toArray(),
        ]);
    }

    public function revisarResultados($idCita = null)
    {
        $identity = $this->Authentication->getIdentity();
        $idUsuario = $identity?->get('id_usuario');
        $medicoActual = $this->Medico->find()
            ->where(['Medico.idusuario' => $idUsuario])
            ->first();

        if ($medicoActual === null) {
            $this->Flash->error(__('No se encontró tu perfil médico.'));
            return $this->redirect(['action' => 'index']);
        }

        try {
            $cita = $this->fetchTable('Cita')->get($idCita, ['contain' => ['Paciente']]);
        } catch (RecordNotFoundException) {
            $this->Flash->error(__('La cita no existe.'));
            return $this->redirect(['action' => 'index']);
        }

        if ((int)$cita->idmedico !== (int)$medicoActual->id_medico) {
            $this->Flash->error(__('Esta cita no te fue asignada.'));
            return $this->redirect(['action' => 'index']);
        }

        $ficha = $this->fetchTable('FichasAtencion')->find()
            ->where(['FichasAtencion.idcita' => $cita->id_cita])
            ->first();
        $ordenes = [];
        $resultados = [];
        if ($ficha !== null) {
            $ordenes = $this->fetchTable('OrdenExamen')->find()
                ->where(['OrdenExamen.idficha' => $ficha->id_ficha])
                ->orderBy(['OrdenExamen.fecha_solicitud' => 'DESC'])
                ->toArray();
            if ($ordenes !== []) {
                $idsOrdenes = array_map(static fn(object $orden): int => (int)$orden->id_orden, $ordenes);
                $resultados = $this->fetchTable('ResultadoLaboratorio')->find()
                    ->where(['ResultadoLaboratorio.idorden IN' => $idsOrdenes])
                    ->orderBy(['ResultadoLaboratorio.fecha_entrega' => 'DESC'])
                    ->toArray();
            }
        }

        if ($this->request->is('post')) {
            $requiereConsulta = (string)$this->request->getData('requiere_consulta') === 'si';
            if ($requiereConsulta) {
                $cita->estado = 'Confirmada';
                if (!$this->fetchTable('Cita')->save($cita)) {
                    $this->Flash->error(__('No se pudo registrar la nueva consulta.'));
                    return $this->redirect(['action' => 'revisarResultados', $cita->id_cita]);
                }
            }

            $evento = $this->fetchTable('TriajeMensaje')->newEmptyEntity();
            $evento->idcita = (int)$cita->id_cita;
            $evento->dni = (string)$cita->dni;
            $evento->idusuario_remitente = $idUsuario !== null ? (int)$idUsuario : null;
            $evento->remitente = 'medico';
            $evento->tipo = 'evento';
            $evento->mensaje = $requiereConsulta
                ? 'medico_requiere_nueva_consulta'
                : 'medico_revision_resultados';
            if (!$this->fetchTable('TriajeMensaje')->save($evento)) {
                $this->Flash->error(__('No se pudo registrar la revisión.'));
                return $this->redirect(['action' => 'revisarResultados', $cita->id_cita]);
            }

            $this->registrarAuditoria(
                $idUsuario,
                'UPDATE',
                'cita',
                (string)$cita->id_cita,
                ['requiere_nueva_consulta' => $requiereConsulta],
            );

            $paciente = $cita->paciente;
            $notificationService = new NotificationService();
            $notificationService->enviarAContacto(
                $paciente?->idusuario !== null ? (int)$paciente->idusuario : null,
                $paciente?->email,
                'Revisión de resultados completada',
                $requiereConsulta
                    ? 'El médico revisó tus resultados y requiere una nueva consulta.'
                    : 'El médico revisó tus resultados y no requiere una nueva consulta.',
                '/paciente/documentos/' . $cita->id_cita,
                ['db', 'email'],
                (int)$cita->id_cita,
                'revision_resultados',
                'revision_resultados:' . $cita->id_cita,
            );

            $this->Flash->success(__('Revisión registrada.'));
            return $this->redirect(['action' => 'index']);
        }

        $this->set(compact('cita', 'ficha', 'ordenes', 'resultados'));
    }

    public function add()
    {
        $identity = $this->Authentication->getIdentity();
        $rol = strtolower(trim((string)($identity?->get('rol') ?? '')));
        $idUsuario = $identity?->get('id_usuario');
        $emailUsuario = (string)($identity?->get('email') ?? '');

        // Si es médico y ya tiene ficha vinculada, no permitir registrar otra
        if ($rol === 'medico' && $idUsuario !== null) {
            $existente = $this->Medico->find()
                ->where(['Medico.idusuario' => $idUsuario])
                ->first();

            if ($existente !== null) {
                $this->Flash->info(__('Tu perfil médico ya está registrado.'));
                return $this->redirect(['action' => 'index']);
            }

            if($emailUsuario !== '') {
                $medicoHuerfano  = $this->Medico->find()
                    ->where(['LOWER(Medico.email)' => strtolower(trim($emailUsuario))])
                    ->first();

                if ($medicoHuerfano !== null) {
                    $medicoHuerfano->idusuario = (int)$idUsuario;
                    $this->Medico->save($medicoHuerfano);
                    $this->Flash->success(__('Encontramos una ficha médica previa con tu correo y la vinculamos a tu cuenta.'));
                    return $this->redirect(['action' => 'index']);
                }
            }
        }

        $medicoEntity = $this->Medico->newEmptyEntity();

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $cmpIngresado = trim((string)($data['cmp'] ?? ''));

            // Verificar si el CMP ya existe
            if ($cmpIngresado !== '') {
                $medicoPorCmp = $this->Medico->find()
                    ->where(['Medico.cmp' => $cmpIngresado])
                    ->first();

                if ($medicoPorCmp !== null) {
                    // Si es un médico y el CMP no tiene usuario asignado, lo vinculamos
                    if ($rol === 'medico' && $idUsuario !== null && empty($medicoPorCmp->idusuario)) {
                        $medicoPorCmp->idusuario = (int)$idUsuario;
                        $this->Medico->save($medicoPorCmp);
                        $this->Flash->success(__('Encontramos tu registro por CMP y lo vinculamos a tu cuenta.'));
                        return $this->redirect(['action' => 'index']);
                    }

                    // Si ya está vinculado, alertamos
                    $this->Flash->warning(__('Ya existe un médico registrado con el CMP {0}.', $cmpIngresado));
                    
                    $especialidades = $this->fetchTable('Especialidades')
                        ->find('list', keyField: 'id_especialidad', valueField: 'nombre_especialidad')
                        ->toArray();
                    $this->set(compact('medicoEntity', 'especialidades'));
                    return null;
                }
            }

            // Auto-vincular usuario y email si es médico
            if ($rol === 'medico' && $idUsuario !== null) {
                $data['idusuario'] = (int)$idUsuario;
                if (empty($data['email']) && !empty($identity?->get('email'))) {
                    $data['email'] = $emailUsuario;
                }
            }

            $medicoEntity = $this->Medico->patchEntity($medicoEntity, $data);
            
            try{
                if($this->Medico->save($medicoEntity)) {
                    $this->Flash->success(__('El perfil médico se guardó correctamente.'));
                    return $this->redirect(['action' => 'index']);
                }
                $this->Flash->error(__('No se pudo guardar el médico. Revisa los datos.'));
            } catch (\Exception $e) {
                $this->Flash->error(__('Ocurrió un error al guardar el médico: {0}', $e->getMessage()));
            }
        }

        // Cargar especialidades para el <select> del formulario
        $especialidades = $this->fetchTable('Especialidades')
            ->find('list', keyField: 'id_especialidad', valueField: 'nombre_especialidad')
            ->toArray();
        $this->set(compact('medicoEntity', 'especialidades'));
        return null;
    }

    public function edit($id = null)
    {
        try {
            $medicoEntity = $this->Medico->get($id, contain: []);
        } catch (RecordNotFoundException) {
            $this->Flash->error(__('El médico no existe.'));
            return $this->redirect(['action' => 'index']);
        }

        // Seguridad: un médico no puede editar el perfil de otro
        $identity = $this->Authentication->getIdentity();
        $rol = strtolower(trim((string)($identity?->get('rol') ?? '')));
        if ($rol === 'medico' && (int)$medicoEntity->idusuario !== (int)$identity?->get('id_usuario')) {
            $this->Flash->error(__('No tienes permiso para editar otro perfil médico.'));
            return $this->redirect(['action' => 'index']);
        }

        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
            
            // Proteger el CMP y el idusuario si es un médico
            if ($rol === 'medico') {
                unset($data['idusuario'], $data['cmp']);
            }

            $medicoEntity = $this->Medico->patchEntity($medicoEntity, $data);
            
            if ($this->Medico->save($medicoEntity)) {
                $this->Flash->success(__('Los datos del médico se actualizaron correctamente.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('No se pudieron guardar los cambios.'));
        }

        $especialidades = $this->fetchTable('Especialidades')
            ->find('list', keyField: 'id_especialidad', valueField: 'nombre_especialidad')
            ->toArray();

        $this->set(compact('medicoEntity', 'especialidades'));
    }

    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        try {
            $medicoEntity = $this->Medico->get($id);
        } catch (RecordNotFoundException) {
            $this->Flash->error(__('El médico no existe.'));
            return $this->redirect(['action' => 'index']);
        }

        if ($this->Medico->delete($medicoEntity)) {
            $this->Flash->success(__('El médico fue eliminado.'));
        } else {
            $this->Flash->error(__('No se pudo eliminar al médico.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    private function registrarAuditoria(
        ?int $idUsuario,
        string $accion,
        string $tabla,
        string $registroId,
        array $datosNuevos,
    ): void {
        $auditoria = $this->fetchTable('Auditoria')->newEmptyEntity();
        $auditoria->idusuario = $idUsuario;
        $auditoria->accion = $accion;
        $auditoria->tabla_afectada = $tabla;
        $auditoria->registro_id = $registroId;
        $auditoria->datos_nuevos = $datosNuevos;
        $auditoria->ip_cliente = $this->request->clientIp();
        if (!$this->fetchTable('Auditoria')->save($auditoria)) {
            $this->log(
                'No se pudo registrar auditoría para ' . $tabla . '#' . $registroId,
                'error',
            );
        }
    }

    private function notificarFinalizacion(
        object $cita,
        ?object $triaje,
        string $tipoDocumento,
        array $documento,
    ): void {
        $paciente = $cita->paciente;
        $dni = trim((string)($cita->dni ?? $paciente->dni ?? ''));
        $nombrePaciente = trim(
            ($paciente->nombre ?? '') . ' '
            . ($paciente->a_paterno ?? '') . ' '
            . ($paciente->a_materno ?? '')
        );
        $ficha = $this->fetchTable('FichasAtencion')->find()
            ->where(['FichasAtencion.idcita' => $cita->id_cita])
            ->first();

        $detalleDocumento = match ($tipoDocumento) {
            'receta' => 'Receta médica creada.',
            'orden_examen' => 'Orden de examen creada.',
            'procedimiento' => 'Indicación de procedimiento creada.',
            default => 'Documento clínico creado.',
        };
        $mensajePaciente = "Ficha de atención creada.\n"
            . "Paciente: {$nombrePaciente}\nDNI: {$dni}\n"
            . "Diagnóstico: " . ($ficha?->diagnostico_cie10 ?? 'Sin diagnóstico') . "\n"
            . "Plan: " . ($ficha?->plan_trabajo ?? 'Sin plan registrado') . "\n"
            . $detalleDocumento;

        $notificationService = new NotificationService();
        $notificationService->enviarAContacto(
            $paciente?->idusuario !== null ? (int)$paciente->idusuario : null,
            $paciente?->email,
            'Nueva ficha de atención y documento clínico',
            $mensajePaciente,
            '/paciente/documentos/' . $cita->id_cita,
            ['db', 'email'],
            (int)$cita->id_cita,
            'ficha_atencion',
            'ficha_atencion:' . $cita->id_cita,
        );

        if ($tipoDocumento === 'receta') {
            $idUsuarioEnfermera = $triaje?->idusuario_enfermera;
            $notificationService->enviarAContacto(
                $idUsuarioEnfermera !== null ? (int)$idUsuarioEnfermera : null,
                null,
                'Nueva receta para administración',
                "La receta #{$documento['id']} está disponible para el paciente {$nombrePaciente}. "
                    . 'Realiza únicamente los procedimientos y medicamentos indicados dentro de la clínica.',
                '/enfermeria/triaje-chat/' . $cita->id_cita,
                ['db', 'email'],
                (int)$cita->id_cita,
                'receta_medica',
                'receta_medica:' . $documento['id'],
            );
        } elseif ($tipoDocumento === 'orden_examen') {
            $usuariosLaboratorio = $this->fetchTable('Usuarios')->find()
                ->contain(['Roles'])
                ->where(['Roles.nombre_rol' => 'laboratorio'])
                ->all();
            foreach ($usuariosLaboratorio as $usuarioLaboratorio) {
                $notificationService->enviarAContacto(
                    (int)$usuarioLaboratorio->id_usuario,
                    $usuarioLaboratorio->email,
                    'Nueva orden de examen',
                    "Orden #{$documento['id']} para {$nombrePaciente} (DNI {$dni}).",
                    '/laboratorio',
                    ['db', 'email'],
                    (int)$cita->id_cita,
                    'orden_examen',
                    'orden_examen:' . $documento['id'],
                );
            }
        } else {
            $idUsuarioEnfermera = $triaje?->idusuario_enfermera;
            $notificationService->enviarAContacto(
                $idUsuarioEnfermera !== null ? (int)$idUsuarioEnfermera : null,
                null,
                'Nueva indicación de procedimiento',
                "La indicación #{$documento['id']} está disponible para {$nombrePaciente}.",
                '/enfermeria/triaje-chat/' . $cita->id_cita,
                ['db', 'email'],
                (int)$cita->id_cita,
                'indicacion_procedimiento',
                'indicacion_procedimiento:' . $documento['id'],
            );
        }
    }

    private function citaDisponibleParaChat(object $cita): bool
    {
        $fechaCita = $cita->fecha_cita instanceof \DateTimeInterface
            ? $cita->fecha_cita->format('Y-m-d')
            : substr((string)$cita->fecha_cita, 0, 10);

        $horaCita = $cita->hora_cita instanceof \DateTimeInterface
            ? $cita->hora_cita->format('H:i:s')
            : substr((string)$cita->hora_cita, 0, 8);

        if ($horaCita === '') {
            $horaCita = '00:00:00';
        }

        $ahora = \Cake\I18n\DateTime::now();
        $hoy = $ahora->format('Y-m-d');
        $horaActual = $ahora->format('H:i:s');

        return $fechaCita < $hoy
            || ($fechaCita === $hoy && $horaCita <= $horaActual);
    }
}