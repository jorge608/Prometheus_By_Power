<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\FichasAtencion $fichasAtencionEntity
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Fichas Atencion'), ['action' => 'edit', $fichasAtencionEntity->id_ficha], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Fichas Atencion'), ['action' => 'delete', $fichasAtencionEntity->id_ficha], ['confirm' => __('Are you sure you want to delete # {0}?', $fichasAtencionEntity->id_ficha), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Fichas Atencion'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Fichas Atencion'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="fichasAtencion view content">
            <h3><?= h($fichasAtencionEntity->diagnostico_cie10) ?></h3>
            <table>
                <tr>
                    <th><?= __('Diagnostico Cie10') ?></th>
                    <td><?= h($fichasAtencionEntity->diagnostico_cie10) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id Ficha') ?></th>
                    <td><?= $this->Number->format($fichasAtencionEntity->id_ficha) ?></td>
                </tr>
                <tr>
                    <th><?= __('Idhistoria') ?></th>
                    <td><?= $this->Number->format($fichasAtencionEntity->idhistoria) ?></td>
                </tr>
                <tr>
                    <th><?= __('Idmedico') ?></th>
                    <td><?= $this->Number->format($fichasAtencionEntity->idmedico) ?></td>
                </tr>
                <tr>
                    <th><?= __('Idcita') ?></th>
                    <td><?= $fichasAtencionEntity->idcita === null ? '' : $this->Number->format($fichasAtencionEntity->idcita) ?></td>
                </tr>
                <tr>
                    <th><?= __('Idtriaje') ?></th>
                    <td><?= $fichasAtencionEntity->idtriaje === null ? '' : $this->Number->format($fichasAtencionEntity->idtriaje) ?></td>
                </tr>
                <tr>
                    <th><?= __('Fecha Hora') ?></th>
                    <td><?= h($fichasAtencionEntity->fecha_hora) ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Subjetivo') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($fichasAtencionEntity->subjetivo)); ?>
                </blockquote>
            </div>
            <div class="text">
                <strong><?= __('Objetivo') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($fichasAtencionEntity->objetivo)); ?>
                </blockquote>
            </div>
            <div class="text">
                <strong><?= __('Plan Trabajo') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($fichasAtencionEntity->plan_trabajo)); ?>
                </blockquote>
            </div>
        </div>
    </div>
</div>