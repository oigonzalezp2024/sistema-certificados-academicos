<?php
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

    // Si viene en formato latino DD/MM/YYYY o DD-MM-YYYY
    if (preg_match('/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})$/', $fecha, $matches)) {
        $dia   = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
        $mes   = str_pad($matches[2], 2, '0', STR_PAD_LEFT);
        $anio  = $matches[3];
        return "{$anio}-{$mes}-{$dia}";
    }

    // Si ya viene en formato ISO YYYY-MM-DD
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

    $codigo     = trim($data['codigo_verificacion'] ?? '');
    $estudiante = $data['estudiante'] ?? [];
    $programaId = (int)($data['programa_id'] ?? 0);
    $programa   = $data['programa'] ?? [];
    $expedicion = $data['expedicion'] ?? [];

    if (empty($codigo)) {
        throw new Exception('El código de verificación es obligatorio.');
    }

    if (empty($estudiante['numero_documento']) || empty($estudiante['nombre_completo'])) {
        throw new Exception('Los datos del estudiante están incompletos.');
    }

    $db  = new Database();
    $pdo = $db->getConnection();
    $pdo->beginTransaction();

    // 1. Obtener certificado y estudiante (bloqueo FOR UPDATE para concurrencia)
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

    // 3. Normalizar fechas antes del UPDATE para evitar fallos de formato en MySQL
    $fechaInicio     = normalizarFecha($programa['fecha_inicio'] ?? null);
    $fechaFin        = normalizarFecha($programa['fecha_fin'] ?? null);
    $fechaExpedicion = normalizarFecha($expedicion['fecha_expedicion'] ?? null);

    // 4. Modificar únicamente la información principal del certificado
    $stmtUpCert = $pdo->prepare("
        UPDATE certificados 
        SET programa_id       = :programa_id,
            fecha_inicio      = :fecha_inicio,
            fecha_fin         = :fecha_fin,
            ciudad_expedicion = :ciudad,
            fecha_expedicion  = :fecha_expedicion,
            updated_at        = NOW()
        WHERE id = :id
    ");
    $stmtUpCert->execute([
        ':programa_id'      => $programaId,
        ':fecha_inicio'     => $fechaInicio,
        ':fecha_fin'        => $fechaFin,
        ':ciudad'           => trim($expedicion['ciudad'] ?? ''),
        ':fecha_expedicion' => $fechaExpedicion,
        ':id'               => $certificadoId
    ]);

    $pdo->commit();

    $response['success'] = true;
    $response['message'] = 'El certificado fue actualizado correctamente.';

} catch (PDOException $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log("Error DB actualizar_certificado.php: " . $e->getMessage());
    http_response_code(500);
    $response['message'] = 'Error interno en la base de datos.';

} catch (Exception $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    http_response_code(400);
    $response['message'] = $e->getMessage();
}

echo json_encode($response, JSON_UNESCAPED_UNICODE);
exit;
