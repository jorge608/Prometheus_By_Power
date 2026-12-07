<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\DetalleRecetum $detalleRecetum
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Detalle Recetum'), ['action' => 'edit', $detalleRecetum->id_detalle], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Detalle Recetum'), ['action' => 'delete', $detalleRecetum->id_detalle], ['confirm' => __('Are you sure you want to delete # {0}?', $detalleRecetum->id_detalle), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Detalle Receta'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Detalle Recetum'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="detalleReceta view content">
            <h3><?= h($detalleRecetum->dosis) ?></h3>
            <table>
                <tr>
                    <th><?= __('Dosis') ?></th>
                    <td><?= h($detalleRecetum->dosis) ?></td>
                </tr>
                <tr>
                    <th><?= __('Frecuencia') ?></th>
                    <td><?= h($detalleRecetum->frecuencia) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id Detalle') ?></th>
                    <td><?= $this->Number->format($detalleRecetum->id_detalle) ?></td>
                </tr>
                <tr>
                    <th><?= __('Idreceta') ?></th>
                    <td><?= $this->Number->format($detalleRecetum->idreceta) ?></td>
                </tr>
                <tr>
                    <th><?= __('Idmedicamento') ?></th>
                    <td><?= $this->Number->format($detalleRecetum->idmedicamento) ?></td>
                </tr>
                <tr>
                    <th><?= __('Duracion Dias') ?></th>
                    <td><?= $this->Number->format($detalleRecetum->duracion_dias) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>