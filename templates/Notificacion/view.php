<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Notificacion $notificacionEntity
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Notificacion'), ['action' => 'edit', $notificacionEntity->id_notificacion], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Notificacion'), ['action' => 'delete', $notificacionEntity->id_notificacion], ['confirm' => __('Are you sure you want to delete # {0}?', $notificacionEntity->id_notificacion), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Notificacion'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Notificacion'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="notificacion view content">
            <h3><?= h($notificacionEntity->titulo) ?></h3>
            <table>
                <tr>
                    <th><?= __('Titulo') ?></th>
                    <td><?= h($notificacionEntity->titulo) ?></td>
                </tr>
                <tr>
                    <th><?= __('Url Destino') ?></th>
                    <td><?= h($notificacionEntity->url_destino) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id Notificacion') ?></th>
                    <td><?= $this->Number->format($notificacionEntity->id_notificacion) ?></td>
                </tr>
                <tr>
                    <th><?= __('Idusuario Destino') ?></th>
                    <td><?= $this->Number->format($notificacionEntity->idusuario_destino) ?></td>
                </tr>
                <tr>
                    <th><?= __('Creada En') ?></th>
                    <td><?= h($notificacionEntity->creada_en) ?></td>
                </tr>
                <tr>
                    <th><?= __('Leida') ?></th>
                    <td><?= $notificacionEntity->leida ? __('Yes') : __('No'); ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Mensaje') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($notificacionEntity->mensaje)); ?>
                </blockquote>
            </div>
        </div>
    </div>
</div>