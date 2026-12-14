<?php
/**
 * @var \App\View\AppView $this
 * @var \Authentication\IdentityInterface|null $perfilUsuario
 */
?>

<div class="container py-4">
    <div class="card shadow-sm">
        <div class="card-header fw-semibold">Mi Perfil de Recepcionista</div>
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">ID de Usuario</dt>
                <dd class="col-sm-9"><?= h((string)($perfilUsuario?->getOriginalData()?->id_usuario ?? '—')) ?></dd>

                <dt class="col-sm-3">Usuario</dt>
                <dd class="col-sm-9"><?= h((string)($perfilUsuario?->getOriginalData()?->usuario ?? '—')) ?></dd>

                <dt class="col-sm-3">Correo electrónico</dt>
                <dd class="col-sm-9"><?= h((string)($perfilUsuario?->getOriginalData()?->email ?? '—')) ?></dd>

                <dt class="col-sm-3">Rol</dt>
                <dd class="col-sm-9"><?= h((string)($perfilUsuario?->getOriginalData()?->rol ?? 'recepcionista')) ?></dd>
            </dl>
        </div>
    </div>
</div>