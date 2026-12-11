<?php
require __DIR__ . '/includes/funciones.php';
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/datos.php';

try {
    $pdo       = conectar();
    $total     = contar_encuestas($pdo);
    $resultados = obtener_resultados($pdo);
} catch (Throwable $ex) {
    error_log('resultados.php: ' . $ex->getMessage());
    mostrar_error_servidor('Resultados');
}

$titulo = 'Resultados';
$pagina = 'resultados';
require __DIR__ . '/includes/cabecera.php';
?>
    <main class="contenedor angosto" id="contenido">
        <section class="bloque">
            <h1>Resultados de la encuesta</h1>
            <p class="intro">
                Resultados en conjunto de <strong><?= (int) $total ?></strong>
                <?= $total === 1 ? 'encuesta contestada' : 'encuestas contestadas' ?>.
                Aquí no se muestra ningún nombre ni correo.
            </p>

            <?php if ($total === 0): ?>
                <div class="alerta aviso">Todavía no hay respuestas. <a href="encuesta.php">¡Sé la primera persona en contestar!</a></div>
            <?php endif; ?>

            <?php
            $seccion_actual = null;
            foreach ($resultados as $fila):
                $si = (int) $fila['si'];
                $no = (int) $fila['no'];
                $suma = $si + $no;
                $pct_si = $suma ? round($si * 100 / $suma, 1) : 0;
                $pct_no = $suma ? round($no * 100 / $suma, 1) : 0;

                if ($fila['seccion'] !== $seccion_actual):
                    $seccion_actual = $fila['seccion']; ?>
                    <h2 class="titulo-seccion"><?= e($seccion_actual) ?></h2>
                <?php endif; ?>

                <article class="resultado">
                    <h3><?= e($fila['texto']) ?></h3>
                    <div class="barra-doble" role="img"
                         aria-label="Sí <?= $pct_si ?> por ciento, No <?= $pct_no ?> por ciento">
                        <div class="tramo-si" style="width: <?= $pct_si ?>%"></div>
                        <div class="tramo-no" style="width: <?= $pct_no ?>%"></div>
                    </div>
                    <p class="leyenda">
                        <span class="punto si"></span>Sí: <strong><?= $pct_si ?>%</strong> (<?= $si ?>)
                        <span class="punto no"></span>No: <strong><?= $pct_no ?>%</strong> (<?= $no ?>)
                    </p>
                </article>
            <?php endforeach; ?>
        </section>
    </main>
<?php require __DIR__ . '/includes/pie.php'; ?>
