<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../Database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false, 
        'message' => 'Método no permitido. Utilice POST.'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// 1. Leer Payload JSON
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!$data) {
    http_response_code(400);
    echo json_encode([
        'success' => false, 
        'message' => 'Estructura JSON inválida o cuerpo de la petición vacío.'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// Validar datos mínimos requeridos según el DDL
if (
    empty($data['estudiante']['tipo_documento']) ||
    empty($data['estudiante']['numero_documento']) ||
    empty($data['estudiante']['nombre_completo']) ||
    empty($data['promocion_id'])
) {
    http_response_code(422);
    echo json_encode([
        'success' => false, 
        'message' => 'Faltan campos obligatorios (datos del estudiante o promoción).'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $db = (new Database())->getConnection();
    $db->beginTransaction();

    // 2. Insertar o actualizar estudiante (uk_estudiante_doc)
    $stmtEst = $db->prepare("
        INSERT INTO estudiantes (tipo_documento, numero_documento, nombre_completo)
        VALUES (:tipo_doc, :num_doc, :nombre)
        ON DUPLICATE KEY UPDATE 
            nombre_completo = VALUES(nombre_completo),
            id = LAST_INSERT_ID(id)
    ");
    $stmtEst->execute([
        'tipo_doc' => trim($data['estudiante']['tipo_documento']),
        'num_doc'  => trim($data['estudiante']['numero_documento']),
        'nombre'   => trim($data['estudiante']['nombre_completo'])
    ]);
    $estudianteId = $db->lastInsertId();

    // 3. Validar existencia de la Promoción
    $promocionId = (int)$data['promocion_id'];

    $stmtCheckProm = $db->prepare("SELECT id FROM promociones WHERE id = :id LIMIT 1");
    $stmtCheckProm->execute([':id' => $promocionId]);
    if (!$stmtCheckProm->fetch()) {
        throw new Exception("La promoción seleccionada no existe.");
    }

    // 4. Generar Código Único de Verificación
    $codigoVerificacion = 'CERT-' . date('Y') . '-' . strtoupper(substr(md5(uniqid('', true)), 0, 6));

    // 5. Insertar Certificado en la tabla `certificados`
    $stmtCert = $db->prepare("
        INSERT INTO certificados (
            codigo_verificacion, titulo_documento, estudiante_id, promocion_id,
            ciudad_expedicion, pais_expedicion, fecha_expedicion
        ) VALUES (
            :codigo, :titulo, :estudiante_id, :promocion_id,
            :ciudad, :pais, :fecha_expedicion
        )
    ");

    $stmtCert->execute([
        'codigo'           => $codigoVerificacion,
        'titulo'           => $data['documento']['titulo'] ?? 'CERTIFICADO ACADÉMICO',
        'estudiante_id'    => $estudianteId,
        'promocion_id'     => $promocionId,
        'ciudad'           => $data['expedicion']['ciudad'] ?? 'Cúcuta',
        'pais'             => $data['expedicion']['pais'] ?? 'Colombia',
        'fecha_expedicion' => $data['expedicion']['fecha_expedicion'] ?? date('Y-m-d')
    ]);

    // Commit de la transacción
    $db->commit();

    echo json_encode([
        'success'             => true,
        'message'             => 'Certificado generado con éxito.',
        'codigo_verificacion' => $codigoVerificacion,
        'pdf_url'             => "ver_pdf.php?code={$codigoVerificacion}"
    ], JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    if (isset($db) && $db->inTransaction()) {
        $db->rollBack();
    }

    // Control de unicidad (uk_estudiante_promocion)
    if ($e->getCode() == 23000 || (isset($e->errorInfo[1]) && $e->errorInfo[1] == 1062)) {
        http_response_code(409);
        echo json_encode([
            'success' => false,
            'message' => 'El estudiante ya cuenta con un certificado emitido para esta promoción.'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error en la base de datos: ' . $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    if (isset($db) && $db->inTransaction()) {
        $db->rollBack();
    }

    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
