<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Medico $medicoEntity
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $medicoEntity->id_medico],
                ['confirm' => __('Are you sure you want to delete # {0}?', $medicoEntity->id_medico), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Medico'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="medico form content">
            <?= $this->Form->create($medicoEntity) ?>
            <fieldset>
                <legend><?= __('Edit Medico') ?></legend>
                <?php
                    echo $this->Form->control('idusuario');
                    echo $this->Form->control('idespecialidad');
                    echo $this->Form->control('nombre');
                    echo $this->Form->control('a_paterno');
                    echo $this->Form->control('a_materno');
                    echo $this->Form->control('cmp');
                    echo $this->Form->control('telefono');
                    echo $this->Form->control('email');
                    echo $this->Form->control('fecha_contratacion', ['empty' => true]);
                    echo $this->Form->control('estado');
                    echo $this->Form->control('creado_en');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
