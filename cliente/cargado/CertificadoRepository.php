<?php

class CertificadoRepository {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Registra el certificado asociando al estudiante con el programa académico.
     * Si la combinación (estudiante_id, programa_id) ya existe, omite la inserción.
     */
    public function obtenerOCrear(int $estudianteId, int $programaId): int {
        // 1. Verificar si ya existe el certificado para la combinación estudiante - programa
        $sqlSelect = "SELECT id FROM certificados 
                      WHERE estudiante_id = :estudiante_id 
                        AND programa_id = :programa_id 
                      LIMIT 1";

        $stmtSelect = $this->pdo->prepare($sqlSelect);
        $stmtSelect->execute([
            ':estudiante_id' => $estudianteId,
            ':programa_id'   => $programaId
        ]);

        $id = $stmtSelect->fetchColumn();
        if ($id) {
            return (int)$id;
        }

        // 2. Generar código de verificación único (p. ej. CERT-XXXXXXXX)
        $codigoVerificacion = 'CERT-' . strtoupper(substr(bin2hex(random_bytes(6)), 0, 10));
        $fechaActual = date('Y-m-d');

        // 3. Insertar nuevo certificado
        $sqlInsert = "INSERT INTO certificados (
                        codigo_verificacion, 
                        titulo_documento, 
                        estudiante_id, 
                        programa_id, 
                        fecha_inicio, 
                        fecha_fin, 
                        ciudad_expedicion, 
                        pais_expedicion, 
                        fecha_expedicion
                      ) VALUES (
                        :codigo_verificacion, 
                        'CERTIFICADO ACADÉMICO', 
                        :estudiante_id, 
                        :programa_id, 
                        :fecha_inicio, 
                        :fecha_fin, 
                        'Cúcuta', 
                        'Colombia', 
                        :fecha_expedicion
                      )";

        $stmtInsert = $this->pdo->prepare($sqlInsert);
        $stmtInsert->execute([
            ':codigo_verificacion' => $codigoVerificacion,
            ':estudiante_id'       => $estudianteId,
            ':programa_id'         => $programaId,
            ':fecha_inicio'        => $fechaActual,
            ':fecha_fin'           => $fechaActual,
            ':fecha_expedicion'    => $fechaActual
        ]);

        return (int)$this->pdo->lastInsertId();
    }
}
