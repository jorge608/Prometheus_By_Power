<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Citum $cita
 * @var \App\Model\Entity\Factura|null $factura
 * @var \App\Model\Entity\Pago|null $pago
 * @var \App\Model\Entity\Servicio|null $servicio
 * @var float $total
 */
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Factura y pago</h2>
        <?= $this->Html->link('Volver', ['action' => 'index'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <p><strong>Paciente:</strong> <?= h($cita->paciente->nombre ?? '') ?> <?= h($cita->paciente->a_paterno ?? '') ?></p>
            <p><strong>DNI:</strong> <?= h($cita->dni) ?></p>
            <p><strong>Servicio:</strong> <?= h($servicio?->nombre_servicio ?? 'Consulta médica') ?></p>
            <p class="mb-0"><strong>Total:</strong> S/ <?= h(number_format($total, 2, '.', '')) ?></p>
        </div>
    </div>

    <?php if ($factura !== null && $pago !== null): ?>
        <div class="alert alert-success">
            Factura <?= h($factura->numero_factura) ?> y pago completado.
        </div>
    <?php else: ?>
        <?= $this->Form->create(null) ?>
        <?= $this->Form->control('metodo_pago', [
            'label' => 'Método de pago',
            'type' => 'select',
            'options' => [
                '' => 'Selecciona',
                'Efectivo' => 'Efectivo',
                'Tarjeta Credito/Debito' => 'Tarjeta Crédito/Débito',
                'Transferencia' => 'Transferencia',
                'Yape/Plin' => 'Yape/Plin',
            ],
            'required' => true,
        ]) ?>
        <?= $this->Form->button('Generar factura y registrar pago', [
            'class' => 'btn btn-success',
            'type' => 'submit',
        ]) ?>
        <?= $this->Form->end() ?>
    <?php endif; ?>
</div>
