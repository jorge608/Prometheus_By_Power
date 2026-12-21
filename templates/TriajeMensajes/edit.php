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
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $triajeMensaje->id_mensaje],
                ['confirm' => __('Are you sure you want to delete # {0}?', $triajeMensaje->id_mensaje), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Triaje Mensajes'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="triajeMensajes form content">
            <?= $this->Form->create($triajeMensaje) ?>
            <fieldset>
                <legend><?= __('Edit Triaje Mensaje') ?></legend>
                <?php
                    echo $this->Form->control('idcita');
                    echo $this->Form->control('dni');
                    echo $this->Form->control('idusuario_remitente');
                    echo $this->Form->control('remitente');
                    echo $this->Form->control('mensaje');
                    echo $this->Form->control('creado_en');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
