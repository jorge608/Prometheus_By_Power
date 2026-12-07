<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Triaje $triajeEntity
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Triaje'), ['action' => 'edit', $triajeEntity->id_triaje], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Triaje'), ['action' => 'delete', $triajeEntity->id_triaje], ['confirm' => __('Are you sure you want to delete # {0}?', $triajeEntity->id_triaje), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Triaje'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Triaje'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="triaje view content">
            <h3><?= h($triajeEntity->dni) ?></h3>
            <table>
                <tr>
                    <th><?= __('Dni') ?></th>
                    <td><?= h($triajeEntity->dni) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id Triaje') ?></th>
                    <td><?= $this->Number->format($triajeEntity->id_triaje) ?></td>
                </tr>
                <tr>
                    <th><?= __('Peso') ?></th>
                    <td><?= $this->Number->format($triajeEntity->peso) ?></td>
                </tr>
                <tr>
                    <th><?= __('Altura') ?></th>
                    <td><?= $this->Number->format($triajeEntity->altura) ?></td>
                </tr>
                <tr>
                    <th><?= __('Frecuencia Cardiaca') ?></th>
                    <td><?= $this->Number->format($triajeEntity->frecuencia_cardiaca) ?></td>
                </tr>
                <tr>
                    <th><?= __('Frecuencia Respiratoria') ?></th>
                    <td><?= $this->Number->format($triajeEntity->frecuencia_respiratoria) ?></td>
                </tr>
                <tr>
                    <th><?= __('Temperatura') ?></th>
                    <td><?= $this->Number->format($triajeEntity->temperatura) ?></td>
                </tr>
                <tr>
                    <th><?= __('Fecha Llegada') ?></th>
                    <td><?= h($triajeEntity->fecha_llegada) ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Observaciones') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($triajeEntity->observaciones)); ?>
                </blockquote>
            </div>
        </div>
    </div>
</div>