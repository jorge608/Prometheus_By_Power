<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\RecetaMedica> $recetaMedica
 */
?>
<div class="recetaMedica index content">
    <?= $this->Html->link(__('New Receta Medica'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Receta Medica') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id_receta') ?></th>
                    <th><?= $this->Paginator->sort('idficha') ?></th>
                    <th><?= $this->Paginator->sort('dni') ?></th>
                    <th><?= $this->Paginator->sort('idmedico') ?></th>
                    <th><?= $this->Paginator->sort('fecha_emision') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recetaMedica as $recetaMedicaEntity): ?>
                <tr>
                    <td><?= $this->Number->format($recetaMedicaEntity->id_receta) ?></td>
                    <td><?= $this->Number->format($recetaMedicaEntity->idficha) ?></td>
                    <td><?= h($recetaMedicaEntity->dni) ?></td>
                    <td><?= $this->Number->format($recetaMedicaEntity->idmedico) ?></td>
                    <td><?= h($recetaMedicaEntity->fecha_emision) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $recetaMedicaEntity->id_receta]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $recetaMedicaEntity->id_receta]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $recetaMedicaEntity->id_receta],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $recetaMedicaEntity->id_receta),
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