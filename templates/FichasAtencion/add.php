<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\FichasAtencion $fichasAtencionEntity
 * @var array<int, string> $historias
 * @var array<int, string> $medicos
 * @var array<int, string> $citas
 * @var array<int, string> $triajes
 */
$this->assign('title', 'Nueva Ficha de Atención');
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="auth-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="mb-0">Nueva Ficha de Atención</h3>
                    <?= $this->Html->link('← Volver al listado', ['action' => 'index'], ['class' => 'btn btn-outline-secondary btn-sm']) ?>
                </div>

                <?= $this->Flash->render() ?>

                <?= $this->Form->create($fichasAtencionEntity) ?>

                <div class="row g-3">
                    <div class="col-md-6">
                        <?= $this->Form->control('idhistoria', [
                            'label' => 'Historia Clínica',
                            'options' => $historias,
                            'class' => 'form-select',
                            'empty' => 'Seleccione una historia',
                            'required' => true,
                        ]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $this->Form->control('idmedico', [
                            'label' => 'Médico',
                            'options' => $medicos,
                            'class' => 'form-select',
                            'empty' => 'Seleccione un médico',
                            'required' => true,
                        ]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $this->Form->control('idcita', [
                            'label' => 'Cita (opcional)',
                            'options' => $citas,
                            'class' => 'form-select',
                            'empty' => '— Sin cita —',
                        ]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $this->Form->control('idtriaje', [
                            'label' => 'Triaje (opcional)',
                            'options' => $triajes,
                            'class' => 'form-select',
                            'empty' => '— Sin triaje —',
                        ]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $this->Form->control('fecha_hora', [
                            'label' => 'Fecha y Hora',
                            'type' => 'datetime-local',
                            'class' => 'form-control',
                        ]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $this->Form->control('diagnostico_cie10', [
                            'label' => 'Diagnóstico (CIE-10)',
                            'class' => 'form-control',
                            'required' => true,
                        ]) ?>
                    </div>
                    <div class="col-12">
                        <?= $this->Form->control('subjetivo', [
                            'label' => 'Subjetivo',
                            'type' => 'textarea',
                            'class' => 'form-control',
                            'rows' => 3,
                            'required' => true,
                        ]) ?>
                    </div>
                    <div class="col-12">
                        <?= $this->Form->control('objetivo', [
                            'label' => 'Objetivo',
                            'type' => 'textarea',
                            'class' => 'form-control',
                            'rows' => 3,
                            'required' => true,
                        ]) ?>
                    </div>
                    <div class="col-12">
                        <?= $this->Form->control('plan_trabajo', [
                            'label' => 'Plan de trabajo',
                            'type' => 'textarea',
                            'class' => 'form-control',
                            'rows' => 3,
                        ]) ?>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <?= $this->Html->link('Cancelar', ['action' => 'index'], ['class' => 'btn btn-outline-secondary']) ?>
                    <?= $this->Form->button('Guardar Ficha', ['class' => 'btn btn-fire']) ?>
                </div>

                <?= $this->Form->end() ?>
            </div>
        </div>
    </div>
</div>