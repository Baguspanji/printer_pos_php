<?php
require 'vendor/autoload.php';

// Test case for Mac printing

echo "=== Testing Mac Print API ===\n\n";

// 1. Test printer detection
echo "1. Testing Printer Detection...\n";
$response = json_decode(file_get_contents('http://localhost:8000/api/detect-printers.php'), true);
if ($response['success']) {
    echo "✓ Printers found: " . count($response['printers']) . "\n";
    if (!empty($response['printers'])) {
        foreach ($response['printers'] as $printer) {
            echo "  - {$printer['name']} ({$printer['type']})\n";
        }
    }
} else {
    echo "✗ Detection failed: " . $response['message'] . "\n";
}

echo "\n2. Testing Connection Validation...\n";
if (!empty($response['printers'])) {
    $printerName = $response['printers'][0]['name'];
    echo "Testing printer: $printerName\n";
    
    $testUrl = 'http://localhost:8000/api/test-connection.php?printer=' . urlencode($printerName);
    $connResponse = json_decode(file_get_contents($testUrl), true);
    
    if ($connResponse['success']) {
        echo "✓ Connection valid\n";
    } else {
        echo "✗ Connection failed: " . $connResponse['message'] . "\n";
    }
}

echo "\n3. Testing Print Receipt (Mac)...\n";
$printData = json_encode([
    'printer' => $response['printers'][0]['name'] ?? 'POS_Printer',
    'storeName' => 'TOKO TEST MAC',
    'storeAddress' => 'Jl. Test No. 1',
    'content' => "Item 1     Rp 10.000\nItem 2     Rp 20.000\nTotal      Rp 30.000"
]);

$ch = curl_init('http://localhost:8000/api/print-receipt.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $printData);
curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));

$printResponse = curl_exec($ch);
curl_close($ch);

$printResult = json_decode($printResponse, true);
if ($printResult['success']) {
    echo "✓ Print successful!\n";
    echo "  Message: " . $printResult['message'] . "\n";
} else {
    echo "✗ Print failed: " . $printResult['message'] . "\n";
}

echo "\n=== Tests Complete ===\n";
