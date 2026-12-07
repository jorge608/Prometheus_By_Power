<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Servicio $servicioEntity
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $servicioEntity->id_servicio],
                ['confirm' => __('Are you sure you want to delete # {0}?', $servicioEntity->id_servicio), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Servicio'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="servicio form content">
            <?= $this->Form->create($servicioEntity) ?>
            <fieldset>
                <legend><?= __('Edit Servicio') ?></legend>
                <?php
                    echo $this->Form->control('nombre_servicio');
                    echo $this->Form->control('precio_base');
                    echo $this->Form->control('tipo');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
