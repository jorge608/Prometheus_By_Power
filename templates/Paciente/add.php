<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Paciente $paciente
 */
$isEdit = !$paciente->isNew();
$this->assign('title', $isEdit ? 'Editar Paciente' : 'Registrar Paciente');

$gruposSanguineos = [
    'A+' => 'A+',
    'A-' => 'A-',
    'B+' => 'B+',
    'B-' => 'B-',
    'AB+' => 'AB+',
    'AB-' => 'AB-',
    'O+' => 'O+',
    'O-' => 'O-',
];
?>

<style>
    .gs-bubble {
        position: absolute;
        z-index: 1050;
        max-width: 280px;
        background: #ffffff;
        border: 1px solid #d0d7de;
        border-radius: 12px;
        padding: 12px 14px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, .12);
        font-size: .875rem;
        color: #24292f;
        animation: gsFadeIn .18s ease-out;
    }
    .gs-bubble::after {
        content: "";
        position: absolute;
        bottom: -7px;
        left: 24px;
        width: 12px;
        height: 12px;
        background: #ffffff;
        border-right: 1px solid #d0d7de;
        border-bottom: 1px solid #d0d7de;
        transform: rotate(45deg);
    }
    .gs-bubble h6 {
        margin: 0 0 6px;
        font-weight: 700;
        color: #0d6efd;
    }
    .gs-bubble ul {
        margin: 6px 0 0;
        padding-left: 18px;
    }
    .gs-bubble li { margin-bottom: 4px; }
    .gs-bubble .gs-close {
        position: absolute;
        top: 6px;
        right: 8px;
        border: 0;
        background: transparent;
        font-size: 1rem;
        color: #6c757d;
        cursor: pointer;
    }
    @keyframes gsFadeIn {
        from { opacity: 0; transform: translateY(6px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .gs-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 999px;
        background: #eef4ff;
        color: #0d6efd;
        font-size: .75rem;
        font-weight: 600;
    }
    .gs-help-btn {
        border: 0;
        background: transparent;
        color: #0d6efd;
        font-size: .8rem;
        text-decoration: underline;
        cursor: pointer;
        padding: 0;
    }
    #grupoSanguineoCard { position: relative; }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="auth-card p-4">
                <h3 class="mb-4"><?= $isEdit ? 'Editar Datos del Paciente' : 'Completar Registro de Paciente' ?></h3>

                <?= $this->Form->create($paciente) ?>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <?= $this->Form->control('dni', [
                            'label' => 'DNI (8 dígitos)',
                            'class' => 'form-control',
                            'required' => true,
                            'type' => 'text',
                            'maxlength' => 8,
                        ]) ?>
                    </div>

                    <div class="col-md-4 mb-3">
                        <?= $this->Form->control('nombre', ['label' => 'Nombres', 'class' => 'form-control', 'required' => true]) ?>
                    </div>
                    <div class="col-md-4 mb-3">
                        <?= $this->Form->control('a_paterno', ['label' => 'Apellido Paterno', 'class' => 'form-control', 'required' => true]) ?>
                    </div>
                    <div class="col-md-4 mb-3">
                        <?= $this->Form->control('a_materno', ['label' => 'Apellido Materno', 'class' => 'form-control', 'required' => true]) ?>
                    </div>
                    <div class="col-md-4 mb-3">
                        <?= $this->Form->control('fecha_nacimiento', ['label' => 'Fecha de Nacimiento', 'type' => 'date', 'class' => 'form-control', 'required' => true]) ?>
                    </div>
                    <div class="col-md-4 mb-3">
                        <?= $this->Form->control('genero', [
                            'label' => 'Género',
                            'options' => ['Masculino' => 'Masculino', 'Femenino' => 'Femenino', 'Otro' => 'Otro'],
                            'class' => 'form-select',
                            'required' => true,
                            'empty' => 'Seleccione género'
                        ]) ?>
                    </div>

                    <div class="col-md-4 mb-3">
                        <?= $this->Form->control('telefono', ['label' => 'Teléfono', 'class' => 'form-control']) ?>
                    </div>
                    <div class="col-md-4 mb-3">
                        <?= $this->Form->control('email', ['label' => 'Correo', 'type' => 'email', 'class' => 'form-control']) ?>
                    </div>

                    <!-- GRUPO SANGUÍNEO CON BURBUJA -->
                    <div class="col-md-4 mb-3" id="grupoSanguineoCard">
                        <?= $this->Form->control('grupo_sanguineo', [
                            'label' => [
                                'text' => 'Grupo Sanguíneo <span class="gs-chip">Ayuda</span>',
                                'escape' => false,
                            ],
                            'type' => 'select',
                            'options' => $gruposSanguineos,
                            'empty' => '-- No lo sé / Consultar --',
                            'class' => 'form-select',
                            'id' => 'grupoSanguineoSelect',
                        ]) ?>
                        <button type="button" class="gs-help-btn mt-1" id="btnAyudaGrupo">
                            ¿Cómo sé mi grupo sanguíneo?
                        </button>
                    </div>

                    <div class="col-12 mb-3">
                        <?= $this->Form->control('direccion', ['label' => 'Dirección', 'class' => 'form-control']) ?>
                    </div>

                    <div class="col-md-6 mb-3">
                        <?= $this->Form->control('contacto_emergencia', ['label' => 'Contacto de Emergencia', 'class' => 'form-control']) ?>
                    </div>
                    <div class="col-md-6 mb-3">
                        <?= $this->Form->control('telefono_emergencia', ['label' => 'Teléfono de Emergencia', 'class' => 'form-control']) ?>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <?= $this->Html->link('Cancelar', ['action' => 'index'], ['class' => 'btn btn-outline-secondary']) ?>
                    <?= $this->Form->button($isEdit ? 'Guardar Cambios' : 'Registrar Paciente', ['class' => 'btn btn-fire']) ?>
                </div>

                <?= $this->Form->end() ?>
            </div>
        </div>
    </div>
</div>

<?= $this->Html->script('paciente') ?>