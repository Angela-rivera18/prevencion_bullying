<?php
/**
 * cabecera.php — <head>, encabezado y menú de navegación (se repite en todas las páginas).
 * Variables que define cada página antes de incluirlo:
 *   $titulo  -> título de la pestaña
 *   $pagina  -> 'inicio' | 'encuesta' | 'mensaje' | 'resultados'
 */
$titulo = $titulo ?? 'Prevención del bullying';
$pagina = $pagina ?? '';
$version = @filemtime(__DIR__ . '/../estilos.css') ?: 1;   // evita que el navegador use un CSS viejo

$menu = [
    'inicio'     => ['index.php',      'Inicio'],
    'encuesta'   => ['encuesta.php',   'Encuesta'],
    'mensaje'    => ['mensaje.php',    'Mensaje anónimo'],
    'resultados' => ['resultados.php', 'Resultados'],
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titulo) ?> | Prevención del bullying</title>
    <link rel="stylesheet" href="estilos.css?v=<?= (int) $version ?>">
</head>
<body>
    <a class="saltar" href="#contenido">Saltar al contenido</a>

    <header class="encabezado">
        <div class="encabezado-interior">
            <a class="marca" href="index.php">Hablemos del bullying</a>
            <nav class="menu" aria-label="Menú principal">
                <?php foreach ($menu as $clave => [$enlace, $texto]): ?>
                    <a href="<?= e($enlace) ?>"<?= $clave === $pagina ? ' class="activo" aria-current="page"' : '' ?>><?= e($texto) ?></a>
                <?php endforeach; ?>
            </nav>
        </div>
    </header>
