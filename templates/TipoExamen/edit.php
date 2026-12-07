<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\TipoExaman $tipoExaman
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $tipoExaman->id_tipo_examen],
                ['confirm' => __('Are you sure you want to delete # {0}?', $tipoExaman->id_tipo_examen), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Tipo Examen'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="tipoExamen form content">
            <?= $this->Form->create($tipoExaman) ?>
            <fieldset>
                <legend><?= __('Edit Tipo Examan') ?></legend>
                <?php
                    echo $this->Form->control('nombre_examen');
                    echo $this->Form->control('categoria');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
