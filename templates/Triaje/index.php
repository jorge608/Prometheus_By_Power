<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Triaje> $triajes
 */
$this->assign('title', 'Triaje');
$listaTriajes = is_iterable($triajes ?? null) ? $triajes : [];
?>

<div class="container-fluid py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h3 class="mb-0">Triaje</h3>
            <small class="text-muted">Registro de signos vitales y llegada de pacientes</small>
        </div>
        <?= $this->Html->link('Nuevo Triaje', ['action' => 'add'], ['class' => 'btn btn-primary']) ?>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>DNI</th>
                        <th>Paciente</th>
                        <th>Fecha Llegada</th>
                        <th>Peso</th>
                        <th>Altura</th>
                        <th>Frec. Cardíaca</th>
                        <th>Frec. Respiratoria</th>
                        <th>Temperatura</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $hayRegistros = false; ?>
                    <?php foreach ($listaTriajes as $t): ?>
                        <?php
                        $hayRegistros = true;
                        $idTriaje = $t?->id_triaje ?? null;
                        $pacienteObj = is_object($t?->paciente ?? null) ? $t->paciente : null;
                        $nombrePaciente = $pacienteObj
                            ? trim(($pacienteObj->nombre ?? '') . ' ' . ($pacienteObj->a_paterno ?? '') . ' ' . ($pacienteObj->a_materno ?? ''))
                            : '';
                        ?>
                        <tr>
                            <td><?= h($idTriaje ?? '—') ?></td>
                            <td><?= h($t?->dni ?? '—') ?></td>
                            <td><?= $nombrePaciente !== '' ? h($nombrePaciente) : '—' ?></td>
                            <td><?= h($t?->fecha_llegada ?: '—') ?></td>
                            <td><?= h($t?->peso ?: '—') ?></td>
                            <td><?= h($t?->altura ?: '—') ?></td>
                            <td><?= h($t?->frecuencia_cardiaca ?: '—') ?></td>
                            <td><?= h($t?->frecuencia_respiratoria ?: '—') ?></td>
                            <td><?= h($t?->temperatura ?: '—') ?></td>
                            <td class="text-end text-nowrap">
                                <?php if ($idTriaje !== null): ?>
                                    <?= $this->Html->link('Ver', ['action' => 'view', $idTriaje], ['class' => 'btn btn-sm btn-outline-secondary']) ?>
                                    <?= $this->Html->link('Editar', ['action' => 'edit', $idTriaje], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                                    <?= $this->Form->postLink('Eliminar', ['action' => 'delete', $idTriaje], [
                                        'confirm' => '¿Eliminar triaje?',
                                        'class' => 'btn btn-sm btn-outline-danger',
                                    ]) ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$hayRegistros): ?>
                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">No hay registros de triaje.</td>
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