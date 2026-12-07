<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Medicamento> $medicamento
 */
?>
<div class="medicamento index content">
    <?= $this->Html->link(__('New Medicamento'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Medicamento') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id_medicamento') ?></th>
                    <th><?= $this->Paginator->sort('nombre_comercial') ?></th>
                    <th><?= $this->Paginator->sort('principio_activo') ?></th>
                    <th><?= $this->Paginator->sort('presentacion') ?></th>
                    <th><?= $this->Paginator->sort('stock') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($medicamento as $medicamentoEntity): ?>
                <tr>
                    <td><?= $this->Number->format($medicamentoEntity->id_medicamento) ?></td>
                    <td><?= h($medicamentoEntity->nombre_comercial) ?></td>
                    <td><?= h($medicamentoEntity->principio_activo) ?></td>
                    <td><?= h($medicamentoEntity->presentacion) ?></td>
                    <td><?= $this->Number->format($medicamentoEntity->stock) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $medicamentoEntity->id_medicamento]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $medicamentoEntity->id_medicamento]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $medicamentoEntity->id_medicamento],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $medicamentoEntity->id_medicamento),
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