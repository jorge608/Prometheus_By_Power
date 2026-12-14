<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Medico $medicoEntity
 * @var \Cake\Datasource\ResultSetInterface $citas
 */
$this->assign('title', 'Detalle del Médico');
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Perfil del Médico</h2>
        <?= $this->Html->link('Volver al listado', ['action' => 'index'], ['class' => 'btn btn-outline-secondary btn-sm']) ?>
    </div>

    <div class="row">
        <!-- Tarjeta de Datos -->
        <div class="col-md-5 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header fw-semibold">Datos Personales y Profesionales</div>
                <div class="card-body">
                    <h4 class="mb-3">Dr(a). <?= h($medicoEntity->nombre . ' ' . $medicoEntity->a_paterno . ' ' . $medicoEntity->a_materno) ?></h4>
                    
                    <p><strong>CMP:</strong> <?= h($medicoEntity->cmp) ?></p>
                    <p><strong>Especialidad:</strong> <?= h($medicoEntity->especialidade->nombre_especialidad ?? 'No asignada') ?></p>
                    <p><strong>Teléfono:</strong> <?= h($medicoEntity->telefono ?: '—') ?></p>
                    <p><strong>Correo:</strong> <?= h($medicoEntity->email ?: '—') ?></p>
                    <p><strong>Fecha de Contratación:</strong> <?= h($medicoEntity->fecha_contratacion ? $medicoEntity->fecha_contratacion->format('d/m/Y') : '—') ?></p>
                    <p><strong>Estado:</strong> 
                        <span class="badge <?= $medicoEntity->estado === 'Activo' ? 'bg-success' : 'bg-secondary' ?>">
                            <?= h($medicoEntity->estado) ?>
                        </span>
                    </p>
                </div>
            </div>
        </div>

        <!-- Tarjeta de Citas -->
        <div class="col-md-7 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header fw-semibold">Historial de Citas</div>
                <div class="card-body">
                    <?php if (!empty($citas) && count($citas) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-striped align-middle">
                                <thead>
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Hora</th>
                                        <th>Paciente</th>
                                        <th>Estado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($citas as $cita): ?>
                                        <tr>
                                            <td><?= h($cita->fecha_cita) ?></td>
                                            <td><?= h($cita->hora_cita) ?></td>
                                            <td><?= h($cita->paciente->nombre ?? $cita->dni) ?></td>
                                            <td>
                                                <span class="badge bg-info text-dark"><?= h($cita->estado) ?></span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted mb-0">Este médico aún no tiene citas registradas en el sistema.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>