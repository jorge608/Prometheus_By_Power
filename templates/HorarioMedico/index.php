<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\HorarioMedico> $horarioMedico
 */
?>
<div class="horarioMedico index content">
    <?= $this->Html->link(__('New Horario Medico'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Horario Medico') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id_horario') ?></th>
                    <th><?= $this->Paginator->sort('idmedico') ?></th>
                    <th><?= $this->Paginator->sort('dia_semana') ?></th>
                    <th><?= $this->Paginator->sort('hora_inicio') ?></th>
                    <th><?= $this->Paginator->sort('hora_fin') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($horarioMedico as $horarioMedicoEntity): ?>
                <tr>
                    <td><?= $this->Number->format($horarioMedicoEntity->id_horario) ?></td>
                    <td><?= $this->Number->format($horarioMedicoEntity->idmedico) ?></td>
                    <td><?= h($horarioMedicoEntity->dia_semana) ?></td>
                    <td><?= h($horarioMedicoEntity->hora_inicio) ?></td>
                    <td><?= h($horarioMedicoEntity->hora_fin) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $horarioMedicoEntity->id_horario]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $horarioMedicoEntity->id_horario]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $horarioMedicoEntity->id_horario],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $horarioMedicoEntity->id_horario),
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