<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\RecetaMedica $recetaMedicaEntity
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $recetaMedicaEntity->id_receta],
                ['confirm' => __('Are you sure you want to delete # {0}?', $recetaMedicaEntity->id_receta), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Receta Medica'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="recetaMedica form content">
            <?= $this->Form->create($recetaMedicaEntity) ?>
            <fieldset>
                <legend><?= __('Edit Receta Medica') ?></legend>
                <?php
                    echo $this->Form->control('idficha');
                    echo $this->Form->control('dni');
                    echo $this->Form->control('idmedico');
                    echo $this->Form->control('fecha_emision');
                    echo $this->Form->control('indicaciones_generales');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
