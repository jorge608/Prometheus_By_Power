<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Servicio> $servicio
 */
?>
<div class="servicio index content">
    <?= $this->Html->link(__('New Servicio'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Servicio') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id_servicio') ?></th>
                    <th><?= $this->Paginator->sort('nombre_servicio') ?></th>
                    <th><?= $this->Paginator->sort('precio_base') ?></th>
                    <th><?= $this->Paginator->sort('tipo') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($servicio as $servicioEntity): ?>
                <tr>
                    <td><?= $this->Number->format($servicioEntity->id_servicio) ?></td>
                    <td><?= h($servicioEntity->nombre_servicio) ?></td>
                    <td><?= $this->Number->format($servicioEntity->precio_base) ?></td>
                    <td><?= h($servicioEntity->tipo) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $servicioEntity->id_servicio]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $servicioEntity->id_servicio]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $servicioEntity->id_servicio],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $servicioEntity->id_servicio),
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