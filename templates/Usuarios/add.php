<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Usuario $usuario
 * @var array<int, string> $roles
 */
?>
<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Crear usuario</h1>
        <?= $this->Html->link('Volver a usuarios', ['action' => 'index'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <div class="card">
        <div class="card-body">
            <?= $this->Form->create($usuario) ?>
            <?= $this->Form->control('usuario', ['label' => 'Nombre de usuario', 'required' => true]) ?>
            <?= $this->Form->control('email', ['label' => 'Correo electrónico', 'required' => true]) ?>
            <?= $this->Form->control('password', [
                'label' => 'Contraseña',
                'type' => 'password',
                'value' => '',
                'autocomplete' => 'new-password',
                'required' => true,
            ]) ?>
            <div class="mb-3">
                <?= $this->Form->control('confirm_password', [
                    'label' => ['text' => 'Repetir contraseña', 'class' => 'form-label small fw-semibold'],
                    'type' => 'password',
                    'class' => 'form-control',
                    'value' => '',
                    'autocomplete' => 'new-password',
                    'required' => true,
                    'minlength' => 6,
                ]) ?>
            </div>
            <?= $this->Form->control('idrol', ['label' => 'Rol', 'options' => $roles, 'empty' => 'Selecciona un rol']) ?>
            <p class="form-text">Las cuentas de médico y recepcionista también requieren una llave de acceso asociada desde Seguridad y acceso.</p>
            <?= $this->Form->control('activo', ['label' => 'Cuenta activa', 'type' => 'checkbox', 'checked' => true]) ?>
            <?= $this->Form->button('Crear usuario', ['class' => 'btn btn-primary']) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>