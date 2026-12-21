<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\TriajeMensaje $triajeMensaje
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Triaje Mensaje'), ['action' => 'edit', $triajeMensaje->id_mensaje], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Triaje Mensaje'), ['action' => 'delete', $triajeMensaje->id_mensaje], ['confirm' => __('Are you sure you want to delete # {0}?', $triajeMensaje->id_mensaje), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Triaje Mensajes'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Triaje Mensaje'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="triajeMensajes view content">
            <h3><?= h($triajeMensaje->dni) ?></h3>
            <table>
                <tr>
                    <th><?= __('Dni') ?></th>
                    <td><?= h($triajeMensaje->dni) ?></td>
                </tr>
                <tr>
                    <th><?= __('Remitente') ?></th>
                    <td><?= h($triajeMensaje->remitente) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id Mensaje') ?></th>
                    <td><?= $this->Number->format($triajeMensaje->id_mensaje) ?></td>
                </tr>
                <tr>
                    <th><?= __('Idcita') ?></th>
                    <td><?= $this->Number->format($triajeMensaje->idcita) ?></td>
                </tr>
                <tr>
                    <th><?= __('Idusuario Remitente') ?></th>
                    <td><?= $triajeMensaje->idusuario_remitente === null ? '' : $this->Number->format($triajeMensaje->idusuario_remitente) ?></td>
                </tr>
                <tr>
                    <th><?= __('Creado En') ?></th>
                    <td><?= h($triajeMensaje->creado_en) ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Mensaje') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($triajeMensaje->mensaje)); ?>
                </blockquote>
            </div>
        </div>
    </div>
</div>