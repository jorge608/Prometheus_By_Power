<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Medicamento Controller
 *
 * @property \App\Model\Table\MedicamentoTable $Medicamento
 */
class MedicamentoController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Medicamento->find();
        $medicamento = $this->paginate($query);

        $this->set(compact('medicamento'));
    }

    /**
     * View method
     *
     * @param string|null $id Medicamento id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $medicamentoEntity = $this->Medicamento->get($id, contain: []);
        $this->set(compact('medicamentoEntity'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $medicamentoEntity = $this->Medicamento->newEmptyEntity();
        if ($this->request->is('post')) {
            $medicamentoEntity = $this->Medicamento->patchEntity($medicamentoEntity, $this->request->getData());
            if ($this->Medicamento->save($medicamentoEntity)) {
                $this->Flash->success(__('The medicamento has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The medicamento could not be saved. Please, try again.'));
        }
        $this->set(compact('medicamentoEntity'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Medicamento id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $medicamentoEntity = $this->Medicamento->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $medicamentoEntity = $this->Medicamento->patchEntity($medicamentoEntity, $this->request->getData());
            if ($this->Medicamento->save($medicamentoEntity)) {
                $this->Flash->success(__('The medicamento has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The medicamento could not be saved. Please, try again.'));
        }
        $this->set(compact('medicamentoEntity'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Medicamento id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $medicamentoEntity = $this->Medicamento->get($id);
        if ($this->Medicamento->delete($medicamentoEntity)) {
            $this->Flash->success(__('The medicamento has been deleted.'));
        } else {
            $this->Flash->error(__('The medicamento could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
