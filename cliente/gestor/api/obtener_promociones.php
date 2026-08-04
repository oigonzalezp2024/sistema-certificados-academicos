<?php
// api/obtener_promociones.php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../Database.php';

$response = [
    'success' => false,
    'data'    => [],
    'message' => ''
];

try {
    $programaId = isset($_GET['programa_id']) ? (int)$_GET['programa_id'] : 0;

    if ($programaId <= 0) {
        throw new Exception('El parámetro programa_id es obligatorio.');
    }

    $db  = new Database();
    $pdo = $db->getConnection();

    // Se corrigió "codigo_promocion" por "nombre_promocion"
    $stmt = $pdo->prepare("
        SELECT 
            id,
            programa_id,
            nombre_promocion,
            nombre_promocion AS codigo_promocion, -- Alias por si tu JS aún busca codigo_promocion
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
    // Para entornos de desarrollo puedes descommentar la línea siguiente para ver el error exacto:
    // $response['message'] = 'Error DB: ' . $e->getMessage();
    $response['message'] = 'Error al consultar la base de datos.';
} catch (Exception $e) {
    http_response_code(400);
    $response['message'] = $e->getMessage();
}

echo json_encode($response, JSON_UNESCAPED_UNICODE);
exit;
