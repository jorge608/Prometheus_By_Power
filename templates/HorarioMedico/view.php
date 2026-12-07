<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\HorarioMedico $horarioMedicoEntity
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Horario Medico'), ['action' => 'edit', $horarioMedicoEntity->id_horario], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Horario Medico'), ['action' => 'delete', $horarioMedicoEntity->id_horario], ['confirm' => __('Are you sure you want to delete # {0}?', $horarioMedicoEntity->id_horario), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Horario Medico'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Horario Medico'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="horarioMedico view content">
            <h3><?= h($horarioMedicoEntity->dia_semana) ?></h3>
            <table>
                <tr>
                    <th><?= __('Dia Semana') ?></th>
                    <td><?= h($horarioMedicoEntity->dia_semana) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id Horario') ?></th>
                    <td><?= $this->Number->format($horarioMedicoEntity->id_horario) ?></td>
                </tr>
                <tr>
                    <th><?= __('Idmedico') ?></th>
                    <td><?= $this->Number->format($horarioMedicoEntity->idmedico) ?></td>
                </tr>
                <tr>
                    <th><?= __('Hora Inicio') ?></th>
                    <td><?= h($horarioMedicoEntity->hora_inicio) ?></td>
                </tr>
                <tr>
                    <th><?= __('Hora Fin') ?></th>
                    <td><?= h($horarioMedicoEntity->hora_fin) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>