<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Pago $pago
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Pago'), ['action' => 'edit', $pago->id_pago], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Pago'), ['action' => 'delete', $pago->id_pago], ['confirm' => __('Are you sure you want to delete # {0}?', $pago->id_pago), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Pagos'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Pago'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="pagos view content">
            <h3><?= h($pago->dni) ?></h3>
            <table>
                <tr>
                    <th><?= __('Dni') ?></th>
                    <td><?= h($pago->dni) ?></td>
                </tr>
                <tr>
                    <th><?= __('Metodo Pago') ?></th>
                    <td><?= h($pago->metodo_pago) ?></td>
                </tr>
                <tr>
                    <th><?= __('Estado Pago') ?></th>
                    <td><?= h($pago->estado_pago) ?></td>
                </tr>
                <tr>
                    <th><?= __('Codigo Transaccion') ?></th>
                    <td><?= h($pago->codigo_transaccion) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id Pago') ?></th>
                    <td><?= $this->Number->format($pago->id_pago) ?></td>
                </tr>
                <tr>
                    <th><?= __('Idcita') ?></th>
                    <td><?= $pago->idcita === null ? '' : $this->Number->format($pago->idcita) ?></td>
                </tr>
                <tr>
                    <th><?= __('Monto Total') ?></th>
                    <td><?= $this->Number->format($pago->monto_total) ?></td>
                </tr>
                <tr>
                    <th><?= __('Idfactura') ?></th>
                    <td><?= $pago->idfactura === null ? '' : $this->Number->format($pago->idfactura) ?></td>
                </tr>
                <tr>
                    <th><?= __('Fecha Pago') ?></th>
                    <td><?= h($pago->fecha_pago) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>