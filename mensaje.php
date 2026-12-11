<?php
require __DIR__ . '/includes/funciones.php';
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/datos.php';

$errores = [];
$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Trampa para bots
    if (filter_input(INPUT_POST, 'sitio_web', FILTER_UNSAFE_RAW)) {
        header('Location: gracias.php?tipo=mensaje');
        exit;
    }

    // 1) RECIBIR
    $mensaje = limpiar_parrafo(filter_input(INPUT_POST, 'mensaje', FILTER_UNSAFE_RAW));

    // 2) VALIDAR
    if ($m = validar_mensaje($mensaje)) {
        $errores['mensaje'] = $m;
    }

    // 3) DECIDIR y 4) CONSULTAR
    if (!$errores) {
        try {
            guardar_mensaje(conectar(), $mensaje);
            header('Location: gracias.php?tipo=mensaje');
            exit;
        } catch (Throwable $ex) {
            error_log('mensaje.php (guardar): ' . $ex->getMessage());
            $errores['general'] = 'No pudimos enviar tu mensaje. Inténtalo de nuevo en unos minutos.';
        }
    }
}

$titulo = 'Mensaje anónimo';
$pagina = 'mensaje';
require __DIR__ . '/includes/cabecera.php';
?>
    <main class="contenedor angosto" id="contenido">
        <section class="bloque">
            <h1>Mensaje anónimo</h1>
            <p class="intro">
                Cuéntanos lo que viviste o lo que viste. <strong>No te pedimos nombre ni correo</strong>
                y no guardamos ningún dato que te identifique. Enviar un mensaje es opcional.
            </p>

            <?php if ($errores): ?>
                <div class="alerta error" role="alert">
                    <strong>No se pudo enviar:</strong>
                    <ul>
                        <?php foreach ($errores as $texto): ?>
                            <li><?= e($texto) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="mensaje.php" method="post">
                <div class="trampa" aria-hidden="true">
                    <label for="sitio_web">No llenes este campo</label>
                    <input type="text" id="sitio_web" name="sitio_web" tabindex="-1" autocomplete="off">
                </div>

                <div class="campo">
                    <label for="mensaje">Tu mensaje</label>
                    <textarea id="mensaje" name="mensaje" rows="8" required minlength="10" maxlength="2000"
                              placeholder="Escribe aquí lo que quieras contarnos"
                              <?= isset($errores['mensaje']) ? 'class="invalido"' : '' ?>><?= e($mensaje) ?></textarea>
                    <p class="ayuda"><span id="cuenta">0</span> / 2000 caracteres</p>
                    <?php if (isset($errores['mensaje'])): ?><p class="error-campo"><?= e($errores['mensaje']) ?></p><?php endif; ?>
                </div>

                <button type="submit">Enviar mensaje anónimo</button>
            </form>
        </section>
    </main>

    <script>
        (function () {
            var area = document.getElementById('mensaje');
            var cuenta = document.getElementById('cuenta');
            function actualizar() { cuenta.textContent = area.value.length; }
            area.addEventListener('input', actualizar);
            actualizar();
        })();
    </script>
<?php require __DIR__ . '/includes/pie.php'; ?>
