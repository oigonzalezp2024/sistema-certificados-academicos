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

// 1. Leer el flujo de entrada nativo (JSON Body)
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

// Validaciones básicas de campos requeridos
if (
    empty($data['estudiante']['tipo_documento']) ||
    empty($data['estudiante']['numero_documento']) ||
    empty($data['estudiante']['nombre_completo']) ||
    empty($data['programa_id'])
) {
    http_response_code(422);
    echo json_encode([
        'success' => false, 
        'message' => 'Faltan campos obligatorios (datos del estudiante o programa).'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $db = (new Database())->getConnection();
    $db->beginTransaction();

    // 2. Insertar o actualizar el estudiante (evita duplicados por tipo/num doc)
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

    // 3. Generar Código Único de Verificación
    $codigoVerificacion = 'CERT-' . date('Y') . '-' . strtoupper(substr(md5(uniqid('', true)), 0, 6));

    // 4. Insertar el Certificado
    $stmtCert = $db->prepare("
        INSERT INTO certificados (
            codigo_verificacion, titulo_documento, estudiante_id, programa_id,
            fecha_inicio, fecha_fin, ciudad_expedicion, pais_expedicion, fecha_expedicion
        ) VALUES (
            :codigo, :titulo, :estudiante_id, :programa_id,
            :fecha_inicio, :fecha_fin, :ciudad, :pais, :fecha_expedicion
        )
    ");

    $stmtCert->execute([
        'codigo'           => $codigoVerificacion,
        'titulo'           => $data['documento']['titulo'] ?? 'CERTIFICADO ACADÉMICO',
        'estudiante_id'    => $estudianteId,
        'programa_id'      => (int)$data['programa_id'],
        'fecha_inicio'     => $data['programa']['fecha_inicio'],
        'fecha_fin'        => $data['programa']['fecha_fin'],
        'ciudad'           => $data['expedicion']['ciudad'] ?? 'Cúcuta',
        'pais'             => $data['expedicion']['pais'] ?? 'Colombia',
        'fecha_expedicion' => $data['expedicion']['fecha_expedicion'] ?? date('Y-m-d')
    ]);

    $certificadoId = $db->lastInsertId();

    // 5. Asociar las Firmas de Autoridades seleccionadas
    if (!empty($data['firmas_ids']) && is_array($data['firmas_ids'])) {
        $stmtFirma = $db->prepare("
            INSERT INTO certificado_firmas (certificado_id, autoridad_id, orden)
            VALUES (:cert_id, :autoridad_id, :orden)
        ");

        foreach ($data['firmas_ids'] as $orden => $autoridadId) {
            $stmtFirma->execute([
                'cert_id'      => $certificadoId,
                'autoridad_id' => (int)$autoridadId,
                'orden'        => $orden + 1
            ]);
        }
    }

    // Confirmar cambios
    $db->commit();

    echo json_encode([
        'success' => true,
        'message' => 'Certificado generado con éxito.',
        'codigo_verificacion' => $codigoVerificacion,
        'pdf_url' => "ver_pdf.php?code={$codigoVerificacion}"
    ], JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    if (isset($db) && $db->inTransaction()) {
        $db->rollBack();
    }

    // Capturar violación de índice UNIQUE (uk_estudiante_programa)
    if ($e->getCode() == 23000 || (isset($e->errorInfo[1]) && $e->errorInfo[1] == 1062)) {
        http_response_code(409); // 409 Conflict
        echo json_encode([
            'success' => false,
            'message' => 'El estudiante ya cuenta con un certificado registrado para este programa académico.'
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

    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error del servidor: ' . $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
