<?php
ob_start();
header('Content-Type: application/json; charset=utf-8');

$response = ['success' => false, 'message' => ''];

try {
    require_once __DIR__ . '/../Database.php';
    $db = new Database();
    $pdo = $db->getConnection();

    // Habilitar excepciones de PDO de forma explícita
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $input = json_decode(file_get_contents('php://input'), true);

    $promocionId = isset($input['promocion_id']) ? (int)$input['promocion_id'] : 0;
    $firmantes = isset($input['firmantes']) && is_array($input['firmantes']) ? $input['firmantes'] : [];

    if ($promocionId <= 0) {
        throw new Exception('El parámetro promocion_id es inválido o está vacío.');
    }

    // 1. Validar que la promoción realmente exista en la BD antes de insertar
    $stmtCheckPromo = $pdo->prepare("SELECT id FROM promociones WHERE id = :id");
    $stmtCheckPromo->execute([':id' => $promocionId]);
    if (!$stmtCheckPromo->fetch()) {
        throw new Exception("La promoción con ID {$promocionId} no existe en la base de datos.");
    }

    $pdo->beginTransaction();

    // 2. Eliminar firmantes previos de la promoción
    $stmtDelete = $pdo->prepare("DELETE FROM promocion_firmantes WHERE promocion_id = :promocion_id");
    $stmtDelete->execute([':promocion_id' => $promocionId]);

    // 3. Insertar nuevos firmantes previa validación de existencia de la autoridad
    if (!empty($firmantes)) {
        
        $stmtCheckAut = $pdo->prepare("SELECT id FROM autoridades WHERE id = :id");
        
        $stmtInsert = $pdo->prepare("
            INSERT INTO promocion_firmantes (promocion_id, autoridad_id, orden_firma)
            VALUES (:promocion_id, :autoridad_id, :orden_firma)
        ");

        foreach ($firmantes as $f) {
            $autoridadId = (int)($f['autoridad_id'] ?? 0);
            $ordenFirma  = (int)($f['orden_firma'] ?? 0);

            if ($autoridadId <= 0 || $ordenFirma <= 0) {
                continue;
            }

            // Validar existencia de la autoridad
            $stmtCheckAut->execute([':id' => $autoridadId]);
            if (!$stmtCheckAut->fetch()) {
                throw new Exception("La autoridad con ID {$autoridadId} no existe en la base de datos.");
            }

            // Ejecutar inserción
            $stmtInsert->execute([
                ':promocion_id' => $promocionId,
                ':autoridad_id' => $autoridadId,
                ':orden_firma'  => $ordenFirma
            ]);
        }
    }

    $pdo->commit();
    $response['success'] = true;
    $response['message'] = 'Configuración de firmantes actualizada correctamente.';

} catch (PDOException $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    http_response_code(400);
    // Devuelve el mensaje SQL descriptivo con el número de error exacto
    $response['message'] = 'Error de Base de Datos (' . $e->getCode() . '): ' . $e->getMessage();

} catch (Exception $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    http_response_code(400);
    $response['message'] = $e->getMessage();
}

ob_end_clean();
echo json_encode($response, JSON_UNESCAPED_UNICODE);
exit;
