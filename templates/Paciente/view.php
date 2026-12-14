<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Paciente $paciente
 * @var \Cake\Datasource\ResultSetInterface $citas
 * @var \App\Model\Entity\HistoriaClinica $historiaClinica
 */
$this->assign('title', 'Detalle del Paciente');
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Ficha del Paciente</h2>
        <?= $this->Html->link('Volver', ['action' => 'index'], ['class' => 'btn btn-outline-secondary btn-sm']) ?>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header fw-semibold">Datos Personales</div>
                <div class="card-body">
                    <h4><?= h($paciente->nombre . ' ' . $paciente->a_paterno . ' ' . $paciente->a_materno) ?></h4>
                    <p><strong>DNI:</strong> <?= h($paciente->dni) ?></p>
                    <p><strong>Nacimiento:</strong> <?= h($paciente->fecha_nacimiento) ?></p>
                    <p><strong>Género:</strong> <?= h($paciente->genero) ?></p>
                    <p><strong>Teléfono:</strong> <?= h($paciente->telefono) ?></p>
                    <p><strong>Correo:</strong> <?= h($paciente->email) ?></p>
                    <p><strong>Grupo Sanguíneo:</strong> <?= h($paciente->grupo_sanguineo ?: '—') ?></p>
                </div>
            </div>
        </div>

        <div class="col-md-8 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header fw-semibold">Historia Clínica y Atenciones</div>
                <div class="card-body">
                    <?php if (!empty($historiaClinica)): ?>
                        <p class="mb-3"><strong>Código:</strong> <?= h($historiaClinica->codigo_historia) ?></p>
                        
                        <?php if (!empty($historiaClinica->fichas_atencion)): ?>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Fecha</th>
                                            <th>Diagnóstico</th>
                                            <th>Plan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($historiaClinica->fichas_atencion as $ficha): ?>
                                            <tr>
                                                <td><?= h($ficha->fecha_hora) ?></td>
                                                <td><?= h($ficha->diagnostico_cie10) ?></td>
                                                <td><?= h($ficha->plan_trabajo) ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="text-muted">No hay atenciones registradas aún.</p>
                        <?php endif; ?>
                    <?php else: ?>
                        <p class="text-muted">Este paciente no tiene historia clínica generada.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>