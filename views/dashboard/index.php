<?php include_once __DIR__  . '/header-dashboard.php'; ?>

<h2 class="nombre-pagina">Panel de Control Analítico</h2>
<div class="dashboard-grid-graficas">
    <div class="grafica-card">
        <h3>Monitoreo de Hoy (Por Horas)</h3>
        <div class="canvas-container"><canvas id="graficaHoy"></canvas></div>
    </div>

    <div class="grafica-card">
        <h3>Flujo Semanal (Últimos 7 Días)</h3>
        <div class="canvas-container"><canvas id="graficaSemana"></canvas></div>
    </div>

    <div class="grafica-card">
        <h3>Balance Mensual (Últimos 30 Días)</h3>
        <div class="canvas-container"><canvas id="graficaMes"></canvas></div>
    </div>

    <div class="grafica-card">
        <h3>Histórico Anual (Por Meses)</h3>
        <div class="canvas-container"><canvas id="graficaAnio"></canvas></div>
    </div>
</div>

<script>
    const datasetHoy = <?php echo json_encode($datosHoy); ?>;
    const datasetSemana = <?php echo json_encode($datosSemana); ?>;
    const datasetMes = <?php echo json_encode($datosMes); ?>;
    const datasetAnio = <?php echo json_encode($datosAnio); ?>;
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<?php include_once __DIR__  . '/footer-dashboard.php'; ?>