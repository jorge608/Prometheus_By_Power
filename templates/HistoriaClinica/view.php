<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\HistoriaClinica $historiaClinicaEntity
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Historia Clinica'), ['action' => 'edit', $historiaClinicaEntity->id_historia], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Historia Clinica'), ['action' => 'delete', $historiaClinicaEntity->id_historia], ['confirm' => __('Are you sure you want to delete # {0}?', $historiaClinicaEntity->id_historia), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Historia Clinica'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Historia Clinica'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="historiaClinica view content">
            <h3><?= h($historiaClinicaEntity->dni) ?></h3>
            <table>
                <tr>
                    <th><?= __('Dni') ?></th>
                    <td><?= h($historiaClinicaEntity->dni) ?></td>
                </tr>
                <tr>
                    <th><?= __('Codigo Historia') ?></th>
                    <td><?= h($historiaClinicaEntity->codigo_historia) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id Historia') ?></th>
                    <td><?= $this->Number->format($historiaClinicaEntity->id_historia) ?></td>
                </tr>
                <tr>
                    <th><?= __('Fecha Apertura') ?></th>
                    <td><?= h($historiaClinicaEntity->fecha_apertura) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>