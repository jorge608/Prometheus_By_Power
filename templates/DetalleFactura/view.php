<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\DetalleFactura $detalleFacturaEntity
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Detalle Factura'), ['action' => 'edit', $detalleFacturaEntity->id_detalle_fact], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Detalle Factura'), ['action' => 'delete', $detalleFacturaEntity->id_detalle_fact], ['confirm' => __('Are you sure you want to delete # {0}?', $detalleFacturaEntity->id_detalle_fact), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Detalle Factura'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Detalle Factura'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="detalleFactura view content">
            <h3><?= h($detalleFacturaEntity->concepto) ?></h3>
            <table>
                <tr>
                    <th><?= __('Concepto') ?></th>
                    <td><?= h($detalleFacturaEntity->concepto) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id Detalle Fact') ?></th>
                    <td><?= $this->Number->format($detalleFacturaEntity->id_detalle_fact) ?></td>
                </tr>
                <tr>
                    <th><?= __('Idfactura') ?></th>
                    <td><?= $this->Number->format($detalleFacturaEntity->idfactura) ?></td>
                </tr>
                <tr>
                    <th><?= __('Cantidad') ?></th>
                    <td><?= $this->Number->format($detalleFacturaEntity->cantidad) ?></td>
                </tr>
                <tr>
                    <th><?= __('Precio Unitario') ?></th>
                    <td><?= $this->Number->format($detalleFacturaEntity->precio_unitario) ?></td>
                </tr>
                <tr>
                    <th><?= __('Subtotal Linea') ?></th>
                    <td><?= $this->Number->format($detalleFacturaEntity->subtotal_linea) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>