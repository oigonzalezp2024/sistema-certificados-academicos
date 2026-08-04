<?php
// api/crear_promocion.php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../Database.php';

$response = [
    'success' => false,
    'data'    => null,
    'message' => ''
];

try {
    $input = json_decode(file_get_contents('php://input'), true);

    $programaId      = filter_var($input['programa_id'] ?? null, FILTER_VALIDATE_INT);
    $nombrePromocion = trim($input['nombre_promocion'] ?? '');
    $fechaInicio     = trim($input['fecha_inicio'] ?? '');
    $fechaFin        = trim($input['fecha_fin'] ?? '');

    if (!$programaId || $programaId <= 0 || empty($nombrePromocion) || empty($fechaInicio) || empty($fechaFin)) {
        throw new Exception('Datos incompletos o no válidos para crear la promoción.');
    }

    $db  = new Database();
    $pdo = $db->getConnection();

    $stmt = $pdo->prepare("
        INSERT INTO promociones (programa_id, nombre_promocion, fecha_inicio, fecha_fin) 
        VALUES (:programa_id, :nombre_promocion, :fecha_inicio, :fecha_fin)
    ");

    $stmt->execute([
        ':programa_id'      => $programaId,
        ':nombre_promocion' => $nombrePromocion,
        ':fecha_inicio'     => $fechaInicio,
        ':fecha_fin'        => $fechaFin
    ]);

    $newId = (int)$pdo->lastInsertId();

    $response['success'] = true;
    $response['message'] = 'Promoción creada correctamente.';
    $response['data']    = [
        'id'               => $newId,
        'programa_id'      => $programaId,
        'nombre_promocion' => $nombrePromocion,
        'fecha_inicio'     => $fechaInicio,
        'fecha_fin'        => $fechaFin
    ];

} catch (PDOException $e) {
    error_log("Error DB crear_promocion.php: " . $e->getMessage());
    
    if ($e->getCode() == 23000) {
        http_response_code(409);
        $response['message'] = 'Ya existe una promoción con el mismo nombre para este programa.';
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
