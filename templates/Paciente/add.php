<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Paciente $paciente
 */
$isEdit = !$paciente->isNew();
$this->assign('title', $isEdit ? 'Editar Paciente' : 'Registrar Paciente');
?>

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
                    <div class="col-md-4 mb-3">
                        <?= $this->Form->control('grupo_sanguineo', ['label' => 'Grupo Sanguíneo', 'class' => 'form-control']) ?>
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