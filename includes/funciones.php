<?php
/**
 * funciones.php — Escape de salida y validaciones en PHP (capa 2).
 *
 * Flujo de cada formulario:  recibir -> validar -> decidir -> consultar -> escapar
 */

/** Escapa texto antes de imprimirlo en HTML (previene XSS). */
function e($texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Texto de una sola línea: sin espacios repetidos ni caracteres de control. */
function limpiar_linea($valor): string
{
    $valor = (string) $valor;
    $valor = preg_replace('/[^\P{C}]+/u', '', $valor) ?? '';
    $valor = preg_replace('/\s+/u', ' ', $valor) ?? '';
    return trim($valor);
}

/** Texto de varias líneas: conserva los saltos de línea, quita lo demás raro. */
function limpiar_parrafo($valor): string
{
    $valor = str_replace(["\r\n", "\r"], "\n", (string) $valor);
    $valor = preg_replace('/[^\P{C}\n]+/u', '', $valor) ?? '';
    $valor = preg_replace("/\n{3,}/", "\n\n", $valor) ?? '';
    return trim($valor);
}

/** Nombre: solo letras (con acentos), espacios, punto, apóstrofo y guion. 2 a 100 caracteres. */
function validar_nombre(string $nombre): ?string
{
    if ($nombre === '') {
        return 'Escribe tu nombre.';
    }
    if (!preg_match("/^[\p{L}][\p{L} .'’-]{1,99}$/u", $nombre)) {
        return 'El nombre solo puede tener letras y espacios (de 2 a 100 caracteres).';
    }
    return null;
}

/**
 * Correo: debe tener @ y dominio válido.
 * Si FILTER_SANITIZE_EMAIL tiene que quitar algo, el correo se RECHAZA
 * (no lo "arreglamos" en silencio para no guardar algo que el usuario no escribió).
 */
function validar_correo(string $correo): ?string
{
    if ($correo === '') {
        return 'Escribe tu correo electrónico.';
    }
    $limpio = (string) filter_var($correo, FILTER_SANITIZE_EMAIL);
    if ($limpio !== $correo || strlen($correo) > 100 || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        return 'Escribe un correo válido, por ejemplo nombre@correo.com.';
    }
    return null;
}

/** Semestre: entero de 1 a 6 (devuelve el error, o null si es válido). */
function validar_semestre($semestre): ?string
{
    if ($semestre === null || $semestre === false) {
        return 'Elige tu semestre (del 1 al 6).';
    }
    return null;
}

/** Mensaje anónimo: de 10 a 2000 caracteres. */
function validar_mensaje(string $mensaje): ?string
{
    $largo = mb_strlen($mensaje, 'UTF-8');
    if ($largo === 0) {
        return 'Escribe tu mensaje.';
    }
    if ($largo < 10) {
        return 'Tu mensaje es muy corto (mínimo 10 caracteres).';
    }
    if ($largo > 2000) {
        return 'Tu mensaje es muy largo (máximo 2000 caracteres).';
    }
    return null;
}

/** Revisa que todas las preguntas existentes tengan respuesta "si" o "no". */
function validar_respuestas($enviadas, array $preguntas): array
{
    $enviadas   = is_array($enviadas) ? $enviadas : [];
    $limpias    = [];
    $sin_contestar = [];

    foreach ($preguntas as $pregunta) {
        $id    = (int) $pregunta['id'];
        $valor = $enviadas[$id] ?? null;

        if (is_string($valor) && in_array($valor, ['si', 'no'], true)) {
            $limpias[$id] = $valor;
        } else {
            $sin_contestar[] = $id;
        }
    }
    return [$limpias, $sin_contestar];
}

/** Cuando falla el servidor o la base de datos: aviso amigable, sin datos técnicos. */
function mostrar_error_servidor(string $titulo = 'Error'): void
{
    http_response_code(500);
    $pagina = '';
    require __DIR__ . '/cabecera.php';
    echo '<main class="contenedor angosto" id="contenido"><section class="tarjeta-centrada">';
    echo '<h1>Algo salió mal</h1>';
    echo '<p>No pudimos conectar con el sistema en este momento. Inténtalo de nuevo en unos minutos.</p>';
    echo '<a class="boton" href="index.php">Volver al inicio</a>';
    echo '</section></main>';
    require __DIR__ . '/pie.php';
    exit;
}
