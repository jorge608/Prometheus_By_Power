<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Usuario $usuario
 * @var array<int, string> $roles
 */
?>
<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Editar usuario</h1>
        <?= $this->Html->link('Volver a usuarios', ['action' => 'index'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <div class="card">
        <div class="card-body">
            <?= $this->Form->create($usuario) ?>
            <?= $this->Form->control('usuario', ['label' => 'Nombre de usuario', 'required' => true]) ?>
            <?= $this->Form->control('email', ['label' => 'Correo electrónico', 'required' => true]) ?>
            <?= $this->Form->control('password', [
                'label' => 'Nueva contraseña (déjala vacía para conservar la actual)',
                'type' => 'password',
                'value' => '',
                'autocomplete' => 'new-password',
                'required' => false,
            ]) ?>
            <div class="mb-3">
                <?= $this->Form->control('confirm_password', [
                    'label' => ['text' => 'Repetir contraseña (solo si cambias la actual)', 'class' => 'form-label small fw-semibold'],
                    'type' => 'password',
                    'class' => 'form-control',
                    'value' => '',
                    'autocomplete' => 'new-password',
                    'required' => false,
                    'minlength' => 6,
                ]) ?>
            </div>
            <?= $this->Form->control('idrol', ['label' => 'Rol', 'options' => $roles]) ?>
            <?= $this->Form->control('activo', ['label' => 'Cuenta activa', 'type' => 'checkbox']) ?>
            <?= $this->Form->button('Guardar cambios', ['class' => 'btn btn-primary']) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>