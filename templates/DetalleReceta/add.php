<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\DetalleRecetum $detalleRecetum
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Detalle Receta'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="detalleReceta form content">
            <?= $this->Form->create($detalleRecetum) ?>
            <fieldset>
                <legend><?= __('Add Detalle Recetum') ?></legend>
                <?php
                    echo $this->Form->control('idreceta');
                    echo $this->Form->control('idmedicamento');
                    echo $this->Form->control('dosis');
                    echo $this->Form->control('frecuencia');
                    echo $this->Form->control('duracion_dias');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
