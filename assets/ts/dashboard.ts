(() => {
    'use strict';

    interface DashboardConfig {
        trendLabels: string[];
        trendData: number[];
        roleLabels: string[];
        roleData: number[];
    }

    interface ChartConfiguration {
        type: 'line' | 'bar';
        data: {
            labels: string[];
            datasets: Array<{
                label: string;
                data: number[];
                borderColor?: string;
                backgroundColor?: string;
                fill?: boolean;
                tension?: number;
            }>;
        };
        options: {
            responsive: boolean;
            maintainAspectRatio: boolean;
            plugins: { legend: { display: boolean } };
            scales?: { y: { beginAtZero: boolean } };
        };
    }

    interface DashboardWindow extends Window {
        Chart?: new (element: HTMLCanvasElement, config: ChartConfiguration) => unknown;
        simpleDatatables?: {
            DataTable?: new (table: HTMLTableElement) => unknown;
        };
    }

    const readDashboardConfig = (): DashboardConfig | null => {
        const element = document.getElementById('dashboard-data');
        const serialized = element?.getAttribute('data-config');
        if (!serialized) return null;

        const config: unknown = JSON.parse(serialized);
        if (
            typeof config !== 'object' ||
            config === null ||
            !('trendLabels' in config) ||
            !('trendData' in config) ||
            !('roleLabels' in config) ||
            !('roleData' in config) ||
            !Array.isArray(config.trendLabels) ||
            !Array.isArray(config.trendData) ||
            !Array.isArray(config.roleLabels) ||
            !Array.isArray(config.roleData) ||
            !config.trendLabels.every((value) => typeof value === 'string') ||
            !config.trendData.every((value) => typeof value === 'number') ||
            !config.roleLabels.every((value) => typeof value === 'string') ||
            !config.roleData.every((value) => typeof value === 'number')
        ) {
            console.error('La configuración de analítica del dashboard no tiene el formato esperado.');
            return null;
        }

        return {
            trendLabels: config.trendLabels,
            trendData: config.trendData,
            roleLabels: config.roleLabels,
            roleData: config.roleData,
        };
    };

    const initSidebarToggle = (): void => {
        const toggle = document.getElementById('sidebarToggle');
        if (!toggle) return;

        if (localStorage.getItem('sb|sidebar-toggle') === 'true') {
            document.body.classList.add('sb-sidenav-toggled');
        }

        toggle.addEventListener('click', (event) => {
            event.preventDefault();
            document.body.classList.toggle('sb-sidenav-toggled');
            localStorage.setItem('sb|sidebar-toggle', String(document.body.classList.contains('sb-sidenav-toggled')));
        });
    };

    const initCharts = (config: DashboardConfig | null): void => {
        const ChartLib = (window as DashboardWindow).Chart;
        if (!ChartLib || !config) return;

        const trendCanvas = document.getElementById('appointmentsTrendChart');
        if (trendCanvas instanceof HTMLCanvasElement) {
            new ChartLib(trendCanvas, {
                type: 'line',
                data: {
                    labels: config.trendLabels,
                    datasets: [{
                        label: 'Citas',
                        data: config.trendData,
                        borderColor: '#0d6efd',
                        backgroundColor: 'rgba(13, 110, 253, 0.12)',
                        fill: true,
                        tension: 0.3,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true } },
                },
            });
        }

        const rolesCanvas = document.getElementById('usersByRoleChart');
        if (rolesCanvas instanceof HTMLCanvasElement) {
            new ChartLib(rolesCanvas, {
                type: 'bar',
                data: {
                    labels: config.roleLabels,
                    datasets: [{
                        label: 'Usuarios',
                        data: config.roleData,
                        backgroundColor: '#f97316',
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true } },
                },
            });
        }
    };

    const initDataTable = (): void => {
        const table = document.getElementById('datatablesSimple');
        const DataTable = (window as DashboardWindow).simpleDatatables?.DataTable;
        if (table instanceof HTMLTableElement && DataTable) {
            new DataTable(table);
        }
    };

    const initReports = (): void => {
        document.getElementById('printDashboard')?.addEventListener('click', () => window.print());

        document.getElementById('exportPatientsCsv')?.addEventListener('click', () => {
            const table = document.getElementById('datatablesSimple');
            if (!(table instanceof HTMLTableElement)) return;

            const csv = Array.from(table.rows)
                .map((row) => Array.from(row.cells)
                    .map((cell) => `"${(cell.textContent ?? '').trim().replace(/"/g, '""')}"`)
                    .join(','))
                .join('\r\n');
            const file = new Blob(['\uFEFF', csv], { type: 'text/csv;charset=utf-8' });
            const url = URL.createObjectURL(file);
            const link = document.createElement('a');
            link.href = url;
            link.download = 'pacientes-recientes.csv';
            link.click();
            URL.revokeObjectURL(url);
        });
    };

    document.addEventListener('DOMContentLoaded', () => {
        initSidebarToggle();
        initCharts(readDashboardConfig());
        initDataTable();
        initReports();
    });
})();
