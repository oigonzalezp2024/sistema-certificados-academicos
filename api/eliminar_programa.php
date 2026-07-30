<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../Database.php';

$input = json_decode(file_get_contents('php://input'), true);
$id    = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT);

if (!$id) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'ID de programa no proporcionado o inválido.'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $db  = new Database();
    $pdo = $db->getConnection();

    $sql  = "DELETE FROM programas WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);

    if ($stmt->rowCount() > 0) {
        echo json_encode([
            'success' => true,
            'message' => 'Programa eliminado exitosamente.'
        ], JSON_UNESCAPED_UNICODE);
    } else {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'No se encontró el programa a eliminar.'
        ], JSON_UNESCAPED_UNICODE);
    }

} catch (PDOException $e) {
    // Si falla por restricción de Foreign Key (FK) con certificados emitidos
    if ($e->getCode() === '23000') {
        http_response_code(409);
        echo json_encode([
            'success' => false,
            'message' => 'No se puede eliminar el programa porque tiene certificados asociados.'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error en la base de datos al intentar eliminar el programa.'
    ], JSON_UNESCAPED_UNICODE);
}
