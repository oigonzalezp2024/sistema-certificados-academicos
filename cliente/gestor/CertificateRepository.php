<?php
require_once __DIR__ . '/Database.php';

class CertificateRepository {
    private PDO $db;

    public function __construct() {
        $this->db = (new Database())->getConnection();
    }

    /**
     * Obtiene el payload estructurado como Array asociativo listo para procesar.
     * Incluye los firmantes/autoridades asociadas.
     */
    public function getCertificateDataByCode(string $codigo): ?array
    {
        $sql = "SELECT 
                c.id AS certificado_id,
                c.codigo_verificacion,
                c.titulo_documento,
                c.ciudad_expedicion,
                c.pais_expedicion,
                c.fecha_expedicion,
                
                -- Datos del Estudiante
                e.id AS estudiante_id,
                e.tipo_documento,
                e.numero_documento,
                e.nombre_completo AS estudiante_nombre,
                
                -- Datos de la Promoción
                pr.id AS promocion_id,
                pr.nombre_promocion,
                pr.fecha_inicio AS promocion_fecha_inicio,
                pr.fecha_fin AS promocion_fecha_fin,
                
                -- Datos del Programa
                p.id AS programa_id,
                p.nombre AS programa_nombre,
                p.intensidad_horaria,
                
                -- Datos de la Institución
                i.id AS institucion_id,
                i.nombre AS institucion_nombre,
                i.nit AS institucion_nit,
                i.resolucion AS institucion_resolucion,
                i.logo_url AS institucion_logo
                
            FROM certificados c
            INNER JOIN estudiantes e ON c.estudiante_id = e.id
            INNER JOIN promociones pr ON c.promocion_id = pr.id
            INNER JOIN programas p ON pr.programa_id = p.id
            INNER JOIN instituciones i ON p.institucion_id = i.id
            WHERE c.codigo_verificacion = :codigo
            LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':codigo' => $codigo]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$data) {
            return null;
        }

        // Obtener los firmantes asociados a la promoción e inyectarlos en el array
        $data['firmantes'] = $this->getFirmantesByPromocionId((int) $data['promocion_id']);

        return $data;
    }

    /**
     * Retorna el string JSON directamente formateado.
     */
    public function getCertificateJsonByCode(string $codigoVerificacion): ?string {
        $data = $this->getCertificateDataByCode($codigoVerificacion);
        return $data ? json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) : null;
    }

    /**
     * Obtiene las autoridades vinculadas a la promoción.
     * Incluye 'autoridad_id' para poder realizar el binding dinámico en los <select>.
     */
    public function getFirmantesByPromocionId(int $promocionId): array
    {
        $sql = "SELECT 
                    a.id AS autoridad_id,
                    a.nombre,
                    a.cargo,
                    a.imagen_firma_url,
                    pf.orden_firma
                FROM promocion_firmantes pf
                INNER JOIN autoridades a ON pf.autoridad_id = a.id
                WHERE pf.promocion_id = :promocion_id AND a.estado = 1
                ORDER BY pf.orden_firma ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':promocion_id' => $promocionId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }
}
