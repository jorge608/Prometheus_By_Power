<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Paciente $pacienteEntity
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Paciente'), ['action' => 'edit', $pacienteEntity->dni], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Paciente'), ['action' => 'delete', $pacienteEntity->dni], ['confirm' => __('Are you sure you want to delete # {0}?', $pacienteEntity->dni), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Paciente'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Paciente'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="paciente view content">
            <h3><?= h($pacienteEntity->dni) ?></h3>
            <table>
                <tr>
                    <th><?= __('Dni') ?></th>
                    <td><?= h($pacienteEntity->dni) ?></td>
                </tr>
                <tr>
                    <th><?= __('Nombre') ?></th>
                    <td><?= h($pacienteEntity->nombre) ?></td>
                </tr>
                <tr>
                    <th><?= __('A Paterno') ?></th>
                    <td><?= h($pacienteEntity->a_paterno) ?></td>
                </tr>
                <tr>
                    <th><?= __('A Materno') ?></th>
                    <td><?= h($pacienteEntity->a_materno) ?></td>
                </tr>
                <tr>
                    <th><?= __('Genero') ?></th>
                    <td><?= h($pacienteEntity->genero) ?></td>
                </tr>
                <tr>
                    <th><?= __('Telefono') ?></th>
                    <td><?= h($pacienteEntity->telefono) ?></td>
                </tr>
                <tr>
                    <th><?= __('Direccion') ?></th>
                    <td><?= h($pacienteEntity->direccion) ?></td>
                </tr>
                <tr>
                    <th><?= __('Grupo Sanguineo') ?></th>
                    <td><?= h($pacienteEntity->grupo_sanguineo) ?></td>
                </tr>
                <tr>
                    <th><?= __('Email') ?></th>
                    <td><?= h($pacienteEntity->email) ?></td>
                </tr>
                <tr>
                    <th><?= __('Contacto Emergencia') ?></th>
                    <td><?= h($pacienteEntity->contacto_emergencia) ?></td>
                </tr>
                <tr>
                    <th><?= __('Telefono Emergencia') ?></th>
                    <td><?= h($pacienteEntity->telefono_emergencia) ?></td>
                </tr>
                <tr>
                    <th><?= __('Idusuario') ?></th>
                    <td><?= $pacienteEntity->idusuario === null ? '' : $this->Number->format($pacienteEntity->idusuario) ?></td>
                </tr>
                <tr>
                    <th><?= __('Fecha Nacimiento') ?></th>
                    <td><?= h($pacienteEntity->fecha_nacimiento) ?></td>
                </tr>
                <tr>
                    <th><?= __('Fecha Registro') ?></th>
                    <td><?= h($pacienteEntity->fecha_registro) ?></td>
                </tr>
                <tr>
                    <th><?= __('Actualizado En') ?></th>
                    <td><?= h($pacienteEntity->actualizado_en) ?></td>
                </tr>
                <tr>
                    <th><?= __('Activo') ?></th>
                    <td><?= $pacienteEntity->activo ? __('Yes') : __('No'); ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Observaciones Generales') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($pacienteEntity->observaciones_generales)); ?>
                </blockquote>
            </div>
        </div>
    </div>
</div>