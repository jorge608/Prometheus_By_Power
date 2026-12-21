<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Citum $cita
 * @var \App\Model\Entity\Paciente $paciente
 * @var \App\Model\Entity\FichasAtencion|null $ficha
 * @var \App\Model\Entity\RecetaMedica|null $receta
 * @var iterable $detalleReceta
 * @var \App\Model\Entity\OrdenExaman|null $orden
 * @var \App\Model\Entity\ResultadoLaboratorio|null $resultado
 * @var \App\Model\Entity\IndicacionProcedimiento|null $procedimiento
 */
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Mis documentos de atención</h2>
        <?= $this->Html->link('Volver al chat', ['action' => 'triajeChat', $cita->id_cita], ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php if ($ficha === null): ?>
        <div class="alert alert-info">La ficha de atención aún no ha sido creada por el médico.</div>
    <?php else: ?>
        <div class="card shadow-sm mb-4">
            <div class="card-header fw-semibold">Ficha de atención</div>
            <div class="card-body">
                <p><strong>Fecha:</strong> <?= h($ficha->fecha_hora) ?></p>
                <p><strong>Subjetivo:</strong> <?= h($ficha->subjetivo) ?></p>
                <p><strong>Objetivo:</strong> <?= h($ficha->objetivo) ?></p>
                <p><strong>Diagnóstico CIE-10:</strong> <?= h($ficha->diagnostico_cie10) ?></p>
                <p class="mb-0"><strong>Plan:</strong> <?= h($ficha->plan_trabajo ?: 'Sin plan registrado') ?></p>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($receta !== null): ?>
        <div class="card shadow-sm mb-4">
            <div class="card-header fw-semibold">Receta médica</div>
            <div class="card-body">
                <p><strong>Indicaciones:</strong> <?= h($receta->indicaciones_generales ?: 'Sin indicaciones generales') ?></p>
                <?php if (!empty($detalleReceta)): ?>
                    <ul class="mb-0">
                        <?php foreach ($detalleReceta as $detalle): ?>
                            <li>
                                <?= h($detalle->medicamento->nombre_comercial ?? 'Medicamento') ?> —
                                <?= h($detalle->dosis) ?>, <?= h($detalle->frecuencia) ?>,
                                <?= h($detalle->duracion_dias) ?> días
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($orden !== null): ?>
        <div class="card shadow-sm mb-4">
            <div class="card-header fw-semibold">Orden de examen #<?= h($orden->id_orden) ?></div>
            <div class="card-body">
                <p><strong>Estado:</strong> <?= h($orden->estado) ?></p>
                <p><strong>Observaciones:</strong> <?= h($orden->observaciones ?: 'Sin observaciones') ?></p>
                <?php if ($resultado !== null): ?>
                    <hr>
                    <p><strong>Resultado:</strong></p>
                    <pre style="white-space:pre-wrap;"><?= h($resultado->valores_resultado) ?></pre>
                    <?php if (!empty($resultado->archivo_pdf_path)): ?>
                        <p class="mb-0"><strong>Archivo:</strong> <?= h($resultado->archivo_pdf_path) ?></p>
                    <?php endif; ?>
                <?php else: ?>
                    <p class="text-muted mb-0">El laboratorio aún no ha registrado el resultado.</p>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($procedimiento !== null): ?>
        <div class="card shadow-sm mb-4">
            <div class="card-header fw-semibold">Indicación de procedimiento</div>
            <div class="card-body">
                <p><strong>Procedimiento:</strong> <?= h($procedimiento->nombre_procedimiento) ?></p>
                <p><strong>Indicaciones:</strong> <?= h($procedimiento->indicaciones) ?></p>
                <p class="mb-0"><strong>Estado:</strong> <?= h($procedimiento->estado) ?></p>
            </div>
        </div>
    <?php endif; ?>
</div>
