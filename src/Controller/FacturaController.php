<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Factura Controller
 *
 * @property \App\Model\Table\FacturaTable $Factura
 */
class FacturaController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Factura->find();
        $factura = $this->paginate($query);

        $this->set(compact('factura'));
    }

    /**
     * View method
     *
     * @param string|null $id Factura id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $facturaEntity = $this->Factura->get($id, contain: []);
        $this->set(compact('facturaEntity'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $facturaEntity = $this->Factura->newEmptyEntity();
        if ($this->request->is('post')) {
            $facturaEntity = $this->Factura->patchEntity($facturaEntity, $this->request->getData());
            if ($this->Factura->save($facturaEntity)) {
                $this->Flash->success(__('The factura has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The factura could not be saved. Please, try again.'));
        }
        $this->set(compact('facturaEntity'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Factura id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $facturaEntity = $this->Factura->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $facturaEntity = $this->Factura->patchEntity($facturaEntity, $this->request->getData());
            if ($this->Factura->save($facturaEntity)) {
                $this->Flash->success(__('The factura has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The factura could not be saved. Please, try again.'));
        }
        $this->set(compact('facturaEntity'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Factura id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $facturaEntity = $this->Factura->get($id);
        if ($this->Factura->delete($facturaEntity)) {
            $this->Flash->success(__('The factura has been deleted.'));
        } else {
            $this->Flash->error(__('The factura could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
