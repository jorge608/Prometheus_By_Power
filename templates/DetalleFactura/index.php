<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\DetalleFactura> $detalleFactura
 */
?>
<div class="detalleFactura index content">
    <?= $this->Html->link(__('New Detalle Factura'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Detalle Factura') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id_detalle_fact') ?></th>
                    <th><?= $this->Paginator->sort('idfactura') ?></th>
                    <th><?= $this->Paginator->sort('concepto') ?></th>
                    <th><?= $this->Paginator->sort('cantidad') ?></th>
                    <th><?= $this->Paginator->sort('precio_unitario') ?></th>
                    <th><?= $this->Paginator->sort('subtotal_linea') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($detalleFactura as $detalleFacturaEntity): ?>
                <tr>
                    <td><?= $this->Number->format($detalleFacturaEntity->id_detalle_fact) ?></td>
                    <td><?= $this->Number->format($detalleFacturaEntity->idfactura) ?></td>
                    <td><?= h($detalleFacturaEntity->concepto) ?></td>
                    <td><?= $this->Number->format($detalleFacturaEntity->cantidad) ?></td>
                    <td><?= $this->Number->format($detalleFacturaEntity->precio_unitario) ?></td>
                    <td><?= $this->Number->format($detalleFacturaEntity->subtotal_linea) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $detalleFacturaEntity->id_detalle_fact]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $detalleFacturaEntity->id_detalle_fact]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $detalleFacturaEntity->id_detalle_fact],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $detalleFacturaEntity->id_detalle_fact),
                            ]
                        ) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
    </div>
</div>