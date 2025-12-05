<?php
require __DIR__ . '/../vendor/autoload.php';

use POS\PrinterDetector;

header('Content-Type: application/json');

try {
    if (empty($_GET['printer'])) {
        throw new Exception('Printer tidak ditentukan');
    }
    
    $printerName = $_GET['printer'];
    $config = require __DIR__ . '/../config/printer.config.php';
    $detector = new PrinterDetector($config['printer']);
    
    if ($detector->validatePrinterConnection($printerName)) {
        echo json_encode([
            'success' => true,
            'message' => 'Koneksi printer valid',
            'printer' => $printerName,
            'os' => PHP_OS_FAMILY
        ]);
    } else {
        throw new Exception('Printer tidak ditemukan atau tidak dapat diakses');
    }
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
        'printer' => $_GET['printer'] ?? 'unknown',
        'os' => PHP_OS_FAMILY
    ]);
}
