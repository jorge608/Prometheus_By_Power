<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\FichasAtencion> $fichasAtencion
 */
?>
<div class="fichasAtencion index content">
    <?= $this->Html->link(__('New Fichas Atencion'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Fichas Atencion') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id_ficha') ?></th>
                    <th><?= $this->Paginator->sort('idhistoria') ?></th>
                    <th><?= $this->Paginator->sort('idmedico') ?></th>
                    <th><?= $this->Paginator->sort('idcita') ?></th>
                    <th><?= $this->Paginator->sort('idtriaje') ?></th>
                    <th><?= $this->Paginator->sort('fecha_hora') ?></th>
                    <th><?= $this->Paginator->sort('diagnostico_cie10') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($fichasAtencion as $fichasAtencionEntity): ?>
                <tr>
                    <td><?= $this->Number->format($fichasAtencionEntity->id_ficha) ?></td>
                    <td><?= $this->Number->format($fichasAtencionEntity->idhistoria) ?></td>
                    <td><?= $this->Number->format($fichasAtencionEntity->idmedico) ?></td>
                    <td><?= $fichasAtencionEntity->idcita === null ? '' : $this->Number->format($fichasAtencionEntity->idcita) ?></td>
                    <td><?= $fichasAtencionEntity->idtriaje === null ? '' : $this->Number->format($fichasAtencionEntity->idtriaje) ?></td>
                    <td><?= h($fichasAtencionEntity->fecha_hora) ?></td>
                    <td><?= h($fichasAtencionEntity->diagnostico_cie10) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $fichasAtencionEntity->id_ficha]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $fichasAtencionEntity->id_ficha]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $fichasAtencionEntity->id_ficha],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $fichasAtencionEntity->id_ficha),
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