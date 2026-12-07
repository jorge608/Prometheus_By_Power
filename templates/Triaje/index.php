<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Triaje> $triaje
 */
?>
<div class="triaje index content">
    <?= $this->Html->link(__('New Triaje'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Triaje') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id_triaje') ?></th>
                    <th><?= $this->Paginator->sort('dni') ?></th>
                    <th><?= $this->Paginator->sort('fecha_llegada') ?></th>
                    <th><?= $this->Paginator->sort('peso') ?></th>
                    <th><?= $this->Paginator->sort('altura') ?></th>
                    <th><?= $this->Paginator->sort('frecuencia_cardiaca') ?></th>
                    <th><?= $this->Paginator->sort('frecuencia_respiratoria') ?></th>
                    <th><?= $this->Paginator->sort('temperatura') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($triaje as $triajeEntity): ?>
                <tr>
                    <td><?= $this->Number->format($triajeEntity->id_triaje) ?></td>
                    <td><?= h($triajeEntity->dni) ?></td>
                    <td><?= h($triajeEntity->fecha_llegada) ?></td>
                    <td><?= $this->Number->format($triajeEntity->peso) ?></td>
                    <td><?= $this->Number->format($triajeEntity->altura) ?></td>
                    <td><?= $this->Number->format($triajeEntity->frecuencia_cardiaca) ?></td>
                    <td><?= $this->Number->format($triajeEntity->frecuencia_respiratoria) ?></td>
                    <td><?= $this->Number->format($triajeEntity->temperatura) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $triajeEntity->id_triaje]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $triajeEntity->id_triaje]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $triajeEntity->id_triaje],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $triajeEntity->id_triaje),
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