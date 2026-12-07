<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\RecetaMedica $recetaMedicaEntity
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Receta Medica'), ['action' => 'edit', $recetaMedicaEntity->id_receta], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Receta Medica'), ['action' => 'delete', $recetaMedicaEntity->id_receta], ['confirm' => __('Are you sure you want to delete # {0}?', $recetaMedicaEntity->id_receta), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Receta Medica'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Receta Medica'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="recetaMedica view content">
            <h3><?= h($recetaMedicaEntity->dni) ?></h3>
            <table>
                <tr>
                    <th><?= __('Dni') ?></th>
                    <td><?= h($recetaMedicaEntity->dni) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id Receta') ?></th>
                    <td><?= $this->Number->format($recetaMedicaEntity->id_receta) ?></td>
                </tr>
                <tr>
                    <th><?= __('Idficha') ?></th>
                    <td><?= $this->Number->format($recetaMedicaEntity->idficha) ?></td>
                </tr>
                <tr>
                    <th><?= __('Idmedico') ?></th>
                    <td><?= $this->Number->format($recetaMedicaEntity->idmedico) ?></td>
                </tr>
                <tr>
                    <th><?= __('Fecha Emision') ?></th>
                    <td><?= h($recetaMedicaEntity->fecha_emision) ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Indicaciones Generales') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($recetaMedicaEntity->indicaciones_generales)); ?>
                </blockquote>
            </div>
        </div>
    </div>
</div>