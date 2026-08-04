<?php
// api/buscar_certificados.php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../Database.php';

$documento = $_GET['documento'] ?? '';

if (empty($documento)) {
    echo json_encode(['success' => false, 'message' => 'Ingrese un número de documento.']);
    exit;
}

try {
    $db = (new Database())->getConnection();

    // 1. Consultar Estudiante
    $stmtEst = $db->prepare("SELECT id, nombre_completo, tipo_documento, numero_documento FROM estudiantes WHERE numero_documento = :doc LIMIT 1");
    $stmtEst->execute(['doc' => $documento]);
    $estudiante = $stmtEst->fetch();

    if (!$estudiante) {
        echo json_encode(['success' => false, 'message' => 'No se encontró ningún estudiante con ese número de documento.']);
        exit;
    }

    // 2. Consultar Certificados uniendo con Promociones y Programas
    $stmtCert = $db->prepare("SELECT 
        c.codigo_verificacion,
        c.fecha_expedicion,
        pm.nombre_promocion,
        pm.fecha_inicio,
        pm.fecha_fin,
        p.nombre AS programa,
        p.intensidad_horaria
    FROM certificados c
    INNER JOIN promociones pm ON c.promocion_id = pm.id
    INNER JOIN programas p ON pm.programa_id = p.id
    WHERE c.estudiante_id = :estudiante_id
    ORDER BY c.created_at DESC");

    $stmtCert->execute(['estudiante_id' => $estudiante['id']]);
    $certificados = $stmtCert->fetchAll();

    $resultadoCertificados = [];
    foreach ($certificados as $cert) {
        $resultadoCertificados[] = [
            'codigo_verificacion' => $cert['codigo_verificacion'],
            'programa'            => $cert['programa'],
            'promocion'           => $cert['nombre_promocion'],
            'intensidad_horaria'  => $cert['intensidad_horaria'],
            'fecha_inicio'        => $cert['fecha_inicio'],
            'fecha_fin'           => $cert['fecha_fin'],
            'fecha_expedicion'    => $cert['fecha_expedicion'],
            'pdf_url'             => "ver_pdf.php?code=" . $cert['codigo_verificacion']
        ];
    }

    echo json_encode([
        'success' => true,
        'estudiante' => $estudiante,
        'certificados' => $resultadoCertificados
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error en el servidor: ' . $e->getMessage()]);
}
