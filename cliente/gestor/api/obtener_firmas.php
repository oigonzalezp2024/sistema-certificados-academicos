<?php
// api/obtener_firmas.php

header('Content-Type: application/json; charset=utf-8');

// Importar la clase de conexión (ajusta la ruta según tu estructura)
require_once '../Database.php'; 

try {
    // 1. Instanciar la base de datos y obtener la conexión PDO
    $dbClass = new Database();
    $pdo = $dbClass->getConnection();

    // 2. Consultar la tabla 'autoridades' filtrando solo las activas
    $sql = "SELECT id, nombre, cargo, imagen_firma_url 
            FROM autoridades 
            WHERE estado = 1 
            ORDER BY id ASC";
            
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    
    $firmantes = $stmt->fetchAll();

    // 3. Retornar la respuesta en formato JSON
    echo json_encode([
        'success' => true,
        'data'    => $firmantes
    ], JSON_UNESCAPED_UNICODE);

} catch (\PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error al consultar las autoridades: ' . $e->getMessage(),
        'data'    => []
    ], JSON_UNESCAPED_UNICODE);
} catch (\Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error inesperado del servidor: ' . $e->getMessage(),
        'data'    => []
    ], JSON_UNESCAPED_UNICODE);
}
