<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Paciente> $paciente
 */
?>
<div class="paciente index content">
    <?= $this->Html->link(__('New Paciente'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Paciente') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('dni') ?></th>
                    <th><?= $this->Paginator->sort('idusuario') ?></th>
                    <th><?= $this->Paginator->sort('nombre') ?></th>
                    <th><?= $this->Paginator->sort('a_paterno') ?></th>
                    <th><?= $this->Paginator->sort('a_materno') ?></th>
                    <th><?= $this->Paginator->sort('fecha_nacimiento') ?></th>
                    <th><?= $this->Paginator->sort('genero') ?></th>
                    <th><?= $this->Paginator->sort('telefono') ?></th>
                    <th><?= $this->Paginator->sort('direccion') ?></th>
                    <th><?= $this->Paginator->sort('grupo_sanguineo') ?></th>
                    <th><?= $this->Paginator->sort('email') ?></th>
                    <th><?= $this->Paginator->sort('contacto_emergencia') ?></th>
                    <th><?= $this->Paginator->sort('telefono_emergencia') ?></th>
                    <th><?= $this->Paginator->sort('fecha_registro') ?></th>
                    <th><?= $this->Paginator->sort('actualizado_en') ?></th>
                    <th><?= $this->Paginator->sort('activo') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($paciente as $pacienteEntity): ?>
                <tr>
                    <td><?= h($pacienteEntity->dni) ?></td>
                    <td><?= $pacienteEntity->idusuario === null ? '' : $this->Number->format($pacienteEntity->idusuario) ?></td>
                    <td><?= h($pacienteEntity->nombre) ?></td>
                    <td><?= h($pacienteEntity->a_paterno) ?></td>
                    <td><?= h($pacienteEntity->a_materno) ?></td>
                    <td><?= h($pacienteEntity->fecha_nacimiento) ?></td>
                    <td><?= h($pacienteEntity->genero) ?></td>
                    <td><?= h($pacienteEntity->telefono) ?></td>
                    <td><?= h($pacienteEntity->direccion) ?></td>
                    <td><?= h($pacienteEntity->grupo_sanguineo) ?></td>
                    <td><?= h($pacienteEntity->email) ?></td>
                    <td><?= h($pacienteEntity->contacto_emergencia) ?></td>
                    <td><?= h($pacienteEntity->telefono_emergencia) ?></td>
                    <td><?= h($pacienteEntity->fecha_registro) ?></td>
                    <td><?= h($pacienteEntity->actualizado_en) ?></td>
                    <td><?= h($pacienteEntity->activo) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $pacienteEntity->dni]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $pacienteEntity->dni]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $pacienteEntity->dni],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $pacienteEntity->dni),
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