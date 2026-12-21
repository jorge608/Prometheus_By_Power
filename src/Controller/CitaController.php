<?php
declare(strict_types=1);

namespace App\Controller;

use App\Service\NotificationService;
use Cake\Event\EventInterface;
use Throwable;

/**
 * Cita Controller
 *
 * @property \App\Model\Table\CitaTable $Cita
 */
class CitaController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        $this->loadComponent('Flash');
    }

    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);

        $action = (string)$this->request->getParam('action');

        // Paciente puede crear su propia cita y ver sus citas
        if (in_array($action, ['index', 'add', 'view'], true)) {
            $redirect = $this->checkRole(['paciente', 'admin', 'medico', 'recepcionista']);
            if ($redirect) {
                $this->response = $redirect;
                $event->stopPropagation();
            }
            return;
        }

        // Editar y eliminar: solo admin, medico y recepcionista
        if (in_array($action, ['edit', 'delete'], true)) {
            $redirect = $this->checkRole(['admin', 'medico', 'recepcionista']);
            if ($redirect) {
                $this->response = $redirect;
                $event->stopPropagation();
            }
            return;
        }
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $this->viewBuilder()->setLayout('admin');

        $identity = $this->request->getAttribute('identity');
        $rol = strtolower(trim((string)($identity?->get('rol') ?? '')));

        $query = $this->Cita->find()
            ->contain(['Paciente', 'Medico' => ['Especialidades']])
            ->orderBy(['Cita.fecha_cita' => 'DESC', 'Cita.hora_cita' => 'DESC']);

        if ($rol === 'paciente' && $identity) {
            $idUsuario = $identity->get('idusuario') ?? $identity->get('id_usuario') ?? $identity->get('id');
            $emailUsuario = $identity->get('email');
            $pacienteQuery = $this->Cita->Paciente->find();

            if (!empty($idUsuario) && !empty($emailUsuario)) {
                $pacienteQuery->where([
                    'OR' => [
                        'Paciente.idusuario' => $idUsuario,
                        'Paciente.email' => $emailUsuario,
                    ],
                ]);
            } elseif (!empty($idUsuario)) {
                $pacienteQuery->where(['Paciente.idusuario' => $idUsuario]);
            } elseif (!empty($emailUsuario)) {
                $pacienteQuery->where(['Paciente.email' => $emailUsuario]);
            }

            $dniPropio = $pacienteQuery->first()?->dni;
            if (!empty($dniPropio)) {
                $query->where(['Cita.dni' => $dniPropio]);
            } else {
                $query->where(['1 = 0']);
            }
        }

        $citas = $this->paginate($query);
        $this->set(compact('citas'));
    }

    /**
     * View method
     *
     * @param string|null $id Citum id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $this->viewBuilder()->setLayout('admin');
        $cita = $this->Cita->get($id, contain: ['Paciente', 'Medico']);
        $this->set(compact('cita'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $this->viewBuilder()->setLayout('admin');
        $cita = $this->Cita->newEmptyEntity();

        $identity = $this->request->getAttribute('identity');
        $rol = strtolower(trim((string)($identity?->get('rol') ?? '')));
        $esPaciente = $rol === 'paciente';

        $dniPacienteActual = null;
        if ($esPaciente && $identity) {
            $idUsuario = $identity->get('idusuario') ?? $identity->get('id_usuario') ?? $identity->get('id');
            $emailUsuario = $identity->get('email');

            $queryPaciente = $this->Cita->Paciente->find();
            if (!empty($idUsuario) && !empty($emailUsuario)) {
                $queryPaciente->where([
                    'OR' => [
                        'Paciente.idusuario' => $idUsuario,
                        'Paciente.email' => $emailUsuario,
                    ],
                ]);
            } elseif (!empty($idUsuario)) {
                $queryPaciente->where(['Paciente.idusuario' => $idUsuario]);
            } elseif (!empty($emailUsuario)) {
                $queryPaciente->where(['Paciente.email' => $emailUsuario]);
            }

            $pacienteEncontrado = $queryPaciente->first();
            $dniPacienteActual = $pacienteEncontrado?->dni;

            if (empty($dniPacienteActual)) {
                $this->Flash->error(__('Debes completar tu ficha de paciente antes de agendar una cita.'));

                return $this->redirect(['controller' => 'Paciente', 'action' => 'index']);
            }

            $cita->dni = $dniPacienteActual;
        }

        if ($this->request->is('post')) {
            $data = $this->request->getData();

            if ($esPaciente && !empty($dniPacienteActual)) {
                $data['dni'] = $dniPacienteActual;
                if (empty($data['estado'])) {
                    $data['estado'] = 'Reservada';
                }
            }

            $cita = $this->Cita->patchEntity($cita, $data);
            if ($this->Cita->save($cita)) {
                $this->notificarNuevaCita($cita);

                $this->Flash->success(
                    $esPaciente
                        ? __('Cita registrada. El recepcionista la revisará para confirmarla.')
                        : __('La cita ha sido guardada.')
                );

                if ($esPaciente) {
                    return $this->redirect(['controller' => 'Paciente', 'action' => 'index']);
                }

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('No se pudo guardar la cita. Revisa los datos.'));
        }

        $pacientes = [];
        if (!$esPaciente) {
            $pacientes = $this->Cita->Paciente->find('list', [
                'keyField' => 'dni',
                'valueField' => function ($p) {
                    $nombreCompleto = trim(($p->nombre ?? '') . ' ' . ($p->a_paterno ?? '') . ' ' . ($p->a_materno ?? ''));
                    return ($p->dni ?? '') . ($nombreCompleto !== '' ? ' - ' . $nombreCompleto : '');
                },
            ])->toArray();
        }

        $medicosQuery = $this->Cita->Medico->find();
        if ($this->Cita->Medico->hasAssociation('Especialidades')) {
            $medicosQuery->contain(['Especialidades']);
        } elseif ($this->Cita->Medico->hasAssociation('Especialidad')) {
            $medicosQuery->contain(['Especialidad']);
        }

        $medicos = [];
        foreach ($medicosQuery->all() as $m) {
            $nombre = trim(($m->nombre ?? '') . ' ' . ($m->a_paterno ?? '') . ' ' . ($m->a_materno ?? ''));
            $especialidad = $m->especialidade->nombre_especialidad
                ?? $m->especialidade->nombre
                ?? $m->especialidad->nombre_especialidad
                ?? $m->especialidad->nombre
                ?? '';
            $etiqueta = $nombre !== '' ? 'Dr(a). ' . $nombre : 'Médico #' . ($m->id_medico ?? '');
            if ($especialidad !== '') {
                $etiqueta .= ' — ' . $especialidad;
            }
            $medicos[$m->id_medico] = $etiqueta;
        }

        $recepcionistasQuery = $this->fetchTable('Usuarios')->find()
            ->contain(['Roles'])
            ->where([
                'LOWER(Roles.nombre_rol)' => 'recepcionista',
                'Usuarios.activo' => true,
            ])
            ->all();

        $recepcionistas = [];
        foreach ($recepcionistasQuery as $rec) {
            $recepcionistas[$rec->id_usuario] = $rec->usuario . ' (' . $rec->email . ')';
        }

        $this->set(compact('cita', 'pacientes', 'medicos', 'recepcionistas', 'esPaciente', 'dniPacienteActual'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Citum id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $this->viewBuilder()->setLayout('admin');
        $cita = $this->Cita->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $cita = $this->Cita->patchEntity($cita, $this->request->getData());
            if ($this->Cita->save($cita)) {
                $this->Flash->success(__('La cita ha sido actualizada.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('No se pudo actualizar la cita.'));
        }
        $pacientes = $this->Cita->Paciente->find('list', keyField: 'dni', valueField: 'nombre')->all();
        $medicos = $this->Cita->Medico->find('list', keyField: 'id_medico', valueField: 'nombre')->all();
        $this->set(compact('cita', 'pacientes', 'medicos'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Citum id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $cita = $this->Cita->get($id);
        if ($this->Cita->delete($cita)) {
            $this->Flash->success(__('La cita fue eliminada.'));
        } else {
            $this->Flash->error(__('No se pudo eliminar la cita.'));
        }
        return $this->redirect(['action' => 'index']);
    }

    /**
     * Notifica la nueva cita al paciente, al médico y al recepcionista
     * (o a todos los recepcionistas activos si la cita no tiene recepcionista asignado).
     */
    private function notificarNuevaCita(object $cita): void
    {
        try {
            $notificationService = new NotificationService();
            $idCita = $cita->id_cita ?? $cita->id ?? '';

            // 1) Buscar paciente
            $pacienteTable = $this->fetchTable('Paciente');
            $dniCita = trim((string)($cita->dni ?? ''));
            $paciente = $pacienteTable->find()
                ->where(['Paciente.dni' => $dniCita])
                ->first();

            // Fallback por email del usuario logueado
            if (!$paciente) {
                $identity = $this->request->getAttribute('identity');
                $emailLog = trim((string)($identity?->get('email') ?? ''));
                if ($emailLog !== '') {
                    $paciente = $pacienteTable->find()
                        ->where(['Paciente.email' => $emailLog])
                        ->first();
                }
            }

            // 2) Buscar médico
            $medicoTable = $this->fetchTable('Medico');
            $medicoQuery = $medicoTable->find()
                ->where(['Medico.id_medico' => $cita->idmedico]);
            if ($medicoTable->hasAssociation('Especialidades')) {
                $medicoQuery->contain(['Especialidades']);
            } elseif ($medicoTable->hasAssociation('Especialidad')) {
                $medicoQuery->contain(['Especialidad']);
            }
            $medico = $medicoQuery->first();

            if (!$paciente) {
                $this->log("No se encontró paciente para la cita #{$idCita} con DNI '{$dniCita}'", 'warning');
            }

            $nombrePaciente = trim(
                ($paciente?->nombre ?? '') . ' '
                . ($paciente?->a_paterno ?? '') . ' '
                . ($paciente?->a_materno ?? '')
            );
            $nombrePaciente = $nombrePaciente !== '' ? $nombrePaciente : 'DNI ' . $dniCita;

            $nombreMedico = trim(
                ($medico?->nombre ?? '') . ' '
                . ($medico?->a_paterno ?? '') . ' '
                . ($medico?->a_materno ?? '')
            );
            $nombreMedico = $nombreMedico !== '' ? $nombreMedico : 'Médico #' . $cita->idmedico;

            $especialidad = (string)(
                $medico?->especialidade?->nombre_especialidad
                ?? $medico?->especialidade?->nombre
                ?? $medico?->especialidad?->nombre_especialidad
                ?? $medico?->especialidad?->nombre
                ?? ''
            );
            $detalleMedico = 'Médico: ' . $nombreMedico
                . ($especialidad !== '' ? "\nEspecialidad: {$especialidad}" : '');
            $detalleCita = 'Fecha: ' . $cita->fecha_cita
                . "\nHora: " . $cita->hora_cita
                . "\nTipo de consulta: " . ($cita->tipo_consulta ?? 'No especificado')
                . "\nEstado: " . ($cita->estado ?? 'Reservada');

            // 3) Notificar al recepcionista
            if (!empty($cita->idrecepcionista)) {
                $recAsignado = $this->fetchTable('Usuarios')->find()
                    ->where(['Usuarios.id_usuario' => (int)$cita->idrecepcionista])
                    ->first();
                $emailRecAsignado = trim((string)($recAsignado?->email ?? ''));
                $emailRecValido = ($emailRecAsignado !== '' && filter_var($emailRecAsignado, FILTER_VALIDATE_EMAIL))
                    ? $emailRecAsignado
                    : null;

                $notificationService->enviarAContacto(
                    (int)$cita->idrecepcionista,
                    $emailRecValido,
                    'Nueva cita asignada',
                    "Paciente: {$nombrePaciente}\n{$detalleCita}\n{$detalleMedico}\n"
                        . 'Debes revisar la cita para confirmarla.',
                    '/recepcionista/aceptar/' . $idCita,
                    $emailRecValido !== null ? ['db', 'email'] : ['db'],
                );
            } else {
                // Sin recepcionista asignado: notificar a todos los recepcionistas activos
                $recepcionistas = $this->fetchTable('Usuarios')->find()
                    ->contain(['Roles'])
                    ->where([
                        'LOWER(Roles.nombre_rol)' => 'recepcionista',
                        'Usuarios.activo' => true,
                    ])
                    ->all();

                foreach ($recepcionistas as $rec) {
                    $emailRec = trim((string)($rec->email ?? ''));
                    $emailValido = ($emailRec !== '' && filter_var($emailRec, FILTER_VALIDATE_EMAIL))
                        ? $emailRec
                        : null;

                    $canales = $emailValido !== null ? ['db', 'email'] : ['db'];

                    $notificationService->enviarAContacto(
                        (int)$rec->id_usuario,
                        $emailValido,
                        'Nueva cita sin asignar',
                        "Paciente: {$nombrePaciente}\n{$detalleCita}\n{$detalleMedico}\n"
                            . 'Asigna esta cita desde tu panel.',
                        '/recepcionista/citas-pendientes',
                        $canales,
                    );
                }
            }

            // 4) Notificar al paciente
            $idUsuarioPaciente = null;
            if ($paciente) {
                if ($pacienteTable->hasField('idusuario') && !empty($paciente->idusuario)) {
                    $idUsuarioPaciente = (int)$paciente->idusuario;
                } elseif ($pacienteTable->hasField('id_usuario') && !empty($paciente->id_usuario)) {
                    $idUsuarioPaciente = (int)$paciente->id_usuario;
                }
            }
            $emailPaciente = trim((string)($paciente?->email ?? ''));
            $emailPacienteValido = ($emailPaciente !== '' && filter_var($emailPaciente, FILTER_VALIDATE_EMAIL))
                ? $emailPaciente
                : null;

            if ($idUsuarioPaciente !== null || $emailPacienteValido !== null) {
                $notificationService->enviarAContacto(
                    $idUsuarioPaciente,
                    $emailPacienteValido,
                    'Cita registrada',
                    "Se registró tu cita.\n{$detalleCita}\n{$detalleMedico}",
                    null,
                    $emailPacienteValido !== null ? ['db', 'email'] : ['db'],
                    (int)$idCita,
                    'cita_creada',
                    'cita_creada:' . $idCita,
                );
            } else {
                $this->log("Paciente sin idusuario ni email válido para cita #{$idCita} (DNI '{$dniCita}')", 'warning');
            }

            // 5) Notificar al médico
            $idUsuarioMedico = null;
            if ($medico) {
                if ($medicoTable->hasField('idusuario') && !empty($medico->idusuario)) {
                    $idUsuarioMedico = (int)$medico->idusuario;
                } elseif ($medicoTable->hasField('id_usuario') && !empty($medico->id_usuario)) {
                    $idUsuarioMedico = (int)$medico->id_usuario;
                }
            }
            $emailMedico = trim((string)($medico?->email ?? ''));
            $emailMedicoValido = ($emailMedico !== '' && filter_var($emailMedico, FILTER_VALIDATE_EMAIL))
                ? $emailMedico
                : null;

            if ($idUsuarioMedico !== null || $emailMedicoValido !== null) {
                $notificationService->enviarAContacto(
                    $idUsuarioMedico,
                    $emailMedicoValido,
                    'Nueva cita registrada',
                    'Se registró una cita para tu atención.'
                        . "\nPaciente: {$nombrePaciente}\nDNI: {$dniCita}\n{$detalleCita}\n{$detalleMedico}",
                    null,
                    $emailMedicoValido !== null ? ['db', 'email'] : ['db'],
                    (int)$idCita,
                    'cita_creada',
                    'cita_creada:' . $idCita,
                );
            }
        } catch (Throwable $e) {
            $this->log('Error enviando notificaciones de cita: ' . $e->getMessage(), 'error');
        }
    }
}