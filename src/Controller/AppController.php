<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Controller\Controller;
use Cake\Event\EventInterface;
use Cake\Http\Response;

/**
 * Application Controller
 *
 * @link https://book.cakephp.org/5/en/controllers.html#the-app-controller
 */
class AppController extends Controller
{
    public function initialize(): void
    {
        parent::initialize();

        $this->loadComponent('Flash');
        $this->loadComponent('Authentication.Authentication');
    }

    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);

        $this->set('dashboardModules', $this->dashboardModules());

        $identity = $this->Authentication->getIdentity();
        if ($identity !== null && strtolower((string)$identity->get('rol')) === 'admin') {
            $this->viewBuilder()->setLayout('admin');
        }
    }

    /**
     * @return array<int, array{title: string, items: array<int, array{label: string, controller: string, icon: string, create: bool}>}>
     */
    protected function dashboardModules(): array
    {
        return [
            [
                'title' => 'Seguridad y acceso',
                'items' => [
                    ['label' => 'Usuarios', 'controller' => 'Usuarios', 'icon' => '👤', 'create' => true],
                    ['label' => 'Roles', 'controller' => 'Roles', 'icon' => '🔐', 'create' => true],
                    ['label' => 'Llaves de acceso', 'controller' => 'LlavesAcceso', 'icon' => '🗝️', 'create' => true],
                    ['label' => 'Auditoría', 'controller' => 'Auditoria', 'icon' => '📜', 'create' => false],
                    ['label' => 'Notificaciones', 'controller' => 'Notificacion', 'icon' => '🔔', 'create' => true],
                ],
            ],
            [
                'title' => 'Gestión clínica',
                'items' => [
                    ['label' => 'Pacientes', 'controller' => 'Paciente', 'icon' => '👥', 'create' => true],
                    ['label' => 'Médicos', 'controller' => 'Medico', 'icon' => '🩺', 'create' => true],
                    ['label' => 'Especialidades', 'controller' => 'Especialidades', 'icon' => '🧑‍⚕️', 'create' => true],
                    ['label' => 'Horarios médicos', 'controller' => 'HorarioMedico', 'icon' => '🕒', 'create' => true],
                    ['label' => 'Citas', 'controller' => 'Cita', 'icon' => '📅', 'create' => true],
                    ['label' => 'Triajes', 'controller' => 'Triaje', 'icon' => '❤️', 'create' => true],
                    ['label' => 'Historias clínicas', 'controller' => 'HistoriaClinica', 'icon' => '🗂️', 'create' => true],
                    ['label' => 'Fichas de atención', 'controller' => 'FichasAtencion', 'icon' => '📝', 'create' => true],
                ],
            ],
            [
                'title' => 'Farmacia',
                'items' => [
                    ['label' => 'Medicamentos', 'controller' => 'Medicamento', 'icon' => '💊', 'create' => true],
                    ['label' => 'Recetas médicas', 'controller' => 'RecetaMedica', 'icon' => '📄', 'create' => true],
                    ['label' => 'Detalle de recetas', 'controller' => 'DetalleReceta', 'icon' => '📋', 'create' => true],
                ],
            ],
            [
                'title' => 'Exámenes',
                'items' => [
                    ['label' => 'Tipos de examen', 'controller' => 'TipoExamen', 'icon' => '🧪', 'create' => true],
                    ['label' => 'Órdenes de examen', 'controller' => 'OrdenExamen', 'icon' => '🔬', 'create' => true],
                    ['label' => 'Resultados de laboratorio', 'controller' => 'ResultadoLaboratorio', 'icon' => '🧫', 'create' => true],
                    ['label' => 'Laboratorio', 'controller' => 'Laboratorio', 'icon' => '🔬', 'create' => false],
                ],
            ],
            [
                'title' => 'Facturación y pagos',
                'items' => [
                    ['label' => 'Servicios', 'controller' => 'Servicio', 'icon' => '🧾', 'create' => true],
                    ['label' => 'Facturas', 'controller' => 'Factura', 'icon' => '📑', 'create' => true],
                    ['label' => 'Detalle de facturas', 'controller' => 'DetalleFactura', 'icon' => '📃', 'create' => true],
                    ['label' => 'Pagos', 'controller' => 'Pagos', 'icon' => '💳', 'create' => true],
                ],
            ],
        ];
    }

    /**
     * Método centralizado para validar el rol del usuario.
     *
     * @param array<int, string> $allowedRoles Ejemplo: ['admin', 'medico']
     * @return Response|null
     */
    protected function checkRole(array $allowedRoles, ?array $fallbackRoute = null): ?Response
    {
        $identity = $this->Authentication->getIdentity();
        if (!$identity) {
            return $this->redirect(['controller' => 'Usuarios', 'action' => 'login']);
        }

        $rol = strtolower((string)($identity->get('rol') ?? $identity->get('nombre_rol') ?? ''));
        if (!in_array($rol, array_map('strtolower', $allowedRoles), true)) {
            $this->Flash->error(__('No tienes permiso para acceder a esta sección.'));
            return $this->redirect(['controller' => 'Pages', 'action' => 'display', 'home']);
        }

        return null;
    }

    /**
     * Devuelve la ruta destino según el rol del usuario.
     *
     * @param string $role Nombre del rol (ej. 'admin', 'medico', 'recepcionista', 'paciente').
     * @return array<string, mixed>
     */
    protected function redirectByRole(string $role): array
    {
        return match (strtolower(trim($role))) {
            'admin'         => ['controller' => 'Administracion', 'action' => 'index'],
            'medico'        => ['controller' => 'Medico', 'action' => 'index'],
            'recepcionista' => ['controller' => 'Recepcionista', 'action' => 'index'],
            'enfermeria'    => ['controller' => 'Enfermeria', 'action' => 'index'],
            'laboratorio'   => ['controller' => 'Laboratorio', 'action' => 'index'],
            'paciente'      => ['controller' => 'Paciente', 'action' => 'index'],
            default         => ['controller' => 'Pages', 'action' => 'display', 'home'],
        };
    }
}