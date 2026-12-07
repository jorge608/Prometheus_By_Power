<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ResultadoLaboratorio $resultadoLaboratorioEntity
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $resultadoLaboratorioEntity->id_resultado],
                ['confirm' => __('Are you sure you want to delete # {0}?', $resultadoLaboratorioEntity->id_resultado), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Resultado Laboratorio'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="resultadoLaboratorio form content">
            <?= $this->Form->create($resultadoLaboratorioEntity) ?>
            <fieldset>
                <legend><?= __('Edit Resultado Laboratorio') ?></legend>
                <?php
                    echo $this->Form->control('idorden');
                    echo $this->Form->control('idtipo_examen');
                    echo $this->Form->control('valores_resultado');
                    echo $this->Form->control('archivo_pdf_path');
                    echo $this->Form->control('fecha_entrega');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
