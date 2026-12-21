<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\DetalleFactura $detalleFacturaEntity
 * @var array<int, string> $facturas
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $detalleFacturaEntity->id_detalle_fact],
                ['confirm' => __('Are you sure you want to delete # {0}?', $detalleFacturaEntity->id_detalle_fact), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Detalle Factura'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="detalleFactura form content">
            <?= $this->Form->create($detalleFacturaEntity) ?>
            <fieldset>
                <legend><?= __('Edit Detalle Factura') ?></legend>
                <?php
                    echo $this->Form->control('idfactura', ['options' => $facturas]);
                    echo $this->Form->control('concepto');
                    echo $this->Form->control('cantidad');
                    echo $this->Form->control('precio_unitario');
                    echo $this->Form->control('subtotal_linea');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
