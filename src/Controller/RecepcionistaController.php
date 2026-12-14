<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Event\EventInterface;
use Cake\Http\Response;

/**
 * Recepcionista Controller
 */
class RecepcionistaController extends AppController
{
    /**
     * Lista blanca de correos de los 5 recepcionistas autorizados.
     */

    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);

        // Verificar que sea Recepcionista o Admin
        $redirect = $this->checkRole(['recepcionista', 'admin']);
        if ($redirect) {
            $this->response = $redirect;
            $event->stopPropagation();
        }
    }

    /**
     * Panel principal del recepcionista.
     */
    public function index()
    {
        $identity = $this->Authentication->getIdentity();
        $emailActual = strtolower(trim((string)($identity?->get('email') ?? '')));

        // Datos para el dashboard
        $totalPacientes = $this->fetchTable('Paciente')->find()->count();

        $citasHoy = $this->fetchTable('Cita')->find()
            ->contain(['Paciente', 'Medico'])
            ->where(['Cita.fecha_cita' => date('Y-m-d')])
            ->orderBy(['Cita.hora_cita' => 'ASC'])
            ->all();

        $this->set([
            'perfilUsuario' => $identity,
            'emailActual' => $emailActual,
            'totalPacientes' => $totalPacientes,
            'citasHoy' => $citasHoy,
        ]);
    }

    /**
     * Vista del perfil del recepcionista.
     */
    public function perfil()
    {
        $identity = $this->Authentication->getIdentity();
        $this->set(['perfilUsuario' => $identity]);
    }
}