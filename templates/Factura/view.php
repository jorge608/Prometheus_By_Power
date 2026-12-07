<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Factura $facturaEntity
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Factura'), ['action' => 'edit', $facturaEntity->id_factura], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Factura'), ['action' => 'delete', $facturaEntity->id_factura], ['confirm' => __('Are you sure you want to delete # {0}?', $facturaEntity->id_factura), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Factura'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Factura'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="factura view content">
            <h3><?= h($facturaEntity->dni) ?></h3>
            <table>
                <tr>
                    <th><?= __('Dni') ?></th>
                    <td><?= h($facturaEntity->dni) ?></td>
                </tr>
                <tr>
                    <th><?= __('Numero Factura') ?></th>
                    <td><?= h($facturaEntity->numero_factura) ?></td>
                </tr>
                <tr>
                    <th><?= __('Tipo Comprobante') ?></th>
                    <td><?= h($facturaEntity->tipo_comprobante) ?></td>
                </tr>
                <tr>
                    <th><?= __('Estado Sunat') ?></th>
                    <td><?= h($facturaEntity->estado_sunat) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id Factura') ?></th>
                    <td><?= $this->Number->format($facturaEntity->id_factura) ?></td>
                </tr>
                <tr>
                    <th><?= __('Idcita') ?></th>
                    <td><?= $facturaEntity->idcita === null ? '' : $this->Number->format($facturaEntity->idcita) ?></td>
                </tr>
                <tr>
                    <th><?= __('Subtotal') ?></th>
                    <td><?= $this->Number->format($facturaEntity->subtotal) ?></td>
                </tr>
                <tr>
                    <th><?= __('Igv') ?></th>
                    <td><?= $this->Number->format($facturaEntity->igv) ?></td>
                </tr>
                <tr>
                    <th><?= __('Total') ?></th>
                    <td><?= $this->Number->format($facturaEntity->total) ?></td>
                </tr>
                <tr>
                    <th><?= __('Fecha Emision') ?></th>
                    <td><?= h($facturaEntity->fecha_emision) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>