<?php
/**
 * @var \App\View\AppView $this
 * @var bool $esPacientePropiosDatos
 * @var array $citasChat
 */
$identity = $this->request->getAttribute('identity');
$rol = strtolower(trim((string)($identity?->get('rol') ?? '')));
$esAdmin = $rol === 'admin';
?>

<?php if (!empty($esPacientePropiosDatos) && isset($pacienteActual)): ?>
    <div class="container-fluid py-4" style="padding-top: 90px;">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div>
                <h2 class="mb-1">Mi Perfil de Paciente</h2>
                <p class="text-muted mb-0">
                    <?= h(trim(($pacienteActual->nombre ?? '') . ' ' . ($pacienteActual->a_paterno ?? '') . ' ' . ($pacienteActual->a_materno ?? ''))) ?>
                    &middot; <strong>DNI:</strong> <?= h($pacienteActual->dni ?? '') ?>
                </p>
            </div>
            <div>
                <?= $this->Html->link(
                    'Editar mis datos',
                    ['controller' => 'Paciente', 'action' => 'edit', $pacienteActual->dni],
                    ['class' => 'btn btn-outline-primary btn-sm']
                ) ?>
            </div>
        </div>

        <div class="card mb-4 shadow-sm">
            <div class="card-header fw-semibold">Datos Personales y Clínicos</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4"><strong>DNI:</strong> <?= h($pacienteActual->dni ?? '—') ?></div>
                    <div class="col-md-4"><strong>Fecha de nacimiento:</strong> <?= h($pacienteActual->fecha_nacimiento ?? '—') ?></div>
                    <div class="col-md-4"><strong>Género:</strong> <?= h($pacienteActual->genero ?? '—') ?></div>
                    <div class="col-md-4"><strong>Grupo sanguíneo:</strong> <?= h($pacienteActual->grupo_sanguineo ?: 'No registrado') ?></div>
                    <div class="col-md-4"><strong>Teléfono:</strong> <?= h($pacienteActual->telefono ?: '—') ?></div>
                    <div class="col-md-4"><strong>Correo:</strong> <?= h($pacienteActual->email ?: '—') ?></div>
                    <div class="col-md-6"><strong>Dirección:</strong> <?= h($pacienteActual->direccion ?: '—') ?></div>
                    <div class="col-md-3"><strong>Contacto emergencia:</strong> <?= h($pacienteActual->contacto_emergencia ?: '—') ?></div>
                    <div class="col-md-3"><strong>Tel. emergencia:</strong> <?= h($pacienteActual->telefono_emergencia ?: '—') ?></div>
                </div>
            </div>
        </div>

        <div class="card mb-4 shadow-sm">
            <div class="card-header fw-semibold d-flex justify-content-between align-items-center">
                <span>Mis Citas</span>
                <?= $this->Html->link(
                    'Agendar nueva cita',
                    ['controller' => 'Cita', 'action' => 'add'],
                    ['class' => 'btn btn-sm btn-primary']
                ) ?>
            </div>
            <div class="card-body">
                <?php if (!empty($citas) && is_iterable($citas) && count($citas) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-striped align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Hora</th>
                                    <th>Médico</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($citas as $cita): ?>
                                    <?php
                                    $medicoObj = $cita->medico ?? $cita->medicos ?? null;

                                    if (is_array($medicoObj) || $medicoObj instanceof \Traversable) {
                                        foreach ($medicoObj as $m) {
                                            $medicoObj = $m;
                                            break;
                                        }
                                    }

                                    $nombreMedico = '';
                                    if (is_object($medicoObj)) {
                                        $nombreMedico = trim(
                                            ($medicoObj->nombre ?? '') . ' ' .
                                            ($medicoObj->a_paterno ?? '') . ' ' .
                                            ($medicoObj->a_materno ?? '')
                                        );
                                    }
                                    ?>
                                    <tr>
                                        <td><?= h($cita->fecha_cita ?? '—') ?></td>
                                        <td><?= h($cita->hora_cita ?? '—') ?></td>
                                        <td><?= $nombreMedico !== '' ? h($nombreMedico) : 'Por asignar' ?></td>
                                        <td><span class="badge bg-secondary"><?= h($cita->estado ?? '—') ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted mb-0">No tienes citas registradas por el momento.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="card mb-4 shadow-sm">
            <div class="card-header fw-semibold">Triaje — Chat con Enfermería</div>
            <div class="card-body">
                <?php if (!empty($citasChat)): ?>
                    <p class="text-muted">Tu chat está disponible para tus citas activas.</p>
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach ($citasChat as $citaChat): ?>
                            <?php $idCita = $citaChat->id_cita ?? $citaChat->id ?? null; ?>
                            <?php if ($idCita !== null): ?>
                                <?= $this->Html->link(
                                    'Abrir chat · ' . h($citaChat->fecha_cita) . ' ' . h($citaChat->hora_cita),
                                    ['controller' => 'Paciente', 'action' => 'triajeChat', (int)$idCita],
                                    ['class' => 'btn btn-outline-success']
                                ) ?>
                            <?php else: ?>
                                <span class="btn btn-outline-secondary disabled">Cita sin ID</span>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted mb-0">
                        El acceso aparecerá cuando tengas una cita activa.
                    </p>
                <?php endif; ?>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header fw-semibold">Mi Historia Clínica</div>
            <div class="card-body">
                <?php if (!empty($historiaClinica)): ?>
                    <div class="mb-3">
                        <strong>Código de Historia:</strong> <?= h($historiaClinica->codigo_historia ?? '—') ?>
                    </div>
                    <?php if (!empty($historiaClinica->fichas_atencion) && is_iterable($historiaClinica->fichas_atencion)): ?>
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Diagnóstico</th>
                                        <th>Plan de trabajo</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($historiaClinica->fichas_atencion as $ficha): ?>
                                        <tr>
                                            <td><?= h($ficha?->fecha_hora ?? '—') ?></td>
                                            <td><?= h($ficha?->diagnostico_cie10 ?? '—') ?></td>
                                            <td><?= h($ficha?->plan_trabajo ?: '—') ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted mb-0">Aún no tienes atenciones médicas registradas.</p>
                    <?php endif; ?>
                <?php else: ?>
                    <p class="text-muted mb-0">Aún no se ha generado tu historia clínica.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

<?php else: ?>
    <div class="container-fluid py-3 mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="mb-0">Gestión de Pacientes</h2>
            <?= $this->Html->link('Registrar Paciente', ['controller' => 'Paciente', 'action' => 'add'], ['class' => 'btn btn-primary']) ?>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>DNI</th>
                        <th>Apellidos y Nombres</th>
                        <th>Teléfono</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (($paciente ?? []) as $item): ?>
                        <?php
                        $dniItem = is_object($item) ? ($item->dni ?? '') : '';
                        $nombreItem = is_object($item)
                            ? trim(($item->a_paterno ?? '') . ' ' . ($item->a_materno ?? '') . ', ' . ($item->nombre ?? ''))
                            : '';
                        ?>
                        <tr>
                            <td><?= h($dniItem) ?></td>
                            <td><?= h($nombreItem !== ', ' ? $nombreItem : '—') ?></td>
                            <td><?= h(is_object($item) ? ($item->telefono ?: '—') : '—') ?></td>
                            <td><?= !empty(is_object($item) ? ($item->activo ?? false) : false) ? 'Activo' : 'Inactivo' ?></td>
                            <td class="text-end">
                                <?php if ($dniItem !== ''): ?>
                                    <?= $this->Html->link('Ver', ['controller' => 'Paciente', 'action' => 'view', $dniItem], ['class' => 'btn btn-sm btn-outline-secondary']) ?>
                                    <?= $this->Html->link('Editar', ['controller' => 'Paciente', 'action' => 'edit', $dniItem], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                                    <?php if ($esAdmin): ?>
                                        <?= $this->Form->postLink('Eliminar', ['controller' => 'Paciente', 'action' => 'delete', $dniItem], [
                                            'class' => 'btn btn-sm btn-outline-danger',
                                            'confirm' => '¿Seguro que deseas eliminar a este paciente?',
                                        ]) ?>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center mt-3">
            <ul class="pagination pagination-sm mb-0">
                <?= $this->Paginator->prev('< Anterior') ?>
                <?= $this->Paginator->numbers() ?>
                <?= $this->Paginator->next('Siguiente >') ?>
            </ul>
        </div>
    </div>
<?php endif; ?>