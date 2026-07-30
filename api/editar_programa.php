<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../Database.php';

$input = json_decode(file_get_contents('php://input'), true);

$id                = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT);
$institucionId     = filter_var($input['institucion_id'] ?? null, FILTER_VALIDATE_INT);
$nombre            = trim($input['nombre'] ?? '');
$intensidadHoraria = filter_var($input['intensidad_horaria'] ?? null, FILTER_VALIDATE_INT);

if (!$id || !$institucionId || empty($nombre) || !$intensidadHoraria || $intensidadHoraria <= 0) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Datos incompletos o no válidos para la actualización.'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $db  = new Database();
    $pdo = $db->getConnection();

    $sql = "UPDATE programas 
            SET institucion_id = :institucion_id, 
                nombre = :nombre, 
                intensidad_horaria = :intensidad_horaria 
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':institucion_id'    => $institucionId,
        ':nombre'            => $nombre,
        ':intensidad_horaria' => $intensidadHoraria,
        ':id'                => $id
    ]);

    echo json_encode([
        'success' => true,
        'message' => 'Programa actualizado correctamente.'
    ], JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error al actualizar el programa.'
    ], JSON_UNESCAPED_UNICODE);
}