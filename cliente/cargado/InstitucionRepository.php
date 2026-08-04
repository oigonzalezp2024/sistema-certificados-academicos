<?php

class InstitucionRepository {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Busca una institución por su NIT. Si existe, retorna su ID.
     * Si no existe, la inserta y retorna su nuevo ID.
     */
    public function obtenerOCrear(array $datos): int {
        $nit = trim($datos['nit']);

        // 1. Buscar existencia por NIT (Único en DDL)
        $sqlSelect = "SELECT id FROM instituciones WHERE nit = :nit LIMIT 1";
        $stmtSelect = $this->pdo->prepare($sqlSelect);
        $stmtSelect->execute([':nit' => $nit]);

        $id = $stmtSelect->fetchColumn();
        if ($id) {
            return (int)$id;
        }

        // 2. Insertar nueva institución
        $sqlInsert = "INSERT INTO instituciones (nombre, nit, resolucion, logo_url) 
                      VALUES (:nombre, :nit, :resolucion, :logo_url)";

        $stmtInsert = $this->pdo->prepare($sqlInsert);
        $stmtInsert->execute([
            ':nombre'     => trim($datos['nombre']),
            ':nit'        => $nit,
            ':resolucion' => trim($datos['resolucion']),
            ':logo_url'   => trim($datos['logo_url'])
        ]);

        return (int)$this->pdo->lastInsertId();
    }
}
