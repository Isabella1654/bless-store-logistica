<?php
// Incluimos el archivo de conexión que acabamos de crear y probar
require_once "conexion.php";

// Configuramos el archivo para que el navegador sepa que va a recibir un formato JSON
header("Content-Type: application/json; charset=utf-8");

try {
    // Preparamos la consulta SQL llamando directamente a nuestra vista experta
    $query = "SELECT * FROM vista_alertas_stock";
    $stmt = $conexion->prepare($query);
    $stmt->execute();
    
    // Traemos todos los registros encontrados en un array asociativo
    $alertas = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Convertimos el array de PHP a formato JSON y lo mostramos en pantalla
    echo json_encode($alertas, JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    // Si algo falla a nivel de servidor, enviamos el error estructurado
    echo json_encode(["error" => "Error al consultar los datos: " . $e->getMessage()]);
}
?>