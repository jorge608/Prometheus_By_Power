<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * HistoriaClinica Controller
 *
 * @property \App\Model\Table\HistoriaClinicaTable $HistoriaClinica
 */
class HistoriaClinicaController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->HistoriaClinica->find();
        $historiaClinica = $this->paginate($query);

        $this->set(compact('historiaClinica'));
    }

    /**
     * View method
     *
     * @param string|null $id Historia Clinica id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $historiaClinicaEntity = $this->HistoriaClinica->get($id, contain: []);
        $this->set(compact('historiaClinicaEntity'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $historiaClinicaEntity = $this->HistoriaClinica->newEmptyEntity();
        if ($this->request->is('post')) {
            $historiaClinicaEntity = $this->HistoriaClinica->patchEntity($historiaClinicaEntity, $this->request->getData());
            if ($this->HistoriaClinica->save($historiaClinicaEntity)) {
                $this->Flash->success(__('The historia clinica has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The historia clinica could not be saved. Please, try again.'));
        }
        $this->set(compact('historiaClinicaEntity'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Historia Clinica id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $historiaClinicaEntity = $this->HistoriaClinica->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $historiaClinicaEntity = $this->HistoriaClinica->patchEntity($historiaClinicaEntity, $this->request->getData());
            if ($this->HistoriaClinica->save($historiaClinicaEntity)) {
                $this->Flash->success(__('The historia clinica has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The historia clinica could not be saved. Please, try again.'));
        }
        $this->set(compact('historiaClinicaEntity'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Historia Clinica id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $historiaClinicaEntity = $this->HistoriaClinica->get($id);
        if ($this->HistoriaClinica->delete($historiaClinicaEntity)) {
            $this->Flash->success(__('The historia clinica has been deleted.'));
        } else {
            $this->Flash->error(__('The historia clinica could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
