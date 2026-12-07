<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Medico Controller
 *
 * @property \App\Model\Table\MedicoTable $Medico
 */
class MedicoController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Medico->find();
        $medico = $this->paginate($query);

        $this->set(compact('medico'));
    }

    /**
     * View method
     *
     * @param string|null $id Medico id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $medicoEntity = $this->Medico->get($id, contain: []);
        $this->set(compact('medicoEntity'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $medicoEntity = $this->Medico->newEmptyEntity();
        if ($this->request->is('post')) {
            $medicoEntity = $this->Medico->patchEntity($medicoEntity, $this->request->getData());
            if ($this->Medico->save($medicoEntity)) {
                $this->Flash->success(__('The medico has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The medico could not be saved. Please, try again.'));
        }
        $this->set(compact('medicoEntity'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Medico id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $medicoEntity = $this->Medico->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $medicoEntity = $this->Medico->patchEntity($medicoEntity, $this->request->getData());
            if ($this->Medico->save($medicoEntity)) {
                $this->Flash->success(__('The medico has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The medico could not be saved. Please, try again.'));
        }
        $this->set(compact('medicoEntity'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Medico id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $medicoEntity = $this->Medico->get($id);
        if ($this->Medico->delete($medicoEntity)) {
            $this->Flash->success(__('The medico has been deleted.'));
        } else {
            $this->Flash->error(__('The medico could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
