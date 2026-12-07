<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Pago> $pagos
 */
?>
<div class="pagos index content">
    <?= $this->Html->link(__('New Pago'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Pagos') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id_pago') ?></th>
                    <th><?= $this->Paginator->sort('dni') ?></th>
                    <th><?= $this->Paginator->sort('idcita') ?></th>
                    <th><?= $this->Paginator->sort('monto_total') ?></th>
                    <th><?= $this->Paginator->sort('metodo_pago') ?></th>
                    <th><?= $this->Paginator->sort('estado_pago') ?></th>
                    <th><?= $this->Paginator->sort('codigo_transaccion') ?></th>
                    <th><?= $this->Paginator->sort('fecha_pago') ?></th>
                    <th><?= $this->Paginator->sort('idfactura') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pagos as $pago): ?>
                <tr>
                    <td><?= $this->Number->format($pago->id_pago) ?></td>
                    <td><?= h($pago->dni) ?></td>
                    <td><?= $pago->idcita === null ? '' : $this->Number->format($pago->idcita) ?></td>
                    <td><?= $this->Number->format($pago->monto_total) ?></td>
                    <td><?= h($pago->metodo_pago) ?></td>
                    <td><?= h($pago->estado_pago) ?></td>
                    <td><?= h($pago->codigo_transaccion) ?></td>
                    <td><?= h($pago->fecha_pago) ?></td>
                    <td><?= $pago->idfactura === null ? '' : $this->Number->format($pago->idfactura) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $pago->id_pago]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $pago->id_pago]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $pago->id_pago],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $pago->id_pago),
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