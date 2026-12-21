<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Event\EventInterface;

/**
 * HorarioMedico Controller
 *
 * @property \App\Model\Table\HorarioMedicoTable $HorarioMedico
 */
class HorarioMedicoController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        $this->loadComponent('Flash');
    }
    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);

        $redirect = $this->checkRole(['admin']);
        if ($redirect) {
            $this->response = $redirect;
            $event->stopPropagation();
        }
    }

    public function index()
    {
        $this->viewBuilder()->setLayout('admin');

        $query = $this->HorarioMedico->find()
            ->contain(['Medico'])
            ->orderBy(['HorarioMedico.dia_semana' => 'ASC', 'HorarioMedico.hora_inicio' => 'ASC']);

        $horarioMedico = $this->paginate($query);
        $this->set(compact('horarioMedico'));
    }

    public function view($id = null)
    {
        $this->viewBuilder()->setLayout('admin');
        $horarioMedico = $this->HorarioMedico->get($id, contain: ['Medico']);
        $this->set(compact('horarioMedico'));
    }

    public function add()
    {
        $this->viewBuilder()->setLayout('admin');
        $horarioMedico = $this->HorarioMedico->newEmptyEntity();
        if ($this->request->is('post')) {
            $horarioMedico = $this->HorarioMedico->patchEntity($horarioMedico, $this->request->getData());
            if ($this->HorarioMedico->save($horarioMedico)) {
                $this->Flash->success(__('El horario ha sido guardado.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('No se pudo guardar el horario.'));
        }
        $medicos = $this->HorarioMedico->Medico->find('list', keyField: 'id_medico', valueField: 'nombre')->all();
        $this->set(compact('horarioMedico', 'medicos'));
    }

    public function edit($id = null)
    {
        $this->viewBuilder()->setLayout('admin');
        $horarioMedico = $this->HorarioMedico->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $horarioMedico = $this->HorarioMedico->patchEntity($horarioMedico, $this->request->getData());
            if ($this->HorarioMedico->save($horarioMedico)) {
                $this->Flash->success(__('El horario ha sido actualizado.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('No se pudo actualizar el horario.'));
        }
        $medicos = $this->HorarioMedico->Medico->find('list', keyField: 'id_medico', valueField: 'nombre')->all();
        $this->set(compact('horarioMedico', 'medicos'));
    }

    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $horarioMedico = $this->HorarioMedico->get($id);
        if ($this->HorarioMedico->delete($horarioMedico)) {
            $this->Flash->success(__('El horario fue eliminado.'));
        } else {
            $this->Flash->error(__('No se pudo eliminar el horario.'));
        }
        return $this->redirect(['action' => 'index']);
    }
}