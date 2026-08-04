<?php

require_once '../../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Reader\Csv;

class FileReader {

    /**
     * Parsea un archivo (.xlsx, .xls o .csv) y retorna un array normalizado de registros.
     *
     * @param string $filePath Ruta temporal del archivo ($file['tmp_name'])
     * @param string $originalName Nombre original del archivo ($file['name'])
     * @return array
     */
    public function obtenerFilas(string $filePath, string $originalName = ''): array {
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        // Si el nombre original indica que es CSV o el archivo no se puede autodetectar
        if ($extension === 'csv') {
            $reader = new Csv();
            $delimitador = $this->detectarDelimitador($filePath);
            $reader->setDelimiter($delimitador);
            $reader->setInputEncoding('UTF-8');
            $spreadsheet = $reader->load($filePath);
        } else {
            // Intento estándar para .xlsx / .xls
            try {
                $spreadsheet = IOFactory::load($filePath);
            } catch (\Exception $e) {
                // Fallback: Si IOFactory falla con Excel, intentamos leerlo como CSV por si acaso
                $reader = new Csv();
                $reader->setDelimiter($this->detectarDelimitador($filePath));
                $reader->setInputEncoding('UTF-8');
                $spreadsheet = $reader->load($filePath);
            }
        }

        $sheet = $spreadsheet->getActiveSheet();
        
        $filas = [];
        $encabezados = [];
        $highestRow = $sheet->getHighestRow();
        $highestColumn = $sheet->getHighestColumn();
        $highestColumnIndex = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($highestColumn);

        for ($rowIndex = 1; $rowIndex <= $highestRow; $rowIndex++) {
            $filaDatos = [];

            for ($colIndex = 1; $colIndex <= $highestColumnIndex; $colIndex++) {
                $cellValue = (string)$sheet->getCellByColumnAndRow($colIndex, $rowIndex)->getValue();
                $cellValue = $this->limpiarTexto($cellValue);

                if ($rowIndex === 1) {
                    $encabezados[] = strtolower($cellValue);
                } else {
                    $nombreColumna = $encabezados[$colIndex - 1] ?? null;
                    if ($nombreColumna) {
                        $filaDatos[$nombreColumna] = $cellValue;
                    }
                }
            }

            if ($rowIndex === 1) {
                continue;
            }

            if ($this->filaEsValida($filaDatos)) {
                $filas[] = $this->mapearEstructura($filaDatos);
            }
        }

        return $filas;
    }

    private function detectarDelimitador(string $filePath): string {
        $handle = fopen($filePath, 'r');
        if (!$handle) {
            return ',';
        }

        $primeraLinea = fgets($handle);
        fclose($handle);

        if (!$primeraLinea) {
            return ',';
        }

        $comas = substr_count($primeraLinea, ',');
        $puntoYComas = substr_count($primeraLinea, ';');
        $tabulaciones = substr_count($primeraLinea, "\t");

        if ($tabulaciones > $comas && $tabulaciones > $puntoYComas) {
            return "\t";
        }

        return ($puntoYComas > $comas) ? ';' : ',';
    }

    private function limpiarTexto(string $texto): string {
        // Elimina todos los caracteres BOM (0xFEFF), invisibles y comillas que puedan pegarse al header
        $texto = preg_replace('/^[\x{FEFF}\x{200B}\x{EF}\x{BB}\x{BF}]+/u', '', $texto);
        return trim($texto);
    }

    private function filaEsValida(array $fila): bool {
        return !empty($fila['nit_institucion']) && 
               !empty($fila['numero_documento']);
    }

    private function mapearEstructura(array $fila): array {
        $nombreEstudiante = $fila['nombre_estudiante'] 
            ?? $fila['nombre_completo_estudiante'] 
            ?? $fila['nombre_completo'] 
            ?? '';

        return [
            'institucion' => [
                'nombre'     => $fila['nombre_institucion'] ?? '',
                'nit'        => $fila['nit_institucion'] ?? '',
                'resolucion' => $fila['resolucion_institucion'] ?? '',
                'logo_url'   => $fila['logo_url_institucion'] ?? ''
            ],
            'programa' => [
                'nombre'             => !empty($fila['nombre_programa']) ? $fila['nombre_programa'] : 'General',
                'intensidad_horaria' => (int)($fila['intensidad_horaria'] ?? 0)
            ],
            'estudiante' => [
                'tipo_documento'   => strtoupper($fila['tipo_documento'] ?? 'C.C.'),
                'numero_documento' => $fila['numero_documento'] ?? '',
                'nombre_completo'  => $nombreEstudiante
            ]
        ];
    }
}
