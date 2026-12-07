<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * ResultadoLaboratorio Controller
 *
 * @property \App\Model\Table\ResultadoLaboratorioTable $ResultadoLaboratorio
 */
class ResultadoLaboratorioController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->ResultadoLaboratorio->find();
        $resultadoLaboratorio = $this->paginate($query);

        $this->set(compact('resultadoLaboratorio'));
    }

    /**
     * View method
     *
     * @param string|null $id Resultado Laboratorio id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $resultadoLaboratorioEntity = $this->ResultadoLaboratorio->get($id, contain: []);
        $this->set(compact('resultadoLaboratorioEntity'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $resultadoLaboratorioEntity = $this->ResultadoLaboratorio->newEmptyEntity();
        if ($this->request->is('post')) {
            $resultadoLaboratorioEntity = $this->ResultadoLaboratorio->patchEntity($resultadoLaboratorioEntity, $this->request->getData());
            if ($this->ResultadoLaboratorio->save($resultadoLaboratorioEntity)) {
                $this->Flash->success(__('The resultado laboratorio has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The resultado laboratorio could not be saved. Please, try again.'));
        }
        $this->set(compact('resultadoLaboratorioEntity'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Resultado Laboratorio id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $resultadoLaboratorioEntity = $this->ResultadoLaboratorio->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $resultadoLaboratorioEntity = $this->ResultadoLaboratorio->patchEntity($resultadoLaboratorioEntity, $this->request->getData());
            if ($this->ResultadoLaboratorio->save($resultadoLaboratorioEntity)) {
                $this->Flash->success(__('The resultado laboratorio has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The resultado laboratorio could not be saved. Please, try again.'));
        }
        $this->set(compact('resultadoLaboratorioEntity'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Resultado Laboratorio id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $resultadoLaboratorioEntity = $this->ResultadoLaboratorio->get($id);
        if ($this->ResultadoLaboratorio->delete($resultadoLaboratorioEntity)) {
            $this->Flash->success(__('The resultado laboratorio has been deleted.'));
        } else {
            $this->Flash->error(__('The resultado laboratorio could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
