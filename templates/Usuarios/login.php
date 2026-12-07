<?php
/**
 * Login de Usuarios
 *
 * @var \App\View\AppView $this
 * @var array<int, string> $roles
 */

$this->assign('title', 'Iniciar sesión — Prometheus by Power');

// Roles que requieren llave (deben coincidir con UsuariosController::ROLES_CON_LLAVE)
$slugsConLlave = ['medico', 'recepcionista'];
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
?>

<?= $this->Html->css('login') ?>

<main class="auth-main">
    <section class="auth-card">
        <div class="auth-brand mb-3">
            <?= $this->Html->image('604784217_122106691137163862_3409572277959355812_n.svg', [
                'class' => 'auth-logo',
                'alt'   => 'Logo Prometheus by Power',
            ]) ?>
            <span class="auth-brand-name">PROMETHEUS <strong>POWER</strong></span>
        </div>

        <h1 class="auth-title text-center mb-1">Iniciar sesión</h1>
        <p class="text-center text-secondary small mb-4">Elige tu perfil y completa tus datos.</p>

        <?= $this->Flash->render() ?>

        <?= $this->Form->create(null, [
            'url'    => ['controller' => 'Usuarios', 'action' => 'login'],
            'id'     => 'form-login',
            'class'  => 'auth-form',
            'data-con-llave' => json_encode($slugsConLlave),
        ]) ?>

            <input type="hidden" name="role_type" id="role_type" value="<?= h($selectedSlug) ?>">
            <input type="hidden" name="idrol" id="idrol" value="<?= h((string)$selectedId) ?>">

            <div class="auth-step">1. Perfil de acceso</div>
            <nav class="role-grid mb-2" aria-label="Perfil de acceso">
                <?php foreach ($roles as $idRol => $nombreRol): ?>
                    <?php
                        $slug  = strtolower(trim((string)$nombreRol));
                        $label = (string)$nombreRol;
                        $activo = $slug === $selectedSlug;
                    ?>
                    <a class="role-option<?= $activo ? ' active' : '' ?>"
                       href="<?= $this->Url->build(['action' => 'login', '?' => ['role' => $slug]]) ?>"
                       data-role="<?= h($slug) ?>"
                       data-idrol="<?= h((string)$idRol) ?>"
                       data-label="<?= h($label) ?>"
                       aria-selected="<?= $activo ? 'true' : 'false' ?>"
                       <?= $activo ? 'aria-current="page"' : '' ?>><?= h($label) ?></a>
                <?php endforeach; ?>
            </nav>

            <p id="ayuda-rol" class="text-center text-secondary small mb-0<?= $selectedSlug !== '' ? ' d-none' : '' ?>">
                Selecciona un perfil para continuar.
            </p>

            <fieldset id="campos" class="auth-fields mt-4<?= $selectedSlug !== '' ? '' : ' d-none' ?>"
                      <?= $selectedSlug !== '' ? '' : 'disabled' ?>>
                <div class="auth-step">2. Credenciales · <span id="etiqueta-rol"><?= h($etiqueta) ?></span></div>

                <div class="mb-3" data-campo="login">
                    <label for="identificador" class="form-label small fw-semibold">Usuario o correo</label>
                    <input type="text" class="form-control" id="identificador" name="identificador"
                           value="<?= h($oldLogin) ?>" maxlength="100"
                           autocomplete="username" required>
                </div>

                <div class="mb-3" data-campo="password">
                    <label for="password" class="form-label small fw-semibold">Contraseña</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="password" name="password"
                               maxlength="72" autocomplete="current-password" required>
                        <button type="button" class="btn btn-outline-secondary toggle-pass" data-target="password"
                                aria-label="Mostrar u ocultar contraseña">Ver</button>
                    </div>
                </div>

                <div id="bloque-llave" data-campo="llave_unica" class="mb-3<?= $requiereLlave ? '' : ' d-none' ?>">
                    <label for="llave_unica" class="form-label small fw-semibold">Llave Única</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="llave_unica" name="llave_unica"
                               maxlength="64" autocomplete="off"
                               <?= $requiereLlave ? 'required' : 'disabled' ?>>
                        <button type="button" class="btn btn-outline-secondary toggle-pass" data-target="llave_unica"
                                aria-label="Mostrar u ocultar la Llave Única">Ver</button>
                    </div>
                    <div class="form-text">
                        Es obligatoria para el perfil <span id="llave-perfil"><?= h($etiqueta) ?></span>.
                    </div>
                </div>

                <button type="submit" id="btn-enviar" class="btn btn-fire w-100 mt-2">
                    Entrar<?= $etiqueta !== '' ? ' como ' . h($etiqueta) : '' ?>
                </button>
            </fieldset>

        <?= $this->Form->end() ?>

        <p id="pie-registro" class="text-center small mt-4 mb-0<?= $selectedSlug === 'admin' ? ' d-none' : '' ?>">
            ¿Aún no tienes cuenta?
            <a class="auth-link" href="<?= $this->Url->build(['action' => 'register']) ?>">Regístrate</a>
        </p>
    </section>
</main>

<?= $this->Html->script('auth') ?>