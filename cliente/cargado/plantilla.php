<?php
require_once '../../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Writer\Csv;

$formato = $_GET['formato'] ?? 'xlsx';

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Carga Masiva');

// Encabezados unificados actualizados con la entidad Promociones
$headers = [
    'nit_institucion',
    'nombre_institucion',
    'resolucion_institucion',
    'logo_url_institucion',
    'nombre_programa',
    'intensidad_horaria',
    'nombre_promocion',
    'fecha_inicio_promocion',
    'fecha_fin_promocion',
    'tipo_documento',
    'numero_documento',
    'nombre_estudiante'
];

$ejemplo = [
    '900123456-1',
    'Universidad Central',
    'Res 0123 de 2026',
    'assets/images/logo.png',
    'Ingeniería de Software',
    '120',
    'Promoción 2026-I',
    '2026-01-15',
    '2026-06-30',
    'C.C.',
    '1098765432',
    'Juan Pérez González'
];

$sheet->fromArray([$headers, $ejemplo]);

if ($formato === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="plantilla_carga_masiva.csv"');
    $writer = new Csv($spreadsheet);
    $writer->setDelimiter(',');
    $writer->setEnclosure('"');
    $writer->setLineEnding("\r\n");
    $writer->setUseBOM(true);
    $writer->save('php://output');
    exit;
}

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="plantilla_carga_masiva.xlsx"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
