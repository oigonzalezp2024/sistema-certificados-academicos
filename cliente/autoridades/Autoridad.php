<?php
// Autoridad.php
require_once 'Conexion.php';

class Autoridad {
    private $db;

    public function __construct() {
        $this->db = Conexion::getConexion();
    }

    public function obtenerTodos() {
        $sql = "SELECT a.*, i.nombre AS institucion_nombre 
                FROM autoridades a
                LEFT JOIN instituciones i ON a.institucion_id = i.id
                ORDER BY a.id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId($id) {
        $sql = "SELECT * FROM autoridades WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function obtenerInstituciones() {
        $sql = "SELECT id, nombre, nit FROM instituciones ORDER BY nombre ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // REGISTRAR NUEVA AUTORIDAD
    public function guardar($institucion_id, $nombre, $cargo, $imagen_firma_url, $estado) {
        $sql = "INSERT INTO autoridades (institucion_id, nombre, cargo, imagen_firma_url, estado) 
                VALUES (:institucion_id, :nombre, :cargo, :imagen_firma_url, :estado)";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':institucion_id'   => $institucion_id,
            ':nombre'           => $nombre,
            ':cargo'            => $cargo,
            ':imagen_firma_url' => $imagen_firma_url,
            ':estado'           => $estado
        ]);
    }

    // ACTUALIZAR AUTORIDAD EXISTENTE
    public function actualizar($id, $institucion_id, $nombre, $cargo, $imagen_firma_url, $estado) {
        $sql = "UPDATE autoridades 
                SET institucion_id = :institucion_id, 
                    nombre = :nombre, 
                    cargo = :cargo, 
                    imagen_firma_url = :imagen_firma_url, 
                    estado = :estado 
                WHERE id = :id";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'               => $id,
            ':institucion_id'   => $institucion_id,
            ':nombre'           => $nombre,
            ':cargo'            => $cargo,
            ':imagen_firma_url' => $imagen_firma_url,
            ':estado'           => $estado
        ]);
    }

    public function eliminar($id) {
        // Obtener la imagen antes de borrar para limpiar el servidor
        $autoridad = $this->obtenerPorId($id);
        if ($autoridad && !empty($autoridad['imagen_firma_url']) && file_exists($autoridad['imagen_firma_url'])) {
            unlink($autoridad['imagen_firma_url']);
        }

        $sql = "DELETE FROM autoridades WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
