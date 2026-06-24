<?php
// Configuración de las credenciales de tu base de datos local
$host = "localhost";
$db = "bless_store";
$user = "root";
$password = ""; // En XAMPP por defecto viene vacío

try {
    // Creamos la conexión usando el estándar PDO
    $conexion = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $password);
    
    // Configuramos para que capture y muestre los errores si algo falla
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Si quieres probar si funciona de forma rápida en el navegador, descomenta la siguiente línea:
    // echo "¡Conexión exitosa a Bless Store!";
    
} catch (PDOException $e) {
    // Si hay un error, nos dirá exactamente qué pasó
    echo "Error de conexión: " . $e->getMessage();
}
?>