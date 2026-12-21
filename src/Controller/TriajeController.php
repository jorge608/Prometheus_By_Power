<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Triaje Controller
 *
 * @property \App\Model\Table\TriajeTable $Triaje
 */
class TriajeController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */

    public function initialize(): void
    {
        parent::initialize();
        $this->loadComponent('Flash');
    }

    public function index()
    {
        $this->viewBuilder()->setLayout('admin');

        $query = $this->Triaje->find()
            ->contain(['Paciente'])
            ->orderBy(['Triaje.fecha_llegada' => 'DESC']);

        $triajes = $this->paginate($query);
        $this->set(compact('triajes'));
    }

    /**
     * View method
     *
     * @param string|null $id Triaje id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $this->viewBuilder()->setLayout('admin');
        $triaje = $this->Triaje->get($id, contain: ['Paciente']);
        $this->set(compact('triaje'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $this->viewBuilder()->setLayout('admin');
        $triaje = $this->Triaje->newEmptyEntity();

        if ($this->request->is('post')) {
            $triaje = $this->Triaje->patchEntity($triaje, $this->request->getData());
            if ($this->Triaje->save($triaje)) {
                $this->Flash->success(__('El triaje ha sido registrado.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('No se pudo registrar el triaje.'));
        }

        $pacientes = $this->Triaje->Paciente->find('list', [
            'keyField' => 'dni',
            'valueField' => 'nombre',
        ])->all();

        $this->set(compact('triaje', 'pacientes'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Triaje id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $this->viewBuilder()->setLayout('admin');
        $triaje = $this->Triaje->get($id);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $triaje = $this->Triaje->patchEntity($triaje, $this->request->getData());
            if ($this->Triaje->save($triaje)) {
                $this->Flash->success(__('El triaje ha sido actualizado.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('No se pudo actualizar el triaje.'));
        }

        $pacientes = $this->Triaje->Paciente->find('list', [
            'keyField' => 'dni',
            'valueField' => 'nombre',
        ])->all();

        $this->set(compact('triaje', 'pacientes'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Triaje id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $triaje = $this->Triaje->get($id);

        if ($this->Triaje->delete($triaje)) {
            $this->Flash->success(__('El triaje fue eliminado.'));
        } else {
            $this->Flash->error(__('No se pudo eliminar el triaje.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
