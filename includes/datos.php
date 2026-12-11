<?php
/**
 * datos.php — Todas las consultas a la base de datos.
 * Regla: NINGUNA variable se concatena dentro del SQL. Siempre prepare() + execute().
 */

/** Lee las preguntas junto con el nombre de su sección. */
function cargar_preguntas(PDO $pdo): array
{
    $sql = 'SELECT p.id, p.texto, s.id AS seccion_id, s.nombre AS seccion
            FROM preguntas p
            JOIN secciones s ON s.id = p.seccion_id
            ORDER BY s.id, p.id';
    return $pdo->query($sql)->fetchAll();   // sin variables del usuario
}

/**
 * Guarda una encuesta completa. Si algo falla, no se guarda nada (transacción).
 */
function guardar_encuesta(PDO $pdo, string $nombre, string $correo, int $semestre, array $respuestas): void
{
    $pdo->beginTransaction();
    try {
        // 1) Participante: se reutiliza si el correo ya existe
        $stmt = $pdo->prepare('SELECT id FROM participantes WHERE correo = :correo');
        $stmt->execute([':correo' => $correo]);
        $participante_id = $stmt->fetchColumn();

        if ($participante_id === false) {
            $stmt = $pdo->prepare(
                'INSERT INTO participantes (nombre, correo, semestre)
                 VALUES (:nombre, :correo, :semestre)'
            );
            $stmt->execute([':nombre' => $nombre, ':correo' => $correo, ':semestre' => $semestre]);
            $participante_id = (int) $pdo->lastInsertId();
        } else {
            $stmt = $pdo->prepare(
                'UPDATE participantes SET nombre = :nombre, semestre = :semestre WHERE id = :id'
            );
            $stmt->execute([':nombre' => $nombre, ':semestre' => $semestre, ':id' => $participante_id]);
        }

        // 2) Encuesta
        $stmt = $pdo->prepare('INSERT INTO encuestas (participante_id) VALUES (:participante)');
        $stmt->execute([':participante' => $participante_id]);
        $encuesta_id = (int) $pdo->lastInsertId();

        // 3) Una fila por respuesta
        $stmt = $pdo->prepare(
            'INSERT INTO respuestas (encuesta_id, pregunta_id, respuesta)
             VALUES (:encuesta, :pregunta, :respuesta)'
        );
        foreach ($respuestas as $pregunta_id => $respuesta) {
            $stmt->execute([
                ':encuesta'  => $encuesta_id,
                ':pregunta'  => $pregunta_id,
                ':respuesta' => $respuesta,
            ]);
        }

        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
}

/** Guarda un mensaje anónimo (sin nombre, sin correo, sin IP). */
function guardar_mensaje(PDO $pdo, string $mensaje): void
{
    $stmt = $pdo->prepare('INSERT INTO mensajes_anonimos (mensaje) VALUES (:mensaje)');
    $stmt->execute([':mensaje' => $mensaje]);
}

/** Total de encuestas enviadas. */
function contar_encuestas(PDO $pdo): int
{
    return (int) $pdo->query('SELECT COUNT(*) FROM encuestas')->fetchColumn();
}

/** Cuántos "sí" y "no" tiene cada pregunta. */
function obtener_resultados(PDO $pdo): array
{
    $sql = "SELECT s.nombre AS seccion, p.id, p.texto,
                   COALESCE(SUM(CASE WHEN r.respuesta = 'si' THEN 1 ELSE 0 END), 0) AS si,
                   COALESCE(SUM(CASE WHEN r.respuesta = 'no' THEN 1 ELSE 0 END), 0) AS no
            FROM preguntas p
            JOIN secciones s ON s.id = p.seccion_id
            LEFT JOIN respuestas r ON r.pregunta_id = p.id
            GROUP BY s.id, s.nombre, p.id, p.texto
            ORDER BY s.id, p.id";
    return $pdo->query($sql)->fetchAll();   // sin variables del usuario
}
