<?php
// Evita que warnings/notices corrompan el JSON
ob_start();

header('Content-Type: application/json; charset=utf-8');

$response = [
    'success' => false,
    'data'    => [],
    'message' => ''
];

try {
    // Verificación de existencia del archivo de base de datos
    if (file_exists(__DIR__ . '/../Database.php')) {
        require_once __DIR__ . '/../Database.php';
    } elseif (file_exists(__DIR__ . '/Database.php')) {
        require_once __DIR__ . '/Database.php';
    } else {
        throw new Exception("No se encontró el archivo Database.php");
    }

    $programaId = isset($_GET['programa_id']) ? (int)$_GET['programa_id'] : 0;

    if ($programaId <= 0) {
        throw new Exception('El parámetro programa_id es obligatorio.');
    }

    $db  = new Database();
    $pdo = $db->getConnection();

    $stmt = $pdo->prepare("
        SELECT 
            id,
            programa_id,
            nombre_promocion,
            nombre_promocion AS codigo_promocion,
            fecha_inicio,
            fecha_fin
        FROM promociones
        WHERE programa_id = :programa_id
        ORDER BY fecha_inicio DESC
    ");
    
    $stmt->execute([':programa_id' => $programaId]);
    $promociones = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $response['success'] = true;
    $response['data']    = $promociones;

} catch (PDOException $e) {
    error_log("Error DB obtener_promociones.php: " . $e->getMessage());
    http_response_code(500);
    $response['message'] = 'Error al consultar la base de datos.';
} catch (Exception $e) {
    http_response_code(400);
    $response['message'] = $e->getMessage();
}

// Limpia el búfer y entrega JSON estricto
ob_end_clean();
echo json_encode($response, JSON_UNESCAPED_UNICODE);
exit;
