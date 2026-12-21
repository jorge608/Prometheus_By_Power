<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Citum $cita
 * @var array<string, string> $pacientes
 * @var array<int|string, string> $medicos
 * @var array<int|string, string> $recepcionistas
 * @var bool $esPaciente
 * @var string|null $dniPacienteActual
 */
$this->assign('title', 'Nueva Cita');
$esPaciente = !empty($esPaciente);
$urlVolver = $esPaciente
    ? ['controller' => 'Paciente', 'action' => 'index']
    : ['action' => 'index'];

$estados = [
    'Reservada' => 'Reservada',
    'Confirmada' => 'Confirmada',
    'Atendida' => 'Atendida',
    'Cancelada' => 'Cancelada',
    'No Asistio' => 'No Asistio',
];
?>

<div class="container-fluid py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h3 class="mb-0"><?= $esPaciente ? 'Agendar Mi Cita' : 'Agendar Nueva Cita' ?></h3>
            <small class="text-muted">
                <?= $esPaciente
                    ? 'Elige el médico, recepcionista, fecha y hora de tu atención'
                    : 'Selecciona el paciente, médico, fecha y hora de atención' ?>
            </small>
        </div>
        <div class="d-flex gap-2">
            <?php if ($esPaciente): ?>
                <?= $this->Html->link('Volver a mi perfil', ['controller' => 'Paciente', 'action' => 'index'], ['class' => 'btn btn-outline-primary']) ?>
            <?php else: ?>
                <?= $this->Html->link('Volver al listado', ['action' => 'index'], ['class' => 'btn btn-outline-secondary']) ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <?= $this->Form->create($cita) ?>
                <div class="row g-3">
                    <!-- DNI / PACIENTE -->
                    <div class="col-md-6">
                        <?php if ($esPaciente && !empty($dniPacienteActual)): ?>
                            <label class="form-label fw-semibold">Mi DNI</label>
                            <input type="text" class="form-control bg-light" value="<?= h($dniPacienteActual) ?>" readonly>
                            <?= $this->Form->hidden('dni', ['value' => $dniPacienteActual]) ?>
                        <?php else: ?>
                            <?= $this->Form->control('dni', [
                                'label' => ['text' => 'Paciente (DNI)', 'class' => 'form-label fw-semibold'],
                                'options' => $pacientes ?? [],
                                'empty' => '-- Seleccione un paciente --',
                                'class' => 'form-select',
                            ]) ?>
                        <?php endif; ?>
                    </div>

                    <!-- MÉDICO -->
                    <div class="col-md-6">
                        <?= $this->Form->control('idmedico', [
                            'label' => ['text' => 'Médico', 'class' => 'form-label fw-semibold'],
                            'options' => $medicos ?? [],
                            'empty' => '-- Seleccione un doctor --',
                            'class' => 'form-select',
                            'required' => true,
                        ]) ?>
                    </div>

                    <!-- RECEPCIONISTA DISPONIBLE (Solo cuando el paciente crea la cita) -->
                    <?php if ($esPaciente): ?>
                        <div class="col-md-6">
                            <?= $this->Form->control('idrecepcionista', [
                                'label' => ['text' => 'Recepcionista disponible', 'class' => 'form-label fw-semibold'],
                                'options' => $recepcionistas ?? [],
                                'empty' => '-- Seleccione un recepcionista --',
                                'class' => 'form-select',
                                'required' => true,
                            ]) ?>
                        </div>
                    <?php endif; ?>

                    <!-- FECHA Y HORA -->
                    <div class="col-md-6">
                        <?= $this->Form->control('fecha_cita', [
                            'label' => ['text' => 'Fecha de la Cita', 'class' => 'form-label fw-semibold'],
                            'type' => 'date',
                            'class' => 'form-control',
                            'min' => date('Y-m-d'),
                            'required' => true,
                        ]) ?>
                    </div>

                    <div class="col-md-6">
                        <?= $this->Form->control('hora_cita', [
                            'label' => ['text' => 'Hora de la Cita', 'class' => 'form-label fw-semibold'],
                            'type' => 'time',
                            'class' => 'form-control',
                            'required' => true,
                        ]) ?>
                    </div>

                    <!-- TIPO DE CONSULTA -->
                    <div class="col-md-6">
                        <?= $this->Form->control('tipo_consulta', [
                            'label' => ['text' => 'Tipo de Consulta', 'class' => 'form-label fw-semibold'],
                            'options' => [
                                'Primera Vez' => 'Primera Vez',
                                'Reevaluacion' => 'Reevaluación',
                                'Emergencia' => 'Emergencia',
                                'Control' => 'Control',
                            ],
                            'class' => 'form-select',
                            'required' => true,
                        ]) ?>
                    </div>

                    <!-- ESTADO (Seleccionable para todos los roles) -->
                    <div class="col-md-6">
                        <?= $this->Form->control('estado', [
                            'label' => ['text' => 'Estado', 'class' => 'form-label fw-semibold'],
                            'type' => 'select',
                            'options' => $estados,
                            'empty' => false,
                            'value' => 'Reservada',
                            'class' => 'form-select',
                            'required' => true,
                        ]) ?>
                    </div>

                    <!-- MOTIVO CANCELACIÓN (Solo admin / recepcionista / médico) -->
                    <?php if (!$esPaciente): ?>
                        <div class="col-md-12">
                            <?= $this->Form->control('motivo_cancelacion', [
                                'label' => ['text' => 'Motivo de Cancelación (opcional)', 'class' => 'form-label fw-semibold'],
                                'class' => 'form-control',
                                'placeholder' => 'Si se cancela la cita, indica el motivo',
                            ]) ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <?= $this->Html->link('Cancelar', $urlVolver, ['class' => 'btn btn-outline-secondary']) ?>
                    <?= $this->Form->button(
                        $esPaciente ? 'Reservar Cita' : 'Guardar Cita',
                        ['class' => 'btn btn-primary']
                    ) ?>
                </div>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>