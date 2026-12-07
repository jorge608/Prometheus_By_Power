<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Paciente $pacienteEntity
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $pacienteEntity->dni],
                ['confirm' => __('Are you sure you want to delete # {0}?', $pacienteEntity->dni), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Paciente'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="paciente form content">
            <?= $this->Form->create($pacienteEntity) ?>
            <fieldset>
                <legend><?= __('Edit Paciente') ?></legend>
                <?php
                    echo $this->Form->control('idusuario');
                    echo $this->Form->control('nombre');
                    echo $this->Form->control('a_paterno');
                    echo $this->Form->control('a_materno');
                    echo $this->Form->control('fecha_nacimiento');
                    echo $this->Form->control('genero');
                    echo $this->Form->control('telefono');
                    echo $this->Form->control('direccion');
                    echo $this->Form->control('grupo_sanguineo');
                    echo $this->Form->control('email');
                    echo $this->Form->control('contacto_emergencia');
                    echo $this->Form->control('telefono_emergencia');
                    echo $this->Form->control('observaciones_generales');
                    echo $this->Form->control('fecha_registro');
                    echo $this->Form->control('actualizado_en');
                    echo $this->Form->control('activo');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
