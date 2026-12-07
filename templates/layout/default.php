<?php
/**
 * @var \App\View\AppView $this
 */
$identity   = $this->request->getAttribute('identity');
$isLoggedIn = $identity !== null;
$isAdmin    = $isLoggedIn && strtolower((string)$identity->get('rol')) === 'admin';

$currentPath = parse_url($this->request->getRequestTarget(), PHP_URL_PATH) ?: '/';
$currentPath = '/' . trim($currentPath, '/');
if ($currentPath === '/') {
    $currentPath = '/';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->fetch('title') ?: 'Prometheus by Power' ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600;800;900&family=Syncopate:wght@400;700&family=Bodoni+Moda:wght@400;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">

    <?= $this->Html->css('index') ?>
    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
</head>

<body class="bg-[#FFFFFF] text-slate-900 d-flex flex-column min-vh-100 overflow-x-hidden relative">

    <!-- HEADER -->
    <header>
        <nav class="navbar navbar-expand custom-navbar sticky-top">
            <div class="container-fluid px-4">
                <a class="navbar-brand brand-title" href="<?= $this->Url->build('/') ?>">
                    <div class="logo-container">
                        <?= $this->Html->image('604784217_122106691137163862_3409572277959355812_n.svg', [
                            'class' => 'brand-logo-svg',
                            'alt'   => 'Logo Prometheus by Power',
                        ]) ?>
                    </div>
                    <div class="brand-text">
                        <span class="eva-subtitle">PROMETHEUS</span>
                        <span class="eva-subtext">by</span>
                        <span class="eva-title-main">POWER</span>
                    </div>
                </a>

                <ul class="navbar-nav ms-auto flex-row gap-2 align-items-center">
                    <?php if ($isLoggedIn): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentPath === '/' ? 'active' : '' ?>" href="<?= $this->Url->build('/') ?>">Inicio</a>
                        </li>
                        
                        <!-- Enlace condicional al panel correcto -->
                        <?php if ($isAdmin): ?>
                            <li class="nav-item">
                                <a class="nav-link <?= $currentPath === '/administracion' ? 'active' : '' ?>" href="<?= $this->Url->build('/administracion') ?>">Dashboard Admin</a>
                            </li>
                        <?php else: ?>
                            <li class="nav-item">
                                <a class="nav-link <?= $currentPath === '/pacientes' ? 'active' : '' ?>" href="<?= $this->Url->build('/pacientes') ?>">Pacientes</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $currentPath === '/historial' ? 'active' : '' ?>" href="<?= $this->Url->build('/historial') ?>">Historial médico</a>
                            </li>
                        <?php endif; ?>

                        <li class="nav-item">
                            <?= $this->Form->create(null, [
                                'url'   => ['controller' => 'Usuarios', 'action' => 'logout'],
                                'class' => 'd-inline',
                            ]) ?>
                                <button type="submit" class="nav-link bg-transparent border-0">Cerrar Sesión</button>
                            <?= $this->Form->end() ?>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentPath === '/' ? 'active' : '' ?>" href="<?= $this->Url->build('/') ?>">Inicio</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= $this->Url->build('/') ?>#inicio">Beneficios</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= $this->Url->build('/') ?>#servicios">Servicios en línea</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentPath === '/usuarios/login' ? 'active' : '' ?>" href="<?= $this->Url->build('/usuarios/login') ?>">Iniciar Sesión</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </nav>
    </header>

    <div class="main flex-grow-1">
        <?= $this->Flash->render() ?>
        <?= $this->fetch('content') ?>
    </div>

    <footer class="system-footer border-top border-secondary-subtle py-4 mt-auto relative z-10">
        <!-- ... tu footer original ... -->
        <div class="container-fluid text-center">
            <div class="footer-main-info mb-1">
                <span><?= date('Y') ?></span>
                <span class="brand-name">Copyright &middot; GHL Clinicas &amp; Hospitales</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <?= $this->fetch('script') ?>
</body>
</html>