<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Triaje $triaje
 * @var array<string, string> $pacientes
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Triaje'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="triaje form content">
            <?= $this->Form->create($triaje) ?>
            <fieldset>
                <legend><?= __('Add Triaje') ?></legend>
                <?php
                    echo $this->Form->control('dni', ['options' => $pacientes]);
                    echo $this->Form->control('fecha_llegada');
                    echo $this->Form->control('peso');
                    echo $this->Form->control('altura');
                    echo $this->Form->control('frecuencia_cardiaca');
                    echo $this->Form->control('frecuencia_respiratoria');
                    echo $this->Form->control('temperatura');
                    echo $this->Form->control('observaciones');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
