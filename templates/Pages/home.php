<?php
/**
 * Home: hero + características + servicios en línea + programa tu cita + convocatorias
 *
 * @var \App\View\AppView $this
 */
$this->assign('title', 'Prometheus by Power — Tu salud, a un clic de distancia');

$identity   = $this->request->getAttribute('identity');
$isLoggedIn = $identity !== null;
$loginUrl   = $this->Url->build('/usuarios/login');
$ctaUrl     = $isLoggedIn ? $this->Url->build('/pacientes') : $loginUrl;

// Icono outline reutilizable (24x24)
$icon = static fn (string $d): string =>
    '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">'
    . '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="' . $d . '"/></svg>';

$paths = [
    'bolt'     => 'M13 10V3L4 14h7v7l9-11h-7z',
    'shield'   => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
    'calendar' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
    'lab'      => 'M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z',
    'doc'      => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
    'bell'     => 'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9',
    'case'     => 'M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
];

$caracteristicas = [
    ['bolt',     'red',    'Citas sin filas',          'Reserva en segundos y llega solo a tu hora: menos espera, más atención.'],
    ['shield',   'rose',   'Historial seguro',         'Tu información clínica protegida y accesible para ti y tu equipo médico.'],
    ['calendar', 'orange', 'Todo en un solo lugar',    'Pacientes, médicos y recepción trabajando coordinados desde una misma plataforma.'],
];

$servicios = [
    ['lab',  'Resultados de laboratorio', 'Consulta tus análisis en cuanto estén listos, sin acercarte al centro.'],
    ['doc',  'Historial médico',          'Diagnósticos, recetas y atenciones previas ordenados por fecha.'],
    ['case', 'Trámites y constancias',    'Solicita documentos de atención y haz seguimiento de su estado.'],
    ['bell', 'Avisos y recordatorios',    'Recibe alertas de tus citas y cambios de horario a tiempo.'],
];

$pasos = [
    ['1', 'Elige la especialidad', 'Medicina general, pediatría, cardiología y más.'],
    ['2', 'Escoge médico y horario', 'Mira la disponibilidad real y selecciona lo que te convenga.'],
    ['3', 'Confirma y listo', 'Recibe tu confirmación y un recordatorio antes de la cita.'],
];

// Añadimos más elementos para que el efecto Push Down de la animación se note.
$convocatorias = $convocatorias ?? [
    ['Proceso de selección de personal asistencial', 'Personal de salud', 'Abierta'],
    ['Convocatoria de apoyo administrativo',          'Administrativo',    'Abierta'],
    ['Prácticas pre profesionales en salud',         'Prácticas',         'Próximamente'],
    ['Convocatoria para médicos especialistas',      'Personal de salud', 'Abierta'],
];
?>

<div class="scroll-progress" aria-hidden="true"></div>

<main class="hero-main relative z-10 min-h-screen flex flex-col items-center justify-center px-4 pt-48 pb-16 text-center max-w-5xl mx-auto">

    <!-- Fondo animado: Cristal esmerilado con luces neón (Aurora) -->
    <div class="hero-bg" aria-hidden="true">
        <div class="hero-bg__inner">
            <div class="hero-lights"></div>
            <span class="hero-slice" style="--slice-index:0"></span>
            <span class="hero-slice" style="--slice-index:1"></span>
            <span class="hero-slice" style="--slice-index:2"></span>
            <span class="hero-slice" style="--slice-index:3"></span>
            <span class="hero-slice" style="--slice-index:4"></span>
            <span class="hero-slice" style="--slice-index:5"></span>
            <span class="hero-slice" style="--slice-index:6"></span>
        </div>
    </div>

    <span class="hero-intro hero-badge mb-6">
        <span class="hero-badge__dot"></span> Gestión médica · Servicios en línea
    </span>

    <h1 class="hero-intro text-5xl sm:text-7xl md:text-8xl font-extrabold tracking-tight text-black mb-6 leading-[1.08] max-w-4xl">
        Tu salud, <br class="d-none d-sm-inline"><span class="text-gradient">a un clic de distancia.</span>
    </h1>

    <p class="hero-intro text-slate-700 sm:text-xl max-w-2xl font-normal leading-relaxed mb-10">
        Programa tus citas, consulta tu historial y realiza trámites en línea desde un solo lugar. Ágil, seguro y pensado para pacientes, médicos y recepción.
    </p>

    <div class="hero-intro flex flex-wrap items-center justify-center gap-3">
        <a href="<?= h($ctaUrl) ?>" class="btn-glow">Programar una cita</a>
        <a href="#servicios" class="btn-ghost-pbp">Ver servicios en línea</a>
    </div>

    <!-- CARACTERÍSTICAS -->
    <div id="inicio" class="scroll-mt-24 mt-20 grid grid-cols-1 md:grid-cols-3 gap-6 w-full text-left text-black">
        <?php foreach ($caracteristicas as [$ico, $color, $titulo, $texto]): ?>
            <div class="reveal glass-panel p-6 rounded-2xl bg-black/5 backdrop-blur-md border border-white/10">
                <div class="w-10 h-10 rounded-xl bg-<?= $color ?>-500/10 border border-<?= $color ?>-500/20 flex items-center justify-center mb-4 text-<?= $color ?>-500">
                    <?= $icon($paths[$ico]) ?>
                </div>
                <h3 class="font-semibold text-black text-base mb-1"><?= h($titulo) ?></h3>
                <p class="text-xs text-slate-700 leading-relaxed"><?= h($texto) ?></p>
            </div>
        <?php endforeach; ?>
    </div>

    <section id="servicios" class="scroll-mt-24 mt-28 w-full text-left text-black">
        <div class="reveal text-center mb-10">
            <h2 class="section-title">Servicios en línea</h2>
            <p class="text-slate-700 max-w-xl mx-auto mt-3">Realiza desde casa lo que antes te tomaba una mañana entera.</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach ($servicios as [$ico, $titulo, $texto]): ?>
                <a href="<?= h($loginUrl) ?>" class="reveal glass-panel block p-6 rounded-2xl text-black no-underline">
                    <div class="w-10 h-10 rounded-xl bg-red-500/10 border border-red-500/20 flex items-center justify-center mb-4 text-red-500">
                        <?= $icon($paths[$ico]) ?>
                    </div>
                    <h3 class="font-semibold text-base mb-1"><?= h($titulo) ?></h3>
                    <p class="text-xs text-slate-700 leading-relaxed"><?= h($texto) ?></p>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="citas" class="scroll-mt-24 mt-28 w-full text-left text-black">
        <div class="reveal text-center mb-10">
            <h2 class="section-title">Programa tu cita médica</h2>
            <p class="text-slate-700 max-w-xl mx-auto mt-3">Tres pasos y tu atención queda reservada.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <?php foreach ($pasos as [$n, $titulo, $texto]): ?>
                <div class="reveal glass-panel p-6 rounded-2xl">
                    <span class="step-dot"><?= $n ?></span>
                    <h3 class="font-semibold text-base mt-4 mb-1"><?= h($titulo) ?></h3>
                    <p class="text-xs text-slate-700 leading-relaxed"><?= h($texto) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="reveal text-center mt-10">
            <a href="<?= h($ctaUrl) ?>" class="btn-glow">Reservar ahora</a>
        </div>
    </section>

    <!-- NOVEDADES (Preparado para el efecto Push Down + Wipe Down) -->
    <section id="convocatorias" class="scroll-mt-24 mt-28 w-full text-left text-black">
        <div class="reveal text-center mb-10">
            <h2 class="section-title">Últimas convocatorias</h2>
            <p class="text-slate-700 max-w-xl mx-auto mt-3">Entérate de los procesos abiertos para sumarte a nuestro equipo.</p>
        </div>
        
        <div class="reveal" data-novedades>
            <ul class="list-none p-0 m-0 grid gap-4" data-novedades-list>
                <?php foreach ($convocatorias as [$titulo, $tipo, $estado]): ?>
                    <li class="glass-panel rounded-2xl p-5 flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h3 class="font-semibold text-base mb-0"><?= h($titulo) ?></h3>
                            <p class="text-xs text-slate-700 mt-1 mb-0"><?= h($tipo) ?></p>
                        </div>
                        <span class="chip <?= $estado === 'Abierta' ? 'chip--on' : '' ?>"><?= h($estado) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </section>
</main>

<?php
// Librerías externas inyectadas en el bloque 'script' de CakePHP
$this->Html->script('https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js', ['block' => true]);
$this->Html->script('https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js', ['block' => true]);
$this->Html->script('https://cdn.jsdelivr.net/npm/lenis@1.1.20/dist/lenis.min.js', ['block' => true]);

// Cargamos el archivo compilado de TypeScript para el Home
$this->Html->script('home', ['block' => true]);
?>