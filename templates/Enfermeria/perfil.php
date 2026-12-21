<?php
/**
 * @var \App\View\AppView $this
 * @var \Authentication\IdentityInterface|null $perfilUsuario
 */
$datosPerfil = $perfilUsuario?->getOriginalData();
?>

<div class="container py-4">
    <div class="card shadow-sm">
        <div class="card-header fw-semibold">Mi Perfil de Enfermería</div>
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">ID de Usuario</dt>
                <dd class="col-sm-9"><?= h((string)($datosPerfil['id_usuario'] ?? '—')) ?></dd>

                <dt class="col-sm-3">Usuario</dt>
                <dd class="col-sm-9"><?= h((string)($datosPerfil['usuario'] ?? '—')) ?></dd>

                <dt class="col-sm-3">Correo electrónico</dt>
                <dd class="col-sm-9"><?= h((string)($datosPerfil['email'] ?? '—')) ?></dd>

                <dt class="col-sm-3">Rol</dt>
                <dd class="col-sm-9"><?= h((string)($datosPerfil['rol'] ?? 'enfermeria')) ?></dd>
            </dl>
        </div>
    </div>
</div>
