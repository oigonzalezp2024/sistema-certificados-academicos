<?php
require_once __DIR__ . '/fpdf/fpdf.php';
require_once __DIR__ . '/CertificateRepository.php';

$codigoVerificacion = $_GET['code'] ?? 'CERT-2026-88942-X';

$repo = new CertificateRepository();

// 1. Si piden consumo de API JSON directamente:
if (isset($_GET['json']) && $_GET['json'] == '1') {
    header('Content-Type: application/json; charset=utf-8');
    
    $json = $repo->getCertificateJsonByCode($codigoVerificacion);
    
    if (!$json) {
        header("HTTP/1.1 404 Not Found");
        echo json_encode([
            'error' => true,
            'message' => "No se encontró ningún certificado con el código '{$codigoVerificacion}'."
        ]);
        exit;
    }

    echo $json;
    exit;
}

// 2. Si es para renderizar PDF:
$data = $repo->getCertificateDataByCode($codigoVerificacion);

if (!$data) {
    header("HTTP/1.1 404 Not Found");
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'error' => true,
        'message' => "No se encontró ningún certificado con el código '{$codigoVerificacion}'."
    ]);
    exit;
}

// Motor de generación FPDF
class CertificadoPDF extends FPDF {
    private string $codigoVerificacion;

    public function setCodigoVerificacion(string $codigo): void {
        $this->codigoVerificacion = $codigo;
    }

    function DrawBorder(): void {
        $this->SetDrawColor(30, 58, 138); 
        $this->SetLineWidth(1.2);
        $this->Rect(10, 10, 277, 190);

        $this->SetDrawColor(148, 163, 184); 
        $this->SetLineWidth(0.4);
        $this->Rect(13, 13, 271, 184);
    }

    function Footer(): void {
        $this->SetY(-18);
        $this->SetFont('Arial', 'I', 8);
        $this->SetTextColor(148, 163, 184);
        
        $this->Cell(135, 5, utf8_decode('Código de Verificación: ' . $this->codigoVerificacion), 0, 0, 'L');
        $this->Cell(135, 5, utf8_decode('Página ') . $this->PageNo() . '/{nb}', 0, 0, 'R');
    }
}

$pdf = new CertificadoPDF('L', 'mm', 'A4');
$pdf->setCodigoVerificacion($data['documento']['codigo_verificacion']);
$pdf->AliasNbPages();
$pdf->SetMargins(15, 15, 15);
$pdf->AddPage();
$pdf->DrawBorder();

// Renderizar Logo
$pdf->Ln(5);
if (!empty($data['institucion']['logo'])) {
    $logoPath = __DIR__ . '/' . $data['institucion']['logo'];
    if (file_exists($logoPath)) {
        $pdf->Image($logoPath, 137.5, 18, 22); 
        $pdf->Ln(18);
    }
}

// Encabezado
$pdf->Ln(4);
$pdf->SetFont('Arial', 'B', 15);
$pdf->SetTextColor(30, 58, 138);
$pdf->Cell(0, 7, utf8_decode($data['institucion']['nombre']), 0, 1, 'C');

$pdf->SetFont('Arial', '', 9);
$pdf->SetTextColor(100, 116, 139);
$subhead = 'NIT: ' . $data['institucion']['nit'] . ' | Personería Jurídica ' . $data['institucion']['resolucion'];
$pdf->Cell(0, 4, utf8_decode($subhead), 0, 1, 'C');

$pdf->Ln(3);
$pdf->SetDrawColor(226, 232, 240);
$pdf->SetLineWidth(0.5);
$pdf->Line(80, $pdf->GetY(), 217, $pdf->GetY());

// Título
$pdf->Ln(6);
$pdf->SetFont('Arial', 'B', 22);
$pdf->SetTextColor(15, 23, 42);
$pdf->Cell(0, 10, utf8_decode($data['documento']['titulo']), 0, 1, 'C');

$pdf->SetFont('Arial', '', 11);
$pdf->SetTextColor(71, 85, 105);
$pdf->Cell(0, 5, utf8_decode('Hace constar que:'), 0, 1, 'C');

// Estudiante
$pdf->Ln(4);
$pdf->SetFont('Arial', 'B', 19);
$pdf->SetTextColor(30, 58, 138);
$pdf->Cell(0, 9, utf8_decode($data['estudiante']['nombre_completo']), 0, 1, 'C');

$pdf->SetFont('Arial', '', 10);
$pdf->SetTextColor(51, 65, 85);
$docInfo = $data['estudiante']['tipo_documento'] . ' No. ' . $data['estudiante']['numero_documento'];
$pdf->Cell(0, 5, utf8_decode($docInfo), 0, 1, 'C');

// Detalle Programa
$pdf->Ln(5);
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 5, utf8_decode('Ha cursado y aprobado satisfactoriamente el programa de formación:'), 0, 1, 'C');

$pdf->Ln(2);
$pdf->SetFont('Arial', 'B', 14);
$pdf->SetTextColor(15, 23, 42);
$pdf->Cell(0, 7, utf8_decode($data['programa']['nombre']), 0, 1, 'C');

// Horas y Expedición (Nota: las fechas ya vienen formateadas desde la SQL)
$pdf->Ln(2);
$pdf->SetFont('Arial', '', 9.5);
$pdf->SetTextColor(71, 85, 105);
$detallePrograma = 'Con una intensidad horaria de ' . $data['programa']['intensidad_horaria'] . ' horas académicas, cumplidas entre ' . $data['programa']['fecha_inicio'] . ' y ' . $data['programa']['fecha_fin'] . '.';
$pdf->Cell(0, 5, utf8_decode($detallePrograma), 0, 1, 'C');

$pdf->Ln(3);
$expedicionText = 'Expedido en ' . $data['expedicion']['ciudad'] . ', ' . $data['expedicion']['pais'] . ', a los ' . $data['expedicion']['fecha_expedicion'] . '.';
$pdf->Cell(0, 5, utf8_decode($expedicionText), 0, 1, 'C');

// Firmas
$pdf->Ln(28);
$yLineafirmas = $pdf->GetY();
$posicionesX = [40, 177];

foreach ($data['firmas'] as $index => $firma) {
    if (!isset($posicionesX[$index])) break;

    $x = $posicionesX[$index];

    if (!empty($firma['imagen_firma'])) {
        $firmaImgPath = __DIR__ . '/assets/images/' . $firma['imagen_firma'];
        if (file_exists($firmaImgPath)) {
            $pdf->Image($firmaImgPath, $x + 20, $yLineafirmas - 20, 40, 18);
        }
    }

    $pdf->SetDrawColor(100, 116, 139);
    $pdf->SetLineWidth(0.4);
    $pdf->Line($x, $yLineafirmas, $x + 80, $yLineafirmas);
    
    $pdf->SetXY($x, $yLineafirmas + 2);
    $pdf->SetFont('Arial', 'B', 9.5);
    $pdf->SetTextColor(15, 23, 42);
    $pdf->Cell(80, 5, utf8_decode($firma['nombre']), 0, 1, 'C');
    
    $pdf->SetX($x);
    $pdf->SetFont('Arial', '', 8.5);
    $pdf->SetTextColor(100, 116, 139);
    $pdf->Cell(80, 4, utf8_decode($firma['cargo']), 0, 0, 'C');
}

$pdf->Output('I', 'Certificado_' . $data['estudiante']['numero_documento'] . '.pdf');
