<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\DetalleRecetum> $detalleReceta
 */
?>
<div class="detalleReceta index content">
    <?= $this->Html->link(__('New Detalle Recetum'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Detalle Receta') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id_detalle') ?></th>
                    <th><?= $this->Paginator->sort('idreceta') ?></th>
                    <th><?= $this->Paginator->sort('idmedicamento') ?></th>
                    <th><?= $this->Paginator->sort('dosis') ?></th>
                    <th><?= $this->Paginator->sort('frecuencia') ?></th>
                    <th><?= $this->Paginator->sort('duracion_dias') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($detalleReceta as $detalleRecetum): ?>
                <tr>
                    <td><?= $this->Number->format($detalleRecetum->id_detalle) ?></td>
                    <td><?= $this->Number->format($detalleRecetum->idreceta) ?></td>
                    <td><?= $this->Number->format($detalleRecetum->idmedicamento) ?></td>
                    <td><?= h($detalleRecetum->dosis) ?></td>
                    <td><?= h($detalleRecetum->frecuencia) ?></td>
                    <td><?= $this->Number->format($detalleRecetum->duracion_dias) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $detalleRecetum->id_detalle]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $detalleRecetum->id_detalle]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $detalleRecetum->id_detalle],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $detalleRecetum->id_detalle),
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