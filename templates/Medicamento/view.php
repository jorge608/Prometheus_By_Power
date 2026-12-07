<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Medicamento $medicamentoEntity
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Medicamento'), ['action' => 'edit', $medicamentoEntity->id_medicamento], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Medicamento'), ['action' => 'delete', $medicamentoEntity->id_medicamento], ['confirm' => __('Are you sure you want to delete # {0}?', $medicamentoEntity->id_medicamento), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Medicamento'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Medicamento'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="medicamento view content">
            <h3><?= h($medicamentoEntity->nombre_comercial) ?></h3>
            <table>
                <tr>
                    <th><?= __('Nombre Comercial') ?></th>
                    <td><?= h($medicamentoEntity->nombre_comercial) ?></td>
                </tr>
                <tr>
                    <th><?= __('Principio Activo') ?></th>
                    <td><?= h($medicamentoEntity->principio_activo) ?></td>
                </tr>
                <tr>
                    <th><?= __('Presentacion') ?></th>
                    <td><?= h($medicamentoEntity->presentacion) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id Medicamento') ?></th>
                    <td><?= $this->Number->format($medicamentoEntity->id_medicamento) ?></td>
                </tr>
                <tr>
                    <th><?= __('Stock') ?></th>
                    <td><?= $this->Number->format($medicamentoEntity->stock) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>