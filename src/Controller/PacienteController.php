<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Event\EventInterface;
use Cake\Datasource\Exception\RecordNotFoundException;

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

        if (in_array($action, ['index', 'view', 'add'], true)) {
            $redirect = $this->checkRole(['paciente', 'admin', 'medico', 'recepcionista']);
            if ($redirect) {
                $this->response = $redirect;
                $event->stopPropagation();
            }
            return;
        }

        if ($action === 'edit') {
            $redirect = $this->checkRole(['paciente', 'admin', 'medico', 'recepcionista']);
            if ($redirect) {
                $this->response = $redirect;
                $event->stopPropagation();
            }
            return;
        }

        if ($action === 'delete') {
            $redirect = $this->checkRole(['admin']);
            if ($redirect) {
                $this->response = $redirect;
                $event->stopPropagation();
            }
            return;
        }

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

        if ($rol === 'paciente') {
            $idUsuario = $identity?->get('id_usuario');
            $emailUsuario = (string)($identity?->get('email') ?? '');

            $paciente = $this->Paciente->find()
                ->where(['Paciente.idusuario' => $idUsuario])
                ->first();

            if ($paciente === null && $emailUsuario !== '' && $idUsuario !== null) {
                $paciente = $this->Paciente->find()
                    ->where([
                        'LOWER(Paciente.email)' => strtolower(trim($emailUsuario)),
                        'Paciente.idusuario IS' => null,
                    ])
                    ->first();

                if ($paciente !== null) {
                    $paciente->idusuario = (int)$idUsuario;
                    $this->Paciente->save($paciente);
                    $this->asegurarHistoriaClinica((string)$paciente->dni);
                }
            }

            if ($paciente === null) {
                $this->Flash->info(__('Aún no tienes una ficha de paciente registrada. Completa tus datos para continuar.'));
                return $this->redirect(['action' => 'add']);
            }

            $citas = $this->fetchTable('Cita')->find()
                ->contain(['Medico'])
                ->where(['Cita.dni' => $paciente->dni])
                ->orderBy(['Cita.fecha_cita' => 'DESC', 'Cita.hora_cita' => 'DESC'])
                ->all();

            $historiaClinica = $this->fetchTable('HistoriaClinica')->find()
                ->contain(['FichasAtencion'])
                ->where(['HistoriaClinica.dni' => $paciente->dni])
                ->first();

            $this->set([
                'esPacientePropiosDatos' => true,
                'pacienteActual' => $paciente,
                'citas' => $citas,
                'historiaClinica' => $historiaClinica,
            ]);
            return;
        }

        $query = $this->Paciente->find()
            ->contain(['Usuarios'])
            ->orderBy(['Paciente.a_paterno' => 'ASC', 'Paciente.a_materno' => 'ASC']);
        $paciente = $this->paginate($query);

        $this->set([
            'esPacientePropiosDatos' => false,
            'paciente' => $paciente,
        ]);
    }

    public function view($id = null)
    {
        try {
            $paciente = $this->Paciente->get($id, contain: ['Usuarios']);
        } catch (RecordNotFoundException) {
            $this->Flash->error(__('El paciente no existe.'));
            return $this->redirect(['action' => 'index']);
        }

        $identity = $this->Authentication->getIdentity();
        $rol = strtolower(trim((string)($identity?->get('rol') ?? '')));
        if ($rol === 'paciente' && (int)$paciente->idusuario !== (int)$identity?->get('id_usuario')) {
            $this->Flash->error(__('Solo puedes consultar tu propio perfil.'));
            return $this->redirect(['action' => 'index']);
        }

        $citas = $this->fetchTable('Cita')->find()
            ->where(['Cita.dni' => $paciente->dni])
            ->orderBy(['Cita.fecha_cita' => 'DESC', 'Cita.hora_cita' => 'DESC'])
            ->all();

        $historiaClinica = $this->fetchTable('HistoriaClinica')->find()
            ->contain(['FichasAtencion'])
            ->where(['HistoriaClinica.dni' => $paciente->dni])
            ->first();

        $this->set(compact('paciente', 'citas', 'historiaClinica'));
    }

    public function add()
    {
        $paciente = $this->Paciente->newEmptyEntity();

        $identity = $this->Authentication->getIdentity();
        $rol = strtolower(trim((string)($identity?->get('rol') ?? '')));
        $idUsuario = $identity?->get('id_usuario');
        $emailUsuario = (string)($identity?->get('email') ?? '');

        if ($rol === 'paciente' && $idUsuario !== null) {
            $existente = $this->Paciente->find()
                ->where(['Paciente.idusuario' => $idUsuario])
                ->first();
                
            if ($existente !== null) {
                $this->Flash->info(__('Tu ficha de paciente ya está registrada.'));
                return $this->redirect(['action' => 'index']);
            }

            if ($emailUsuario !== '') {
                $pacienteHuerfano = $this->Paciente->find()
                    ->where([
                        'LOWER(Paciente.email)' => strtolower(trim($emailUsuario)),
                        'Paciente.idusuario IS' => null,
                    ])
                    ->first();

                if ($pacienteHuerfano !== null) {
                    $pacienteHuerfano->idusuario = (int)$idUsuario;
                    $this->Paciente->save($pacienteHuerfano);
                    $this->asegurarHistoriaClinica((string)$pacienteHuerfano->dni);
                    $this->Flash->success(__('Encontramos tu ficha por correo electrónico y la vinculamos a tu cuenta.'));
                    return $this->redirect(['action' => 'index']);
                }
            }
        }

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $dniIngresado = trim((string)($data['dni'] ?? ''));

            if ($dniIngresado !== '') {
                $pacientePorDni = $this->Paciente->find()
                    ->where(['Paciente.dni' => $dniIngresado])
                    ->first();

                if ($pacientePorDni !== null) {
                    if ($rol === 'paciente' && $idUsuario !== null && empty($pacientePorDni->idusuario)) {
                        $pacientePorDni->idusuario = (int)$idUsuario;
                        $this->Paciente->save($pacientePorDni);
                        $this->asegurarHistoriaClinica($pacientePorDni->dni);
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

            $paciente = $this->Paciente->patchEntity($paciente, $data);

            if (empty($paciente->dni) && !empty($dniIngresado)) {
                $paciente->dni = $dniIngresado;
            }

            try {
                $guardado = $this->Paciente->getConnection()->transactional(
                    function () use ($paciente) {
                        if (!$this->Paciente->save($paciente)) {
                            return false;
                        }
                        return $this->asegurarHistoriaClinica((string)$paciente->dni);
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
            $paciente = $this->Paciente->get($id, contain: []);
        } catch (RecordNotFoundException) {
            $this->Flash->error(__('El paciente no existe.'));
            return $this->redirect(['action' => 'index']);
        }

        $identity = $this->Authentication->getIdentity();
        $rol = strtolower(trim((string)($identity?->get('rol') ?? '')));
        if ($rol === 'paciente' && (int)$paciente->idusuario !== (int)$identity?->get('id_usuario')) {
            $this->Flash->error(__('No tienes permiso para editar esta ficha.'));
            return $this->redirect(['action' => 'index']);
        }

        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
            if ($rol === 'paciente') {
                unset($data['idusuario'], $data['dni']);
            }

            $paciente = $this->Paciente->patchEntity($paciente, $data);
            if ($this->Paciente->save($paciente)) {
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
            $paciente = $this->Paciente->get($id);
        } catch (RecordNotFoundException) {
            $this->Flash->error(__('El paciente no existe.'));
            return $this->redirect(['action' => 'index']);
        }

        if ($this->Paciente->delete($paciente)) {
            $this->Flash->success(__('El paciente fue eliminado.'));
        } else {
            $this->Flash->error(__('No se pudo eliminar al paciente.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    private function asegurarHistoriaClinica(string $dni): bool
    {
        $historiasTable = $this->fetchTable('HistoriaClinica');
        $historiaExistente = $historiasTable->find()
            ->where(['HistoriaClinica.dni' => $dni])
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
}