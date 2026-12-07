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
            <?= $this->Html->link(__('Edit Resultado Laboratorio'), ['action' => 'edit', $resultadoLaboratorioEntity->id_resultado], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Resultado Laboratorio'), ['action' => 'delete', $resultadoLaboratorioEntity->id_resultado], ['confirm' => __('Are you sure you want to delete # {0}?', $resultadoLaboratorioEntity->id_resultado), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Resultado Laboratorio'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Resultado Laboratorio'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="resultadoLaboratorio view content">
            <h3><?= h($resultadoLaboratorioEntity->id_resultado) ?></h3>
            <table>
                <tr>
                    <th><?= __('Archivo Pdf Path') ?></th>
                    <td><?= h($resultadoLaboratorioEntity->archivo_pdf_path) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id Resultado') ?></th>
                    <td><?= $this->Number->format($resultadoLaboratorioEntity->id_resultado) ?></td>
                </tr>
                <tr>
                    <th><?= __('Idorden') ?></th>
                    <td><?= $this->Number->format($resultadoLaboratorioEntity->idorden) ?></td>
                </tr>
                <tr>
                    <th><?= __('Idtipo Examen') ?></th>
                    <td><?= $this->Number->format($resultadoLaboratorioEntity->idtipo_examen) ?></td>
                </tr>
                <tr>
                    <th><?= __('Fecha Entrega') ?></th>
                    <td><?= h($resultadoLaboratorioEntity->fecha_entrega) ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Valores Resultado') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($resultadoLaboratorioEntity->valores_resultado)); ?>
                </blockquote>
            </div>
        </div>
    </div>
</div>