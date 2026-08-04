<?php
// api/actualizar_certificado.php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../Database.php';

$response = [
    'success' => false,
    'message' => ''
];

/**
 * Normaliza formatos de fecha (ej: DD/MM/YYYY) a ISO YYYY-MM-DD para MySQL/MariaDB
 */
function normalizarFecha(?string $fecha): ?string {
    if (empty($fecha)) {
        return null;
    }

    $fecha = trim($fecha);

    if (preg_match('/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})$/', $fecha, $matches)) {
        $dia   = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
        $mes   = str_pad($matches[2], 2, '0', STR_PAD_LEFT);
        $anio  = $matches[3];
        return "{$anio}-{$mes}-{$dia}";
    }

    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha)) {
        return $fecha;
    }

    return null;
}

try {
    $inputRaw = file_get_contents('php://input');
    if (empty($inputRaw)) {
        throw new Exception('No se recibieron datos en la petición.');
    }

    $data = json_decode($inputRaw, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception('El JSON recibido no es válido.');
    }

    $codigo      = trim($data['codigo_verificacion'] ?? '');
    $estudiante  = $data['estudiante'] ?? [];
    $promocionId = (int)($data['promocion_id'] ?? 0);
    $expedicion  = $data['expedicion'] ?? [];
    $programa    = $data['programa'] ?? [];
    $firmantes   = $data['firmantes'] ?? [];

    if (empty($codigo)) {
        throw new Exception('El código de verificación es obligatorio.');
    }

    if ($promocionId <= 0) {
        throw new Exception('Debe especificar una promoción válida.');
    }

    if (empty($estudiante['numero_documento']) || empty($estudiante['nombre_completo'])) {
        throw new Exception('Los datos del estudiante están incompletos.');
    }

    $db  = new Database();
    $pdo = $db->getConnection();
    $pdo->beginTransaction();

    // 1. Obtener certificado y estudiante (bloqueo FOR UPDATE)
    $stmtCert = $pdo->prepare("SELECT id, estudiante_id FROM certificados WHERE codigo_verificacion = :codigo FOR UPDATE");
    $stmtCert->execute([':codigo' => $codigo]);
    $cert = $stmtCert->fetch();

    if (!$cert) {
        throw new Exception("No existe ningún certificado registrado bajo el código: {$codigo}");
    }

    $certificadoId = $cert['id'];
    $estudianteId  = $cert['estudiante_id'];

    // 2. Modificar datos del estudiante
    $stmtEst = $pdo->prepare("
        UPDATE estudiantes 
        SET tipo_documento   = :tipo_doc,
            numero_documento = :num_doc,
            nombre_completo  = :nombre
        WHERE id = :id
    ");
    $stmtEst->execute([
        ':tipo_doc' => $estudiante['tipo_documento'] ?? 'C.C.',
        ':num_doc'  => trim($estudiante['numero_documento']),
        ':nombre'   => trim($estudiante['nombre_completo']),
        ':id'       => $estudianteId
    ]);

    // 3. Modificar fechas de la promoción (si vienen definidas)
    $fechaInicio = normalizarFecha($programa['fecha_inicio'] ?? null);
    $fechaFin    = normalizarFecha($programa['fecha_fin'] ?? null);

    if ($fechaInicio && $fechaFin) {
        $stmtProm = $pdo->prepare("
            UPDATE promociones 
            SET fecha_inicio = :f_inicio,
                fecha_fin    = :f_fin
            WHERE id = :id
        ");
        $stmtProm->execute([
            ':f_inicio' => $fechaInicio,
            ':f_fin'    => $fechaFin,
            ':id'       => $promocionId
        ]);
    }

    // 4. Modificar la información del certificado
    $fechaExpedicion = normalizarFecha($expedicion['fecha_expedicion'] ?? null);

    $stmtUpCert = $pdo->prepare("
        UPDATE certificados 
        SET promocion_id      = :promocion_id,
            ciudad_expedicion = :ciudad,
            fecha_expedicion  = :fecha_expedicion,
            updated_at        = NOW()
        WHERE id = :id
    ");
    $stmtUpCert->execute([
        ':promocion_id'     => $promocionId,
        ':ciudad'           => trim($expedicion['ciudad'] ?? ''),
        ':fecha_expedicion' => $fechaExpedicion,
        ':id'               => $certificadoId
    ]);

    // 5. Actualizar la relación de firmantes en la tabla pivote de la promoción o del certificado
    if (is_array($firmantes)) {
        // En caso de que la tabla pivote sea promocion_firmantes
        $stmtDelFirmas = $pdo->prepare("DELETE FROM promocion_firmantes WHERE promocion_id = :prom_id");
        $stmtDelFirmas->execute([':prom_id' => $promocionId]);

        if (!empty($firmantes)) {
            $stmtInsFirma = $pdo->prepare("
                INSERT INTO promocion_firmantes (promocion_id, autoridad_id, orden_firma) 
                VALUES (:prom_id, :autoridad_id, :orden)
            ");
            
            $orden = 1;
            foreach ($firmantes as $autoridadId) {
                if ((int)$autoridadId > 0) {
                    $stmtInsFirma->execute([
                        ':prom_id'      => $promocionId,
                        ':autoridad_id' => (int)$autoridadId,
                        ':orden'        => $orden++
                    ]);
                }
            }
        }
    }

    $pdo->commit();

    $response['success'] = true;
    $response['message'] = 'El certificado fue actualizado correctamente.';

} catch (PDOException $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log("Error DB actualizar_certificado.php: " . $e->getMessage());
    http_response_code(500);
    // Muestra el detalle del error para depurar exactamente la restricción fallida
    $response['message'] = 'Error de BD: ' . $e->getMessage();

} catch (Exception $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    http_response_code(400);
    $response['message'] = $e->getMessage();
}

echo json_encode($response, JSON_UNESCAPED_UNICODE);
exit;
