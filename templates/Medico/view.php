<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Medico $medicoEntity
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Medico'), ['action' => 'edit', $medicoEntity->id_medico], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Medico'), ['action' => 'delete', $medicoEntity->id_medico], ['confirm' => __('Are you sure you want to delete # {0}?', $medicoEntity->id_medico), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Medico'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Medico'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="medico view content">
            <h3><?= h($medicoEntity->nombre) ?></h3>
            <table>
                <tr>
                    <th><?= __('Nombre') ?></th>
                    <td><?= h($medicoEntity->nombre) ?></td>
                </tr>
                <tr>
                    <th><?= __('A Paterno') ?></th>
                    <td><?= h($medicoEntity->a_paterno) ?></td>
                </tr>
                <tr>
                    <th><?= __('A Materno') ?></th>
                    <td><?= h($medicoEntity->a_materno) ?></td>
                </tr>
                <tr>
                    <th><?= __('Cmp') ?></th>
                    <td><?= h($medicoEntity->cmp) ?></td>
                </tr>
                <tr>
                    <th><?= __('Telefono') ?></th>
                    <td><?= h($medicoEntity->telefono) ?></td>
                </tr>
                <tr>
                    <th><?= __('Email') ?></th>
                    <td><?= h($medicoEntity->email) ?></td>
                </tr>
                <tr>
                    <th><?= __('Estado') ?></th>
                    <td><?= h($medicoEntity->estado) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id Medico') ?></th>
                    <td><?= $this->Number->format($medicoEntity->id_medico) ?></td>
                </tr>
                <tr>
                    <th><?= __('Idusuario') ?></th>
                    <td><?= $medicoEntity->idusuario === null ? '' : $this->Number->format($medicoEntity->idusuario) ?></td>
                </tr>
                <tr>
                    <th><?= __('Idespecialidad') ?></th>
                    <td><?= $this->Number->format($medicoEntity->idespecialidad) ?></td>
                </tr>
                <tr>
                    <th><?= __('Fecha Contratacion') ?></th>
                    <td><?= h($medicoEntity->fecha_contratacion) ?></td>
                </tr>
                <tr>
                    <th><?= __('Creado En') ?></th>
                    <td><?= h($medicoEntity->creado_en) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>