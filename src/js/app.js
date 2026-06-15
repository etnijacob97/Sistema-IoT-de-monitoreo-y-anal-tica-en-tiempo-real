const mobileMenuBtn = document.querySelector('#mobile-menu');
const cerrarMenuBtn = document.querySelector('#cerrar-menu');
const sidebar = document.querySelector('.sidebar');

if(mobileMenuBtn) {
    mobileMenuBtn.addEventListener('click', function() {
        sidebar.classList.add('mostrar');
    });
}

if(cerrarMenuBtn) {
    cerrarMenuBtn.addEventListener('click', function() {
        sidebar.classList.add('ocultar');
        setTimeout(() => {
            sidebar.classList.remove('mostrar');
            sidebar.classList.remove('ocultar');
        }, 1000);
    })
}

// Elimina la clase de mostrar, en un tamaño de tablet y mayores
const anchoPantalla = document.body.clientWidth;

window.addEventListener('resize', function() {
    const anchoPantalla = document.body.clientWidth;
    if(anchoPantalla >= 768) {
        sidebar.classList.remove('mostrar');
    }
})

document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('graficaHoy')) {
        inicializarTodasLasGraficas();
    }
});

function inicializarTodasLasGraficas() {
    // 1. Gráfica del Día (Barras - Ideal para picos de movimiento por horas)
    new Chart(document.getElementById('graficaHoy').getContext('2d'), 
        crearConfigGrafica(datasetHoy, 'bar', 'Hora', hora => `${hora}:00`)
    );

    // 2. Gráfica de la Semana (Barras o Líneas)
    new Chart(document.getElementById('graficaSemana').getContext('2d'), 
        crearConfigGrafica(datasetSemana, 'bar', 'Día')
    );

    // 3. Gráfica del Mes (Línea - Ideal para tendencias de flujo a mediano plazo)
    new Chart(document.getElementById('graficaMes').getContext('2d'), 
        crearConfigGrafica(datasetMes, 'line', 'Fecha')
    );

    // 4. Gráfica del Año (Línea o Barras)
    new Chart(document.getElementById('graficaAnio').getContext('2d'), 
        crearConfigGrafica(datasetAnio, 'bar', 'Mes')
    );
}

// Función maestra para generar las opciones de Chart.js de forma dinámica
function crearConfigGrafica(dataset, tipoGrafica, etiquetaX, formatearLabel = null) {
    // Mapeamos las etiquetas del eje X (horas, nombres de días, etc.)
    const labels = dataset.map(reg => formatearLabel ? formatearLabel(reg.elemento) : reg.elemento);
    const entradas = dataset.map(reg => parseInt(reg.entradas));
    const salidas = dataset.map(reg => parseInt(reg.salidas));

    return {
        type: tipoGrafica,
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Entradas',
                    data: entradas,
                    borderColor: '#4e73df',
                    backgroundColor: tipoGrafica === 'line' ? 'rgba(78, 115, 223, 0.1)' : 'rgba(78, 115, 223, 0.8)',
                    tension: 0.2,
                    fill: true
                },
                {
                    label: 'Salidas',
                    data: salidas,
                    borderColor: '#e74a3b',
                    backgroundColor: tipoGrafica === 'line' ? 'rgba(231, 74, 59, 0.1)' : 'rgba(231, 74, 59, 0.8)',
                    tension: 0.2,
                    fill: true
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    title: { display: true, text: 'Cantidad de Cerdos' }
                }
            }
        }
    };
}