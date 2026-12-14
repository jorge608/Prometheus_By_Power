<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Event\EventInterface;
use Cake\Datasource\Exception\RecordNotFoundException;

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
                ->all();

            $this->set([
                'esMedicoPropioPerfil' => true,
                'medicoActual' => $medicoActual,
                'citas' => $citas,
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
}