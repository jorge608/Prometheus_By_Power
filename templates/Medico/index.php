<?php
/**
 * @var \App\View\AppView $this
 * @var bool $esMedicoPropioPerfil
 */
$identity = $this->request->getAttribute('identity');
$rol = strtolower(trim((string)($identity?->get('rol') ?? '')));
$esAdmin = $rol === 'admin';
$esMedico = $rol === 'medico';
?>

<?php if (!empty($esMedicoPropioPerfil) && isset($medicoActual)): ?>
    <!-- ========================================================
         VISTA 1: LO QUE VE EL MÉDICO (Su perfil privado y agenda)
         ======================================================== -->
    <div class="container-fluid py-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div>
                <h2 class="mb-1">Mi Perfil Médico</h2>
                <p class="text-muted mb-0">
                    Dr(a). <?= h($medicoActual->nombre . ' ' . $medicoActual->a_paterno . ' ' . $medicoActual->a_materno) ?>
                </p>
            </div>
            <div>
                <?= $this->Html->link(
                    'Editar mis datos',
                    ['action' => 'edit', $medicoActual->id_medico],
                    ['class' => 'btn btn-outline-primary btn-sm']
                ) ?>
            </div>
        </div>

        <div class="row">
            <!-- Tarjeta de Perfil -->
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header fw-semibold">Datos Profesionales</div>
                    <div class="card-body">
                        <p><strong>CMP:</strong> <?= h($medicoActual->cmp) ?></p>
                        <p><strong>Especialidad:</strong> <?= h($medicoActual->especialidade->nombre_especialidad ?? 'No asignada') ?></p>
                        <p><strong>Teléfono:</strong> <?= h($medicoActual->telefono ?: '—') ?></p>
                        <p><strong>Correo:</strong> <?= h($medicoActual->email ?: '—') ?></p>
                        <p><strong>Estado:</strong> 
                            <span class="badge <?= $medicoActual->estado === 'Activo' ? 'bg-success' : 'bg-secondary' ?>">
                                <?= h($medicoActual->estado) ?>
                            </span>
                        </p>
                        <p><strong>Contratación:</strong> <?= h($medicoActual->fecha_contratacion ? $medicoActual->fecha_contratacion->format('d/m/Y') : '—') ?></p>
                    </div>
                </div>
            </div>

            <!-- Tarjeta de Agenda -->
            <div class="col-md-8 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header fw-semibold">Mi Agenda de Citas</div>
                    <div class="card-body">
                        <?php if (!empty($citas) && count($citas) > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>Fecha</th>
                                            <th>Hora</th>
                                            <th>Paciente</th>
                                            <th>Tipo</th>
                                            <th>Estado</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($citas as $cita): ?>
                                            <tr>
                                                <td><?= h($cita->fecha_cita) ?></td>
                                                <td><?= h($cita->hora_cita) ?></td>
                                                <td>
                                                    <?php if (!empty($cita->paciente)): ?>
                                                        <?= h($cita->paciente->nombre . ' ' . $cita->paciente->a_paterno) ?>
                                                    <?php else: ?>
                                                        Paciente #<?= h($cita->dni) ?>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?= h($cita->tipo_consulta) ?></td>
                                                <td>
                                                    <span class="badge bg-info text-dark"><?= h($cita->estado) ?></span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="text-muted mb-0">No tienes citas programadas para los próximos días.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php else: ?>
    <!-- ========================================================
         VISTA 2: TABLA GENERAL (Admin y Recepción)
         ======================================================== -->
    <div class="container-fluid py-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="mb-0">Gestión de Médicos</h2>
            <?php if ($esAdmin): ?>
                <?= $this->Html->link('Registrar Médico', ['action' => 'add'], ['class' => 'btn btn-primary']) ?>
            <?php endif; ?>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>CMP</th>
                                <th>Especialidad</th>
                                <th>Teléfono</th>
                                <th>Estado</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (($medico ?? []) as $med): ?>
                                <tr>
                                    <td>
                                        <strong><?= h(is_object($med) ? (($med->nombre ?? '') . ' ' . ($med->a_paterno ?? '')) : '') ?></strong><br>
                                        <small class="text-muted"><?= h($med->a_materno) ?></small>
                                    </td>
                                    <td><?= h($med->cmp) ?></td>
                                    <td><?= h($med->especialidade->nombre_especialidad ?? 'N/A') ?></td>
                                    <td><?= h($med->telefono ?: '—') ?></td>
                                    <td>
                                        <span class="badge <?= $med->estado === 'Activo' ? 'bg-success' : 'bg-secondary' ?>">
                                            <?= h($med->estado) ?>
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <?= $this->Html->link('Ver', ['action' => 'view', $med->id_medico], ['class' => 'btn btn-sm btn-outline-secondary']) ?>
                                        
                                        <?php if ($esAdmin): ?>
                                            <?= $this->Html->link('Editar', ['action' => 'edit', $med->id_medico], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                                            <?= $this->Form->postLink('Eliminar', ['action' => 'delete', $med->id_medico], [
                                                'class' => 'btn btn-sm btn-outline-danger',
                                                'confirm' => '¿Seguro que deseas eliminar al médico ' . $med->nombre . '?',
                                            ]) ?>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Paginación -->
                <?php if (!$esMedico): ?>
                <div class="d-flex justify-content-center mt-3">
                    <ul class="pagination pagination-sm mb-0">
                        <?= $this->Paginator->prev('< Anterior') ?>
                        <?= $this->Paginator->numbers() ?>
                        <?= $this->Paginator->next('Siguiente >') ?>
                    </ul>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php endif; ?>