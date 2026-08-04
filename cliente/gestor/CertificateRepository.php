<?php
require_once __DIR__ . '/Database.php';

class CertificateRepository {
    private PDO $db;

    public function __construct() {
        $this->db = (new Database())->getConnection();
    }

    /**
     * Obtiene el payload estructurado como Array asociativo listo para procesar.
     */
    public function getCertificateDataByCode(string $codigoVerificacion): ?array {
        // Establecer nombres de meses en español para DATE_FORMAT
        $this->db->exec("SET lc_time_names = 'es_ES'");

        $sql = "SELECT 
                    c.id AS certificado_id,
                    c.codigo_verificacion,
                    c.titulo_documento,
                    c.ciudad_expedicion,
                    c.pais_expedicion,
                    c.programa_id,
                    
                    /* Fechas formateadas para lectura y PDF */
                    DATE_FORMAT(c.fecha_inicio, '%M de %Y') AS fecha_inicio,
                    DATE_FORMAT(c.fecha_fin, '%M de %Y') AS fecha_fin,
                    DATE_FORMAT(c.fecha_expedicion, '%d de %M de %Y') AS fecha_expedicion,
                    
                    /* Fechas RAW (ISO YYYY-MM-DD) para formularios <input type='date'> */
                    DATE_FORMAT(c.fecha_inicio, '%Y-%m-%d') AS fecha_inicio_raw,
                    DATE_FORMAT(c.fecha_fin, '%Y-%m-%d') AS fecha_fin_raw,
                    DATE_FORMAT(c.fecha_expedicion, '%Y-%m-%d') AS fecha_expedicion_raw,
                    
                    inst.nombre AS inst_nombre,
                    inst.nit AS inst_nit,
                    inst.resolucion AS inst_resolucion,
                    inst.logo_url AS inst_logo,
                    
                    e.nombre_completo AS estudiante_nombre,
                    e.tipo_documento AS estudiante_tipo_doc,
                    e.numero_documento AS estudiante_num_doc,
                    
                    p.nombre AS programa_nombre,
                    p.intensidad_horaria AS programa_horas
                FROM certificados c
                INNER JOIN estudiantes e ON c.estudiante_id = e.id
                INNER JOIN programas p ON c.programa_id = p.id
                INNER JOIN instituciones inst ON p.institucion_id = inst.id
                WHERE c.codigo_verificacion = :codigo
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['codigo' => $codigoVerificacion]);
        $cert = $stmt->fetch();

        if (!$cert) {
            return null;
        }

        // Consultar las firmas asociadas respetando el orden
        $sqlFirmas = "SELECT 
                        a.id,
                        a.nombre,
                        a.cargo,
                        a.imagen_firma_url AS imagen_firma
                      FROM certificado_firmas cf
                      INNER JOIN autoridades a ON cf.autoridad_id = a.id
                      WHERE cf.certificado_id = :cert_id
                      ORDER BY cf.orden ASC";

        $stmtFirmas = $this->db->prepare($sqlFirmas);
        $stmtFirmas->execute(['cert_id' => $cert['certificado_id']]);
        $firmas = $stmtFirmas->fetchAll();

        // Mapeo estricto a la estructura esperada
        return [
            'institucion' => [
                'nombre'     => $cert['inst_nombre'],
                'nit'        => $cert['inst_nit'],
                'resolucion' => $cert['inst_resolucion'],
                'logo'       => $cert['inst_logo']
            ],
            'documento' => [
                'titulo'              => $cert['titulo_documento'],
                'codigo_verificacion' => $cert['codigo_verificacion']
            ],
            'estudiante' => [
                'nombre_completo'  => $cert['estudiante_nombre'],
                'tipo_documento'   => $cert['estudiante_tipo_doc'],
                'numero_documento' => $cert['estudiante_num_doc']
            ],
            'programa' => [
                'id'                 => (int)$cert['programa_id'], // Clave agregada para selects en vistas de edicion
                'nombre'             => $cert['programa_nombre'],
                'intensidad_horaria' => (int)$cert['programa_horas'],
                'fecha_inicio'       => ucfirst($cert['fecha_inicio']),
                'fecha_inicio_raw'   => $cert['fecha_inicio_raw'], // Formato ISO YYYY-MM-DD
                'fecha_fin'          => ucfirst($cert['fecha_fin']),
                'fecha_fin_raw'      => $cert['fecha_fin_raw']      // Formato ISO YYYY-MM-DD
            ],
            'expedicion' => [
                'ciudad'               => $cert['ciudad_expedicion'],
                'pais'                 => $cert['pais_expedicion'],
                'fecha_expedicion'     => $cert['fecha_expedicion'],     // Para vistas de lectura / PDF ("15 de mayo de 2026")
                'fecha_expedicion_raw' => $cert['fecha_expedicion_raw'] // Para inputs tipo date en HTML ("2026-05-15")
            ],
            'firmas' => $firmas
        ];
    }

    /**
     * Retorna el string JSON directamente formateado.
     */
    public function getCertificateJsonByCode(string $codigoVerificacion): ?string {
        $data = $this->getCertificateDataByCode($codigoVerificacion);
        return $data ? json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) : null;
    }
}
