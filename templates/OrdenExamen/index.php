<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\OrdenExaman> $ordenExamen
 */
?>
<div class="ordenExamen index content">
    <?= $this->Html->link(__('New Orden Examan'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Orden Examen') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id_orden') ?></th>
                    <th><?= $this->Paginator->sort('idficha') ?></th>
                    <th><?= $this->Paginator->sort('dni') ?></th>
                    <th><?= $this->Paginator->sort('idmedico') ?></th>
                    <th><?= $this->Paginator->sort('fecha_solicitud') ?></th>
                    <th><?= $this->Paginator->sort('estado') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ordenExamen as $ordenExaman): ?>
                <tr>
                    <td><?= $this->Number->format($ordenExaman->id_orden) ?></td>
                    <td><?= $this->Number->format($ordenExaman->idficha) ?></td>
                    <td><?= h($ordenExaman->dni) ?></td>
                    <td><?= $this->Number->format($ordenExaman->idmedico) ?></td>
                    <td><?= h($ordenExaman->fecha_solicitud) ?></td>
                    <td><?= h($ordenExaman->estado) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $ordenExaman->id_orden]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $ordenExaman->id_orden]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $ordenExaman->id_orden],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $ordenExaman->id_orden),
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