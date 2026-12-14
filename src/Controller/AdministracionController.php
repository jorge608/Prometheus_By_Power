<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Event\EventInterface;
use DateTimeImmutable;
use DateTimeInterface;
use LogicException;

/**
 * @property \Authentication\Controller\Component\AuthenticationComponent $Authentication
 */
class AdministracionController extends AppController
{
    /**
     * Restrict the administration dashboard to administrators.
     *
     * @param \Cake\Event\EventInterface $event The dispatched event.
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
     * Configure the administration layout.
     *
     * @return void
     */
    public function initialize(): void
    {
        parent::initialize();
        $this->viewBuilder()->setLayout('admin');
    }

    /**
     * Display executive metrics and administrative navigation.
     *
     * @return void
     */
    public function index(): void
    {
        $pacientesTable = $this->fetchTable('Paciente');
        $citasTable = $this->fetchTable('Cita');
        $medicosTable = $this->fetchTable('Medico');
        $pagosTable = $this->fetchTable('Pagos');
        $ordenesTable = $this->fetchTable('OrdenExamen');
        $medicamentosTable = $this->fetchTable('Medicamento');
        $notificacionesTable = $this->fetchTable('Notificacion');
        $usuariosTable = $this->fetchTable('Usuarios');
        $rolesTable = $this->fetchTable('Roles');

        $today = new DateTimeImmutable('today');
        $todayString = $today->format('Y-m-d');
        $weekStart = $today->modify('-6 days');
        $monthStart = $today->modify('first day of this month')->format('Y-m-d 00:00:00');
        $identity = $this->Authentication->getIdentity();
        if ($identity === null) {
            throw new LogicException('An authenticated administrator is required to load dashboard metrics.');
        }
        $adminId = (int)$identity['id_usuario'];

        $patientCount = $pacientesTable->find()->where(['activo' => true])->count();
        $appointmentsToday = $citasTable->find()
            ->where(['fecha_cita' => $todayString])
            ->count();
        $activeDoctors = $medicosTable->find()
            ->where(['estado' => 'Activo'])
            ->count();

        $monthlyPaymentsQuery = $pagosTable->find()
            ->where([
                'estado_pago' => 'Completado',
                'fecha_pago >=' => $monthStart,
            ]);
        $monthlyPaymentsRow = $monthlyPaymentsQuery
            ->select(['total' => $monthlyPaymentsQuery->func()->sum('monto_total')])
            ->enableHydration(false)
            ->first();
        $monthlyRevenue = (float)($monthlyPaymentsRow['total'] ?? 0);

        $pendingOrders = $ordenesTable->find()
            ->where(['estado IN' => ['Pendiente', 'En Proceso']])
            ->count();
        $pendingPayments = $pagosTable->find()
            ->where(['estado_pago' => 'Pendiente'])
            ->count();
        $lowStockCount = $medicamentosTable->find()
            ->where(['stock <=' => 5])
            ->count();

        $unreadNotificationsQuery = $notificacionesTable->find()
            ->where(['idusuario_destino' => $adminId, 'leida' => false]);
        $unreadNotifications = $unreadNotificationsQuery->count();
        $recentNotifications = $notificacionesTable->find()
            ->where(['idusuario_destino' => $adminId, 'leida' => false])
            ->select(['id_notificacion', 'titulo', 'mensaje', 'creada_en'])
            ->orderByDesc('creada_en')
            ->limit(5)
            ->all();

        $blockedAccounts = $usuariosTable->find()
            ->where([
                'OR' => [
                    'intentos_fallidos >=' => 5,
                    'bloqueado_hasta >' => new DateTimeImmutable(),
                ],
            ])
            ->count();

        $trendQuery = $citasTable->find();
        $trendRows = $trendQuery
            ->select([
                'fecha_cita',
                'total' => $trendQuery->func()->count('*'),
            ])
            ->where([
                'fecha_cita >=' => $weekStart->format('Y-m-d'),
                'fecha_cita <=' => $todayString,
            ])
            ->groupBy(['fecha_cita'])
            ->enableHydration(false)
            ->all();

        $appointmentsByDate = [];
        foreach ($trendRows as $row) {
            $date = $row['fecha_cita'];
            $dateKey = $date instanceof DateTimeInterface ? $date->format('Y-m-d') : (string)$date;
            $appointmentsByDate[$dateKey] = (int)$row['total'];
        }

        $trendLabels = [];
        $trendData = [];
        for ($day = 0; $day < 7; $day++) {
            $date = $weekStart->modify('+' . $day . ' days');
            $dateKey = $date->format('Y-m-d');
            $trendLabels[] = $date->format('d/m');
            $trendData[] = $appointmentsByDate[$dateKey] ?? 0;
        }

        $roleLabels = [];
        $roleData = [];
        foreach ($rolesTable->find()->orderByAsc('nombre_rol')->all() as $role) {
            $roleLabels[] = (string)$role->nombre_rol;
            $roleData[] = $usuariosTable->find()
                ->where(['idrol' => $role->id_rol])
                ->count();
        }

        $upcomingAppointments = $citasTable->find()
            ->select(['id_cita', 'fecha_cita', 'hora_cita', 'estado'])
            ->where([
                'fecha_cita >=' => $todayString,
                'estado IN' => ['Reservada', 'Confirmada'],
            ])
            ->orderByAsc('fecha_cita')
            ->orderByAsc('hora_cita')
            ->limit(5)
            ->all();

        $recentPatients = $pacientesTable->find()
            ->select(['dni', 'nombre', 'a_paterno', 'a_materno', 'email', 'telefono', 'fecha_registro'])
            ->orderByDesc('fecha_registro')
            ->limit(5)
            ->all();

        $dashboardModules = [
            [
                'title' => 'Seguridad y acceso',
                'items' => [
                    ['label' => 'Usuarios', 'controller' => 'Usuarios', 'icon' => '👤', 'create' => true],
                    ['label' => 'Roles', 'controller' => 'Roles', 'icon' => '🔐', 'create' => true],
                    [
                        'label' => 'Llaves de acceso',
                        'controller' => 'LlavesAcceso',
                        'icon' => '🗝️',
                        'create' => true,
                    ],
                    [
                        'label' => 'Auditoría',
                        'controller' => 'Auditoria',
                        'icon' => '📜',
                        'create' => false,
                    ],
                    ['label' => 'Notificaciones', 'controller' => 'Notificacion', 'icon' => '🔔', 'create' => true],
                ],
            ],
            [
                'title' => 'Gestión clínica',
                'items' => [
                    ['label' => 'Pacientes', 'controller' => 'Paciente', 'icon' => '👥', 'create' => true],
                    ['label' => 'Médicos', 'controller' => 'Medico', 'icon' => '🩺', 'create' => true],
                    [
                        'label' => 'Especialidades',
                        'controller' => 'Especialidades',
                        'icon' => '🧑‍⚕️',
                        'create' => true,
                    ],
                    [
                        'label' => 'Horarios médicos',
                        'controller' => 'HorarioMedico',
                        'icon' => '🕒',
                        'create' => true,
                    ],
                    ['label' => 'Citas', 'controller' => 'Cita', 'icon' => '📅', 'create' => true],
                    ['label' => 'Triajes', 'controller' => 'Triaje', 'icon' => '❤️', 'create' => true],
                    [
                        'label' => 'Historias clínicas',
                        'controller' => 'HistoriaClinica',
                        'icon' => '🗂️',
                        'create' => true,
                    ],
                    [
                        'label' => 'Fichas de atención',
                        'controller' => 'FichasAtencion',
                        'icon' => '📝',
                        'create' => true,
                    ],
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
                    [
                        'label' => 'Resultados de laboratorio',
                        'controller' => 'ResultadoLaboratorio',
                        'icon' => '🧫',
                        'create' => true,
                    ],
                ],
            ],
            [
                'title' => 'Facturación y pagos',
                'items' => [
                    ['label' => 'Servicios', 'controller' => 'Servicio', 'icon' => '🧾', 'create' => true],
                    ['label' => 'Facturas', 'controller' => 'Factura', 'icon' => '📑', 'create' => true],
                    [
                        'label' => 'Detalle de facturas',
                        'controller' => 'DetalleFactura',
                        'icon' => '📃',
                        'create' => true,
                    ],
                    ['label' => 'Pagos', 'controller' => 'Pagos', 'icon' => '💳', 'create' => true],
                ],
            ],
        ];

        $dashboardConfig = [
            'trendLabels' => $trendLabels,
            'trendData' => $trendData,
            'roleLabels' => $roleLabels,
            'roleData' => $roleData,
        ];

        $this->set(compact(
            'dashboardConfig',
            'dashboardModules',
            'patientCount',
            'appointmentsToday',
            'activeDoctors',
            'monthlyRevenue',
            'pendingOrders',
            'pendingPayments',
            'lowStockCount',
            'unreadNotifications',
            'blockedAccounts',
            'recentNotifications',
            'upcomingAppointments',
            'recentPatients',
        ));
    }
}
