<?php

require_once 'InstitucionRepository.php';
require_once 'ProgramaRepository.php';
require_once 'PromocionRepository.php';
require_once 'EstudianteRepository.php';
require_once 'CertificadoRepository.php';
require_once 'FileReader.php';
require_once 'ImportadorUnificado.php';

$dsn = "mysql:host=127.0.0.1;dbname=sistema_certificados;charset=utf8mb4";
$username = "root";
$password = "";

try {
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);

    $instRepo   = new InstitucionRepository($pdo);
    $progRepo   = new ProgramaRepository($pdo);
    $promRepo   = new PromocionRepository($pdo);
    $estRepo    = new EstudianteRepository($pdo);
    $certRepo   = new CertificadoRepository($pdo);
    $fileReader = new FileReader();

    $importador = new ImportadorUnificado($pdo, $instRepo, $progRepo, $promRepo, $estRepo, $certRepo, $fileReader);

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['archivo'])) {
        $resultado = $importador->procesar($_FILES['archivo']);
    }

} catch (PDOException $e) {
    die("Error de conexión a la base de datos: " . $e->getMessage());
}
