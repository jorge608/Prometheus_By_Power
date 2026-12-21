<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\TriajeMensaje> $triajeMensajes
 */
?>
<div class="triajeMensajes index content">
    <?= $this->Html->link(__('New Triaje Mensaje'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Triaje Mensajes') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id_mensaje') ?></th>
                    <th><?= $this->Paginator->sort('idcita') ?></th>
                    <th><?= $this->Paginator->sort('dni') ?></th>
                    <th><?= $this->Paginator->sort('idusuario_remitente') ?></th>
                    <th><?= $this->Paginator->sort('remitente') ?></th>
                    <th><?= $this->Paginator->sort('creado_en') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($triajeMensajes as $triajeMensaje): ?>
                <tr>
                    <td><?= $this->Number->format($triajeMensaje->id_mensaje) ?></td>
                    <td><?= $this->Number->format($triajeMensaje->idcita) ?></td>
                    <td><?= h($triajeMensaje->dni) ?></td>
                    <td><?= $triajeMensaje->idusuario_remitente === null ? '' : $this->Number->format($triajeMensaje->idusuario_remitente) ?></td>
                    <td><?= h($triajeMensaje->remitente) ?></td>
                    <td><?= h($triajeMensaje->creado_en) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $triajeMensaje->id_mensaje]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $triajeMensaje->id_mensaje]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $triajeMensaje->id_mensaje],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $triajeMensaje->id_mensaje),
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