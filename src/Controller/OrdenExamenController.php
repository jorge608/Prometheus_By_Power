<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * OrdenExamen Controller
 *
 * @property \App\Model\Table\OrdenExamenTable $OrdenExamen
 */
class OrdenExamenController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->OrdenExamen->find();
        $ordenExamen = $this->paginate($query);

        $this->set(compact('ordenExamen'));
    }

    /**
     * View method
     *
     * @param string|null $id Orden Examan id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $ordenExaman = $this->OrdenExamen->get($id, contain: []);
        $this->set(compact('ordenExaman'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $ordenExaman = $this->OrdenExamen->newEmptyEntity();
        if ($this->request->is('post')) {
            $ordenExaman = $this->OrdenExamen->patchEntity($ordenExaman, $this->request->getData());
            if ($this->OrdenExamen->save($ordenExaman)) {
                $this->Flash->success(__('The orden examan has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The orden examan could not be saved. Please, try again.'));
        }
        $this->set(compact('ordenExaman'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Orden Examan id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $ordenExaman = $this->OrdenExamen->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $ordenExaman = $this->OrdenExamen->patchEntity($ordenExaman, $this->request->getData());
            if ($this->OrdenExamen->save($ordenExaman)) {
                $this->Flash->success(__('The orden examan has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The orden examan could not be saved. Please, try again.'));
        }
        $this->set(compact('ordenExaman'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Orden Examan id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $ordenExaman = $this->OrdenExamen->get($id);
        if ($this->OrdenExamen->delete($ordenExaman)) {
            $this->Flash->success(__('The orden examan has been deleted.'));
        } else {
            $this->Flash->error(__('The orden examan could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
