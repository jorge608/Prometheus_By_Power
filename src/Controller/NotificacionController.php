<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Notificacion Controller
 *
 * @property \App\Model\Table\NotificacionTable $Notificacion
 */
class NotificacionController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Notificacion->find();
        $notificacion = $this->paginate($query);

        $this->set(compact('notificacion'));
    }

    /**
     * View method
     *
     * @param string|null $id Notificacion id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $notificacionEntity = $this->Notificacion->get($id, contain: []);
        $this->set(compact('notificacionEntity'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $notificacionEntity = $this->Notificacion->newEmptyEntity();
        if ($this->request->is('post')) {
            $notificacionEntity = $this->Notificacion->patchEntity($notificacionEntity, $this->request->getData());
            if ($this->Notificacion->save($notificacionEntity)) {
                $this->Flash->success(__('The notificacion has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The notificacion could not be saved. Please, try again.'));
        }
        $this->set(compact('notificacionEntity'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Notificacion id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $notificacionEntity = $this->Notificacion->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $notificacionEntity = $this->Notificacion->patchEntity($notificacionEntity, $this->request->getData());
            if ($this->Notificacion->save($notificacionEntity)) {
                $this->Flash->success(__('The notificacion has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The notificacion could not be saved. Please, try again.'));
        }
        $this->set(compact('notificacionEntity'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Notificacion id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $notificacionEntity = $this->Notificacion->get($id);
        if ($this->Notificacion->delete($notificacionEntity)) {
            $this->Flash->success(__('The notificacion has been deleted.'));
        } else {
            $this->Flash->error(__('The notificacion could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
