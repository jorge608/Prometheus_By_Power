<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * RecetaMedica Controller
 *
 * @property \App\Model\Table\RecetaMedicaTable $RecetaMedica
 */
class RecetaMedicaController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->RecetaMedica->find();
        $recetaMedica = $this->paginate($query);

        $this->set(compact('recetaMedica'));
    }

    /**
     * View method
     *
     * @param string|null $id Receta Medica id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $recetaMedicaEntity = $this->RecetaMedica->get($id, contain: []);
        $this->set(compact('recetaMedicaEntity'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $recetaMedicaEntity = $this->RecetaMedica->newEmptyEntity();
        if ($this->request->is('post')) {
            $recetaMedicaEntity = $this->RecetaMedica->patchEntity($recetaMedicaEntity, $this->request->getData());
            if ($this->RecetaMedica->save($recetaMedicaEntity)) {
                $this->Flash->success(__('The receta medica has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The receta medica could not be saved. Please, try again.'));
        }
        $this->set(compact('recetaMedicaEntity'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Receta Medica id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $recetaMedicaEntity = $this->RecetaMedica->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $recetaMedicaEntity = $this->RecetaMedica->patchEntity($recetaMedicaEntity, $this->request->getData());
            if ($this->RecetaMedica->save($recetaMedicaEntity)) {
                $this->Flash->success(__('The receta medica has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The receta medica could not be saved. Please, try again.'));
        }
        $this->set(compact('recetaMedicaEntity'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Receta Medica id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $recetaMedicaEntity = $this->RecetaMedica->get($id);
        if ($this->RecetaMedica->delete($recetaMedicaEntity)) {
            $this->Flash->success(__('The receta medica has been deleted.'));
        } else {
            $this->Flash->error(__('The receta medica could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
