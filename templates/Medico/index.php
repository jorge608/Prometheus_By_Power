<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Medico> $medico
 */
?>
<div class="medico index content">
    <?= $this->Html->link(__('New Medico'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Medico') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id_medico') ?></th>
                    <th><?= $this->Paginator->sort('idusuario') ?></th>
                    <th><?= $this->Paginator->sort('idespecialidad') ?></th>
                    <th><?= $this->Paginator->sort('nombre') ?></th>
                    <th><?= $this->Paginator->sort('a_paterno') ?></th>
                    <th><?= $this->Paginator->sort('a_materno') ?></th>
                    <th><?= $this->Paginator->sort('cmp') ?></th>
                    <th><?= $this->Paginator->sort('telefono') ?></th>
                    <th><?= $this->Paginator->sort('email') ?></th>
                    <th><?= $this->Paginator->sort('fecha_contratacion') ?></th>
                    <th><?= $this->Paginator->sort('estado') ?></th>
                    <th><?= $this->Paginator->sort('creado_en') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($medico as $medicoEntity): ?>
                <tr>
                    <td><?= $this->Number->format($medicoEntity->id_medico) ?></td>
                    <td><?= $medicoEntity->idusuario === null ? '' : $this->Number->format($medicoEntity->idusuario) ?></td>
                    <td><?= $this->Number->format($medicoEntity->idespecialidad) ?></td>
                    <td><?= h($medicoEntity->nombre) ?></td>
                    <td><?= h($medicoEntity->a_paterno) ?></td>
                    <td><?= h($medicoEntity->a_materno) ?></td>
                    <td><?= h($medicoEntity->cmp) ?></td>
                    <td><?= h($medicoEntity->telefono) ?></td>
                    <td><?= h($medicoEntity->email) ?></td>
                    <td><?= h($medicoEntity->fecha_contratacion) ?></td>
                    <td><?= h($medicoEntity->estado) ?></td>
                    <td><?= h($medicoEntity->creado_en) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $medicoEntity->id_medico]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $medicoEntity->id_medico]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $medicoEntity->id_medico],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $medicoEntity->id_medico),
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