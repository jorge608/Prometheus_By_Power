<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\HorarioMedico $horarioMedico
 * @var array<int, string> $medicos
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $horarioMedico->id_horario],
                ['confirm' => __('Are you sure you want to delete # {0}?', $horarioMedico->id_horario), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Horario Medico'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="horarioMedico form content">
            <?= $this->Form->create($horarioMedico) ?>
            <fieldset>
                <legend><?= __('Edit Horario Medico') ?></legend>
                <?php
                    echo $this->Form->control('idmedico', ['options' => $medicos]);
                    echo $this->Form->control('dia_semana');
                    echo $this->Form->control('hora_inicio');
                    echo $this->Form->control('hora_fin');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
