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
            <?= $this->Html->link(__('Edit Tipo Examan'), ['action' => 'edit', $tipoExaman->id_tipo_examen], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Tipo Examan'), ['action' => 'delete', $tipoExaman->id_tipo_examen], ['confirm' => __('Are you sure you want to delete # {0}?', $tipoExaman->id_tipo_examen), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Tipo Examen'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Tipo Examan'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="tipoExamen view content">
            <h3><?= h($tipoExaman->nombre_examen) ?></h3>
            <table>
                <tr>
                    <th><?= __('Nombre Examen') ?></th>
                    <td><?= h($tipoExaman->nombre_examen) ?></td>
                </tr>
                <tr>
                    <th><?= __('Categoria') ?></th>
                    <td><?= h($tipoExaman->categoria) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id Tipo Examen') ?></th>
                    <td><?= $this->Number->format($tipoExaman->id_tipo_examen) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>