<?php
ob_start();
header('Content-Type: application/json; charset=utf-8');

$response = ['success' => false, 'data' => [], 'message' => ''];

try {
    require_once __DIR__ . '/../Database.php';
    $db = new Database();
    $pdo = $db->getConnection();

    $promocionId = isset($_GET['promocion_id']) ? (int)$_GET['promocion_id'] : 0;

    if ($promocionId <= 0) {
        throw new Exception('El parámetro promocion_id es obligatorio.');
    }

    $stmt = $pdo->prepare("
        SELECT 
            pf.autoridad_id,
            pf.orden_firma,
            a.nombre,
            a.cargo
        FROM promocion_firmantes pf
        INNER JOIN autoridades a ON pf.autoridad_id = a.id
        WHERE pf.promocion_id = :promocion_id
        ORDER BY pf.orden_firma ASC
    ");
    $stmt->execute([':promocion_id' => $promocionId]);

    $response['success'] = true;
    $response['data'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (Exception $e) {
    http_response_code(400);
    $response['message'] = $e->getMessage();
}

ob_end_clean();
echo json_encode($response, JSON_UNESCAPED_UNICODE);
exit;
