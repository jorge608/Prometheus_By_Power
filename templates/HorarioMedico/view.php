<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\HorarioMedico $horarioMedico
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Horario Medico'), ['action' => 'edit', $horarioMedico->id_horario], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Horario Medico'), ['action' => 'delete', $horarioMedico->id_horario], ['confirm' => __('Are you sure you want to delete # {0}?', $horarioMedico->id_horario), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Horario Medico'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Horario Medico'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="horarioMedico view content">
            <h3><?= h($horarioMedico->dia_semana) ?></h3>
            <table>
                <tr>
                    <th><?= __('Dia Semana') ?></th>
                    <td><?= h($horarioMedico->dia_semana) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id Horario') ?></th>
                    <td><?= $this->Number->format($horarioMedico->id_horario) ?></td>
                </tr>
                <tr>
                    <th><?= __('Idmedico') ?></th>
                    <td><?= $this->Number->format($horarioMedico->idmedico) ?></td>
                </tr>
                <tr>
                    <th><?= __('Hora Inicio') ?></th>
                    <td><?= h($horarioMedico->hora_inicio) ?></td>
                </tr>
                <tr>
                    <th><?= __('Hora Fin') ?></th>
                    <td><?= h($horarioMedico->hora_fin) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>