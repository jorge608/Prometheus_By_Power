<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * DetalleFactura Controller
 *
 * @property \App\Model\Table\DetalleFacturaTable $DetalleFactura
 */
class DetalleFacturaController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->DetalleFactura->find();
        $detalleFactura = $this->paginate($query);

        $this->set(compact('detalleFactura'));
    }

    /**
     * View method
     *
     * @param string|null $id Detalle Factura id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $detalleFacturaEntity = $this->DetalleFactura->get($id, contain: []);
        $this->set(compact('detalleFacturaEntity'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $detalleFacturaEntity = $this->DetalleFactura->newEmptyEntity();
        if ($this->request->is('post')) {
            $detalleFacturaEntity = $this->DetalleFactura->patchEntity($detalleFacturaEntity, $this->request->getData());
            if ($this->DetalleFactura->save($detalleFacturaEntity)) {
                $this->Flash->success(__('The detalle factura has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The detalle factura could not be saved. Please, try again.'));
        }
        $this->set(compact('detalleFacturaEntity'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Detalle Factura id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $detalleFacturaEntity = $this->DetalleFactura->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $detalleFacturaEntity = $this->DetalleFactura->patchEntity($detalleFacturaEntity, $this->request->getData());
            if ($this->DetalleFactura->save($detalleFacturaEntity)) {
                $this->Flash->success(__('The detalle factura has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The detalle factura could not be saved. Please, try again.'));
        }
        $this->set(compact('detalleFacturaEntity'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Detalle Factura id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $detalleFacturaEntity = $this->DetalleFactura->get($id);
        if ($this->DetalleFactura->delete($detalleFacturaEntity)) {
            $this->Flash->success(__('The detalle factura has been deleted.'));
        } else {
            $this->Flash->error(__('The detalle factura could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
