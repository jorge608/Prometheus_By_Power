<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Notificacion> $notificacion
 */
?>
<div class="notificacion index content">
    <?= $this->Html->link(__('New Notificacion'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Notificacion') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id_notificacion') ?></th>
                    <th><?= $this->Paginator->sort('idusuario_destino') ?></th>
                    <th><?= $this->Paginator->sort('titulo') ?></th>
                    <th><?= $this->Paginator->sort('leida') ?></th>
                    <th><?= $this->Paginator->sort('url_destino') ?></th>
                    <th><?= $this->Paginator->sort('creada_en') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($notificacion as $notificacionEntity): ?>
                <tr>
                    <td><?= $this->Number->format($notificacionEntity->id_notificacion) ?></td>
                    <td><?= $this->Number->format($notificacionEntity->idusuario_destino) ?></td>
                    <td><?= h($notificacionEntity->titulo) ?></td>
                    <td><?= h($notificacionEntity->leida) ?></td>
                    <td><?= h($notificacionEntity->url_destino) ?></td>
                    <td><?= h($notificacionEntity->creada_en) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $notificacionEntity->id_notificacion]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $notificacionEntity->id_notificacion]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $notificacionEntity->id_notificacion],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $notificacionEntity->id_notificacion),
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