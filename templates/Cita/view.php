<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Citum $citum
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Citum'), ['action' => 'edit', $citum->id_cita], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Citum'), ['action' => 'delete', $citum->id_cita], ['confirm' => __('Are you sure you want to delete # {0}?', $citum->id_cita), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Cita'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Citum'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="cita view content">
            <h3><?= h($citum->dni) ?></h3>
            <table>
                <tr>
                    <th><?= __('Dni') ?></th>
                    <td><?= h($citum->dni) ?></td>
                </tr>
                <tr>
                    <th><?= __('Tipo Consulta') ?></th>
                    <td><?= h($citum->tipo_consulta) ?></td>
                </tr>
                <tr>
                    <th><?= __('Estado') ?></th>
                    <td><?= h($citum->estado) ?></td>
                </tr>
                <tr>
                    <th><?= __('Motivo Cancelacion') ?></th>
                    <td><?= h($citum->motivo_cancelacion) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id Cita') ?></th>
                    <td><?= $this->Number->format($citum->id_cita) ?></td>
                </tr>
                <tr>
                    <th><?= __('Idmedico') ?></th>
                    <td><?= $this->Number->format($citum->idmedico) ?></td>
                </tr>
                <tr>
                    <th><?= __('Fecha Cita') ?></th>
                    <td><?= h($citum->fecha_cita) ?></td>
                </tr>
                <tr>
                    <th><?= __('Hora Cita') ?></th>
                    <td><?= h($citum->hora_cita) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>