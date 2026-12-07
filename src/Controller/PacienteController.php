<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Paciente Controller
 *
 * @property \App\Model\Table\PacienteTable $Paciente
 */
class PacienteController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Paciente->find();
        $paciente = $this->paginate($query);

        $this->set(compact('paciente'));
    }

    /**
     * View method
     *
     * @param string|null $id Paciente id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $pacienteEntity = $this->Paciente->get($id, contain: []);
        $this->set(compact('pacienteEntity'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $pacienteEntity = $this->Paciente->newEmptyEntity();
        if ($this->request->is('post')) {
            $pacienteEntity = $this->Paciente->patchEntity($pacienteEntity, $this->request->getData());
            if ($this->Paciente->save($pacienteEntity)) {
                $this->Flash->success(__('The paciente has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The paciente could not be saved. Please, try again.'));
        }
        $this->set(compact('pacienteEntity'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Paciente id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $pacienteEntity = $this->Paciente->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $pacienteEntity = $this->Paciente->patchEntity($pacienteEntity, $this->request->getData());
            if ($this->Paciente->save($pacienteEntity)) {
                $this->Flash->success(__('The paciente has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The paciente could not be saved. Please, try again.'));
        }
        $this->set(compact('pacienteEntity'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Paciente id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $pacienteEntity = $this->Paciente->get($id);
        if ($this->Paciente->delete($pacienteEntity)) {
            $this->Flash->success(__('The paciente has been deleted.'));
        } else {
            $this->Flash->error(__('The paciente could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
