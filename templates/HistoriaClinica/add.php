<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\HistoriaClinica $historiaClinica
 * @var array<string, string> $pacientes
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Historia Clinica'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="historiaClinica form content">
            <?= $this->Form->create($historiaClinica) ?>
            <fieldset>
                <legend><?= __('Add Historia Clinica') ?></legend>
                <?php
                    echo $this->Form->control('dni', ['options' => $pacientes]);
                    echo $this->Form->control('codigo_historia');
                    echo $this->Form->control('fecha_apertura');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
