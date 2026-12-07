<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Servicio $servicioEntity
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Servicio'), ['action' => 'edit', $servicioEntity->id_servicio], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Servicio'), ['action' => 'delete', $servicioEntity->id_servicio], ['confirm' => __('Are you sure you want to delete # {0}?', $servicioEntity->id_servicio), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Servicio'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Servicio'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="servicio view content">
            <h3><?= h($servicioEntity->nombre_servicio) ?></h3>
            <table>
                <tr>
                    <th><?= __('Nombre Servicio') ?></th>
                    <td><?= h($servicioEntity->nombre_servicio) ?></td>
                </tr>
                <tr>
                    <th><?= __('Tipo') ?></th>
                    <td><?= h($servicioEntity->tipo) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id Servicio') ?></th>
                    <td><?= $this->Number->format($servicioEntity->id_servicio) ?></td>
                </tr>
                <tr>
                    <th><?= __('Precio Base') ?></th>
                    <td><?= $this->Number->format($servicioEntity->precio_base) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>