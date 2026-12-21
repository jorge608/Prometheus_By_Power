<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\HistoriaClinica> $historiaClinica
 */
$this->assign('title', 'Historia Clínica');
$listaHistorias = is_iterable($historiaClinica ?? null) ? $historiaClinica : [];
?>

<div class="container-fluid py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h3 class="mb-0">Historia Clínica</h3>
            <small class="text-muted">Expedientes clínicos y apertura por paciente</small>
        </div>
        <?= $this->Html->link('Nueva Historia Clínica', ['action' => 'add'], ['class' => 'btn btn-primary']) ?>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>DNI</th>
                        <th>Paciente</th>
                        <th>Código Historia</th>
                        <th>Fecha Apertura</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $hayRegistros = false; ?>
                    <?php foreach ($listaHistorias as $h): ?>
                        <?php
                        $hayRegistros = true;
                        $idHistoria = $h?->id_historia ?? null;
                        $pacienteObj = is_object($h?->paciente ?? null) ? $h->paciente : null;
                        $nombrePaciente = $pacienteObj
                            ? trim(($pacienteObj->nombre ?? '') . ' ' . ($pacienteObj->a_paterno ?? '') . ' ' . ($pacienteObj->a_materno ?? ''))
                            : '';
                        ?>
                        <tr>
                            <td><?= h($idHistoria ?? '—') ?></td>
                            <td><?= h($h?->dni ?? '—') ?></td>
                            <td><?= $nombrePaciente !== '' ? h($nombrePaciente) : '—' ?></td>
                            <td><?= h($h?->codigo_historia ?: '—') ?></td>
                            <td><?= h($h?->fecha_apertura ?: '—') ?></td>
                            <td class="text-end text-nowrap">
                                <?php if ($idHistoria !== null): ?>
                                    <?= $this->Html->link('Ver', ['action' => 'view', $idHistoria], ['class' => 'btn btn-sm btn-outline-secondary']) ?>
                                    <?= $this->Html->link('Editar', ['action' => 'edit', $idHistoria], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                                    <?= $this->Form->postLink('Eliminar', ['action' => 'delete', $idHistoria], [
                                        'confirm' => '¿Eliminar historia clínica?',
                                        'class' => 'btn btn-sm btn-outline-danger',
                                    ]) ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$hayRegistros): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">No hay historias clínicas registradas.</td>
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