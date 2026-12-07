<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\FichasAtencion $fichasAtencionEntity
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Fichas Atencion'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="fichasAtencion form content">
            <?= $this->Form->create($fichasAtencionEntity) ?>
            <fieldset>
                <legend><?= __('Add Fichas Atencion') ?></legend>
                <?php
                    echo $this->Form->control('idhistoria');
                    echo $this->Form->control('idmedico');
                    echo $this->Form->control('idcita');
                    echo $this->Form->control('idtriaje');
                    echo $this->Form->control('fecha_hora');
                    echo $this->Form->control('subjetivo');
                    echo $this->Form->control('objetivo');
                    echo $this->Form->control('diagnostico_cie10');
                    echo $this->Form->control('plan_trabajo');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
