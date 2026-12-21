<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Factura $facturaEntity
 * @var array<string, string> $pacientes
 * @var array<int, string> $citas
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $facturaEntity->id_factura],
                ['confirm' => __('Are you sure you want to delete # {0}?', $facturaEntity->id_factura), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Factura'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="factura form content">
            <?= $this->Form->create($facturaEntity) ?>
            <fieldset>
                <legend><?= __('Edit Factura') ?></legend>
                <?php
                    echo $this->Form->control('dni', ['options' => $pacientes]);
                    echo $this->Form->control('idcita', ['options' => $citas, 'empty' => true]);
                    echo $this->Form->control('numero_factura');
                    echo $this->Form->control('tipo_comprobante');
                    echo $this->Form->control('subtotal');
                    echo $this->Form->control('igv');
                    echo $this->Form->control('total');
                    echo $this->Form->control('fecha_emision');
                    echo $this->Form->control('estado_sunat');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
