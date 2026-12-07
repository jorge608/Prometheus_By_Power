<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * TipoExamen Controller
 *
 * @property \App\Model\Table\TipoExamenTable $TipoExamen
 */
class TipoExamenController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->TipoExamen->find();
        $tipoExamen = $this->paginate($query);

        $this->set(compact('tipoExamen'));
    }

    /**
     * View method
     *
     * @param string|null $id Tipo Examan id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $tipoExaman = $this->TipoExamen->get($id, contain: []);
        $this->set(compact('tipoExaman'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $tipoExaman = $this->TipoExamen->newEmptyEntity();
        if ($this->request->is('post')) {
            $tipoExaman = $this->TipoExamen->patchEntity($tipoExaman, $this->request->getData());
            if ($this->TipoExamen->save($tipoExaman)) {
                $this->Flash->success(__('The tipo examan has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The tipo examan could not be saved. Please, try again.'));
        }
        $this->set(compact('tipoExaman'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Tipo Examan id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $tipoExaman = $this->TipoExamen->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $tipoExaman = $this->TipoExamen->patchEntity($tipoExaman, $this->request->getData());
            if ($this->TipoExamen->save($tipoExaman)) {
                $this->Flash->success(__('The tipo examan has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The tipo examan could not be saved. Please, try again.'));
        }
        $this->set(compact('tipoExaman'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Tipo Examan id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $tipoExaman = $this->TipoExamen->get($id);
        if ($this->TipoExamen->delete($tipoExaman)) {
            $this->Flash->success(__('The tipo examan has been deleted.'));
        } else {
            $this->Flash->error(__('The tipo examan could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
