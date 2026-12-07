<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\HistoriaClinica> $historiaClinica
 */
?>
<div class="historiaClinica index content">
    <?= $this->Html->link(__('New Historia Clinica'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Historia Clinica') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id_historia') ?></th>
                    <th><?= $this->Paginator->sort('dni') ?></th>
                    <th><?= $this->Paginator->sort('codigo_historia') ?></th>
                    <th><?= $this->Paginator->sort('fecha_apertura') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($historiaClinica as $historiaClinicaEntity): ?>
                <tr>
                    <td><?= $this->Number->format($historiaClinicaEntity->id_historia) ?></td>
                    <td><?= h($historiaClinicaEntity->dni) ?></td>
                    <td><?= h($historiaClinicaEntity->codigo_historia) ?></td>
                    <td><?= h($historiaClinicaEntity->fecha_apertura) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $historiaClinicaEntity->id_historia]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $historiaClinicaEntity->id_historia]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $historiaClinicaEntity->id_historia],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $historiaClinicaEntity->id_historia),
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