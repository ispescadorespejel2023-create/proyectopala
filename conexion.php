<?php
// Configuración de base de datos para InfinityFree
$host = "sql103.infinityfree.com"; 
$user = "if0_42091344";           
$pass = "L23n0wPHWdFsP9";         
$db_name = "if0_42091344_carros";  

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
} catch (PDOException $e) {
    header('Content-Type: application/json', true, 500);
    echo json_encode([
        'success' => false, 
        'message' => 'Error de conexión interna. Inténtelo más tarde.'
    ]);
    exit;
}
?>
