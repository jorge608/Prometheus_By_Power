<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Especialidade $especialidade
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $especialidade->id_especialidad],
                ['confirm' => __('Are you sure you want to delete # {0}?', $especialidade->id_especialidad), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Especialidades'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="especialidades form content">
            <?= $this->Form->create($especialidade) ?>
            <fieldset>
                <legend><?= __('Edit Especialidade') ?></legend>
                <?php
                    echo $this->Form->control('nombre_especialidad');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
