<?php

require_once 'InstitucionRepository.php';
require_once 'ProgramaRepository.php';
require_once 'EstudianteRepository.php';
require_once 'CertificadoRepository.php';
require_once 'FileReader.php';

class ImportadorUnificado {
    private PDO $pdo;
    private InstitucionRepository $instRepo;
    private ProgramaRepository $progRepo;
    private EstudianteRepository $estRepo;
    private CertificadoRepository $certRepo;
    private FileReader $fileReader;

    public function __construct(
        PDO $pdo,
        InstitucionRepository $instRepo,
        ProgramaRepository $progRepo,
        EstudianteRepository $estRepo,
        CertificadoRepository $certRepo,
        FileReader $fileReader
    ) {
        $this->pdo        = $pdo;
        $this->instRepo   = $instRepo;
        $this->progRepo   = $progRepo;
        $this->estRepo    = $estRepo;
        $this->certRepo   = $certRepo;
        $this->fileReader = $fileReader;
    }

    public function procesar(array $file): string {
        if (!isset($file['tmp_name']) || empty($file['tmp_name'])) {
            return "No se ha subido ningún archivo válido.";
        }

        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($extension, ['csv', 'xlsx', 'xls'])) {
            return "Formato no permitido. Solo se admite .xlsx o .csv";
        }

        try {
            $filas = $this->fileReader->obtenerFilas($file['tmp_name'], $file['name']);

            if (empty($filas)) {
                return "El archivo no contiene registros válidos para procesar.";
            }

            $this->pdo->beginTransaction();

            $cacheInstituciones = [];
            $cacheProgramas     = [];
            $cacheEstudiantes   = [];
            $cacheCertificados  = [];

            foreach ($filas as $fila) {
                // 1. Instituciones (nit)
                $nit = $fila['institucion']['nit'];
                if (!isset($cacheInstituciones[$nit])) {
                    $cacheInstituciones[$nit] = $this->instRepo->obtenerOCrear($fila['institucion']);
                }
                $institucionId = $cacheInstituciones[$nit];

                // 2. Programas Académicos (institucion_id + nombre)
                $progKey = $institucionId . '_' . mb_strtolower(trim($fila['programa']['nombre']));
                if (!isset($cacheProgramas[$progKey])) {
                    $cacheProgramas[$progKey] = $this->progRepo->obtenerOCrear($fila['programa'], $institucionId);
                }
                $programaId = $cacheProgramas[$progKey];

                // 3. Estudiantes (tipo_documento + numero_documento)
                $docKey = $fila['estudiante']['tipo_documento'] . '_' . $fila['estudiante']['numero_documento'];
                if (!isset($cacheEstudiantes[$docKey])) {
                    $cacheEstudiantes[$docKey] = $this->estRepo->obtenerOCrear($fila['estudiante']);
                }
                $estudianteId = $cacheEstudiantes[$docKey];

                // 4. Certificados (estudiante_id + programa_id)
                $certKey = $estudianteId . '_' . $programaId;
                if (!isset($cacheCertificados[$certKey])) {
                    $cacheCertificados[$certKey] = $this->certRepo->obtenerOCrear($estudianteId, $programaId);
                }
            }

            $this->pdo->commit();

            return sprintf(
                "Importación exitosa: %d institución(es), %d programa(s), %d estudiante(s) y %d certificado(s) procesados correctamente.",
                count($cacheInstituciones),
                count($cacheProgramas),
                count($cacheEstudiantes),
                count($cacheCertificados)
            );

        } catch (Exception $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            return "Error durante la importación: " . $e->getMessage();
        }
    }
}
