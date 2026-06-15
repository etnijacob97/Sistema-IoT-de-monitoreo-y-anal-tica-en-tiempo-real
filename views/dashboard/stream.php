<h1 class="nombre-pagina"><?php echo $titulo; ?></h1>
<p class="descripcion-pagina">Monitoreo en tiempo real de los corrales.</p>

<div class="contenedor-stream" style="display: flex; justify-content: center; margin-top: 2rem;">
    <div class="card-stream" style="background: #ffffff; padding: 1.5rem; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); text-align: center; max-width: 700px; width: 100%;">

        <img src="/video-stream" alt="Cámara de Seguridad TechCount" style="width: 100%; height: auto; border-radius: 8px; border: 2px solid #4b4bdf; background: #000;">

        <div class="status-stream" style="display: flex; align-items: center; justify-content: center; margin-top: 1rem; gap: 0.5rem; color: #2e7d32; font-weight: bold;">
            <span style="height: 10px; width: 10px; background-color: #2e7d32; border-radius: 50%; display: inline-block; animation: pulse 1.5s infinite;"></span>
            EN VIVO (30 FPS)
        </div>
    </div>
</div>

<style>
@keyframes pulse {
    0% { transform: scale(0.95); opacity: 0.5; }
    50% { transform: scale(1.1); opacity: 1; }
    100% { transform: scale(0.95); opacity: 0.5; }
}
</style>
