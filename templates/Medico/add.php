<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Medico $medicoEntity
 * @var array $especialidades
 */
$isEdit = !$medicoEntity->isNew();
$identity = $this->request->getAttribute('identity');
$rol = strtolower(trim((string)($identity?->get('rol') ?? '')));
$esAdmin = $rol === 'admin';

$this->assign('title', $isEdit ? 'Editar Médico' : 'Registrar Médico');
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="auth-card p-4">
                <h3 class="mb-4"><?= $isEdit ? 'Editar Perfil Médico' : 'Completar Registro Médico' ?></h3>

                <?= $this->Form->create($medicoEntity) ?>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <?= $this->Form->control('nombre', [
                            'label' => 'Nombres',
                            'class' => 'form-control',
                            'required' => true,
                        ]) ?>
                    </div>
                    <div class="col-md-4 mb-3">
                        <?= $this->Form->control('a_paterno', [
                            'label' => 'Apellido Paterno',
                            'class' => 'form-control',
                            'required' => true,
                        ]) ?>
                    </div>
                    <div class="col-md-4 mb-3">
                        <?= $this->Form->control('a_materno', [
                            'label' => 'Apellido Materno',
                            'class' => 'form-control',
                            'required' => true,
                        ]) ?>
                    </div>

                    <div class="col-md-4 mb-3">
                        <?= $this->Form->control('cmp', [
                            'label' => 'CMP (Colegiatura)',
                            'class' => 'form-control',
                            'required' => true,
                            'readonly' => $isEdit,
                        ]) ?>
                    </div>

                    <div class="col-md-4 mb-3">
                        <?= $this->Form->control('idespecialidad', [
                            'label' => 'Especialidad',
                            'options' => $especialidades,
                            'class' => 'form-select',
                            'required' => true,
                            'empty' => 'Seleccione una especialidad',
                        ]) ?>
                    </div>

                    <div class="col-md-4 mb-3">
                        <?= $this->Form->control('telefono', [
                            'label' => 'Teléfono',
                            'class' => 'form-control',
                        ]) ?>
                    </div>

                    <div class="col-md-4 mb-3">
                        <?= $this->Form->control('email', [
                            'label' => 'Correo Electrónico',
                            'type' => 'email',
                            'class' => 'form-control',
                        ]) ?>
                    </div>

                    <div class="col-md-4 mb-3">
                        <?= $this->Form->control('fecha_contratacion', [
                            'label' => 'Fecha de Contratación',
                            'type' => 'date',
                            'class' => 'form-control',
                        ]) ?>
                    </div>

                    <?php if ($esAdmin || !$isEdit): ?>
                        <div class="col-md-4 mb-3">
                            <?= $this->Form->control('estado', [
                                'label' => 'Estado',
                                'options' => ['Activo' => 'Activo', 'Inactivo' => 'Inactivo'],
                                'class' => 'form-select',
                                'default' => 'Activo',
                            ]) ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <?= $this->Html->link('Cancelar', ['action' => 'index'], ['class' => 'btn btn-outline-secondary']) ?>
                    <?= $this->Form->button(
                        $isEdit ? 'Guardar Cambios' : 'Registrar Perfil',
                        ['class' => 'btn btn-fire']
                    ) ?>
                </div>

                <?= $this->Form->end() ?>
            </div>
        </div>
    </div>
</div>