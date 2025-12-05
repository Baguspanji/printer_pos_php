<?php
require __DIR__ . '/../vendor/autoload.php';

use POS\PrinterDetector;

header('Content-Type: application/json');

try {
    $config = require __DIR__ . '/../config/printer.config.php';
    $detector = new PrinterDetector($config['printer']);
    
    $printers = $detector->detectAvailablePrinters();
    
    echo json_encode([
        'success' => true,
        'printers' => $printers,
        'count' => count($printers)
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
