<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Citum $cita
 * @var \App\Model\Entity\FichasAtencion|null $ficha
 * @var iterable $ordenes
 * @var iterable $resultados
 */
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Revisión de resultados</h2>
        <?= $this->Html->link('Volver', ['action' => 'index'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php if ($ficha === null): ?>
        <div class="alert alert-warning">No existe ficha de atención para esta cita.</div>
    <?php else: ?>
        <div class="card shadow-sm mb-4">
            <div class="card-header fw-semibold">Ficha de atención</div>
            <div class="card-body">
                <p><strong>Diagnóstico:</strong> <?= h($ficha->diagnostico_cie10) ?></p>
                <p><strong>Plan:</strong> <?= h($ficha->plan_trabajo ?: 'Sin plan registrado') ?></p>
            </div>
        </div>
    <?php endif; ?>

    <?php if (empty($resultados)): ?>
        <div class="alert alert-info">Aún no existen resultados registrados.</div>
    <?php else: ?>
        <?php foreach ($resultados as $resultado): ?>
            <div class="card shadow-sm mb-3">
                <div class="card-header fw-semibold">
                    Resultado de orden #<?= h($resultado->idorden) ?>
                </div>
                <div class="card-body">
                    <pre class="mb-2" style="white-space:pre-wrap;"><?= h($resultado->valores_resultado) ?></pre>
                    <?php if (!empty($resultado->archivo_pdf_path)): ?>
                        <p class="mb-0"><strong>Archivo:</strong> <?= h($resultado->archivo_pdf_path) ?></p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <?= $this->Form->create(null) ?>
    <?= $this->Form->control('requiere_consulta', [
        'label' => '¿Requiere otra consulta?',
        'type' => 'select',
        'options' => ['no' => 'No', 'si' => 'Sí'],
        'required' => true,
    ]) ?>
    <?= $this->Form->button('Registrar revisión', ['class' => 'btn btn-primary', 'type' => 'submit']) ?>
    <?= $this->Form->end() ?>
</div>
