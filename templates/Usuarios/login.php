<?php
/**
 * Login de Usuarios
 *
 * @var \App\View\AppView $this
 * @var array<int, string> $roles
 */

$this->assign('title', 'Iniciar sesión — Prometheus by Power');

// Roles que requieren llave (deben coincidir con UsuariosController::ROLES_CON_LLAVE)
$slugsConLlave = ['medico', 'recepcionista', 'enfermeria'];
$slugToId = [];
$idToSlug = [];
foreach ($roles as $idRol => $nombreRol) {
    $slug = strtolower(trim((string)$nombreRol));
    $slugToId[$slug] = (int)$idRol;
    $idToSlug[(int)$idRol] = $slug;
}

// Rol seleccionado: por GET (?role=medico) o por POST previo
$selectedSlug = strtolower(trim((string)($this->request->getQuery('role') ?? '')));
if ($selectedSlug !== '' && !isset($slugToId[$selectedSlug])) {
    $selectedSlug = '';
}

$selectedId   = $selectedSlug !== '' ? $slugToId[$selectedSlug] : 0;
$requiereLlave = in_array($selectedSlug, $slugsConLlave, true);
$etiqueta     = $selectedSlug !== '' ? (string)$roles[$selectedId] : '';
$oldLogin = (string)($this->request->getData('identificador') ?? '');
$llaveSesion = (string)$this->request->getSession()->consume('llaveGenerada');
?>

<?= $this->Html->css('login') ?>

<main class="auth-main">
    <section class="auth-card">
        <div class="auth-brand mb-3">
            <?= $this->Html->image('604784217_122106691137163862_3409572277959355812_n.svg', ['class' => 'auth-logo', 'alt' => 'Logo']) ?>
            <span class="auth-brand-name">PROMETHEUS <strong>POWER</strong></span>
        </div>
        <h1 class="auth-title text-center mb-1">Iniciar sesión</h1>
        <p class="text-center text-secondary small mb-4">Elige tu perfil y completa tus datos.</p>

        <?php if ($llaveSesion !== ''): ?>
            <div class="alert alert-warning small">
                <strong>Llave generada:</strong> <code><?= h($llaveSesion) ?></code>
            </div>
        <?php endif; ?>

        <?= $this->Flash->render() ?>

        <?= $this->Form->create(null, [
            'url' => ['controller' => 'Usuarios', 'action' => 'login'],
            'id' => 'form-login',
            'class' => 'auth-form',
            'data-con-llave' => json_encode($slugsConLlave),
        ]) ?>

            <input type="hidden" name="role_type" id="role_type" value="<?= h($selectedSlug) ?>">
            <input type="hidden" name="idrol" id="idrol" value="<?= h((string)$selectedId) ?>">

            <div class="auth-step">1. Perfil de acceso</div>
            <nav class="role-grid mb-2" aria-label="Perfil de acceso">
                <?php foreach ($roles as $idRol => $nombreRol): ?>
                    <?php $slug = strtolower(trim((string)$nombreRol)); $activo = $slug === $selectedSlug; ?>
                    <a class="role-option<?= $activo ? ' active' : '' ?>"
                       href="<?= $this->Url->build(['action' => 'login', '?' => ['role' => $slug]]) ?>"
                       data-role="<?= h($slug) ?>" data-idrol="<?= h((string)$idRol) ?>" data-label="<?= h($nombreRol) ?>"
                       aria-selected="<?= $activo ? 'true' : 'false' ?>"><?= h($nombreRol) ?></a>
                <?php endforeach; ?>
            </nav>

            <p id="ayuda-rol" class="text-center text-secondary small mb-0<?= $selectedSlug !== '' ? ' d-none' : '' ?>">
                Selecciona un perfil para continuar.
            </p>

            <fieldset id="campos" class="auth-fields mt-4<?= $selectedSlug !== '' ? '' : ' d-none' ?>" <?= $selectedSlug !== '' ? '' : 'disabled' ?>>
                <div class="auth-step">2. Credenciales</div>

                <div class="mb-3">
                    <label for="identificador" class="form-label small fw-semibold">Usuario o correo</label>
                    <input type="text" class="form-control" id="identificador" name="identificador" value="<?= h($oldLogin) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label small fw-semibold">Contraseña</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="password" name="password" required>
                        <button type="button" class="btn btn-outline-secondary toggle-pass" data-target="password">Ver</button>
                    </div>
                </div>

                <div id="bloque-llave" class="mb-3<?= $requiereLlave ? '' : ' d-none' ?>">
                    <label for="llave_unica" class="form-label small fw-semibold text-danger">Llave Única (Acceso Especial)</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="llave_unica" name="llave_unica" maxlength="64"
                               <?= $requiereLlave ? 'required' : 'disabled' ?>>
                        <button type="button" class="btn btn-outline-secondary toggle-pass" data-target="llave_unica">Ver</button>
                    </div>
                    <div class="form-text">Ingresa tu llave generada o asignada para este perfil.</div>
                </div>

                <button type="submit" id="btn-enviar" class="btn btn-fire w-100 mt-2">Entrar</button>
            </fieldset>
        <?= $this->Form->end() ?>

        <p class="text-center small mt-4 mb-0<?= $selectedSlug === 'admin' ? ' d-none' : '' ?>">
            ¿Aún no tienes cuenta? <a class="auth-link" href="<?= $this->Url->build(['action' => 'register']) ?>">Regístrate</a>
        </p>
    </section>
</main>

<?= $this->Html->script('auth') ?>