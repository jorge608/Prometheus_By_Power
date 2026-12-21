<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Triaje $triaje
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Triaje'), ['action' => 'edit', $triaje->id_triaje], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Triaje'), ['action' => 'delete', $triaje->id_triaje], ['confirm' => __('Are you sure you want to delete # {0}?', $triaje->id_triaje), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Triaje'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Triaje'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="triaje view content">
            <h3><?= h($triaje->dni) ?></h3>
            <table>
                <tr>
                    <th><?= __('Dni') ?></th>
                    <td><?= h($triaje->dni) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id Triaje') ?></th>
                    <td><?= $this->Number->format($triaje->id_triaje) ?></td>
                </tr>
                <tr>
                    <th><?= __('Peso') ?></th>
                    <td><?= $this->Number->format($triaje->peso) ?></td>
                </tr>
                <tr>
                    <th><?= __('Altura') ?></th>
                    <td><?= $this->Number->format($triaje->altura) ?></td>
                </tr>
                <tr>
                    <th><?= __('Frecuencia Cardiaca') ?></th>
                    <td><?= $this->Number->format($triaje->frecuencia_cardiaca) ?></td>
                </tr>
                <tr>
                    <th><?= __('Frecuencia Respiratoria') ?></th>
                    <td><?= $this->Number->format($triaje->frecuencia_respiratoria) ?></td>
                </tr>
                <tr>
                    <th><?= __('Temperatura') ?></th>
                    <td><?= $this->Number->format($triaje->temperatura) ?></td>
                </tr>
                <tr>
                    <th><?= __('Fecha Llegada') ?></th>
                    <td><?= h($triaje->fecha_llegada) ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Observaciones') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($triaje->observaciones)); ?>
                </blockquote>
            </div>
        </div>
    </div>
</div>