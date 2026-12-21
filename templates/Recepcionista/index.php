<?php
/**
 * @var \App\View\AppView $this
 * @var \Authentication\IdentityInterface|null $perfilUsuario
 * @var int $totalPacientes
 * @var iterable $pacientes
 * @var iterable $citasHoy
 * @var int|null $pendientesCount
 */
$datosPerfil = $perfilUsuario?->getOriginalData();
$username = (string)($datosPerfil['usuario'] ?? 'Recepcionista');
$email = (string)($datosPerfil['email'] ?? '—');
$rol = (string)($datosPerfil['rol'] ?? 'recepcionista');
$idUsuario = (string)($datosPerfil['id_usuario'] ?? '—');
$pendientes = (int)($pendientesCount ?? 0);
?>

<div class="container-fluid py-4">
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
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <?= $this->Html->link(
                    $pendientes > 0 ? 'Citas pendientes (' . $pendientes . ')' : 'Citas pendientes',
                    ['controller' => 'Recepcionista', 'action' => 'citasPendientes'],
                    ['class' => 'btn btn-warning']
                ) ?>
                <?= $this->Html->link('Agendar Cita', ['controller' => 'Cita', 'action' => 'add'], ['class' => 'btn btn-primary']) ?>
                <?= $this->Html->link('Ver todas las citas', ['controller' => 'Cita', 'action' => 'index'], ['class' => 'btn btn-outline-primary']) ?>

                <!-- CERRAR SESIÓN: Formulario POST (igual que en default.php) -->
                <?= $this->Form->create(null, [
                    'url' => ['controller' => 'Usuarios', 'action' => 'logout'],
                    'class' => 'd-inline m-0',
                ]) ?>
                    <button type="submit" class="btn btn-outline-danger">Cerrar sesión</button>
                <?= $this->Form->end() ?>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h6 class="fw-semibold">Citas pendientes</h6>
                    <p class="small text-muted">Acepta las citas que los pacientes agendaron.</p>
                    <?= $this->Html->link(
                        $pendientes > 0 ? 'Ver pendientes (' . $pendientes . ')' : 'Ver pendientes',
                        ['controller' => 'Recepcionista', 'action' => 'citasPendientes'],
                        ['class' => 'btn btn-sm btn-outline-warning']
                    ) ?>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h6 class="fw-semibold">Citas</h6>
                    <p class="small text-muted">Agenda o consulta citas médicas.</p>
                    <?= $this->Html->link('Ver todas las citas', ['controller' => 'Cita', 'action' => 'index'], ['class' => 'btn btn-sm btn-outline-dark']) ?>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h6 class="fw-semibold">Médicos</h6>
                    <p class="small text-muted">Consulta médicos y especialidades.</p>
                    <?= $this->Html->link('Ver médicos', ['controller' => 'Medico', 'action' => 'index'], ['class' => 'btn btn-sm btn-outline-dark']) ?>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4 shadow-sm">
        <div class="card-header fw-semibold d-flex justify-content-between align-items-center">
            <span>Citas de hoy (<?= h(date('d/m/Y')) ?>)</span>
            <?= $this->Html->link('Ver todas', ['controller' => 'Cita', 'action' => 'index'], ['class' => 'small']) ?>
        </div>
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
                                <th>Especialidad</th>
                                <th>Estado</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($citasHoy as $cita): ?>
                                <tr>
                                    <td><?= h($cita->hora_cita) ?></td>
                                    <td><?= h($cita->dni) ?></td>
                                    <td><?= h($cita->paciente->nombre ?? $cita->dni) ?></td>
                                    <td><?= h($cita->medico->nombre ?? 'Médico #' . $cita->idmedico) ?></td>
                                    <td><?= h($cita->medico->especialidade->nombre_especialidad ?? '—') ?></td>
                                    <td><span class="badge bg-secondary"><?= h($cita->estado) ?></span></td>
                                    <td>
                                        <?= $this->Html->link(
                                            'Factura y pago',
                                            ['action' => 'generarFactura', $cita->id_cita],
                                            ['class' => 'btn btn-outline-success btn-sm']
                                        ) ?>
                                    </td>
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

    <div class="card mb-4 shadow-sm">
        <div class="card-header fw-semibold">
            <span>Pacientes registrados</span>
        </div>
        <div class="card-body">
            <?php if (!empty($pacientes) && count($pacientes) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-striped align-middle mb-0">
                        <thead>
                            <tr>
                                <th>DNI</th>
                                <th>Nombre completo</th>
                                <th>Teléfono</th>
                                <th>Correo</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pacientes as $pac): ?>
                                <?php
                                $nombreCompleto = trim(
                                    ($pac->nombre ?? '') . ' ' .
                                    ($pac->a_paterno ?? '') . ' ' .
                                    ($pac->a_materno ?? '')
                                );
                                ?>
                                <tr>
                                    <td><?= h($pac->dni ?? '—') ?></td>
                                    <td><?= h($nombreCompleto !== '' ? $nombreCompleto : '—') ?></td>
                                    <td><?= h($pac->telefono ?? '—') ?></td>
                                    <td><?= h($pac->email ?? '—') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-muted mb-0">No hay pacientes registrados.</p>
            <?php endif; ?>
        </div>
    </div>
</div>