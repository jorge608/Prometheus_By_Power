<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Triaje Controller
 *
 * @property \App\Model\Table\TriajeTable $Triaje
 */
class TriajeController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Triaje->find();
        $triaje = $this->paginate($query);

        $this->set(compact('triaje'));
    }

    /**
     * View method
     *
     * @param string|null $id Triaje id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $triajeEntity = $this->Triaje->get($id, contain: []);
        $this->set(compact('triajeEntity'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $triajeEntity = $this->Triaje->newEmptyEntity();
        if ($this->request->is('post')) {
            $triajeEntity = $this->Triaje->patchEntity($triajeEntity, $this->request->getData());
            if ($this->Triaje->save($triajeEntity)) {
                $this->Flash->success(__('The triaje has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The triaje could not be saved. Please, try again.'));
        }
        $this->set(compact('triajeEntity'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Triaje id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $triajeEntity = $this->Triaje->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $triajeEntity = $this->Triaje->patchEntity($triajeEntity, $this->request->getData());
            if ($this->Triaje->save($triajeEntity)) {
                $this->Flash->success(__('The triaje has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The triaje could not be saved. Please, try again.'));
        }
        $this->set(compact('triajeEntity'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Triaje id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $triajeEntity = $this->Triaje->get($id);
        if ($this->Triaje->delete($triajeEntity)) {
            $this->Flash->success(__('The triaje has been deleted.'));
        } else {
            $this->Flash->error(__('The triaje could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
