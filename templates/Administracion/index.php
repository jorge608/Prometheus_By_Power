<?php
/**
 * @var \App\View\AppView $this
 * @var array $dashboardConfig
 */
$this->assign('title', 'Dashboard - Prometheus Admin');

// Convertimos el array a JSON para que TypeScript lo lea
$configJson = json_encode($dashboardConfig);
?>

<!-- Contenedor oculto para pasar la configuración a TS -->
<div id="dashboard-data" data-config="<?= h($configJson) ?>" style="display: none;"></div>

<!-- Título y Migas de pan -->
<h1 class="mt-4">Dashboard</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">Resumen General</li>
</ol>

<!-- Tarjetas KPI (Colores idénticos a la imagen) -->
<div class="row">
    <div class="col-xl-3 col-md-6">
        <div class="card bg-primary text-white mb-4">
            <div class="card-body">Total Pacientes</div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="#">Ver detalles</a>
                <div class="small text-white">➔</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card bg-warning text-white mb-4">
            <div class="card-body">Citas Hoy</div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="#">Ver detalles</a>
                <div class="small text-white">➔</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card bg-success text-white mb-4">
            <div class="card-body">Médicos Activos</div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="#">Ver detalles</a>
                <div class="small text-white">➔</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card bg-danger text-white mb-4">
            <div class="card-body">Ingresos del Día</div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="#">Ver detalles</a>
                <div class="small text-white">➔</div>
            </div>
        </div>
    </div>
</div>

<!-- Fila de Gráficas -->
<div class="row">
    <div class="col-xl-6">
        <div class="card mb-4">
            <div class="card-header">
                📈 Tendencia de Atenciones
            </div>
            <div class="card-body">
                <!-- Contenedor con altura fija para que Chart.js se dibuje bien -->
                <div style="height: 250px; width: 100%;">
                    <canvas id="myAreaChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-6">
        <div class="card mb-4">
            <div class="card-header">
                📊 Distribución de Usuarios
            </div>
            <div class="card-body">
                <div style="height: 250px; width: 100%;">
                    <canvas id="myBarChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabla de Datos -->
<div class="card mb-4">
    <div class="card-header">
        📋 Últimos Pacientes Registrados
    </div>
    <div class="card-body">
        <table id="datatablesSimple" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>DNI</th>
                    <th>Email</th>
                    <th>Teléfono</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody>
                <!-- Datos de ejemplo (Luego los traes de tu BD con un foreach) -->
                <tr>
                    <td>Juan Pérez</td>
                    <td>71234567</td>
                    <td>juan@example.com</td>
                    <td>987654321</td>
                    <td>2026/12/07</td>
                </tr>
                <tr>
                    <td>María Gómez</td>
                    <td>72345678</td>
                    <td>maria@example.com</td>
                    <td>912345678</td>
                    <td>2026/12/07</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>