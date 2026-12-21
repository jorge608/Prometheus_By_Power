<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * TriajeMensajes Controller
 *
 * @property \App\Model\Table\TriajeMensajeTable $TriajeMensaje
 * @property \Authentication\Controller\Component\AuthenticationComponent $Authentication
 */
class TriajeMensajesController extends AppController
{
    /**
     * Redirige al chat correspondiente según el rol autenticado.
     *
     * @param string|null $id Identificador de la cita.
     * @return \Cake\Http\Response
     */
    public function chat($id = null)
    {
        $identity = $this->Authentication->getIdentity();
        if ($identity === null) {
            return $this->redirect(['controller' => 'Usuarios', 'action' => 'login']);
        }

        $datosIdentity = $identity->getOriginalData();
        $rol = strtolower(trim((string)($datosIdentity['rol'] ?? $datosIdentity['nombre_rol'] ?? '')));

        if ($id === null || $id === '' || !is_numeric($id)) {
            $this->Flash->error(__('No se especificó una cita válida para el chat.'));
            return $this->redirect($this->redirectByRole($rol));
        }

        $controller = match ($rol) {
            'paciente' => 'Paciente',
            'medico' => 'Medico',
            'enfermeria', 'admin' => 'Enfermeria',
            default => null,
        };

        if ($controller === null) {
            $this->Flash->error(__('No tienes permiso para acceder al chat de triaje.'));
            return $this->redirect($this->redirectByRole($rol));
        }

        return $this->redirect([
            'controller' => $controller,
            'action' => 'triajeChat',
            (int)$id,
        ]);
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->fetchTable('TriajeMensaje')->find();
        $triajeMensajes = $this->paginate($query);

        $this->set(compact('triajeMensajes'));
    }

    /**
     * View method
     *
     * @param string|null $id Triaje Mensaje id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $triajeMensaje = $this->fetchTable('TriajeMensaje')->get($id, contain: []);
        $this->set(compact('triajeMensaje'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $triajeMensajes = $this->fetchTable('TriajeMensaje');
        $triajeMensaje = $triajeMensajes->newEmptyEntity();
        if ($this->request->is('post')) {
            $triajeMensaje = $triajeMensajes->patchEntity($triajeMensaje, $this->request->getData());
            if ($triajeMensajes->save($triajeMensaje)) {
                $this->Flash->success(__('The triaje mensaje has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The triaje mensaje could not be saved. Please, try again.'));
        }
        $this->set(compact('triajeMensaje'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Triaje Mensaje id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $triajeMensajes = $this->fetchTable('TriajeMensaje');
        $triajeMensaje = $triajeMensajes->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $triajeMensaje = $triajeMensajes->patchEntity($triajeMensaje, $this->request->getData());
            if ($triajeMensajes->save($triajeMensaje)) {
                $this->Flash->success(__('The triaje mensaje has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The triaje mensaje could not be saved. Please, try again.'));
        }
        $this->set(compact('triajeMensaje'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Triaje Mensaje id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $triajeMensajes = $this->fetchTable('TriajeMensaje');
        $triajeMensaje = $triajeMensajes->get($id);
        if ($triajeMensajes->delete($triajeMensaje)) {
            $this->Flash->success(__('The triaje mensaje has been deleted.'));
        } else {
            $this->Flash->error(__('The triaje mensaje could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
