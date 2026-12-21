<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<object> $citas
 */
$this->assign('title', 'Citas');

$listaCitas = is_iterable($citas ?? null) ? $citas : [];

// Detectar rol para el botón de regreso al panel de recepción
$identityCita = $this->request->getAttribute('identity');
$rolCita = strtolower(trim((string)($identityCita?->get('rol') ?? '')));
?>

<div class="container-fluid py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h3 class="mb-0">Citas</h3>
            <small class="text-muted">Agenda y seguimiento de consultas médicas</small>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <?php if ($rolCita === 'recepcionista'): ?>
                <?= $this->Html->link(
                    'Volver al inicio de recepción',
                    ['controller' => 'Recepcionista', 'action' => 'index'],
                    ['class' => 'btn btn-outline-secondary']
                ) ?>
            <?php endif; ?>
            <?= $this->Html->link('Nueva Cita', ['action' => 'add'], ['class' => 'btn btn-primary']) ?>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>DNI</th>
                        <th>Médico</th>
                        <th>Especialidad</th>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Tipo</th>
                        <th>Estado</th>
                        <th>Motivo Cancelación</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $hayCitas = false; ?>
                    <?php foreach ($listaCitas as $cita): ?>
                        <?php
                        $hayCitas = true;
                        $idCita = $cita?->id_cita ?? null;
                        $medicoObj = is_object($cita?->medico ?? null) ? $cita->medico : null;
                        $nombreMedico = $medicoObj
                            ? trim(($medicoObj->nombre ?? '') . ' ' . ($medicoObj->a_paterno ?? ''))
                            : '';
                        $especialidad = $medicoObj?->especialidade?->nombre_especialidad
                            ?? $medicoObj?->especialidade?->nombre
                            ?? $medicoObj?->especialidad?->nombre_especialidad
                            ?? $medicoObj?->especialidad?->nombre
                            ?? $medicoObj?->especialidades?->nombre_especialidad
                            ?? $medicoObj?->especialidades?->nombre
                            ?? '';
                        $motivoCancelacion = $cita?->motivo_cancelacion;
                        $motivoCancelacion = ($motivoCancelacion !== null && $motivoCancelacion !== '')
                            ? $motivoCancelacion
                            : '—';
                        ?>
                        <tr>
                            <td><?= h($idCita ?? '—') ?></td>
                            <td><?= h($cita?->dni ?? '—') ?></td>
                            <td><?= $nombreMedico !== '' ? h($nombreMedico) : 'Por asignar' ?></td>
                            <td><?= h($especialidad !== '' ? $especialidad : '—') ?></td>
                            <td><?= h($cita?->fecha_cita ?? '—') ?></td>
                            <td><?= h($cita?->hora_cita ?? '—') ?></td>
                            <td><?= h($cita?->tipo_consulta ?? '—') ?></td>
                            <td><?= h($cita?->estado ?? '—') ?></td>
                            <td><?= h($motivoCancelacion) ?></td>
                            <td class="text-end text-nowrap">
                                <?php if ($idCita !== null): ?>
                                    <?= $this->Html->link('Ver', ['action' => 'view', $idCita], ['class' => 'btn btn-sm btn-outline-secondary']) ?>
                                    <?= $this->Html->link('Editar', ['action' => 'edit', $idCita], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                                    <?= $this->Form->postLink(
                                        'Eliminar',
                                        ['action' => 'delete', $idCita],
                                        [
                                            'confirm' => '¿Eliminar cita?',
                                            'class' => 'btn btn-sm btn-outline-danger',
                                        ]
                                    ) ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$hayCitas): ?>
                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">No hay citas registradas.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
        <div class="text-muted small">
            <?= $this->Paginator->counter('Página {{page}} de {{pages}}, mostrando {{current}} de {{count}} total') ?>
        </div>
        <ul class="pagination pagination-sm mb-0">
            <?= $this->Paginator->prev('« Anterior', ['class' => 'page-link']) ?>
            <?= $this->Paginator->numbers(['class' => 'page-link']) ?>
            <?= $this->Paginator->next('Siguiente »', ['class' => 'page-link']) ?>
        </ul>
    </div>
</div>