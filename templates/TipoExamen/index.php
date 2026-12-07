<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\TipoExaman> $tipoExamen
 */
?>
<div class="tipoExamen index content">
    <?= $this->Html->link(__('New Tipo Examan'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Tipo Examen') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id_tipo_examen') ?></th>
                    <th><?= $this->Paginator->sort('nombre_examen') ?></th>
                    <th><?= $this->Paginator->sort('categoria') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tipoExamen as $tipoExaman): ?>
                <tr>
                    <td><?= $this->Number->format($tipoExaman->id_tipo_examen) ?></td>
                    <td><?= h($tipoExaman->nombre_examen) ?></td>
                    <td><?= h($tipoExaman->categoria) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $tipoExaman->id_tipo_examen]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $tipoExaman->id_tipo_examen]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $tipoExaman->id_tipo_examen],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $tipoExaman->id_tipo_examen),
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