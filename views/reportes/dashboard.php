<?php include 'views/layout/header.php'; ?>

<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="fw-bold text-dark"><i class="bi bi-graph-up-arrow"></i> Panel de Indicadores Avanzado</h2>
            <p class="text-muted">Análisis detallado de asistencia y participación del personal.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="index.php?action=exportar&format=xlsx" class="btn btn-success btn-sm">
                <i class="bi bi-download"></i> Exportar Reporte
            </a>
        </div>
    </div>
</div>

<!-- Controles de período -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Período de Análisis</label>
                        <select id="periodoSelect" class="form-select">
                            <option value="diario">Diario</option>
                            <option value="semanal">Semanal</option>
                            <option value="mensual" selected>Mensual</option>
                            <option value="personalizado">Personalizado</option>
                        </select>
                    </div>
                    <div class="col-md-3" id="fechaInicioGroup">
                        <label class="form-label fw-bold">Fecha Inicio</label>
                        <input type="date" id="fechaInicio" class="form-control" value="<?= date('Y-m-01') ?>">
                    </div>
                    <div class="col-md-3" id="fechaFinGroup">
                        <label class="form-label fw-bold">Fecha Fin</label>
                        <input type="date" id="fechaFin" class="form-control" value="<?= date('Y-m-t') ?>">
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button id="actualizarReportes" class="btn btn-primary w-100">
                            <i class="bi bi-arrow-clockwise"></i> Actualizar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- KPIs Mejorados -->
<div class="row mb-4" id="kpiCards">
    <div class="col-md-3">
        <div class="card border-0 border-start border-primary border-5 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="text-muted text-uppercase small fw-bold">Asistencia Hoy</h6>
                        <h2 class="mb-0" id="kpiAsistenciaHoy">0%</h2>
                    </div>
                    <i class="bi bi-calendar-check text-primary" style="font-size: 2rem;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 border-start border-warning border-5 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="text-muted text-uppercase small fw-bold">Tardanzas</h6>
                        <h2 class="mb-0" id="kpiTardanzas">0</h2>
                        <small class="text-muted">en el período</small>
                    </div>
                    <i class="bi bi-clock text-warning" style="font-size: 2rem;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 border-start border-danger border-5 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="text-muted text-uppercase small fw-bold">Alertas</h6>
                        <h2 class="mb-0 text-danger" id="kpiAlertas">0</h2>
                        <small class="text-muted">faltas críticas</small>
                    </div>
                    <i class="bi bi-exclamation-triangle text-danger" style="font-size: 2rem;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 border-start border-success border-5 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="text-muted text-uppercase small fw-bold">Total Personal</h6>
                        <h2 class="mb-0" id="kpiTotalPersonal">0</h2>
                        <small class="text-muted">activos</small>
                    </div>
                    <i class="bi bi-people text-success" style="font-size: 2rem;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Estadísticas Generales -->
<div class="row mb-4" id="estadisticasGenerales" style="display: none;">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="bi bi-bar-chart"></i> Estadísticas del Período</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-2">
                        <h4 class="text-primary" id="statDiasLaborales">0</h4>
                        <small class="text-muted">Días Laborales</small>
                    </div>
                    <div class="col-md-2">
                        <h4 class="text-success" id="statPresentes">0</h4>
                        <small class="text-muted">Presentes</small>
                    </div>
                    <div class="col-md-2">
                        <h4 class="text-danger" id="statAusentes">0</h4>
                        <small class="text-muted">Ausentes</small>
                    </div>
                    <div class="col-md-2">
                        <h4 class="text-warning" id="statTardanzas">0</h4>
                        <small class="text-muted">Tardanzas</small>
                    </div>
                    <div class="col-md-2">
                        <h4 class="text-info" id="statJustificados">0</h4>
                        <small class="text-muted">Justificados</small>
                    </div>
                    <div class="col-md-2">
                        <h4 class="text-primary fw-bold" id="statPromedio">0%</h4>
                        <small class="text-muted">Promedio General</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-2">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">Asistencia por Rol</h6>
                <select id="chartTypeRol" class="form-select form-select-sm" style="width: auto;">
                    <option value="bar">Barras</option>
                    <option value="doughnut">Circular</option>
                    <option value="radar">Radar</option>
                </select>
            </div>
            <div class="card-body" style="padding: 0.75rem;">
                <canvas id="chartRoles" height="150"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-2">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white fw-bold text-danger">
                <i class="bi bi-exclamation-triangle"></i> Alertas de Ausentismo
            </div>
            <div class="card-body" style="padding: 0.75rem;">
                <div id="alertasContent">
                    <div class="text-center text-muted">
                        <i class="bi bi-info-circle" style="font-size: 2rem;"></i>
                        <p>Cargando alertas...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Gráficos principales -->
<div class="row mb-2">
    <div class="col-12">
        <div class="card shadow-sm border-0 mb-2">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">Tendencia de Asistencia</h6>
                <div class="d-flex gap-2">
                    <select id="chartTypeTendencia" class="form-select form-select-sm">
                        <option value="line">Línea</option>
                        <option value="bar">Barras</option>
                        <option value="area">Área</option>
                    </select>
                    <button id="toggleEstadisticas" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-bar-chart"></i> Estadísticas
                    </button>
                </div>
            </div>
            <div class="card-body" style="padding: 0.75rem;">
                <canvas id="chartTendencia" height="180"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Comparativa Mensual -->
<div class="row mb-2">
    <div class="col-md-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white fw-bold">Comparativa Mensual (6 meses)</div>
            <div class="card-body" style="padding: 0.75rem;">
                <canvas id="chartComparativaMensual" height="150"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white fw-bold">Top 5 Empleados</div>
            <div class="card-body" style="padding: 0.75rem;">
                <div id="topEmpleadosContent">
                    <div class="text-center text-muted">
                        <i class="bi bi-trophy" style="font-size: 2rem;"></i>
                        <p>Cargando ranking...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabla detallada -->
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm border-0 mb-3">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">Detalle Diario de Asistencia</h6>
                <div class="d-flex gap-2">
                    <input type="text" id="filtroTabla" class="form-control form-control-sm" placeholder="Buscar fecha..." style="width: 200px;">
                    <select id="pageSize" class="form-select form-select-sm" style="width: 120px;">
                        <option value="10" selected>10 / pág</option>
                        <option value="25">25 / pág</option>
                        <option value="50">50 / pág</option>
                    </select>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="tablaDetalle">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th class="text-end">Esperados</th>
                                <th class="text-end">Presentes</th>
                                <th class="text-end">Ausentes</th>
                                <th class="text-end">Tardanzas</th>
                                <th class="text-end">Justificados</th>
                                <th class="text-end">% Asistencia</th>
                                <th class="text-center">Acción</th>
                            </tr>
                        </thead>
                        <tbody id="tablaDetalleBody">
                            <tr>
                                <td colspan="8" class="text-center text-muted">
                                    <i class="bi bi-clock"></i> Cargando datos...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <small id="tablaInfo" class="text-muted">Mostrando 0 registros</small>
                    <nav>
                        <ul id="paginador" class="pagination pagination-sm mb-0"></ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let chartRoles, chartTendencia, chartComparativaMensual;
let currentPeriod = 'monthly'; // daily, weekly, monthly
let currentChartType = 'line'; // Para tendencia

async function fetchReportData(period = 'monthly') {
    const fechaInicio = document.getElementById('fechaInicio').value;
    const fechaFin = document.getElementById('fechaFin').value;
    const periodoSelect = document.getElementById('periodoSelect').value;

    let url = `index.php?action=reportes_json&period=${period}`;
    if (periodoSelect === 'personalizado' && fechaInicio && fechaFin) {
        url += `&fecha_inicio=${fechaInicio}&fecha_fin=${fechaFin}`;
    }

    const res = await fetch(url);
    if (!res.ok) throw new Error('Error al obtener datos');
    return res.json();
}

function hexsForCount(n) {
    const palette = ['#0d6efd', '#6610f2', '#6f42c1', '#d63384', '#fd7e14', '#198754', '#20c997', '#ffc107', '#dc3545', '#6c757d'];
    const out = [];
    for (let i=0;i<n;i++) out.push(palette[i % palette.length]);
    return out;
}

function updateChartType(chart, type) {
    if (chart) {
        chart.config.type = type;
        chart.update();
    }
}

function updateKPIs(data) {
    const kpis = document.querySelectorAll('.card .card-body h2.mb-0');
    if (kpis.length >= 4) {
        kpis[0].textContent = data.kpis.asistencia_hoy + '%';
        kpis[1].textContent = data.kpis.tardanzas_mes;
        kpis[2].textContent = data.alertas.length;
        kpis[3].textContent = data.kpis.total_personal;
    }
}

function updateAlertas(data) {
    const alertasContent = document.getElementById('alertasContent');
    if (data.alertas && data.alertas.length > 0) {
        const html = data.alertas.map(a => `
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div>
                    <span class="fw-bold">${a.nombre}</span><br>
                    <small class="text-muted">${a.faltas} faltas seguidas</small>
                </div>
                <span class="badge bg-danger rounded-pill">Crítico</span>
            </div>
        `).join('');
        alertasContent.innerHTML = html;
    } else {
        alertasContent.innerHTML = `
            <div class="text-center text-muted">
                <i class="bi bi-check-circle" style="font-size: 2rem;"></i>
                <p>No hay alertas críticas</p>
            </div>
        `;
    }
}

function updateTopEmpleados(data) {
    const topEmpleadosContent = document.getElementById('topEmpleadosContent');
    if (data.top_empleados && data.top_empleados.length > 0) {
        const html = data.top_empleados.map((emp, index) => `
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div class="d-flex align-items-center">
                    <span class="badge bg-warning text-dark me-2">${index + 1}</span>
                    <div>
                        <span class="fw-bold">${emp.nombre}</span><br>
                        <small class="text-muted">${emp.porcentaje}% asistencia</small>
                    </div>
                </div>
                <span class="badge bg-success">${emp.dias_presente} días</span>
            </div>
        `).join('');
        topEmpleadosContent.innerHTML = html;
    } else {
        topEmpleadosContent.innerHTML = `
            <div class="text-center text-muted">
                <i class="bi bi-trophy" style="font-size: 2rem;"></i>
                <p>No hay datos disponibles</p>
            </div>
        `;
    }
}

function updateTablaDetalle(data) {
    const tablaBody = document.getElementById('tablaDetalleBody');
    const tablaInfo = document.getElementById('tablaInfo');
    const paginador = document.getElementById('paginador');

    if (data.detalle_diario && data.detalle_diario.length > 0) {
        // Implementar paginación y filtros para la tabla detallada
        let filtered = data.detalle_diario.slice();
        let currentPage = 1;
        const pageSize = parseInt(document.getElementById('pageSize').value || '10', 10);

        function renderTable() {
            const total = filtered.length;
            const totalPages = Math.max(1, Math.ceil(total / pageSize));
            if (currentPage > totalPages) currentPage = totalPages;
            const start = (currentPage - 1) * pageSize;
            const pageItems = filtered.slice(start, start + pageSize);

            tablaBody.innerHTML = '';
            pageItems.forEach(row => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>${row.fecha}</td>
                    <td class="text-end">${row.esperados || 0}</td>
                    <td class="text-end">${row.presentes || 0}</td>
                    <td class="text-end">${row.ausentes || 0}</td>
                    <td class="text-end">${row.tardanzas || 0}</td>
                    <td class="text-end">${row.justificados || 0}</td>
                    <td class="text-end fw-bold">${(parseFloat(row.porcentaje) || 0).toFixed(1)}%</td>
                    <td class="text-center">
                        <a href="index.php?action=index&fecha=${encodeURIComponent(row.fecha)}" target="_blank" class="btn btn-sm btn-outline-primary">
                            Ver
                        </a>
                    </td>
                `;
                tablaBody.appendChild(tr);
            });

            tablaInfo.textContent = `Mostrando ${Math.min(total, start+1)} - ${Math.min(total, start + pageItems.length)} de ${total} registros`;
            renderPaginator(totalPages);
        }

        function renderPaginator(totalPages) {
            paginador.innerHTML = '';
            const makePageItem = (p, label = null, active = false, disabled = false) => {
                const li = document.createElement('li');
                li.className = 'page-item' + (active ? ' active' : '') + (disabled ? ' disabled' : '');
                const a = document.createElement('a');
                a.className = 'page-link';
                a.href = '#';
                a.textContent = label || p;
                a.addEventListener('click', (e) => { e.preventDefault(); if (!disabled) { currentPage = p; renderTable(); } });
                li.appendChild(a);
                return li;
            };

            // Prev
            paginador.appendChild(makePageItem(Math.max(1, currentPage-1), '«', false, currentPage===1));

            // Pages (show window)
            const windowSize = 5;
            let startPage = Math.max(1, currentPage - Math.floor(windowSize/2));
            let endPage = Math.min(totalPages, startPage + windowSize - 1);
            if (endPage - startPage < windowSize - 1) startPage = Math.max(1, endPage - windowSize + 1);
            for (let p = startPage; p <= endPage; p++) paginador.appendChild(makePageItem(p, null, p===currentPage, false));

            // Next
            paginador.appendChild(makePageItem(Math.min(totalPages, currentPage+1), '»', false, currentPage===totalPages));
        }

        // Filtro de tabla
        const filtroTabla = document.getElementById('filtroTabla');
        filtroTabla.addEventListener('input', () => {
            const query = filtroTabla.value.toLowerCase();
            filtered = data.detalle_diario.filter(row =>
                row.fecha.toLowerCase().includes(query)
            );
            currentPage = 1;
            renderTable();
        });

        document.getElementById('pageSize').addEventListener('change', () => {
            currentPage = 1;
            renderTable();
        });

        renderTable();
    } else {
        tablaBody.innerHTML = '<tr><td colspan="8" class="text-center text-muted">No hay datos disponibles</td></tr>';
        tablaInfo.textContent = 'Mostrando 0 registros';
        paginador.innerHTML = '';
    }
}

async function loadCharts() {
    try {
        const data = await fetchReportData(currentPeriod);

        // Actualizar KPIs
        updateKPIs(data);

        // Actualizar alertas
        updateAlertas(data);

        // Actualizar top empleados
        updateTopEmpleados(data);

        // Actualizar tabla detallada
        updateTablaDetalle(data);

        // Gráfico de roles
        if (chartRoles) chartRoles.destroy();
        const labels = data.por_rol.map(r => r.nombre_rol || 'Sin rol');
        const values = data.por_rol.map(r => parseFloat(r.porcentaje) || 0);
        const colors = hexsForCount(labels.length);
        const ctx = document.getElementById('chartRoles').getContext('2d');
        chartRoles = new Chart(ctx, {
            type: 'bar',
            data: { labels, datasets: [{ label: '% de Asistencia', data: values, backgroundColor: colors, borderRadius: 6 }] },
            options: { responsive: true, scales: { y: { beginAtZero: true, max: 100 } } }
        });

        // Gráfico de tendencia
        if (chartTendencia) chartTendencia.destroy();
        const tendCtx = document.getElementById('chartTendencia').getContext('2d');
        const tendLabels = data.tendencia.map(d => d.fecha);
        const tendValues = data.tendencia.map(d => parseFloat(d.porcentaje) || 0);
        chartTendencia = new Chart(tendCtx, {
            type: currentChartType,
            data: {
                labels: tendLabels,
                datasets: [{
                    label: '% Presente',
                    data: tendValues,
                    fill: currentChartType === 'area',
                    backgroundColor: currentChartType === 'area' ? 'rgba(13,110,253,0.12)' : colors[0],
                    borderColor: '#0d6efd',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                scales: { y: { beginAtZero: true, max: 100 } },
                plugins: {
                    legend: { display: false }
                }
            }
        });

        // Gráfico comparativa mensual
        if (chartComparativaMensual) chartComparativaMensual.destroy();
        const compCtx = document.getElementById('chartComparativaMensual').getContext('2d');
        const compLabels = data.comparativa_mensual.map(d => d.mes);
        const compValues = data.comparativa_mensual.map(d => parseFloat(d.porcentaje) || 0);
        chartComparativaMensual = new Chart(compCtx, {
            type: 'bar',
            data: {
                labels: compLabels,
                datasets: [{
                    label: '% Asistencia',
                    data: compValues,
                    backgroundColor: 'rgba(25, 135, 84, 0.8)',
                    borderColor: '#198754',
                    borderWidth: 1,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                scales: { y: { beginAtZero: true, max: 100 } },
                plugins: {
                    legend: { display: false }
                }
            }
        });

    } catch (err) {
        console.error('Error cargando datos:', err);
    }
}

// Event listeners
document.addEventListener('DOMContentLoaded', function() {
    // Controles de período
    const periodoSelect = document.getElementById('periodoSelect');
    const fechaInicioInput = document.getElementById('fechaInicio');
    const fechaFinInput = document.getElementById('fechaFin');
    const fechaInicioGroup = document.getElementById('fechaInicioGroup');
    const fechaFinGroup = document.getElementById('fechaFinGroup');
    const actualizarBtn = document.getElementById('actualizarReportes');

    function updateDateInputs() {
        const periodo = periodoSelect.value;
        const today = new Date();
        const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
        const lastDay = new Date(today.getFullYear(), today.getMonth() + 1, 0);

        if (periodo === 'diario') {
            fechaInicioInput.value = today.toISOString().split('T')[0];
            fechaFinInput.value = today.toISOString().split('T')[0];
            fechaInicioGroup.style.display = 'none';
            fechaFinGroup.style.display = 'none';
        } else if (periodo === 'semanal') {
            const monday = new Date(today);
            monday.setDate(today.getDate() - today.getDay() + 1);
            const sunday = new Date(monday);
            sunday.setDate(monday.getDate() + 6);
            fechaInicioInput.value = monday.toISOString().split('T')[0];
            fechaFinInput.value = sunday.toISOString().split('T')[0];
            fechaInicioGroup.style.display = 'none';
            fechaFinGroup.style.display = 'none';
        } else if (periodo === 'mensual') {
            fechaInicioInput.value = firstDay.toISOString().split('T')[0];
            fechaFinInput.value = lastDay.toISOString().split('T')[0];
            fechaInicioGroup.style.display = 'none';
            fechaFinGroup.style.display = 'none';
        } else if (periodo === 'personalizado') {
            fechaInicioGroup.style.display = 'block';
            fechaFinGroup.style.display = 'block';
        }
    }

    periodoSelect.addEventListener('change', updateDateInputs);
    actualizarBtn.addEventListener('click', () => {
        currentPeriod = periodoSelect.value;
        loadCharts();
    });

    // Tipo de gráfico para roles
    document.getElementById('chartTypeRol').addEventListener('change', (e) => {
        updateChartType(chartRoles, e.target.value);
    });

    // Tipo de gráfico para tendencia
    document.getElementById('chartTypeTendencia').addEventListener('change', (e) => {
        currentChartType = e.target.value;
        loadCharts();
    });

    // Toggle estadísticas
    document.getElementById('toggleEstadisticas').addEventListener('click', () => {
        const statsSection = document.getElementById('estadisticasSection');
        if (statsSection) {
            statsSection.classList.toggle('d-none');
        }
    });

    // Inicializar fechas
    updateDateInputs();

    // Inicializar
    loadCharts();
});
</script>

<?php include 'views/layout/footer.php'; ?>