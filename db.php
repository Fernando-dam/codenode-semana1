<?php
/**
 * db.php – Conexión a la base de datos MySQL con MySQLi
 * Codenode – Semana 1
 */

define("DB_HOST", "localhost");
define("DB_USER", "root");       // Usuario de XAMPP por defecto
define("DB_PASS", "");           // Contraseña vacía por defecto en XAMPP
define("DB_NAME", "codenode_semana1");

/**
 * Retorna una conexión MySQLi activa.
 * Si falla, detiene la ejecución con un mensaje de error.
 */
function conectar(): mysqli {
    $conn = mysqli_connect("127.0.0.1", "root", "", "codenode_semana1", 3307);

    if ($conn->connect_error) {
        // En producción mostrarías un mensaje genérico; aquí mostramos el detalle para depurar
        die("❌ Error de conexión a la base de datos: " . $conn->connect_error);
    }

    $conn->set_charset("utf8mb4");
    return $conn;
}
