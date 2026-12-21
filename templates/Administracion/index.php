<?php
/**
 * @var \App\View\AppView $this
 * @var array $dashboardConfig
 * @var array $dashboardModules
 * @var int $patientCount
 * @var int $appointmentsToday
 * @var int $activeDoctors
 * @var float $monthlyRevenue
 * @var int $pendingOrders
 * @var int $pendingPayments
 * @var int $lowStockCount
 * @var int $unreadNotifications
 * @var int $blockedAccounts
 */
$this->assign('title', 'Dashboard - Prometheus Admin');
$configJson = json_encode(
    $dashboardConfig,
    JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_TAG | JSON_HEX_QUOT
);
$recentNotifications = $recentNotifications ?? [];
$recentPatients = $recentPatients ?? [];
$recentDoctors = $recentDoctors ?? [];
$upcomingAppointments = $upcomingAppointments ?? [];
?>

<div id="dashboard-data" data-config="<?= h($configJson) ?>" hidden></div>

<div class="dashboard-heading d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <p class="dashboard-eyebrow mb-1">Centro de control</p>
        <h1 class="h2 mb-1">Dashboard ejecutivo</h1>
        <p class="text-muted mb-0">Resumen actualizado con los registros de la clínica.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <button class="btn btn-outline-secondary" type="button" id="printDashboard">Imprimir resumen</button>
        <button class="btn btn-primary" type="button" id="exportPatientsCsv">Exportar pacientes recientes</button>
    </div>
</div>

<section aria-labelledby="executive-summary-title" class="mb-4">
    <div class="d-flex justify-content-between align-items-end mb-3">
        <div>
            <h2 class="h4 mb-1" id="executive-summary-title">Resumen ejecutivo</h2>
            <p class="text-muted mb-0">Indicadores clave del servicio y la actividad financiera.</p>
        </div>
    </div>
    <div class="row g-3">
        <div class="col-xl-3 col-md-6">
            <article class="card kpi-card kpi-blue h-100">
                <div class="card-body">
                    <span class="kpi-label">Pacientes activos</span>
                    <strong class="kpi-value"><?= number_format($patientCount) ?></strong>
                </div>
                <div class="card-footer"><?= $this->Html->link('Gestionar pacientes', ['controller' => 'Paciente', 'action' => 'index']) ?></div>
            </article>
        </div>
        <div class="col-xl-3 col-md-6">
            <article class="card kpi-card kpi-orange h-100">
                <div class="card-body">
                    <span class="kpi-label">Citas de hoy</span>
                    <strong class="kpi-value"><?= number_format($appointmentsToday) ?></strong>
                </div>
                <div class="card-footer"><?= $this->Html->link('Ver agenda', ['controller' => 'Cita', 'action' => 'index']) ?></div>
            </article>
        </div>
        <div class="col-xl-3 col-md-6">
            <article class="card kpi-card kpi-green h-100">
                <div class="card-body">
                    <span class="kpi-label">Médicos activos</span>
                    <strong class="kpi-value"><?= number_format($activeDoctors) ?></strong>
                </div>
                <div class="card-footer"><?= $this->Html->link('Ver equipo médico', ['controller' => 'Medico', 'action' => 'index']) ?></div>
            </article>
        </div>
        <div class="col-xl-3 col-md-6">
            <article class="card kpi-card kpi-violet h-100">
                <div class="card-body">
                    <span class="kpi-label">Pagos completados este mes</span>
                    <strong class="kpi-value kpi-currency">S/ <?= number_format($monthlyRevenue, 2, '.', ',') ?></strong>
                </div>
                <div class="card-footer"><?= $this->Html->link('Revisar pagos', ['controller' => 'Pagos', 'action' => 'index']) ?></div>
            </article>
        </div>
    </div>
</section>

<section aria-labelledby="analytics-title" class="mb-4">
    <h2 class="h4 mb-3" id="analytics-title">Tendencias y analítica</h2>
    <div class="row g-3">
        <div class="col-xl-7">
            <article class="card h-100">
                <div class="card-header">Citas en los últimos 7 días</div>
                <div class="card-body chart-container">
                    <canvas id="appointmentsTrendChart" aria-label="Gráfico de tendencia de citas" role="img"></canvas>
                </div>
            </article>
        </div>
        <div class="col-xl-5">
            <article class="card h-100">
                <div class="card-header">Usuarios por rol</div>
                <div class="card-body chart-container">
                    <canvas id="usersByRoleChart" aria-label="Gráfico de usuarios por rol" role="img"></canvas>
                </div>
            </article>
        </div>
    </div>
</section>

<section aria-labelledby="operations-title" class="mb-4">
    <h2 class="h4 mb-3" id="operations-title">Gestión operativa y pendientes</h2>
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <article class="card status-card h-100">
                <div class="card-body">
                    <span class="status-label">Órdenes de examen pendientes</span>
                    <strong><?= number_format($pendingOrders) ?></strong>
                    <?= $this->Html->link('Gestionar órdenes', ['controller' => 'OrdenExamen', 'action' => 'index']) ?>
                </div>
            </article>
        </div>
        <div class="col-md-4">
            <article class="card status-card h-100">
                <div class="card-body">
                    <span class="status-label">Pagos pendientes</span>
                    <strong><?= number_format($pendingPayments) ?></strong>
                    <?= $this->Html->link('Gestionar pagos', ['controller' => 'Pagos', 'action' => 'index']) ?>
                </div>
            </article>
        </div>
        <div class="col-md-4">
            <article class="card status-card h-100">
                <div class="card-body">
                    <span class="status-label">Medicamentos con stock bajo (5 o menos)</span>
                    <strong><?= number_format($lowStockCount) ?></strong>
                    <?= $this->Html->link('Revisar inventario', ['controller' => 'Medicamento', 'action' => 'index']) ?>
                </div>
            </article>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-xl-6">
            <article class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Próximas citas reservadas o confirmadas</span>
                    <?= $this->Html->link('Ver todas', ['controller' => 'Cita', 'action' => 'index'], ['class' => 'small']) ?>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr><th>Fecha</th><th>Hora</th><th>Estado</th><th></th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($upcomingAppointments as $appointment): ?>
                                <tr>
                                    <td><?= h($appointment->fecha_cita) ?></td>
                                    <td><?= h($appointment->hora_cita) ?></td>
                                    <td><?= h($appointment->estado) ?></td>
                                    <td><?= $this->Html->link('Ver', ['controller' => 'Cita', 'action' => 'view', $appointment->id_cita], ['class' => 'btn btn-sm btn-outline-primary']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (count($upcomingAppointments) === 0): ?>
                                <tr><td class="text-muted text-center py-4" colspan="4">No hay citas pendientes próximas.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </article>
        </div>
        <div class="col-xl-6">
            <article class="card h-100">
                <div class="card-header">Pacientes registrados recientemente</div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="datatablesSimple">
                        <thead>
                            <tr><th>Paciente</th><th>DNI</th><th>Correo</th><th>Teléfono</th><th>Registro</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentPatients as $patient): ?>
                                <tr>
                                    <td><?= h($patient->a_paterno . ' ' . $patient->a_materno . ', ' . $patient->nombre) ?></td>
                                    <td><?= h($patient->dni) ?></td>
                                    <td><?= h($patient->email ?: '—') ?></td>
                                    <td><?= h($patient->telefono ?: '—') ?></td>
                                    <td><?= h($patient->fecha_registro) ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (count($recentPatients) === 0): ?>
                                <tr><td class="text-muted text-center py-4" colspan="5">Todavía no hay pacientes registrados.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </article>
        </div>
    </div>
</section>

<section aria-labelledby="alerts-title" class="mb-4">
    <h2 class="h4 mb-3" id="alerts-title">Alertas, notificaciones y salud operativa</h2>
    <div class="row g-3">
        <div class="col-xl-7">
            <article class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Notificaciones sin leer para tu cuenta</span>
                    <span class="badge <?= $unreadNotifications > 0 ? 'text-bg-warning' : 'text-bg-success' ?>"><?= number_format($unreadNotifications) ?></span>
                </div>
                <div class="list-group list-group-flush">
                    <?php foreach ($recentNotifications as $notification): ?>
                        <?= $this->Html->link(
                            '<span class="fw-semibold">' . h($notification->titulo) . '</span><span class="d-block small text-muted">' . h($notification->mensaje) . '</span>',
                            ['controller' => 'Notificacion', 'action' => 'view', $notification->id_notificacion],
                            ['class' => 'list-group-item list-group-item-action', 'escape' => false]
                        ) ?>
                    <?php endforeach; ?>
                    <?php if (count($recentNotifications) === 0): ?>
                        <div class="list-group-item text-muted">No tienes notificaciones pendientes.</div>
                    <?php endif; ?>
                </div>
                <div class="card-body pt-3">
                    <h3 class="h6">Alertas operativas</h3>
                    <div class="list-group list-group-flush">
                        <?php if ($lowStockCount > 0): ?>
                            <?= $this->Html->link(
                                number_format($lowStockCount) . ' medicamentos necesitan reposición.',
                                ['controller' => 'Medicamento', 'action' => 'index'],
                                ['class' => 'list-group-item list-group-item-action text-warning-emphasis']
                            ) ?>
                        <?php endif; ?>
                        <?php if ($blockedAccounts > 0): ?>
                            <?= $this->Html->link(
                                number_format($blockedAccounts) . ' cuentas requieren revisión de seguridad.',
                                ['controller' => 'Usuarios', 'action' => 'index'],
                                ['class' => 'list-group-item list-group-item-action text-danger']
                            ) ?>
                        <?php endif; ?>
                        <?php if ($pendingOrders > 0): ?>
                            <?= $this->Html->link(
                                number_format($pendingOrders) . ' órdenes de examen siguen pendientes.',
                                ['controller' => 'OrdenExamen', 'action' => 'index'],
                                ['class' => 'list-group-item list-group-item-action']
                            ) ?>
                        <?php endif; ?>
                        <?php if ($lowStockCount === 0 && $blockedAccounts === 0 && $pendingOrders === 0): ?>
                            <div class="list-group-item text-success">No hay alertas operativas pendientes.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </article>
        </div>
        <div class="col-xl-5">
            <article class="card health-card h-100">
                <div class="card-header">Salud del sistema</div>
                <div class="card-body">
                    <p class="health-status"><span class="health-dot"></span> Base de datos disponible</p>
                    <p class="small text-muted">El estado de conexión se confirma al consultar las métricas de este panel. La infraestructura del servidor no está instrumentada aquí.</p>
                    <ul class="health-list mb-0">
                        <li><span>Inventario por revisar</span><strong><?= number_format($lowStockCount) ?></strong></li>
                        <li><span>Cuentas con intentos fallidos o bloqueo</span><strong><?= number_format($blockedAccounts) ?></strong></li>
                        <li><span>Órdenes clínicas pendientes</span><strong><?= number_format($pendingOrders) ?></strong></li>
                    </ul>
                    <?= $this->Html->link('Revisar auditoría de seguridad', ['controller' => 'Auditoria', 'action' => 'index'], ['class' => 'btn btn-outline-primary btn-sm mt-3']) ?>
                </div>
            </article>
        </div>
    </div>
</section>

<section aria-labelledby="modules-title">
    <h2 class="h4 mb-1" id="modules-title">Navegación y herramientas de gestión</h2>
    <p class="text-muted mb-3">En cada listado encontrarás acciones para ver, editar y eliminar registros según los permisos del módulo.</p>
    <div class="row g-3">
        <?php foreach ($dashboardModules as $section): ?>
            <div class="col-12">
                <h3 class="h5 mb-2"><?= h($section['title']) ?></h3>
            </div>
            <?php foreach ($section['items'] as $item): ?>
                <div class="col-xl-3 col-md-6">
                    <article class="card module-card h-100">
                        <div class="card-body">
                            <span class="module-icon" aria-hidden="true"><?= h($item['icon']) ?></span>
                            <h4 class="h6 mt-2"><?= h($item['label']) ?></h4>
                            <div class="d-flex flex-wrap gap-2 mt-3">
                                <?= $this->Html->link('Ver registros', ['controller' => $item['controller'], 'action' => 'index'], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                                <?php if ($item['create']): ?>
                                    <?= $this->Html->link('Crear nuevo', ['controller' => $item['controller'], 'action' => 'add'], ['class' => 'btn btn-sm btn-primary']) ?>
                                <?php else: ?>
                                    <span class="small text-muted align-self-center">Consulta de solo lectura</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        <?php endforeach; ?>
    </div>
</section>
