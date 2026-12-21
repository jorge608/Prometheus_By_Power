<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\HorarioMedico> $horarioMedico
 */
$this->assign('title', 'Horario Médico');
$filas = is_iterable($horarioMedico ?? null) ? $horarioMedico : [];
?>

<div class="container-fluid py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h3 class="mb-0">Horario Médico</h3>
            <small class="text-muted">Turnos y disponibilidad por médico</small>
        </div>
        <?= $this->Html->link('Nuevo Horario', ['action' => 'add'], ['class' => 'btn btn-primary']) ?>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th><?= $this->Paginator->sort('id_horario', 'ID') ?></th>
                        <th><?= $this->Paginator->sort('idmedico', 'Médico') ?></th>
                        <th><?= $this->Paginator->sort('dia_semana', 'Día') ?></th>
                        <th><?= $this->Paginator->sort('hora_inicio', 'Hora Inicio') ?></th>
                        <th><?= $this->Paginator->sort('hora_fin', 'Hora Fin') ?></th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $hayRegistros = false; ?>
                    <?php foreach ($filas as $h): ?>
                        <?php
                        $hayRegistros = true;
                        $nombreMedico = is_object($h->medico ?? null)
                            ? trim(($h->medico->nombre ?? '') . ' ' . ($h->medico->a_paterno ?? ''))
                            : '';
                        ?>
                        <tr>
                            <td><?= h($h->id_horario ?? '') ?></td>
                            <td>
                                <?= $nombreMedico !== '' ? h($nombreMedico) : 'Médico #' . (int)($h->idmedico ?? 0) ?>
                            </td>
                            <td><?= h($h->dia_semana ?? '—') ?></td>
                            <td><?= h($h->hora_inicio ?? '—') ?></td>
                            <td><?= h($h->hora_fin ?? '—') ?></td>
                            <td class="text-end text-nowrap">
                                <?= $this->Html->link('Ver', ['action' => 'view', $h->id_horario], ['class' => 'btn btn-sm btn-outline-secondary']) ?>
                                <?= $this->Html->link('Editar', ['action' => 'edit', $h->id_horario], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                                <?= $this->Form->postLink(
                                    'Eliminar',
                                    ['action' => 'delete', $h->id_horario],
                                    [
                                        'confirm' => '¿Eliminar este horario?',
                                        'class' => 'btn btn-sm btn-outline-danger',
                                    ]
                                ) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$hayRegistros): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">No hay horarios médicos registrados.</td>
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
            <?= $this->Paginator->prev('« Anterior') ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next('Siguiente »') ?>
        </ul>
    </div>
</div>