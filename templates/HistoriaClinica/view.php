<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\HistoriaClinica $historiaClinica
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Historia Clinica'), ['action' => 'edit', $historiaClinica->id_historia], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Historia Clinica'), ['action' => 'delete', $historiaClinica->id_historia], ['confirm' => __('Are you sure you want to delete # {0}?', $historiaClinica->id_historia), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Historia Clinica'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Historia Clinica'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="historiaClinica view content">
            <h3><?= h($historiaClinica->dni) ?></h3>
            <table>
                <tr>
                    <th><?= __('Dni') ?></th>
                    <td><?= h($historiaClinica->dni) ?></td>
                </tr>
                <tr>
                    <th><?= __('Codigo Historia') ?></th>
                    <td><?= h($historiaClinica->codigo_historia) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id Historia') ?></th>
                    <td><?= $this->Number->format($historiaClinica->id_historia) ?></td>
                </tr>
                <tr>
                    <th><?= __('Fecha Apertura') ?></th>
                    <td><?= h($historiaClinica->fecha_apertura) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>