<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Event\EventInterface;

/**
 * @property \App\Model\Table\AuditoriaTable $Auditoria
 * @property \Authentication\Controller\Component\AuthenticationComponent $Authentication
 */
class AuditoriaController extends AppController
{
    /**
     * Restrict audit-log access to administrators.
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
     * List audit events without permitting edits or deletions.
     *
     * @return void
     */
    public function index(): void
    {
        $query = $this->Auditoria->find()->orderByDesc('fecha_hora');
        $auditorias = $this->paginate($query);
        $this->set(compact('auditorias'));
    }

    /**
     * Display a single audit event.
     *
     * @param string|null $id Audit event identifier.
     * @return void
     */
    public function view(?string $id = null): void
    {
        $auditoria = $this->Auditoria->get($id);
        $this->set(compact('auditoria'));
    }
}
