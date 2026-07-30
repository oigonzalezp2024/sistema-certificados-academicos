<?php
// api/buscar_certificado_por_codigo.php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../CertificateRepository.php';

$codigo = $_GET['codigo'] ?? $_GET['codigo_verificacion'] ?? '';

if (empty($codigo)) {
    http_response_code(400);
    echo json_encode([
        'success' => false, 
        'message' => 'Ingrese un código de verificación válido.'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $repo = new CertificateRepository();
    $data = $repo->getCertificateDataByCode($codigo);

    if (!$data) {
        http_response_code(404);
        echo json_encode([
            'success' => false, 
            'message' => 'No se encontró ningún certificado con el código proporcionado.'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    echo json_encode([
        'success' => true,
        'data'    => $data
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false, 
        'message' => 'Error en el servidor: ' . $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
