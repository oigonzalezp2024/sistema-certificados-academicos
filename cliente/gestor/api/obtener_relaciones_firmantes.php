<?php
ob_start();
header('Content-Type: application/json; charset=utf-8');

$response = [
    'success' => false, 
    'data' => [], 
    'pagination' => [
        'page' => 1,
        'per_page' => 15,
        'total_records' => 0,
        'total_pages' => 1
    ],
    'message' => ''
];

try {
    require_once __DIR__ . '/../Database.php';
    $db = new Database();
    $pdo = $db->getConnection();

    $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
    $perPage = 15;
    $offset = ($page - 1) * $perPage;

    // 1. Obtener total de promociones con firmantes asignados para calcular páginas
    $sqlTotal = "SELECT COUNT(DISTINCT promocion_id) FROM promocion_firmantes";
    $totalRecords = (int)$pdo->query($sqlTotal)->fetchColumn();
    $totalPages = max(1, ceil($totalRecords / $perPage));

    // 2. Obtener las promociones paginadas
    $sqlPromos = "SELECT DISTINCT pf.promocion_id, pr.nombre_promocion, p.nombre AS programa_nombre
                  FROM promocion_firmantes pf
                  INNER JOIN promociones pr ON pf.promocion_id = pr.id
                  INNER JOIN programas p ON pr.programa_id = p.id
                  ORDER BY p.nombre ASC, pr.nombre_promocion ASC
                  LIMIT :limit OFFSET :offset";

    $stmtPromos = $pdo->prepare($sqlPromos);
    $stmtPromos->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $stmtPromos->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmtPromos->execute();
    $promosPaginadas = $stmtPromos->fetchAll(PDO::FETCH_ASSOC);

    if (!empty($promosPaginadas)) {
        $idsPromos = array_column($promosPaginadas, 'promocion_id');
        $inClause = implode(',', array_fill(0, count($idsPromos), '?'));

        // 3. Obtener los firmantes de las promociones de la página actual
        $sqlDetalles = "SELECT 
                            p.nombre AS programa_nombre,
                            pr.id AS promocion_id,
                            pr.nombre_promocion,
                            pr.fecha_inicio,
                            pr.fecha_fin,
                            pf.orden_firma,
                            a.nombre AS autoridad_nombre,
                            a.cargo AS autoridad_cargo
                        FROM promocion_firmantes pf
                        INNER JOIN promociones pr ON pf.promocion_id = pr.id
                        INNER JOIN programas p ON pr.programa_id = p.id
                        INNER JOIN autoridades a ON pf.autoridad_id = a.id
                        WHERE pf.promocion_id IN ($inClause)
                        ORDER BY p.nombre ASC, pr.nombre_promocion ASC, pf.orden_firma ASC";

        $stmtDetalles = $pdo->prepare($sqlDetalles);
        $stmtDetalles->execute($idsPromos);
        $registros = $stmtDetalles->fetchAll(PDO::FETCH_ASSOC);

        // Agrupar firmantes por Promoción
        $agrupado = [];
        foreach ($registros as $row) {
            $promoId = $row['promocion_id'];

            if (!isset($agrupado[$promoId])) {
                $agrupado[$promoId] = [
                    'programa_nombre'  => $row['programa_nombre'],
                    'promocion_nombre' => $row['nombre_promocion'],
                    'fecha_inicio'     => $row['fecha_inicio'],
                    'fecha_fin'        => $row['fecha_fin'],
                    'firmantes'        => []
                ];
            }

            $agrupado[$promoId]['firmantes'][] = [
                'orden'  => (int)$row['orden_firma'],
                'nombre' => $row['autoridad_nombre'],
                'cargo'  => $row['autoridad_cargo']
            ];
        }

        $response['data'] = array_values($agrupado);
    }

    $response['success'] = true;
    $response['pagination'] = [
        'page' => $page,
        'per_page' => $perPage,
        'total_records' => $totalRecords,
        'total_pages' => $totalPages
    ];

} catch (Exception $e) {
    http_response_code(400);
    $response['message'] = $e->getMessage();
}

ob_end_clean();
echo json_encode($response, JSON_UNESCAPED_UNICODE);
exit;
