<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Citum> $cita
 */
?>
<div class="cita index content">
    <?= $this->Html->link(__('New Citum'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Cita') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id_cita') ?></th>
                    <th><?= $this->Paginator->sort('dni') ?></th>
                    <th><?= $this->Paginator->sort('idmedico') ?></th>
                    <th><?= $this->Paginator->sort('fecha_cita') ?></th>
                    <th><?= $this->Paginator->sort('hora_cita') ?></th>
                    <th><?= $this->Paginator->sort('tipo_consulta') ?></th>
                    <th><?= $this->Paginator->sort('estado') ?></th>
                    <th><?= $this->Paginator->sort('motivo_cancelacion') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cita as $citum): ?>
                <tr>
                    <td><?= $this->Number->format($citum->id_cita) ?></td>
                    <td><?= h($citum->dni) ?></td>
                    <td><?= $this->Number->format($citum->idmedico) ?></td>
                    <td><?= h($citum->fecha_cita) ?></td>
                    <td><?= h($citum->hora_cita) ?></td>
                    <td><?= h($citum->tipo_consulta) ?></td>
                    <td><?= h($citum->estado) ?></td>
                    <td><?= h($citum->motivo_cancelacion) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $citum->id_cita]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $citum->id_cita]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $citum->id_cita],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $citum->id_cita),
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