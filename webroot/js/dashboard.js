"use strict";
(() => {
    'use strict';
    // ---------- Lógica del Sidebar Colapsable ----------
    const initSidebarToggle = () => {
        const toggle = document.getElementById('sidebarToggle');
        if (!toggle)
            return;
        // Recuperar estado (opcional, para que recuerde si estaba abierto)
        if (localStorage.getItem('sb|sidebar-toggle') === 'true') {
            document.body.classList.add('sb-sidenav-toggled');
        }
        toggle.addEventListener('click', (e) => {
            e.preventDefault();
            document.body.classList.toggle('sb-sidenav-toggled');
            localStorage.setItem('sb|sidebar-toggle', String(document.body.classList.contains('sb-sidenav-toggled')));
        });
    };
    // ---------- Lógica de Gráficas  ----------
    const initCharts = () => {
        const ChartLib = window.Chart;
        if (!ChartLib)
            return;
        // Gráfica de Área
        const ctxArea = document.getElementById('myAreaChart');
        if (ctxArea) {
            new ChartLib(ctxArea, {
                type: 'line',
                data: {
                    labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun'],
                    datasets: [{
                            label: 'Atenciones',
                            lineTension: 0.3,
                            backgroundColor: 'rgba(13, 110, 253, 0.1)',
                            borderColor: 'rgba(13, 110, 253, 1)',
                            pointRadius: 3,
                            data: [12, 19, 15, 24, 28, 35],
                        }],
                },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
            });
        }
        // Gráfica de Barras
        const ctxBar = document.getElementById('myBarChart');
        if (ctxBar) {
            new ChartLib(ctxBar, {
                type: 'bar',
                data: {
                    labels: ['Admin', 'Médico', 'Recepción', 'Paciente'],
                    datasets: [{
                            label: 'Usuarios',
                            backgroundColor: 'rgba(249, 115, 22, 0.8)', // Naranja Prometheus
                            data: [1, 8, 5, 42],
                        }],
                },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
            });
        }
    };
    // ---------- Lógica DataTables ----------
    const initDataTable = () => {
        const table = document.getElementById('datatablesSimple');
        const DT = window.simpleDatatables?.DataTable;
        if (table && DT) {
            new DT(table);
        }
    };
    // Inicializar
    document.addEventListener('DOMContentLoaded', () => {
        initSidebarToggle();
        initCharts();
        initDataTable();
    });
})();
