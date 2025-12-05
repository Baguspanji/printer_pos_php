<?php
require __DIR__ . '/../vendor/autoload.php';

use Mike42\Escpos\Printer;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;
use Mike42\Escpos\PrintConnectors\FilePrintConnector;

header('Content-Type: application/json');

try {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (empty($data['printer'])) {
        throw new Exception('Printer tidak ditentukan');
    }
    
    $printerName = $data['printer'];
    $os = PHP_OS_FAMILY;
    
    // Generate receipt content
    $receiptContent = generateReceiptContent($data);
    
    // Print berdasarkan OS
    if ($os === 'Windows') {
        printWindows($printerName, $receiptContent);
    } elseif ($os === 'Darwin') {
        printMac($printerName, $receiptContent);
    } elseif ($os === 'Linux') {
        printLinux($printerName, $receiptContent);
    } else {
        throw new Exception("Sistem operasi $os tidak didukung");
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Struk berhasil dicetak',
        'printer' => $printerName,
        'os' => $os
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
        'printer' => $data['printer'] ?? 'unknown',
        'os' => PHP_OS_FAMILY
    ]);
}

/**
 * Generate receipt content menggunakan ESC/POS commands
 */
function generateReceiptContent($data) {
    $content = "";
    
    // ESC/POS commands
    $content .= "\x1B\x40"; // Initialize
    $content .= "\x1B\x61\x01"; // Center alignment
    
    if (!empty($data['storeName'])) {
        $content .= $data['storeName'] . "\n";
    }
    if (!empty($data['storeAddress'])) {
        $content .= $data['storeAddress'] . "\n";
    }
    $content .= "--------------------------------\n";
    
    $content .= "\x1B\x61\x00"; // Left alignment
    if (!empty($data['content'])) {
        $lines = explode("\n", $data['content']);
        foreach ($lines as $line) {
            $content .= trim($line) . "\n";
        }
    }
    
    $content .= "\x1B\x61\x01"; // Center alignment
    $content .= "\n\n";
    $content .= "\x1D\x56\x01"; // Partial cut
    
    return $content;
}

/**
 * Print untuk Windows
 */
function printWindows($printerName, $receiptContent) {
    try {
        $connector = new WindowsPrintConnector($printerName);
        $printer = new Printer($connector);
        
        // Send ESC/POS commands directly
        $printer->write($receiptContent);
        
        $printer->close();
    } catch (Exception $e) {
        throw new Exception("Windows printing gagal: " . $e->getMessage());
    }
}

/**
 * Print untuk macOS menggunakan 'lp' command
 */
function printMac($printerName, $receiptContent) {
    // Simpan receipt ke temporary file
    $tmpFile = tempnam(sys_get_temp_dir(), 'receipt_');
    file_put_contents($tmpFile, $receiptContent);
    
    try {
        // Gunakan lp command untuk print
        $command = "lp -d " . escapeshellarg($printerName) . " " . escapeshellarg($tmpFile) . " 2>&1";
        $output = array();
        $returnCode = 0;
        
        exec($command, $output, $returnCode);
        
        // Cleanup
        @unlink($tmpFile);
        
        if ($returnCode !== 0) {
            throw new Exception("macOS printing gagal: " . implode(" ", $output));
        }
    } catch (Exception $e) {
        @unlink($tmpFile);
        throw $e;
    }
}

/**
 * Print untuk Linux menggunakan 'lp' command
 */
function printLinux($printerName, $receiptContent) {
    // Jika printer name adalah device path
    if (strpos($printerName, '/dev/') === 0) {
        // Direct write ke device
        if (!is_writable($printerName)) {
            throw new Exception("Device $printerName tidak dapat ditulis");
        }
        
        $handle = @fopen($printerName, 'w');
        if (!$handle) {
            throw new Exception("Tidak dapat membuka device $printerName");
        }
        
        fwrite($handle, $receiptContent);
        fclose($handle);
    } else {
        // Gunakan lp command
        $tmpFile = tempnam(sys_get_temp_dir(), 'receipt_');
        file_put_contents($tmpFile, $receiptContent);
        
        try {
            $command = "lp -d " . escapeshellarg($printerName) . " " . escapeshellarg($tmpFile) . " 2>&1";
            $output = array();
            $returnCode = 0;
            
            exec($command, $output, $returnCode);
            
            @unlink($tmpFile);
            
            if ($returnCode !== 0) {
                throw new Exception("Linux printing gagal: " . implode(" ", $output));
            }
        } catch (Exception $e) {
            @unlink($tmpFile);
            throw $e;
        }
    }
}
