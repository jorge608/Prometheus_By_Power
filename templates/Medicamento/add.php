<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Medicamento $medicamentoEntity
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Medicamento'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="medicamento form content">
            <?= $this->Form->create($medicamentoEntity) ?>
            <fieldset>
                <legend><?= __('Add Medicamento') ?></legend>
                <?php
                    echo $this->Form->control('nombre_comercial');
                    echo $this->Form->control('principio_activo');
                    echo $this->Form->control('presentacion');
                    echo $this->Form->control('stock');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
