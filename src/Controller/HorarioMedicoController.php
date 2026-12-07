<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * HorarioMedico Controller
 *
 * @property \App\Model\Table\HorarioMedicoTable $HorarioMedico
 */
class HorarioMedicoController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->HorarioMedico->find();
        $horarioMedico = $this->paginate($query);

        $this->set(compact('horarioMedico'));
    }

    /**
     * View method
     *
     * @param string|null $id Horario Medico id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $horarioMedicoEntity = $this->HorarioMedico->get($id, contain: []);
        $this->set(compact('horarioMedicoEntity'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $horarioMedicoEntity = $this->HorarioMedico->newEmptyEntity();
        if ($this->request->is('post')) {
            $horarioMedicoEntity = $this->HorarioMedico->patchEntity($horarioMedicoEntity, $this->request->getData());
            if ($this->HorarioMedico->save($horarioMedicoEntity)) {
                $this->Flash->success(__('The horario medico has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The horario medico could not be saved. Please, try again.'));
        }
        $this->set(compact('horarioMedicoEntity'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Horario Medico id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $horarioMedicoEntity = $this->HorarioMedico->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $horarioMedicoEntity = $this->HorarioMedico->patchEntity($horarioMedicoEntity, $this->request->getData());
            if ($this->HorarioMedico->save($horarioMedicoEntity)) {
                $this->Flash->success(__('The horario medico has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The horario medico could not be saved. Please, try again.'));
        }
        $this->set(compact('horarioMedicoEntity'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Horario Medico id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $horarioMedicoEntity = $this->HorarioMedico->get($id);
        if ($this->HorarioMedico->delete($horarioMedicoEntity)) {
            $this->Flash->success(__('The horario medico has been deleted.'));
        } else {
            $this->Flash->error(__('The horario medico could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
