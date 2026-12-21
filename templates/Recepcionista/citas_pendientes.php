<?php
/**
 * @var \App\View\AppView $this
 * @var iterable $citas
 */
$this->assign('title', 'Citas Pendientes de Aceptar');
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-0">Citas pendientes de aceptar</h3>
            <small class="text-muted">Acepta las citas que los pacientes agendaron para notificar al médico.</small>
        </div>
        <?= $this->Html->link('Volver al panel', ['action' => 'index'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?= $this->Flash->render() ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <?php if (!empty($citas) && count($citas) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Fecha</th>
                                <th>Hora</th>
                                <th>DNI</th>
                                <th>Paciente</th>
                                <th>Médico</th>
                                <th>Especialidad</th>
                                <th>Tipo</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($citas as $cita): ?>
                                <tr>
                                    <td><?= h($cita->fecha_cita) ?></td>
                                    <td><?= h($cita->hora_cita) ?></td>
                                    <td><?= h($cita->dni) ?></td>
                                    <td>
                                        <?= !empty($cita->paciente)
                                            ? h($cita->paciente->nombre . ' ' . $cita->paciente->a_paterno)
                                            : h($cita->dni) ?>
                                    </td>
                                    <td>
                                        <?= !empty($cita->medico)
                                            ? h($cita->medico->nombre . ' ' . $cita->medico->a_paterno)
                                            : 'Médico #' . h($cita->idmedico) ?>
                                    </td>
                                    <td><?= h($cita->medico->especialidade->nombre_especialidad ?? '—') ?></td>
                                    <td><?= h($cita->tipo_consulta) ?></td>
                                    <td class="text-end">
                                        <?= $this->Form->postLink(
                                            'Aceptar',
                                            ['action' => 'aceptar', $cita->id_cita],
                                            [
                                                'class' => 'btn btn-sm btn-success',
                                                'confirm' => '¿Aceptar esta cita y notificar al médico?',
                                            ]
                                        ) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info mb-0">No tienes citas pendientes por aceptar.</div>
            <?php endif; ?>
        </div>
    </div>
</div>