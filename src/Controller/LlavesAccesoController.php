<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Event\EventInterface;

/**
 * LlavesAcceso Controller
 *
 * @property \App\Model\Table\LlavesAccesoTable $LlavesAcceso
 */
class LlavesAccesoController extends AppController
{
    /**
     * Restrict access-key management to administrators.
     *
     * @param EventInterface $event The dispatched event.
     * @return void
     */
    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);

        $redirect = $this->checkRole(['admin']);
        if ($redirect !== null) {
            $this->response = $redirect;
            $event->stopPropagation();
        }
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->LlavesAcceso->find();
        $llavesAcceso = $this->paginate($query);

        $this->set(compact('llavesAcceso'));
    }

    /**
     * View method
     *
     * @param string|null $id Llaves Acceso id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view(?string $id = null)
    {
        $llavesAccesoEntity = $this->LlavesAcceso->get($id, contain: []);
        $this->set(compact('llavesAccesoEntity'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $llavesAccesoEntity = $this->LlavesAcceso->newEmptyEntity();
        if ($this->request->is('post')) {
            $llavesAccesoEntity = $this->LlavesAcceso->patchEntity($llavesAccesoEntity, $this->request->getData());
            if ($this->LlavesAcceso->save($llavesAccesoEntity)) {
                $this->Flash->success(__('The llaves acceso has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The llaves acceso could not be saved. Please, try again.'));
        }
        $this->set(compact('llavesAccesoEntity'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Llaves Acceso id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit(?string $id = null)
    {
        $llavesAccesoEntity = $this->LlavesAcceso->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $llavesAccesoEntity = $this->LlavesAcceso->patchEntity($llavesAccesoEntity, $this->request->getData());
            if ($this->LlavesAcceso->save($llavesAccesoEntity)) {
                $this->Flash->success(__('The llaves acceso has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The llaves acceso could not be saved. Please, try again.'));
        }
        $this->set(compact('llavesAccesoEntity'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Llaves Acceso id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete(?string $id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $llavesAccesoEntity = $this->LlavesAcceso->get($id);
        if ($this->LlavesAcceso->delete($llavesAccesoEntity)) {
            $this->Flash->success(__('The llaves acceso has been deleted.'));
        } else {
            $this->Flash->error(__('The llaves acceso could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
