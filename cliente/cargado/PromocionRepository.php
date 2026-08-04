<?php

class PromocionRepository {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Busca una promoción por programa_id y nombre_promocion.
     * Si no existe, la inserta con sus fechas asociadas.
     */
    public function obtenerOCrear(array $datos, int $programaId): int {
        $nombrePromocion = trim($datos['nombre_promocion']);

        // 1. Buscar si ya existe la combinación (programa_id, nombre_promocion)
        $sqlSelect = "SELECT id FROM promociones 
                      WHERE programa_id = :programa_id 
                        AND nombre_promocion = :nombre_promocion 
                      LIMIT 1";

        $stmtSelect = $this->pdo->prepare($sqlSelect);
        $stmtSelect->execute([
            ':programa_id'      => $programaId,
            ':nombre_promocion' => $nombrePromocion
        ]);

        $id = $stmtSelect->fetchColumn();
        if ($id) {
            return (int)$id;
        }

        // 2. Insertar nueva promoción
        $sqlInsert = "INSERT INTO promociones (
                        programa_id, 
                        nombre_promocion, 
                        fecha_inicio, 
                        fecha_fin
                      ) VALUES (
                        :programa_id, 
                        :nombre_promocion, 
                        :fecha_inicio, 
                        :fecha_fin
                      )";

        $stmtInsert = $this->pdo->prepare($sqlInsert);
        $stmtInsert->execute([
            ':programa_id'      => $programaId,
            ':nombre_promocion' => $nombrePromocion,
            ':fecha_inicio'     => $datos['fecha_inicio'],
            ':fecha_fin'        => $datos['fecha_fin']
        ]);

        return (int)$this->pdo->lastInsertId();
    }
}
