<?php
/**
 * Layout para el Panel de Administración — Prometheus by Power
 * @var \App\View\AppView $this
 */
$identity   = $this->request->getAttribute('identity');
$isLoggedIn = $identity !== null;
$rol        = $isLoggedIn ? strtolower(trim((string)$identity->get('rol'))) : 'invitado';
$esAdmin    = ($rol === 'admin');

$currentPath = parse_url($this->request->getRequestTarget(), PHP_URL_PATH) ?: '/';
$currentPath = '/' . trim($currentPath, '/');
if ($currentPath === '') {
    $currentPath = '/';
}
$currentController = strtolower((string)$this->request->getParam('controller'));
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->fetch('title') ?: 'Admin Dashboard — Prometheus by Power' ?></title>

    <!-- Fuentes y Frameworks -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600;800;900&family=Syncopate:wght@400;700&family=Bodoni+Moda:wght@400;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" />

    <!-- Estilos base y del dashboard -->
    <?= $this->Html->css('index') ?>
    <?= $this->Html->css('dashboard') ?>
    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
</head>

<body class="<?= $esAdmin ? 'sb-nav-fixed' : '' ?>">

    <?php if ($esAdmin): ?>
        <!-- TOP NAVBAR SOLO PARA ADMIN -->
        <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
            <a class="navbar-brand ps-3" href="<?= $this->Url->build('/administracion') ?>">
                Prometheus <span style="color: var(--fire-orange, #f97316);">Admin</span>
            </a>
            <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" type="button">
                ☰
            </button>

            <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
                <?php if ($isLoggedIn): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $this->Url->build('/') ?>">Ir al inicio público</a>
                    </li>
                    <li class="nav-item">
                        <?= $this->Form->create(null, [
                            'url'   => ['controller' => 'Usuarios', 'action' => 'logout'],
                            'class' => 'd-inline',
                        ]) ?>
                            <button type="submit" class="nav-link bg-transparent border-0">Cerrar Sesión</button>
                        <?= $this->Form->end() ?>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>

        <!-- CONTENEDOR DASHBOARD (SideNav + Contenido) -->
        <div id="layoutSidenav">
            <!-- SIDEBAR (Menú Lateral Oscuro) -->
            <div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            <div class="sb-sidenav-menu-heading">Principal</div>
                            <a class="nav-link <?= $currentPath === '/administracion' ? 'active' : '' ?>" href="<?= $this->Url->build('/administracion') ?>">
                                <div class="sb-nav-link-icon">📊</div> Dashboard
                            </a>

                            <?php foreach (($dashboardModules ?? []) as $section): ?>
                                <div class="sb-sidenav-menu-heading"><?= h($section['title']) ?></div>
                                <?php foreach ($section['items'] as $item): ?>
                                    <?= $this->Html->link(
                                        '<div class="sb-nav-link-icon">' . $item['icon'] . '</div> ' . h($item['label']),
                                        ['controller' => $item['controller'], 'action' => 'index'],
                                        [
                                            'class' => 'nav-link ' . ($currentController === strtolower($item['controller']) ? 'active' : ''),
                                            'escape' => false,
                                        ]
                                    ) ?>
                                <?php endforeach; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="sb-sidenav-footer">
                        <div class="small text-muted">Logueado como:</div>
                        <div class="fw-bold text-white"><?= h($identity?->get('usuario') ?? 'Admin') ?></div>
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
                <footer class="py-4 bg-light mt-auto">
                    <div class="container-fluid px-4 text-center text-muted small">
                        <?= date('Y') ?> &middot; GHL Clínicas &amp; Hospitales
                    </div>
                </footer>
            </div>
        </div>
    <?php else: ?>
        <!-- CONTENIDO PARA PACIENTE / MÉDICO / RECEPCIÓN (sin header ni sidebar de admin) -->
        <main class="container-fluid px-4 pt-4 pb-5">
            <?= $this->Flash->render() ?>
            <?= $this->fetch('content') ?>
        </main>
    <?php endif; ?>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"></script>

    <!-- Script compilado de TypeScript -->
    <?= $this->Html->script('dashboard') ?>
    <?= $this->fetch('script') ?>
</body>
</html>