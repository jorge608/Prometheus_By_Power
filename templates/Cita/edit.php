<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Citum $citum
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $citum->id_cita],
                ['confirm' => __('Are you sure you want to delete # {0}?', $citum->id_cita), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Cita'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="cita form content">
            <?= $this->Form->create($citum) ?>
            <fieldset>
                <legend><?= __('Edit Citum') ?></legend>
                <?php
                    echo $this->Form->control('dni');
                    echo $this->Form->control('idmedico');
                    echo $this->Form->control('fecha_cita');
                    echo $this->Form->control('hora_cita');
                    echo $this->Form->control('tipo_consulta');
                    echo $this->Form->control('estado');
                    echo $this->Form->control('motivo_cancelacion');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
