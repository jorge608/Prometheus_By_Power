<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\OrdenExaman $orden
 * @var \App\Model\Entity\Citum|null $cita
 * @var \App\Model\Entity\TipoExaman|null $tipoExamen
 */
?>

<div class="container py-4">
    <h2 class="mb-4">Registrar resultado · Orden #<?= h($orden->id_orden) ?></h2>
    <?php if ($tipoExamen !== null): ?>
        <p><strong>Examen:</strong> <?= h($tipoExamen->nombre_examen) ?></p>
    <?php endif; ?>
    <?php if ($cita !== null): ?>
        <p><strong>Paciente:</strong> <?= h($cita->paciente->nombre ?? '') ?> <?= h($cita->paciente->a_paterno ?? '') ?></p>
    <?php endif; ?>

    <?= $this->Form->create(null) ?>
    <?= $this->Form->control('valores_resultado', [
        'label' => 'Valores y resultados',
        'type' => 'textarea',
        'rows' => 8,
        'required' => true,
    ]) ?>
    <?= $this->Form->control('archivo_pdf_path', [
        'label' => 'Ruta del archivo PDF (opcional)',
    ]) ?>
    <?= $this->Form->button('Guardar resultado', ['class' => 'btn btn-success', 'type' => 'submit']) ?>
    <?= $this->Form->end() ?>
</div>
