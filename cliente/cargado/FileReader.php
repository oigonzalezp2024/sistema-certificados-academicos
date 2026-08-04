<?php

require_once '../../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Reader\Csv;

class FileReader {

    public function obtenerFilas(string $filePath, string $originalName = ''): array {
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        if ($extension === 'csv') {
            $reader = new Csv();
            $delimitador = $this->detectarDelimitador($filePath);
            $reader->setDelimiter($delimitador);
            $reader->setInputEncoding('UTF-8');
            $spreadsheet = $reader->load($filePath);
        } else {
            try {
                $spreadsheet = IOFactory::load($filePath);
            } catch (\Exception $e) {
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
        if (!$handle) return ',';

        $primeraLinea = fgets($handle);
        fclose($handle);

        if (!$primeraLinea) return ',';

        $comas = substr_count($primeraLinea, ',');
        $puntoYComas = substr_count($primeraLinea, ';');
        $tabulaciones = substr_count($primeraLinea, "\t");

        if ($tabulaciones > $comas && $tabulaciones > $puntoYComas) return "\t";

        return ($puntoYComas > $comas) ? ';' : ',';
    }

    private function limpiarTexto(string $texto): string {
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

        $fechaActual = date('Y-m-d');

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
            'promocion' => [
                'nombre_promocion' => !empty($fila['nombre_promocion']) ? $fila['nombre_promocion'] : 'Promoción ' . date('Y'),
                'fecha_inicio'     => $fila['fecha_inicio_promocion'] ?? $fechaActual,
                'fecha_fin'        => $fila['fecha_fin_promocion'] ?? $fechaActual
            ],
            'estudiante' => [
                'tipo_documento'   => strtoupper($fila['tipo_documento'] ?? 'C.C.'),
                'numero_documento' => $fila['numero_documento'] ?? '',
                'nombre_completo'  => $nombreEstudiante
            ]
        ];
    }
}
