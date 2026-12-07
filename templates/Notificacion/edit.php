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
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $notificacionEntity->id_notificacion],
                ['confirm' => __('Are you sure you want to delete # {0}?', $notificacionEntity->id_notificacion), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Notificacion'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="notificacion form content">
            <?= $this->Form->create($notificacionEntity) ?>
            <fieldset>
                <legend><?= __('Edit Notificacion') ?></legend>
                <?php
                    echo $this->Form->control('idusuario_destino');
                    echo $this->Form->control('titulo');
                    echo $this->Form->control('mensaje');
                    echo $this->Form->control('leida');
                    echo $this->Form->control('url_destino');
                    echo $this->Form->control('creada_en');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
