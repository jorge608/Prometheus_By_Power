<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Servicio Controller
 *
 * @property \App\Model\Table\ServicioTable $Servicio
 */
class ServicioController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Servicio->find();
        $servicio = $this->paginate($query);

        $this->set(compact('servicio'));
    }

    /**
     * View method
     *
     * @param string|null $id Servicio id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $servicioEntity = $this->Servicio->get($id, contain: []);
        $this->set(compact('servicioEntity'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $servicioEntity = $this->Servicio->newEmptyEntity();
        if ($this->request->is('post')) {
            $servicioEntity = $this->Servicio->patchEntity($servicioEntity, $this->request->getData());
            if ($this->Servicio->save($servicioEntity)) {
                $this->Flash->success(__('The servicio has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The servicio could not be saved. Please, try again.'));
        }
        $this->set(compact('servicioEntity'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Servicio id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $servicioEntity = $this->Servicio->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $servicioEntity = $this->Servicio->patchEntity($servicioEntity, $this->request->getData());
            if ($this->Servicio->save($servicioEntity)) {
                $this->Flash->success(__('The servicio has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The servicio could not be saved. Please, try again.'));
        }
        $this->set(compact('servicioEntity'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Servicio id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $servicioEntity = $this->Servicio->get($id);
        if ($this->Servicio->delete($servicioEntity)) {
            $this->Flash->success(__('The servicio has been deleted.'));
        } else {
            $this->Flash->error(__('The servicio could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
