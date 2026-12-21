<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Pago $pago
 * @var array<string, string> $pacientes
 * @var array<int, string> $citas
 * @var array<int, string> $facturas
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $pago->id_pago],
                ['confirm' => __('Are you sure you want to delete # {0}?', $pago->id_pago), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Pagos'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="pagos form content">
            <?= $this->Form->create($pago) ?>
            <fieldset>
                <legend><?= __('Edit Pago') ?></legend>
                <?php
                    echo $this->Form->control('dni', ['options' => $pacientes]);
                    echo $this->Form->control('idcita', ['options' => $citas, 'empty' => true]);
                    echo $this->Form->control('monto_total');
                    echo $this->Form->control('metodo_pago');
                    echo $this->Form->control('estado_pago');
                    echo $this->Form->control('codigo_transaccion');
                    echo $this->Form->control('fecha_pago');
                    echo $this->Form->control('idfactura', ['options' => $facturas, 'empty' => true]);
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
