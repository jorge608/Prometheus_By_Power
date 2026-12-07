<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\ResultadoLaboratorio> $resultadoLaboratorio
 */
?>
<div class="resultadoLaboratorio index content">
    <?= $this->Html->link(__('New Resultado Laboratorio'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Resultado Laboratorio') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id_resultado') ?></th>
                    <th><?= $this->Paginator->sort('idorden') ?></th>
                    <th><?= $this->Paginator->sort('idtipo_examen') ?></th>
                    <th><?= $this->Paginator->sort('archivo_pdf_path') ?></th>
                    <th><?= $this->Paginator->sort('fecha_entrega') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($resultadoLaboratorio as $resultadoLaboratorioEntity): ?>
                <tr>
                    <td><?= $this->Number->format($resultadoLaboratorioEntity->id_resultado) ?></td>
                    <td><?= $this->Number->format($resultadoLaboratorioEntity->idorden) ?></td>
                    <td><?= $this->Number->format($resultadoLaboratorioEntity->idtipo_examen) ?></td>
                    <td><?= h($resultadoLaboratorioEntity->archivo_pdf_path) ?></td>
                    <td><?= h($resultadoLaboratorioEntity->fecha_entrega) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $resultadoLaboratorioEntity->id_resultado]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $resultadoLaboratorioEntity->id_resultado]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $resultadoLaboratorioEntity->id_resultado],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $resultadoLaboratorioEntity->id_resultado),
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