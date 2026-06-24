<?php
require_once "conexion.php";

header("Content-Type: application/json; charset=utf-8");

try {
    // Consultamos la nueva vista de logística que creaste
    $query = "SELECT * FROM vista_despachos_logistica ORDER BY fecha_pedido DESC";
    $stmt = $conexion->prepare($query);
    $stmt->execute();
    
    $despachos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode($despachos, JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    echo json_encode(["error" => "Error al consultar despachos: " . $e->getMessage()]);
}
?>