<?php
// api/obtener_autoridades.php
header('Content-Type: application/json; charset=utf-8');

// Ajusta la ruta de inclusión según la ubicación real de tu archivo de conexión a la BD
require_once __DIR__ . '/../Database.php';

try {
    $dbClass = new Database();
    $pdo = $dbClass->getConnection();
    // Asume que la tabla se llama 'autoridades' o 'firmantes' y cuenta con columnas id, nombre y cargo.
    // Si tu tabla tiene otro nombre (ej. 'firmantes'), solo cambia el nombre en la consulta SQL.
    $sql = "SELECT id, nombre, cargo FROM autoridades ORDER BY nombre ASC";
    
    // Si usas PDO:
    $stmt = $pdo->query($sql);
    $autoridades = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'data' => $autoridades
    ], JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error en el servidor al consultar las autoridades: ' . $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
