<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\FichasAtencion $fichasAtencionEntity
 * @var array<int, string> $historias
 * @var array<int, string> $medicos
 * @var array<int, string> $citas
 * @var array<int, string> $triajes
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $fichasAtencionEntity->id_ficha],
                ['confirm' => __('Are you sure you want to delete # {0}?', $fichasAtencionEntity->id_ficha), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Fichas Atencion'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="fichasAtencion form content">
            <?= $this->Form->create($fichasAtencionEntity) ?>
            <fieldset>
                <legend><?= __('Edit Fichas Atencion') ?></legend>
                <?php
                    echo $this->Form->control('idhistoria', ['options' => $historias]);
                    echo $this->Form->control('idmedico', ['options' => $medicos]);
                    echo $this->Form->control('idcita', ['options' => $citas, 'empty' => true]);
                    echo $this->Form->control('idtriaje', ['options' => $triajes, 'empty' => true]);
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
