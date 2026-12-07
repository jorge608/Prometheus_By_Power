<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Especialidade $especialidade
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Especialidade'), ['action' => 'edit', $especialidade->id_especialidad], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Especialidade'), ['action' => 'delete', $especialidade->id_especialidad], ['confirm' => __('Are you sure you want to delete # {0}?', $especialidade->id_especialidad), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Especialidades'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Especialidade'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="especialidades view content">
            <h3><?= h($especialidade->nombre_especialidad) ?></h3>
            <table>
                <tr>
                    <th><?= __('Nombre Especialidad') ?></th>
                    <td><?= h($especialidade->nombre_especialidad) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id Especialidad') ?></th>
                    <td><?= $this->Number->format($especialidade->id_especialidad) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>