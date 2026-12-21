<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * FichasAtencion Controller
 *
 * @property \App\Model\Table\FichasAtencionTable $FichasAtencion
 */
class FichasAtencionController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->FichasAtencion->find()
            ->contain(['HistoriaClinica', 'Medico', 'Cita', 'Triaje']);
        $fichasAtencion = $this->paginate($query);

        $this->set(compact('fichasAtencion'));
    }

    /**
     * View method
     *
     * @param string|null $id Fichas Atencion id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $fichasAtencionEntity = $this->FichasAtencion->get(
            $id,
            contain: ['HistoriaClinica', 'Medico', 'Cita', 'Triaje'],
        );
        $this->setFormOptions();
        $this->set(compact('fichasAtencionEntity'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $fichasAtencionEntity = $this->FichasAtencion->newEmptyEntity();

    if ($this->request->is('post')) {
        $fichasAtencionEntity = $this->FichasAtencion->patchEntity($fichasAtencionEntity, $this->request->getData());
        if ($this->FichasAtencion->save($fichasAtencionEntity)) {
            $this->Flash->success(__('La ficha de atención se guardó correctamente.'));
            return $this->redirect(['action' => 'index']);
        }
        $this->Flash->error(__('No se pudo guardar la ficha. Revisa los datos.'));
    }

    // Cargar listas para los <select>
    $historias = $this->fetchTable('HistoriaClinica')->find('list', [
        'keyField' => 'id_historia',
        'valueField' => 'codigo_historia',
    ])->toArray();

    $medicos = $this->fetchTable('Medico')->find('list', [
        'keyField' => 'id_medico',
        'valueField' => 'nombre',
    ])->toArray();

    $citas = $this->fetchTable('Cita')->find('list', [
        'keyField' => 'id_cita',
        'valueField' => 'id_cita',
    ])->toArray();

    $triajes = $this->fetchTable('Triaje')->find('list', [
        'keyField' => 'id_triaje',
        'valueField' => 'id_triaje',
    ])->toArray();

    $this->set(compact('fichasAtencionEntity', 'historias', 'medicos', 'citas', 'triajes'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Fichas Atencion id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $fichasAtencionEntity = $this->FichasAtencion->get(
            $id,
            contain: ['HistoriaClinica', 'Medico', 'Cita', 'Triaje'],
        );
        if ($this->request->is(['patch', 'post', 'put'])) {
            $fichasAtencionEntity = $this->FichasAtencion->patchEntity($fichasAtencionEntity, $this->request->getData());
            if ($this->FichasAtencion->save($fichasAtencionEntity)) {
                $this->Flash->success(__('The fichas atencion has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The fichas atencion could not be saved. Please, try again.'));
        }
        $this->setFormOptions();
        $this->set(compact('fichasAtencionEntity'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Fichas Atencion id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $fichasAtencionEntity = $this->FichasAtencion->get($id);
        if ($this->FichasAtencion->delete($fichasAtencionEntity)) {
            $this->Flash->success(__('The fichas atencion has been deleted.'));
        } else {
            $this->Flash->error(__('The fichas atencion could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    /**
     * Load related records for the create and edit forms.
     *
     * @return void
     */
    private function setFormOptions(): void
    {
        $historias = $this->fetchTable('HistoriaClinica')
            ->find('list', keyField: 'id_historia', valueField: 'codigo_historia')
            ->toArray();
        $medicos = $this->fetchTable('Medico')
            ->find('list', keyField: 'id_medico', valueField: 'nombre')
            ->toArray();
        $citas = $this->fetchTable('Cita')
            ->find('list', keyField: 'id_cita', valueField: 'id_cita')
            ->toArray();
        $triajes = $this->fetchTable('Triaje')
            ->find('list', keyField: 'id_triaje', valueField: 'id_triaje')
            ->toArray();

        $this->set(compact('historias', 'medicos', 'citas', 'triajes'));
    }
}
