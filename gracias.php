<?php
require __DIR__ . '/includes/funciones.php';

// Solo se aceptan estos dos valores; cualquier otra cosa se trata como "encuesta".
$tipo = filter_input(INPUT_GET, 'tipo', FILTER_UNSAFE_RAW);
$tipo = in_array($tipo, ['encuesta', 'mensaje'], true) ? $tipo : 'encuesta';

$titulo = 'Gracias';
$pagina = '';
require __DIR__ . '/includes/cabecera.php';
?>
    <main class="contenedor angosto" id="contenido">
        <section class="tarjeta-centrada">
            <div class="icono-exito" aria-hidden="true">✓</div>
            <h1>¡Gracias por participar!</h1>
            <?php if ($tipo === 'mensaje'): ?>
                <p>Tu mensaje anónimo fue enviado correctamente.</p>
            <?php else: ?>
                <p>Tu encuesta fue enviada correctamente.</p>
            <?php endif; ?>
            <div class="botones">
                <a class="boton" href="index.php">Volver al inicio</a>
                <a class="boton secundario" href="resultados.php">Ver resultados</a>
            </div>
        </section>
    </main>
<?php require __DIR__ . '/includes/pie.php'; ?>
