<?php
// Limpiar cualquier salida previa (evita que warnings/notices corrompan el JSON)
ob_start();

header('Content-Type: application/json; charset=utf-8');

$response = [
    'success' => false,
    'data'    => [],
    'message' => ''
];

try {
    if (file_exists(__DIR__ . '/../Database.php')) {
        require_once __DIR__ . '/../Database.php';
    } elseif (file_exists(__DIR__ . '/Database.php')) {
        require_once __DIR__ . '/Database.php';
    } else {
        throw new Exception("No se encontró el archivo Database.php");
    }

    $db = new Database();
    $pdo = $db->getConnection();

    // Query corregida: se agrega p.institucion_id
    $sql = "SELECT 
                p.id, 
                p.nombre, 
                p.intensidad_horaria, 
                p.institucion_id, 
                i.nombre AS institucion_nombre 
            FROM programas p
            INNER JOIN instituciones i ON p.institucion_id = i.id
            ORDER BY p.id DESC";

    $stmt = $pdo->query($sql);
    $programas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $response['success'] = true;
    $response['data']    = $programas;

} catch (Exception $e) {
    http_response_code(500);
    $response['message'] = $e->getMessage();
}

// Descartar cualquier salida no deseada y emitir JSON limpio
ob_end_clean();
echo json_encode($response, JSON_UNESCAPED_UNICODE);
exit;
