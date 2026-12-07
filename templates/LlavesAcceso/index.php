<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\LlavesAcceso> $llavesAcceso
 */
?>
<div class="llavesAcceso index content">
    <?= $this->Html->link(__('New Llaves Acceso'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Llaves Acceso') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id_llave') ?></th>
                    <th><?= $this->Paginator->sort('llave') ?></th>
                    <th><?= $this->Paginator->sort('idrol') ?></th>
                    <th><?= $this->Paginator->sort('usada') ?></th>
                    <th><?= $this->Paginator->sort('creada_en') ?></th>
                    <th><?= $this->Paginator->sort('usada_en') ?></th>
                    <th><?= $this->Paginator->sort('id_usuario') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($llavesAcceso as $llavesAccesoEntity): ?>
                <tr>
                    <td><?= $this->Number->format($llavesAccesoEntity->id_llave) ?></td>
                    <td><?= h($llavesAccesoEntity->llave) ?></td>
                    <td><?= $this->Number->format($llavesAccesoEntity->idrol) ?></td>
                    <td><?= h($llavesAccesoEntity->usada) ?></td>
                    <td><?= h($llavesAccesoEntity->creada_en) ?></td>
                    <td><?= h($llavesAccesoEntity->usada_en) ?></td>
                    <td><?= $llavesAccesoEntity->id_usuario === null ? '' : $this->Number->format($llavesAccesoEntity->id_usuario) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $llavesAccesoEntity->id_llave]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $llavesAccesoEntity->id_llave]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $llavesAccesoEntity->id_llave],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $llavesAccesoEntity->id_llave),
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