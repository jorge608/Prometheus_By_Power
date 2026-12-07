<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\OrdenExaman $ordenExaman
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Orden Examan'), ['action' => 'edit', $ordenExaman->id_orden], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Orden Examan'), ['action' => 'delete', $ordenExaman->id_orden], ['confirm' => __('Are you sure you want to delete # {0}?', $ordenExaman->id_orden), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Orden Examen'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Orden Examan'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="ordenExamen view content">
            <h3><?= h($ordenExaman->dni) ?></h3>
            <table>
                <tr>
                    <th><?= __('Dni') ?></th>
                    <td><?= h($ordenExaman->dni) ?></td>
                </tr>
                <tr>
                    <th><?= __('Estado') ?></th>
                    <td><?= h($ordenExaman->estado) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id Orden') ?></th>
                    <td><?= $this->Number->format($ordenExaman->id_orden) ?></td>
                </tr>
                <tr>
                    <th><?= __('Idficha') ?></th>
                    <td><?= $this->Number->format($ordenExaman->idficha) ?></td>
                </tr>
                <tr>
                    <th><?= __('Idmedico') ?></th>
                    <td><?= $this->Number->format($ordenExaman->idmedico) ?></td>
                </tr>
                <tr>
                    <th><?= __('Fecha Solicitud') ?></th>
                    <td><?= h($ordenExaman->fecha_solicitud) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>