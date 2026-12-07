<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\OrdenExaman $ordenExaman
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Orden Examen'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="ordenExamen form content">
            <?= $this->Form->create($ordenExaman) ?>
            <fieldset>
                <legend><?= __('Add Orden Examan') ?></legend>
                <?php
                    echo $this->Form->control('idficha');
                    echo $this->Form->control('dni');
                    echo $this->Form->control('idmedico');
                    echo $this->Form->control('fecha_solicitud');
                    echo $this->Form->control('estado');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
