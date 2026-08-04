<?php
// index.php

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *'); // Ajusta según tu política de CORS
header('Access-Control-Allow-Methods: GET');

require_once __DIR__ . '/config.php';

try {
    $pdo = getDBConnection();

    // Consulta SQL limitando estrictamente a los primeros 15 resultados
    $sql = "SELECT 
                c.id AS certificado_id,
                c.codigo_verificacion,
                c.titulo_documento,
                e.nombre_completo AS estudiante,
                CONCAT(e.tipo_documento, ' ', e.numero_documento) AS documento_estudiante,
                i.nombre AS institucion,
                p.nombre AS programa,
                p.intensidad_horaria,
                pr.nombre_promocion,
                pr.fecha_inicio,
                pr.fecha_fin,
                c.ciudad_expedicion,
                c.fecha_expedicion,
                GROUP_CONCAT(
                    CONCAT(a.nombre, ' (', a.cargo, ')') 
                    ORDER BY pf.orden_firma ASC 
                    SEPARATOR ' / '
                ) AS firmantes
            FROM certificados c
            INNER JOIN estudiantes e ON c.estudiante_id = e.id
            INNER JOIN promociones pr ON c.promocion_id = pr.id
            INNER JOIN programas p ON pr.programa_id = p.id
            INNER JOIN instituciones i ON p.institucion_id = i.id
            INNER JOIN promocion_firmantes pf ON pr.id = pf.promocion_id
            INNER JOIN autoridades a ON pf.autoridad_id = a.id
            GROUP BY c.id
            LIMIT 15";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $data = $stmt->fetchAll();

    http_response_code(200);
    echo json_encode([
        'status' => 'success',
        'count'  => count($data),
        'data'   => $data
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'status'  => 'error',
        'message' => 'Error al consultar la base de datos'
    ], JSON_UNESCAPED_UNICODE);
}
