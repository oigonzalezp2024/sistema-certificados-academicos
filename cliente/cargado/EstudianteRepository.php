<?php

class EstudianteRepository {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Busca un estudiante por su documento. Si existe, retorna su ID.
     * Si no existe, lo inserta y retorna su nuevo ID.
     */
    public function obtenerOCrear(array $datos): int {
        $tipoDoc   = strtoupper(trim($datos['tipo_documento']));
        $numDoc    = trim($datos['numero_documento']);

        // 1. Buscar por clave única (tipo_documento, numero_documento)
        $sqlSelect = "SELECT id FROM estudiantes 
                      WHERE tipo_documento = :tipo_documento 
                        AND numero_documento = :numero_documento 
                      LIMIT 1";

        $stmtSelect = $this->pdo->prepare($sqlSelect);
        $stmtSelect->execute([
            ':tipo_documento'   => $tipoDoc,
            ':numero_documento' => $numDoc
        ]);

        $id = $stmtSelect->fetchColumn();
        if ($id) {
            return (int)$id;
        }

        // 2. Insertar nuevo estudiante independiente
        $sqlInsert = "INSERT INTO estudiantes (tipo_documento, numero_documento, nombre_completo) 
                      VALUES (:tipo_documento, :numero_documento, :nombre_completo)";

        $stmtInsert = $this->pdo->prepare($sqlInsert);
        $stmtInsert->execute([
            ':tipo_documento'   => $tipoDoc,
            ':numero_documento' => $numDoc,
            ':nombre_completo'  => trim($datos['nombre_completo'])
        ]);

        return (int)$this->pdo->lastInsertId();
    }
}
