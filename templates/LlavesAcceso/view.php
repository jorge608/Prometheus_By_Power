<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\LlavesAcceso $llavesAccesoEntity
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Llaves Acceso'), ['action' => 'edit', $llavesAccesoEntity->id_llave], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Llaves Acceso'), ['action' => 'delete', $llavesAccesoEntity->id_llave], ['confirm' => __('Are you sure you want to delete # {0}?', $llavesAccesoEntity->id_llave), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Llaves Acceso'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Llaves Acceso'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="llavesAcceso view content">
            <h3><?= h($llavesAccesoEntity->llave) ?></h3>
            <table>
                <tr>
                    <th><?= __('Llave') ?></th>
                    <td><?= h($llavesAccesoEntity->llave) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id Llave') ?></th>
                    <td><?= $this->Number->format($llavesAccesoEntity->id_llave) ?></td>
                </tr>
                <tr>
                    <th><?= __('Idrol') ?></th>
                    <td><?= $this->Number->format($llavesAccesoEntity->idrol) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id Usuario') ?></th>
                    <td><?= $llavesAccesoEntity->id_usuario === null ? '' : $this->Number->format($llavesAccesoEntity->id_usuario) ?></td>
                </tr>
                <tr>
                    <th><?= __('Creada En') ?></th>
                    <td><?= h($llavesAccesoEntity->creada_en) ?></td>
                </tr>
                <tr>
                    <th><?= __('Usada En') ?></th>
                    <td><?= h($llavesAccesoEntity->usada_en) ?></td>
                </tr>
                <tr>
                    <th><?= __('Usada') ?></th>
                    <td><?= $llavesAccesoEntity->usada ? __('Yes') : __('No'); ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>