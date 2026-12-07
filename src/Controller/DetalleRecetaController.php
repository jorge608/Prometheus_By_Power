<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * DetalleReceta Controller
 *
 * @property \App\Model\Table\DetalleRecetaTable $DetalleReceta
 */
class DetalleRecetaController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->DetalleReceta->find();
        $detalleReceta = $this->paginate($query);

        $this->set(compact('detalleReceta'));
    }

    /**
     * View method
     *
     * @param string|null $id Detalle Recetum id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $detalleRecetum = $this->DetalleReceta->get($id, contain: []);
        $this->set(compact('detalleRecetum'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $detalleRecetum = $this->DetalleReceta->newEmptyEntity();
        if ($this->request->is('post')) {
            $detalleRecetum = $this->DetalleReceta->patchEntity($detalleRecetum, $this->request->getData());
            if ($this->DetalleReceta->save($detalleRecetum)) {
                $this->Flash->success(__('The detalle recetum has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The detalle recetum could not be saved. Please, try again.'));
        }
        $this->set(compact('detalleRecetum'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Detalle Recetum id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $detalleRecetum = $this->DetalleReceta->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $detalleRecetum = $this->DetalleReceta->patchEntity($detalleRecetum, $this->request->getData());
            if ($this->DetalleReceta->save($detalleRecetum)) {
                $this->Flash->success(__('The detalle recetum has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The detalle recetum could not be saved. Please, try again.'));
        }
        $this->set(compact('detalleRecetum'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Detalle Recetum id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $detalleRecetum = $this->DetalleReceta->get($id);
        if ($this->DetalleReceta->delete($detalleRecetum)) {
            $this->Flash->success(__('The detalle recetum has been deleted.'));
        } else {
            $this->Flash->error(__('The detalle recetum could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
