<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Usuario $usuario
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Usuario'), ['action' => 'edit', $usuario->id_usuario], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Usuario'), ['action' => 'delete', $usuario->id_usuario], ['confirm' => __('Are you sure you want to delete # {0}?', $usuario->id_usuario), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Usuarios'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Usuario'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="usuarios view content">
            <h3><?= h($usuario->usuario) ?></h3>
            <table>
                <tr>
                    <th><?= __('Usuario') ?></th>
                    <td><?= h($usuario->usuario) ?></td>
                </tr>
                <tr>
                    <th><?= __('Email') ?></th>
                    <td><?= h($usuario->email) ?></td>
                </tr>
                <tr>
                    <th><?= __('Llave Unica') ?></th>
                    <td><?= h($usuario->llave_unica) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id Usuario') ?></th>
                    <td><?= $this->Number->format($usuario->id_usuario) ?></td>
                </tr>
                <tr>
                    <th><?= __('Idrol') ?></th>
                    <td><?= $this->Number->format($usuario->idrol) ?></td>
                </tr>
                <tr>
                    <th><?= __('Intentos Fallidos') ?></th>
                    <td><?= $this->Number->format($usuario->intentos_fallidos) ?></td>
                </tr>
                <tr>
                    <th><?= __('Creado En') ?></th>
                    <td><?= h($usuario->creado_en) ?></td>
                </tr>
                <tr>
                    <th><?= __('Ultimo Acceso') ?></th>
                    <td><?= h($usuario->ultimo_acceso) ?></td>
                </tr>
                <tr>
                    <th><?= __('Bloqueado Hasta') ?></th>
                    <td><?= h($usuario->bloqueado_hasta) ?></td>
                </tr>
                <tr>
                    <th><?= __('Activo') ?></th>
                    <td><?= $usuario->activo ? __('Yes') : __('No'); ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>