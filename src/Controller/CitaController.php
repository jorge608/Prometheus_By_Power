<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Cita Controller
 *
 * @property \App\Model\Table\CitaTable $Cita
 */
class CitaController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Cita->find();
        $cita = $this->paginate($query);

        $this->set(compact('cita'));
    }

    /**
     * View method
     *
     * @param string|null $id Citum id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $citum = $this->Cita->get($id, contain: []);
        $this->set(compact('citum'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $citum = $this->Cita->newEmptyEntity();
        if ($this->request->is('post')) {
            $citum = $this->Cita->patchEntity($citum, $this->request->getData());
            if ($this->Cita->save($citum)) {
                $this->Flash->success(__('The citum has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The citum could not be saved. Please, try again.'));
        }
        $this->set(compact('citum'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Citum id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $citum = $this->Cita->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $citum = $this->Cita->patchEntity($citum, $this->request->getData());
            if ($this->Cita->save($citum)) {
                $this->Flash->success(__('The citum has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The citum could not be saved. Please, try again.'));
        }
        $this->set(compact('citum'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Citum id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $citum = $this->Cita->get($id);
        if ($this->Cita->delete($citum)) {
            $this->Flash->success(__('The citum has been deleted.'));
        } else {
            $this->Flash->error(__('The citum could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
