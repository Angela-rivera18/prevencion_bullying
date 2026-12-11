<?php
require __DIR__ . '/includes/funciones.php';
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/datos.php';

try {
    $pdo       = conectar();
    $preguntas = cargar_preguntas($pdo);
} catch (Throwable $ex) {
    error_log('encuesta.php (conexión): ' . $ex->getMessage());
    mostrar_error_servidor('Encuesta');
}

$errores = [];
$valores = ['nombre' => '', 'correo' => '', 'semestre' => '', 'p' => []];
$sin_contestar = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Trampa para bots: un humano nunca ve este campo, así que nunca lo llena.
    if (filter_input(INPUT_POST, 'sitio_web', FILTER_UNSAFE_RAW)) {
        header('Location: gracias.php?tipo=encuesta');
        exit;
    }

    // 1) RECIBIR (filter_input lee y filtra la entrada)
    $nombre   = limpiar_linea(filter_input(INPUT_POST, 'nombre', FILTER_UNSAFE_RAW));
    $correo   = trim((string) filter_input(INPUT_POST, 'correo', FILTER_UNSAFE_RAW));
    $semestre = filter_input(INPUT_POST, 'semestre', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 6],
    ]);
    $enviadas = filter_input(INPUT_POST, 'p', FILTER_DEFAULT, FILTER_REQUIRE_ARRAY);

    // 2) VALIDAR (otra vez, aunque el navegador ya lo haya hecho)
    if ($m = validar_nombre($nombre))     { $errores['nombre']   = $m; }
    if ($m = validar_correo($correo))     { $errores['correo']   = $m; }
    if ($m = validar_semestre($semestre)) { $errores['semestre'] = $m; }

    [$respuestas, $sin_contestar] = validar_respuestas($enviadas, $preguntas);
    if ($sin_contestar) {
        $faltan = count($sin_contestar);
        $errores['preguntas'] = $faltan === 1
            ? 'Te falta contestar 1 pregunta.'
            : "Te faltan contestar $faltan preguntas.";
    }

    $valores = [
        'nombre'   => $nombre,
        'correo'   => $correo,
        'semestre' => $semestre === false || $semestre === null ? '' : (string) $semestre,
        'p'        => $respuestas,
    ];

    // 3) DECIDIR y 4) CONSULTAR (solo si todo es válido)
    if (!$errores) {
        try {
            guardar_encuesta($pdo, $nombre, $correo, (int) $semestre, $respuestas);
            header('Location: gracias.php?tipo=encuesta');
            exit;
        } catch (Throwable $ex) {
            error_log('encuesta.php (guardar): ' . $ex->getMessage());
            $errores['general'] = 'No pudimos guardar tu encuesta. Inténtalo de nuevo en unos minutos.';
        }
    }
}

$titulo = 'Encuesta';
$pagina = 'encuesta';
require __DIR__ . '/includes/cabecera.php';
?>
    <main class="contenedor angosto" id="contenido">
        <section class="bloque">
            <h1>Encuesta sobre bullying</h1>
            <p class="intro">
                Todas las preguntas son obligatorias. Tus datos solo se usan para registrar tu encuesta.
                Si prefieres no dar tu nombre, puedes <a href="mensaje.php">enviar un mensaje anónimo</a>.
            </p>

            <?php if ($errores): ?>
                <div class="alerta error" role="alert">
                    <strong>Revisa tu encuesta:</strong>
                    <ul>
                        <?php foreach ($errores as $mensaje): ?>
                            <li><?= e($mensaje) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="encuesta.php" method="post" id="formulario">
                <div class="trampa" aria-hidden="true">
                    <label for="sitio_web">No llenes este campo</label>
                    <input type="text" id="sitio_web" name="sitio_web" tabindex="-1" autocomplete="off">
                </div>

                <div class="progreso">
                    <span id="contador">0 de <?= count($preguntas) ?> preguntas contestadas</span>
                    <div class="barra"><div id="relleno"></div></div>
                </div>

                <fieldset class="seccion">
                    <legend>Tus datos</legend>
                    <div class="campos">
                        <div class="campo">
                            <label for="nombre">Nombre completo</label>
                            <input type="text" id="nombre" name="nombre"
                                   value="<?= e($valores['nombre']) ?>"
                                   required minlength="2" maxlength="100"
                                   pattern="[\p{L} .'’\-]{2,100}" autocomplete="name"
                                   title="Solo letras y espacios"
                                   <?= isset($errores['nombre']) ? 'class="invalido"' : '' ?>>
                            <?php if (isset($errores['nombre'])): ?><p class="error-campo"><?= e($errores['nombre']) ?></p><?php endif; ?>
                        </div>

                        <div class="campo">
                            <label for="correo">Correo electrónico</label>
                            <input type="email" id="correo" name="correo"
                                   value="<?= e($valores['correo']) ?>"
                                   required maxlength="100" autocomplete="email"
                                   placeholder="nombre@correo.com"
                                   <?= isset($errores['correo']) ? 'class="invalido"' : '' ?>>
                            <?php if (isset($errores['correo'])): ?><p class="error-campo"><?= e($errores['correo']) ?></p><?php endif; ?>
                        </div>

                        <div class="campo">
                            <label for="semestre">Semestre</label>
                            <select id="semestre" name="semestre" required
                                    <?= isset($errores['semestre']) ? 'class="invalido"' : '' ?>>
                                <option value="">Selecciona</option>
                                <?php for ($s = 1; $s <= 6; $s++): ?>
                                    <option value="<?= $s ?>"<?= (string) $s === $valores['semestre'] ? ' selected' : '' ?>><?= $s ?>°</option>
                                <?php endfor; ?>
                            </select>
                            <?php if (isset($errores['semestre'])): ?><p class="error-campo"><?= e($errores['semestre']) ?></p><?php endif; ?>
                        </div>
                    </div>
                </fieldset>

                <?php if (!$preguntas): ?>
                    <p class="alerta error">Todavía no hay preguntas registradas en la base de datos.</p>
                <?php endif; ?>

                <?php
                $seccion_actual = null;
                $numero = 0;
                foreach ($preguntas as $q):
                    $numero++;
                    $id = (int) $q['id'];
                    if ((int) $q['seccion_id'] !== $seccion_actual):
                        if ($seccion_actual !== null): ?></fieldset><?php endif;
                        $seccion_actual = (int) $q['seccion_id']; ?>
                <fieldset class="seccion">
                    <legend><?= e($q['seccion']) ?></legend>
                    <?php endif;
                    $respondida = $valores['p'][$id] ?? ''; ?>
                    <div class="pregunta<?= in_array($id, $sin_contestar, true) ? ' sin-responder' : '' ?>">
                        <p class="titulo-opciones" id="q<?= $id ?>"><span class="num"><?= $numero ?></span><?= e($q['texto']) ?></p>
                        <div class="opciones" role="radiogroup" aria-labelledby="q<?= $id ?>">
                            <input type="radio" id="p<?= $id ?>-si" name="p[<?= $id ?>]" value="si" required<?= $respondida === 'si' ? ' checked' : '' ?>><label class="si" for="p<?= $id ?>-si">Sí</label>
                            <input type="radio" id="p<?= $id ?>-no" name="p[<?= $id ?>]" value="no" required<?= $respondida === 'no' ? ' checked' : '' ?>><label class="no" for="p<?= $id ?>-no">No</label>
                        </div>
                    </div>
                <?php endforeach;
                if ($seccion_actual !== null): ?></fieldset><?php endif; ?>

                <button type="submit">Enviar encuesta</button>
            </form>
        </section>
    </main>

    <script>
        // Contador de preguntas contestadas
        (function () {
            var total = <?= count($preguntas) ?>;
            var form = document.getElementById('formulario');
            function actualizar() {
                var nombres = {};
                form.querySelectorAll('input[type="radio"]:checked').forEach(function (r) { nombres[r.name] = true; });
                var hechas = Object.keys(nombres).length;
                document.getElementById('contador').textContent = hechas + ' de ' + total + ' preguntas contestadas';
                document.getElementById('relleno').style.width = (total ? hechas / total * 100 : 0) + '%';
            }
            form.addEventListener('change', actualizar);
            actualizar();
        })();
    </script>
<?php require __DIR__ . '/includes/pie.php'; ?>
