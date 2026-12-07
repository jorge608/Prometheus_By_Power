<?php
/**
 * Layout para el Panel de Administración — Prometheus by Power
 * @var \App\View\AppView $this
 */
$identity   = $this->request->getAttribute('identity');
$isLoggedIn = $identity !== null;
$rol        = $isLoggedIn ? strtolower((string)$identity->get('rol')) : 'invitado';

$currentPath = parse_url($this->request->getRequestTarget(), PHP_URL_PATH) ?: '/';
$currentPath = '/' . trim($currentPath, '/');
if ($currentPath === '') {
    $currentPath = '/';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->fetch('title') ?: 'Admin Dashboard — Prometheus by Power' ?></title>

    <!-- Fuentes y Frameworks (Igual que default.php) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600;800;900&family=Syncopate:wght@400;700&family=Bodoni+Moda:wght@400;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" />

    <!-- Tus estilos base y el nuevo CSS del dashboard -->
    <?= $this->Html->css('index') ?>
    <?= $this->Html->css('dashboard') ?>
    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
</head>

<body class="bg-[#FFFFFF] text-slate-900 d-flex flex-column min-vh-100 overflow-x-hidden relative">

    <!-- HEADER DE TU DEFAULT.PHP -->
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
                    <!-- BOTÓN PARA COLAPSAR EL MENÚ LATERAL -->
                    <li class="nav-item me-3">
                        <button type="button" id="sidebarToggle" class="btn btn-outline-dark btn-sm border-0 px-2 py-1 fs-5">
                            ☰
                        </button>
                    </li>

                    <?php if ($isLoggedIn): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentPath === '/' ? 'active' : '' ?>" href="<?= $this->Url->build('/') ?>">Inicio</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentPath === '/administracion' ? 'active' : '' ?>" href="<?= $this->Url->build('/administracion') ?>">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <?= $this->Form->create(null, [
                                'url'   => ['controller' => 'Usuarios', 'action' => 'logout'],
                                'class' => 'd-inline',
                            ]) ?>
                                <button type="submit" class="nav-link bg-transparent border-0 text-danger">Cerrar Sesión</button>
                            <?= $this->Form->end() ?>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </nav>
    </header>

    <!-- CONTENEDOR DASHBOARD (SideNav + Contenido) -->
    <div id="layoutSidenav" class="flex-grow-1 d-flex">
        
        <!-- SIDEBAR (Menú Lateral Oscuro) -->
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <div class="sb-sidenav-menu-heading">Principal</div>
                        <a class="nav-link <?= $currentPath === '/administracion' ? 'active' : '' ?>" href="<?= $this->Url->build('/administracion') ?>">
                            <span>📊</span> Dashboard
                        </a>

                        <div class="sb-sidenav-menu-heading">Gestión Clínica</div>
                        <a class="nav-link" href="#"><span>👥</span> Pacientes</a>
                        <a class="nav-link" href="#"><span>🩺</span> Médicos</a>
                        <a class="nav-link" href="#"><span>📅</span> Citas</a>
                        <a class="nav-link" href="#"><span>❤️</span> Triajes</a>

                        <div class="sb-sidenav-menu-heading">Administración</div>
                        <a class="nav-link" href="#"><span>💵</span> Facturación</a>
                        <a class="nav-link" href="#"><span>💊</span> Farmacia</a>
                        
                        <div class="sb-sidenav-menu-heading">Sistema</div>
                        <a class="nav-link <?= $currentPath === '/usuarios' ? 'active' : '' ?>" href="<?= $this->Url->build('/usuarios') ?>">
                            <span>🔐</span> Usuarios
                        </a>
                    </div>
                </div>
                <div class="sb-sidenav-footer">
                    <div class="small text-muted">Logueado como:</div>
                    <div class="fw-bold text-white"><?= h($identity->get('usuario') ?? 'Admin') ?></div>
                </div>
            </nav>
        </div>

        <!-- CONTENIDO DINÁMICO -->
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4 pt-4 pb-5">
                    <?= $this->Flash->render() ?>
                    <?= $this->fetch('content') ?>
                </div>
            </main>
        </div>
    </div>

    <!-- FOOTER DE TU DEFAULT.PHP -->
    <footer class="system-footer border-top border-secondary-subtle py-4 mt-auto relative z-10">
        <div class="container-fluid text-center">
            <div class="footer-main-info mb-1">
                <span class="copyright-year"><?= date('Y') ?></span>
                <span class="brand-name">Copyright &middot; GHL Clinicas &amp; Hospitales &middot;</span>
                <span class="dev-info">Sitio Desarrollado</span>
            </div>
            <div class="footer-sub-info">
                <span>Sociedad Clinica del Sur S.A.</span>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"></script>
    
    <!-- Script compilado de TypeScript -->
    <?= $this->Html->script('dashboard') ?>
    <?= $this->fetch('script') ?>
</body>
</html>