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
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $llavesAccesoEntity->id_llave],
                ['confirm' => __('Are you sure you want to delete # {0}?', $llavesAccesoEntity->id_llave), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Llaves Acceso'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="llavesAcceso form content">
            <?= $this->Form->create($llavesAccesoEntity) ?>
            <fieldset>
                <legend><?= __('Edit Llaves Acceso') ?></legend>
                <?php
                    echo $this->Form->control('llave');
                    echo $this->Form->control('idrol');
                    echo $this->Form->control('usada');
                    echo $this->Form->control('creada_en');
                    echo $this->Form->control('usada_en');
                    echo $this->Form->control('id_usuario');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
