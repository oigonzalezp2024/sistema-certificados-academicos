<?php
// api/eliminar_promocion.php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../Database.php';

$response = [
    'success' => false,
    'message' => ''
];

try {
    $input = json_decode(file_get_contents('php://input'), true);

    $id = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT);

    if (!$id || $id <= 0) {
        throw new Exception('El parámetro id es obligatorio y debe ser un entero válido.');
    }

    $db  = new Database();
    $pdo = $db->getConnection();

    $stmt = $pdo->prepare("DELETE FROM promociones WHERE id = :id");
    $stmt->execute([':id' => $id]);

    if ($stmt->rowCount() > 0) {
        $response['success'] = true;
        $response['message'] = 'Promoción eliminada correctamente.';
    } else {
        http_response_code(404);
        $response['message'] = 'No se encontró la promoción especificada.';
    }

} catch (PDOException $e) {
    error_log("Error DB eliminar_promocion.php: " . $e->getMessage());

    if ($e->getCode() == 23000) {
        http_response_code(409);
        $response['message'] = 'No se puede eliminar la promoción porque tiene registros vinculados.';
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
