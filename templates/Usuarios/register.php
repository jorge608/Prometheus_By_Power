<?php
/**
 * Registro de Usuarios
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Usuario $usuario
 * @var array<int, string> $roles
 */
$this->assign('title', 'Registro — Prometheus by Power');
?>

<?= $this->Html->css('login') ?>

<main class="auth-main">
    <section class="auth-card">
        <div class="auth-brand mb-3">
            <?= $this->Html->image('604784217_122106691137163862_3409572277959355812_n.svg', ['class' => 'auth-logo', 'alt' => 'Logo']) ?>
            <span class="auth-brand-name">PROMETHEUS <strong>POWER</strong></span>
        </div>

        <h1 class="auth-title text-center mb-1">Crear cuenta</h1>
        <p class="text-center text-secondary small mb-4">Únete a nuestro sistema de gestión médica.</p>

        <?= $this->Flash->render() ?>

        <?= $this->Form->create($usuario, ['url' => ['action' => 'register'], 'id' => 'form-register', 'class' => 'auth-form']) ?>

            <div class="auth-step">1. Perfil de acceso</div>
            <div class="mb-4">
                <?= $this->Form->control('idrol', [
                    'id' => 'select-rol-register',
                    'label' => false,
                    'options' => $roles,
                    'empty' => '-- Selecciona un rol --',
                    'required' => true,
                    'class' => 'form-select',
                ]) ?>
                <div class="form-text mt-2 text-primary" id="aviso-llave" style="display: none;">
                    <strong>Nota:</strong> Al registrarte como médico, recepcionista o enfermería
                    se generará automáticamente una llave de acceso única.
                </div>
            </div>

            <div class="auth-step">2. Datos de la cuenta</div>

            <div class="mb-3">
                <?= $this->Form->control('usuario', [
                    'label' => ['text' => 'Nombre de usuario', 'class' => 'form-label small fw-semibold'],
                    'class' => 'form-control',
                    'required' => true,
                    'maxlength' => 50,
                ]) ?>
            </div>

            <div class="mb-3">
                <?= $this->Form->control('email', [
                    'label' => ['text' => 'Correo electrónico', 'class' => 'form-label small fw-semibold'],
                    'type' => 'email',
                    'class' => 'form-control',
                    'required' => true,
                    'maxlength' => 100,
                ]) ?>
            </div>

            <div class="mb-3">
                <?= $this->Form->control('password', [
                    'label' => ['text' => 'Contraseña', 'class' => 'form-label small fw-semibold'],
                    'type' => 'password',
                    'class' => 'form-control',
                    'required' => true,
                    'minlength' => 6,
                ]) ?>
            </div>

            <div class="mb-3">
                <?= $this->Form->control('confirm_password', [
                    'label' => ['text' => 'Repetir contraseña', 'class' => 'form-label small fw-semibold'],
                    'type' => 'password',
                    'class' => 'form-control',
                    'required' => true,
                    'minlength' => 6,
                ]) ?>
            </div>

            <button type="submit" class="btn btn-fire w-100 mt-4">
                Registrarme
            </button>

        <?= $this->Form->end() ?>

        <p class="text-center small mt-4 mb-0">
            ¿Ya tienes cuenta? <a class="auth-link" href="<?= $this->Url->build(['action' => 'login']) ?>">Inicia sesión</a>
        </p>
    </section>
</main>

<?= $this->Html->script('register') ?>