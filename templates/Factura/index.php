<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Factura> $factura
 */
?>
<div class="factura index content">
    <?= $this->Html->link(__('New Factura'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Factura') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id_factura') ?></th>
                    <th><?= $this->Paginator->sort('dni') ?></th>
                    <th><?= $this->Paginator->sort('idcita') ?></th>
                    <th><?= $this->Paginator->sort('numero_factura') ?></th>
                    <th><?= $this->Paginator->sort('tipo_comprobante') ?></th>
                    <th><?= $this->Paginator->sort('subtotal') ?></th>
                    <th><?= $this->Paginator->sort('igv') ?></th>
                    <th><?= $this->Paginator->sort('total') ?></th>
                    <th><?= $this->Paginator->sort('fecha_emision') ?></th>
                    <th><?= $this->Paginator->sort('estado_sunat') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($factura as $facturaEntity): ?>
                <tr>
                    <td><?= $this->Number->format($facturaEntity->id_factura) ?></td>
                    <td><?= h($facturaEntity->dni) ?></td>
                    <td><?= $facturaEntity->idcita === null ? '' : $this->Number->format($facturaEntity->idcita) ?></td>
                    <td><?= h($facturaEntity->numero_factura) ?></td>
                    <td><?= h($facturaEntity->tipo_comprobante) ?></td>
                    <td><?= $this->Number->format($facturaEntity->subtotal) ?></td>
                    <td><?= $this->Number->format($facturaEntity->igv) ?></td>
                    <td><?= $this->Number->format($facturaEntity->total) ?></td>
                    <td><?= h($facturaEntity->fecha_emision) ?></td>
                    <td><?= h($facturaEntity->estado_sunat) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $facturaEntity->id_factura]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $facturaEntity->id_factura]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $facturaEntity->id_factura],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $facturaEntity->id_factura),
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