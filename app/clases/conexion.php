<?php
// Datos de conexión
$host = 'localhost:3307';
$dbname = 'SanPlacido';
$username = 'root';
$password = '';
$charset = 'utf8mb4';

// Configuración de PDO
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=$charset", $username, $password);
    // Modo de errores: lanza excepciones
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Modo de obtención de resultados: arrays asociativos
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // Mensaje opcional (solo para pruebas)
    // echo "✅ Conexión exitosa a la base de datos.";
} catch (PDOException $e) {
    echo "❌ Error al conectar a la base de datos: " . $e->getMessage();
    exit;
}
?>
