<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Especialidade> $especialidades
 */
?>
<div class="especialidades index content">
    <?= $this->Html->link(__('New Especialidade'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Especialidades') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id_especialidad') ?></th>
                    <th><?= $this->Paginator->sort('nombre_especialidad') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($especialidades as $especialidade): ?>
                <tr>
                    <td><?= $this->Number->format($especialidade->id_especialidad) ?></td>
                    <td><?= h($especialidade->nombre_especialidad) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $especialidade->id_especialidad]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $especialidade->id_especialidad]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $especialidade->id_especialidad],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $especialidade->id_especialidad),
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