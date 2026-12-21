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

    public function initialize(): void
    {
        parent::initialize();
        $this->loadComponent('Flash');
    }

    public function index()
    {
        $this->viewBuilder()->setLayout('admin');

        $query = $this->HistoriaClinica->find()
            ->contain(['Paciente'])
            ->orderBy(['HistoriaClinica.fecha_apertura' => 'DESC']);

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
        $this->viewBuilder()->setLayout('admin');
        $historiaClinica = $this->HistoriaClinica->get($id, contain: ['Paciente', 'FichasAtencion']);
        $this->set(compact('historiaClinica'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $this->viewBuilder()->setLayout('admin');
        $historiaClinica = $this->HistoriaClinica->newEmptyEntity();

        if ($this->request->is('post')) {
            $historiaClinica = $this->HistoriaClinica->patchEntity($historiaClinica, $this->request->getData());
            if ($this->HistoriaClinica->save($historiaClinica)) {
                $this->Flash->success(__('La historia clínica ha sido creada.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('No se pudo crear la historia clínica.'));
        }

        $pacientes = $this->HistoriaClinica->Paciente->find('list', [
            'keyField' => 'dni',
            'valueField' => 'nombre',
        ])->all();

        $this->set(compact('historiaClinica', 'pacientes'));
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
        $this->viewBuilder()->setLayout('admin');
        $historiaClinica = $this->HistoriaClinica->get($id);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $historiaClinica = $this->HistoriaClinica->patchEntity($historiaClinica, $this->request->getData());
            if ($this->HistoriaClinica->save($historiaClinica)) {
                $this->Flash->success(__('La historia clínica ha sido actualizada.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('No se pudo actualizar la historia clínica.'));
        }

        $pacientes = $this->HistoriaClinica->Paciente->find('list', [
            'keyField' => 'dni',
            'valueField' => 'nombre',
        ])->all();

        $this->set(compact('historiaClinica', 'pacientes'));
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
        $historiaClinica = $this->HistoriaClinica->get($id);

        if ($this->HistoriaClinica->delete($historiaClinica)) {
            $this->Flash->success(__('La historia clínica fue eliminada.'));
        } else {
            $this->Flash->error(__('No se pudo eliminar la historia clínica.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
