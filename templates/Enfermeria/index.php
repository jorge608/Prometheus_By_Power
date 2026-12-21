<?php
/**
 * @var \App\View\AppView $this
 * @var \Authentication\IdentityInterface|null $perfilUsuario
 * @var array $citasChat
 * @var array $historiasClinicas
 * @var array $triajesPorCita
 */
$datosPerfil = $perfilUsuario?->getOriginalData();
$username = (string)($datosPerfil['usuario'] ?? 'Enfermería');
$email = (string)($datosPerfil['email'] ?? '—');
$idUsuario = (string)($datosPerfil['id_usuario'] ?? '—');
?>

<div class="container-fluid py-4" style="padding-top: 90px;">
    <div class="card shadow-sm">
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="badge bg-success mb-1">ENFERMERÍA</span>
                <h2 class="mb-1">Panel de Enfermería — <?= h($username) ?></h2>
                <p class="text-muted mb-0">
                    <strong>ID:</strong> <?= h($idUsuario) ?>
                    &middot; <strong>Correo:</strong> <?= h($email) ?>
                </p>
            </div>
            <?= $this->Html->link('Ver mi perfil', ['action' => 'perfil'], ['class' => 'btn btn-outline-success']) ?>
        </div>

        <div class="card shadow-sm mt-4">
            <div class="card-header fw-semibold">Pacientes disponibles para chat de triaje</div>
            <div class="card-body">
                <?php if (!empty($citasChat)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Paciente</th>
                                    <th>DNI</th>
                                    <th>Cita</th>
                                    <th>Historia clínica</th>
                                    <th>Fichas</th>
                                    <th>Triaje</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($citasChat as $cita): ?>
                                    <?php
                                    $paciente = $cita->paciente;
                                    $nombre = trim(
                                        ($paciente->nombre ?? '') . ' '
                                        . ($paciente->a_paterno ?? '') . ' '
                                        . ($paciente->a_materno ?? '')
                                    );

                                    $dniKey = trim((string)($cita->dni ?? $paciente->dni ?? ''));
                                    $historia = $historiasClinicas[$dniKey]
                                        ?? ($historiasClinicas[$cita->dni] ?? null);

                                    if ($historia !== null && $historia->has('cantidad_fichas')) {
                                        $cantidadFichas = (int)$historia->get('cantidad_fichas');
                                    } else {
                                        $fichas = $historia?->fichas_atencion
                                            ?? $historia?->fichas_atencions
                                            ?? $historia?->fichasAtencion
                                            ?? [];
                                        $cantidadFichas = is_iterable($fichas) ? count($fichas) : 0;
                                    }

                                    $idCita = $cita->id_cita ?? $cita->id ?? null;
                                    $triaje = $idCita !== null ? ($triajesPorCita[$idCita] ?? null) : null;
                                    ?>
                                    <tr>
                                        <td><?= h($nombre !== '' ? $nombre : 'Paciente') ?></td>
                                        <td><?= h($cita->dni) ?></td>
                                        <td><?= h($cita->fecha_cita) ?> <?= h($cita->hora_cita) ?></td>
                                        <td><?= h($historia?->codigo_historia ?? 'Sin historia') ?></td>
                                        <td><?= $cantidadFichas ?></td>
                                        <td>
                                            <?php if ($triaje !== null): ?>
                                                <span class="badge bg-success">Registrado</span>
                                                <div class="small text-muted">
                                                    Peso: <?= h($triaje->peso ?? '—') ?><br>
                                                    Talla: <?= h($triaje->altura ?? '—') ?><br>
                                                    Temp: <?= h($triaje->temperatura ?? '—') ?><br>
                                                    FC: <?= h($triaje->frecuencia_cardiaca ?? '—') ?><br>
                                                    FR: <?= h($triaje->frecuencia_respiratoria ?? '—') ?>
                                                </div>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Pendiente</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end">
                                            <?php if ($idCita !== null): ?>
                                                <?= $this->Html->link(
                                                    'Abrir chat',
                                                    ['controller' => 'Enfermeria', 'action' => 'triajeChat', (int)$idCita],
                                                    ['class' => 'btn btn-sm btn-success']
                                                ) ?>
                                                <?php if ($triaje !== null): ?>
                                                    <?= $this->Form->postLink(
                                                        'Confirmar triaje',
                                                        ['controller' => 'Enfermeria', 'action' => 'confirmarTriaje', (int)$idCita],
                                                        [
                                                            'class' => 'btn btn-sm btn-outline-primary',
                                                            'confirm' => '¿Confirmar el triaje y notificar al médico?',
                                                        ]
                                                    ) ?>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <span class="btn btn-sm btn-secondary disabled">Sin ID</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted mb-0">No hay pacientes con citas disponibles para triaje.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>