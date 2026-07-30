<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../Database.php';

$response = [
    'success' => false,
    'message' => ''
];

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Método de solicitud no permitido.');
    }

    $inputRaw = file_get_contents('php://input');
    $data = json_decode($inputRaw, true) ?? $_POST;

    $institucionId     = (int)($data['institucion_id'] ?? 0);
    $nombre            = trim($data['nombre'] ?? '');
    $intensidadHoraria = (int)($data['intensidad_horaria'] ?? 0);

    // Validaciones
    if ($institucionId <= 0) {
        throw new Exception('Debe especificar una institución válida.');
    }

    if (empty($nombre)) {
        throw new Exception('El nombre del programa es obligatorio.');
    }

    if ($intensidadHoraria <= 0) {
        throw new Exception('La intensidad horaria debe ser un entero positivo mayor a cero.');
    }

    $db  = new Database();
    $pdo = $db->getConnection();

    // 1. Verificar si la institución existe
    $stmtInst = $pdo->prepare("SELECT id FROM instituciones WHERE id = :id");
    $stmtInst->execute([':id' => $institucionId]);
    if (!$stmtInst->fetch()) {
        throw new Exception('La institución especificada no existe.');
    }

    // 2. Insertar nuevo programa
    $sql = "INSERT INTO programas (institucion_id, nombre, intensidad_horaria) 
            VALUES (:institucion_id, :nombre, :intensidad_horaria)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':institucion_id'     => $institucionId,
        ':nombre'             => $nombre,
        ':intensidad_horaria' => $intensidadHoraria
    ]);

    $programaId = $pdo->lastInsertId();

    $response['success'] = true;
    $response['message'] = 'Programa académico creado correctamente.';
    $response['data']    = [
        'id'                 => (int)$programaId,
        'institucion_id'     => $institucionId,
        'nombre'             => $nombre,
        'intensidad_horaria' => $intensidadHoraria
    ];

} catch (PDOException $e) {
    error_log("Error DB crear_programa.php: " . $e->getMessage());
    http_response_code(500);
    $response['message'] = 'Error interno en la base de datos.';

} catch (Exception $e) {
    http_response_code(400);
    $response['message'] = $e->getMessage();
}

echo json_encode($response, JSON_UNESCAPED_UNICODE);
exit;
