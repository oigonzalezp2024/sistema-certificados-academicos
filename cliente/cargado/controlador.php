<?php
require_once '../core/conexion.php';
require_once 'InstitucionRepository.php';
require_once 'EstudianteRepository.php';
require_once 'FileReader.php';
require_once 'ImportadorUnificado.php';

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['archivo'])) {
    $instRepo   = new InstitucionRepository($pdo);
    $estRepo    = new EstudianteRepository($pdo);
    $fileReader = new FileReader();

    $importador = new ImportadorUnificado($pdo, $instRepo, $estRepo, $fileReader);
    $mensaje    = $importador->procesar($_FILES['archivo']);
}

require 'index.php';
