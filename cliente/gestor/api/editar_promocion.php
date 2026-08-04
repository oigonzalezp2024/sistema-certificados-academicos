<?php
// api/editar_promocion.php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../Database.php';

$response = [
    'success' => false,
    'message' => ''
];

try {
    $input = json_decode(file_get_contents('php://input'), true);

    $id              = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT);
    $programaId      = filter_var($input['programa_id'] ?? null, FILTER_VALIDATE_INT);
    $nombrePromocion = trim($input['nombre_promocion'] ?? '');
    $fechaInicio     = trim($input['fecha_inicio'] ?? '');
    $fechaFin        = trim($input['fecha_fin'] ?? '');

    if (!$id || $id <= 0 || !$programaId || $programaId <= 0 || empty($nombrePromocion) || empty($fechaInicio) || empty($fechaFin)) {
        throw new Exception('Datos incompletos o no válidos para la actualización.');
    }

    $db  = new Database();
    $pdo = $db->getConnection();

    $stmt = $pdo->prepare("
        UPDATE promociones 
        SET programa_id = :programa_id, 
            nombre_promocion = :nombre_promocion, 
            fecha_inicio = :fecha_inicio, 
            fecha_fin = :fecha_fin 
        WHERE id = :id
    ");

    $stmt->execute([
        ':programa_id'      => $programaId,
        ':nombre_promocion' => $nombrePromocion,
        ':fecha_inicio'     => $fechaInicio,
        ':fecha_fin'        => $fechaFin,
        ':id'               => $id
    ]);

    $response['success'] = true;
    $response['message'] = 'Promoción actualizada correctamente.';

} catch (PDOException $e) {
    error_log("Error DB editar_promocion.php: " . $e->getMessage());

    if ($e->getCode() == 23000) {
        http_response_code(409);
        $response['message'] = 'Ya existe una promoción con este nombre para el programa.';
    } else {
        http_response_code(500);
        $response['message'] = 'Error al consultar la base de datos.';
    }
} catch (Exception $e) {
    http_response_code(400);
    $response['message'] = $e->getMessage();
}

echo json_encode($response, JSON_UNESCAPED_UNICODE);
exit;
