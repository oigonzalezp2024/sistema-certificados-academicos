<?php

class ProgramaRepository {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Busca un programa por su nombre e institucion_id. Si existe, retorna su ID.
     * Si no existe, lo inserta vinculado a la institución y retorna el nuevo ID.
     */
    public function obtenerOCrear(array $datos, int $institucionId): int {
        $nombre = trim($datos['nombre']);

        // 1. Buscar si el programa ya existe para la institución especificada
        $sqlSelect = "SELECT id FROM programas 
                      WHERE institucion_id = :institucion_id 
                        AND nombre = :nombre 
                      LIMIT 1";

        $stmtSelect = $this->pdo->prepare($sqlSelect);
        $stmtSelect->execute([
            ':institucion_id' => $institucionId,
            ':nombre'         => $nombre
        ]);

        $id = $stmtSelect->fetchColumn();
        if ($id) {
            return (int)$id;
        }

        // 2. Insertar nuevo programa académico
        $sqlInsert = "INSERT INTO programas (institucion_id, nombre, intensidad_horaria) 
                      VALUES (:institucion_id, :nombre, :intensidad_horaria)";

        $stmtInsert = $this->pdo->prepare($sqlInsert);
        $stmtInsert->execute([
            ':institucion_id'     => $institucionId,
            ':nombre'             => $nombre,
            ':intensidad_horaria' => (int)$datos['intensidad_horaria']
        ]);

        return (int)$this->pdo->lastInsertId();
    }
}
