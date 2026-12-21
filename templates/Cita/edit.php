<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Citum $cita
 * @var array<string, string> $pacientes
 * @var array<int, string> $medicos
 */

$estados = [
    'Reservada' => 'Reservada',
    'Confirmada' => 'Confirmada',
    'Atendida' => 'Atendida',
    'Cancelada' => 'Cancelada',
    'No Asistio' => 'No Asistio',
];
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $cita->id_cita],
                ['confirm' => __('Are you sure you want to delete # {0}?', $cita->id_cita), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Cita'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="cita form content">
            <?= $this->Form->create($cita) ?>
            <fieldset>
                <legend><?= __('Edit Citum') ?></legend>
                <?php
                    echo $this->Form->control('dni', ['options' => $pacientes]);
                    echo $this->Form->control('idmedico', ['options' => $medicos]);
                    echo $this->Form->control('fecha_cita');
                    echo $this->Form->control('hora_cita');
                    echo $this->Form->control('tipo_consulta');
                    echo $this->Form->control('estado', [
                        'type' => 'select',
                        'options' => $estados,
                        'empty' => false,
                        'value' => in_array($cita->estado, array_keys($estados), true) ? $cita->estado : 'Reservada',
                    ]);
                    echo $this->Form->control('motivo_cancelacion');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>