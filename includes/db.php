<?php
/**
 * db.php — Conexión a la base de datos con PDO.
 *
 * Aquí viven los datos de conexión. Para el servidor remoto (InfinityFree)
 * cambia SOLO estas 4 constantes por los datos del panel "MySQL Databases":
 *   DB_HOST  -> algo como sql123.infinityfree.com
 *   DB_NOMBRE -> algo como if0_12345678_formulario
 *   DB_USUARIO -> algo como if0_12345678
 *   DB_CLAVE -> la contraseña de tu cuenta de hosting
 */
const DB_HOST    = 'localhost';          // <- cambiar en InfinityFree
const DB_NOMBRE  = 'formulario_cbtis';   // <- cambiar en InfinityFree
const DB_USUARIO = 'root';               // <- cambiar en InfinityFree
const DB_CLAVE   = '';                   // <- cambiar en InfinityFree

function conectar(): PDO
{
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NOMBRE . ';charset=utf8mb4';

    return new PDO($dsn, DB_USUARIO, DB_CLAVE, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,   // errores como excepciones
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,                    // consultas preparadas reales
    ]);
}
