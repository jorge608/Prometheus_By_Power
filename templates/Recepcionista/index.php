<?php
/**
 * @var \App\View\AppView $this
 * @var \Authentication\IdentityInterface|null $perfilUsuario
 * @var iterable $recepcionistasAutorizados
 * @var int $totalPacientes
 * @var iterable $citasHoy
 */
$datosPerfil = $perfilUsuario?->getOriginalData();
$username = (string)($datosPerfil['usuario'] ?? 'Recepcionista');
$email = (string)($datosPerfil['email'] ?? '—');
$rol = (string)($datosPerfil['rol'] ?? 'recepcionista');
$idUsuario = (string)($datosPerfil['id_usuario'] ?? '—');
?>

<div class="container-fluid py-4">
    <!-- Tarjeta de Perfil del Recepcionista -->
    <div class="card mb-4 shadow-sm">
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="badge bg-primary mb-1"><?= h(strtoupper($rol)) ?> AUTORIZADO</span>
                <h2 class="mb-1">Panel de Recepción — <?= h($username) ?></h2>
                <p class="text-muted mb-0">
                    <strong>ID:</strong> <?= h($idUsuario) ?>
                    &middot; <strong>Correo:</strong> <?= h($email) ?>
                    &middot; <strong>Pacientes:</strong> <?= h((string)$totalPacientes) ?>
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <?= $this->Html->link(
                    'Registrar Paciente',
                    ['controller' => 'Paciente', 'action' => 'add'],
                    ['class' => 'btn btn-primary']
                ) ?>
                <?= $this->Html->link(
                    'Agendar Cita',
                    ['controller' => 'Cita', 'action' => 'add'],
                    ['class' => 'btn btn-outline-primary']
                ) ?>
                <?= $this->Html->link(
                    'Registrar Triaje',
                    ['controller' => 'Triaje', 'action' => 'add'],
                    ['class' => 'btn btn-outline-secondary']
                ) ?>
            </div>
        </div>
    </div>

    <!-- Accesos directos -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h6 class="fw-semibold">Pacientes</h6>
                    <p class="small text-muted">Registra y edita fichas de pacientes.</p>
                    <?= $this->Html->link('Gestionar pacientes', ['controller' => 'Paciente', 'action' => 'index'], ['class' => 'btn btn-sm btn-outline-dark']) ?>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h6 class="fw-semibold">Citas</h6>
                    <p class="small text-muted">Agenda o cancela citas médicas.</p>
                    <?= $this->Html->link('Ver citas', ['controller' => 'Cita', 'action' => 'index'], ['class' => 'btn btn-sm btn-outline-dark']) ?>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h6 class="fw-semibold">Médicos</h6>
                    <p class="small text-muted">Consulta médicos y especialidades.</p>
                    <?= $this->Html->link('Ver médicos', ['controller' => 'Medico', 'action' => 'index'], ['class' => 'btn btn-sm btn-outline-dark']) ?>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h6 class="fw-semibold">Facturación</h6>
                    <p class="small text-muted">Emite y cobra comprobantes.</p>
                    <?= $this->Html->link('Ver pagos', ['controller' => 'Factura', 'action' => 'index'], ['class' => 'btn btn-sm btn-outline-dark']) ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Citas de hoy -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header fw-semibold">Citas de hoy (<?= h(date('d/m/Y')) ?>)</div>
        <div class="card-body">
            <?php if (!empty($citasHoy) && count($citasHoy) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-striped align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Hora</th>
                                <th>DNI</th>
                                <th>Paciente</th>
                                <th>Médico</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($citasHoy as $cita): ?>
                                <tr>
                                    <td><?= h($cita->hora_cita) ?></td>
                                    <td><?= h($cita->dni) ?></td>
                                    <td><?= h($cita->paciente->nombre ?? $cita->dni) ?></td>
                                    <td><?= h($cita->medico->nombre ?? 'Médico #' . $cita->idmedico) ?></td>
                                    <td><span class="badge bg-secondary"><?= h($cita->estado) ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-muted mb-0">No hay citas registradas para hoy.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Nómina de los 5 recepcionistas autorizados -->
    <div class="card shadow-sm">
        <div class="card-header fw-semibold">Recepcionistas Autorizados (5)</div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm table-bordered align-middle mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Usuario</th>
                            <th>Correo</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; foreach ($recepcionistasAutorizados as $rec): ?>
                            <tr class="<?= strtolower((string)$rec->email) === strtolower($email) ? 'table-primary' : '' ?>">
                                <td><?= $i++ ?></td>
                                <td><?= h($rec->usuario) ?></td>
                                <td><?= h($rec->email) ?></td>
                                <td><?= $rec->activo ? 'Activo' : 'Inactivo' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>