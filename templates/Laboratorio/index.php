<?php
/**
 * @var \App\View\AppView $this
 * @var array $ordenesConDatos
 */
?>

<div class="container py-4">
    <h2 class="mb-4">Órdenes de laboratorio</h2>

    <?php if (empty($ordenesConDatos)): ?>
        <div class="alert alert-info">No hay órdenes pendientes.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>Orden</th>
                        <th>Paciente</th>
                        <th>Examen</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($ordenesConDatos as $dato): ?>
                        <?php
                        $orden = $dato['orden'];
                        $cita = $dato['cita'];
                        $tipo = $dato['tipoExamen'];
                        $paciente = $cita?->paciente;
                        ?>
                        <tr>
                            <td>#<?= h($orden->id_orden) ?></td>
                            <td><?= h(trim(($paciente->nombre ?? '') . ' ' . ($paciente->a_paterno ?? ''))) ?></td>
                            <td><?= h($tipo?->nombre_examen ?? 'No especificado') ?></td>
                            <td><?= h($orden->estado) ?></td>
                            <td>
                                <?= $this->Html->link(
                                    'Registrar resultado',
                                    ['action' => 'registrarResultado', $orden->id_orden],
                                    ['class' => 'btn btn-primary btn-sm']
                                ) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
