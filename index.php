<?php
/**
 * PHP Printer POS - Server Router
 * 
 * Main entry point untuk menjalankan server dan routing request
 * Routes yang tersedia:
 * - GET /printers -> Deteksi dan dapatkan daftar printer yang tersedia
 * - POST /printer/set -> Set printer aktif
 * - GET /printer/test -> Test koneksi printer
 */

require __DIR__ . '/vendor/autoload.php';

use POS\PrinterDetector;
use Dotenv\Dotenv;

// Load environment variables jika tersedia
if (file_exists(__DIR__ . '/.env')) {
    $dotenv = Dotenv::createImmutable(__DIR__);
    $dotenv->load();
}

// Set default header untuk JSON response
header('Content-Type: application/json; charset=utf-8');

// Get the request method dan path
$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?? '/';
$path = str_replace('/index.php', '', $path); // Hapus index.php dari path

// Inisialisasi response
$response = [
    'success' => false,
    'message' => 'Route tidak ditemukan',
    'code' => 404
];

try {
    // Load printer configuration
    $config = require __DIR__ . '/config/printer.config.php';
    $detector = new PrinterDetector($config['printer']);
    
    // Router: Deteksi printer yang tersedia
    if ($path === '/printers' && $method === 'GET') {
        handleDetectPrinters($detector, $response);
    }
    // Router: Set printer aktif
    elseif ($path === '/printer/set' && $method === 'POST') {
        handleSetPrinter($detector, $config, $response);
    }
    // Router: Test koneksi printer
    elseif ($path === '/printer/test' && $method === 'GET') {
        handleTestPrinter($detector, $response);
    }
    // Router: Print receipt
    elseif ($path === '/print' && $method === 'POST') {
        handlePrint($detector, $response);
    }
    // Router: Status server
    elseif (($path === '/' || $path === '') && $method === 'GET') {
        handleServerStatus($response);
    }
    else {
        http_response_code(404);
        $response = [
            'success' => false,
            'message' => "Route tidak ditemukan: $method $path",
            'code' => 404,
            'available_routes' => [
                'GET /printers' => 'Dapatkan daftar printer yang tersedia',
                'POST /printer/set' => 'Set printer aktif (body: {printer: string})',
                'GET /printer/test' => 'Test koneksi printer (query: printer=name)',
                'POST /print' => 'Print receipt (body: transaction data)',
                'GET /' => 'Status server'
            ]
        ];
    }
    
} catch (Exception $e) {
    http_response_code(500);
    $response = [
        'success' => false,
        'message' => $e->getMessage(),
        'code' => 500,
        'error' => get_class($e)
    ];
}

// Output response as JSON
echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
exit;

/**
 * Handle GET /printers - Deteksi printer yang tersedia
 */
function handleDetectPrinters($detector, &$response)
{
    try {
        $availablePrinters = $detector->detectAvailablePrinters();
        
        $response = [
            'success' => true,
            'code' => 200,
            'message' => 'Printer terdeteksi',
            'os' => PHP_OS_FAMILY,
            'count' => count($availablePrinters),
            'printers' => $availablePrinters
        ];
        
        http_response_code(200);
    } catch (Exception $e) {
        http_response_code(500);
        $response = [
            'success' => false,
            'code' => 500,
            'message' => 'Gagal mendeteksi printer: ' . $e->getMessage(),
            'os' => PHP_OS_FAMILY,
            'count' => 0,
            'printers' => []
        ];
    }
}

/**
 * Handle POST /printer/set - Set printer aktif
 */
function handleSetPrinter($detector, $config, &$response)
{
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (empty($input['printer'])) {
            throw new Exception('Parameter "printer" tidak diberikan');
        }
        
        $printerName = trim($input['printer']);
        
        // Validasi printer dapat diakses
        if (!$detector->validatePrinterConnection($printerName)) {
            throw new Exception("Printer '$printerName' tidak ditemukan atau tidak dapat diakses");
        }
        
        // Simpan ke environment atau file konfigurasi jika diperlukan
        // Untuk sekarang, kita hanya return success
        
        $response = [
            'success' => true,
            'code' => 200,
            'message' => "Printer '$printerName' berhasil di-set sebagai printer aktif",
            'printer' => $printerName,
            'os' => PHP_OS_FAMILY
        ];
        
        http_response_code(200);
    } catch (Exception $e) {
        http_response_code(400);
        $response = [
            'success' => false,
            'code' => 400,
            'message' => $e->getMessage(),
            'printer' => $input['printer'] ?? null,
            'os' => PHP_OS_FAMILY
        ];
    }
}

/**
 * Handle GET /printer/test - Test koneksi printer
 */
function handleTestPrinter($detector, &$response)
{
    try {
        if (empty($_GET['printer'])) {
            throw new Exception('Parameter query "printer" tidak diberikan');
        }
        
        $printerName = trim($_GET['printer']);
        
        // Validasi koneksi printer
        if ($detector->validatePrinterConnection($printerName)) {
            $response = [
                'success' => true,
                'code' => 200,
                'message' => "Koneksi printer '$printerName' valid dan dapat diakses",
                'printer' => $printerName,
                'os' => PHP_OS_FAMILY,
                'status' => 'connected'
            ];
            
            http_response_code(200);
        } else {
            throw new Exception("Printer '$printerName' tidak dapat dihubungi");
        }
    } catch (Exception $e) {
        http_response_code(400);
        $response = [
            'success' => false,
            'code' => 400,
            'message' => $e->getMessage(),
            'printer' => $_GET['printer'] ?? null,
            'os' => PHP_OS_FAMILY,
            'status' => 'disconnected'
        ];
    }
}

/**
 * Handle GET / - Status server
 */
function handleServerStatus(&$response)
{
    $response = [
        'success' => true,
        'code' => 200,
        'message' => 'Server printer POS berjalan dengan baik',
        'server' => 'PHP Printer POS Router',
        'php_version' => phpversion(),
        'os' => PHP_OS_FAMILY,
        'available_routes' => [
            'GET /printers' => 'Dapatkan daftar printer yang tersedia',
            'POST /printer/set' => 'Set printer aktif (body: {printer: string})',
            'GET /printer/test' => 'Test koneksi printer (query: printer=name)',
            'POST /print' => 'Print receipt (body: transaction data)',
            'GET /' => 'Status server'
        ]
    ];
    
    http_response_code(200);
}

/**
 * Handle POST /print - Print receipt dengan transaction data
 */
function handlePrint($detector, &$response)
{
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        
        // Validasi required fields
        if (empty($input['transaction_id'])) {
            throw new Exception('Parameter "transaction_id" tidak diberikan');
        }
        if (empty($input['items']) || !is_array($input['items'])) {
            throw new Exception('Parameter "items" harus berupa array');
        }
        if (empty($input['payment_amount'])) {
            throw new Exception('Parameter "payment_amount" tidak diberikan');
        }
        
        // Dapatkan active printer
        try {
            $activePrinter = $detector->getActivePrinter();
        } catch (Exception $e) {
            throw new Exception('Tidak ada printer aktif yang dikonfigurasi');
        }
        
        // Validasi printer dapat diakses
        if (!$detector->validatePrinterConnection($activePrinter)) {
            throw new Exception("Printer '$activePrinter' tidak dapat diakses");
        }
        
        // Generate receipt content
        $receiptContent = generateReceiptFromTransaction($input);
        
        // Print berdasarkan OS
        $os = PHP_OS_FAMILY;
        if ($os === 'Windows') {
            printReceiptWindows($activePrinter, $receiptContent);
        } elseif ($os === 'Darwin') {
            printReceiptMac($activePrinter, $receiptContent);
        } elseif ($os === 'Linux') {
            printReceiptLinux($activePrinter, $receiptContent);
        } else {
            throw new Exception("Sistem operasi $os tidak didukung untuk printing");
        }
        
        $response = [
            'success' => true,
            'code' => 200,
            'message' => 'Struk berhasil dicetak',
            'transaction_id' => $input['transaction_id'],
            'printer' => $activePrinter,
            'os' => $os
        ];
        
        http_response_code(200);
    } catch (Exception $e) {
        http_response_code(400);
        $response = [
            'success' => false,
            'code' => 400,
            'message' => $e->getMessage(),
            'transaction_id' => $input['transaction_id'] ?? null,
            'os' => PHP_OS_FAMILY
        ];
    }
}

/**
 * Generate receipt content dari transaction data
 */
function generateReceiptFromTransaction($data)
{
    // Create temporary file untuk receipt
    $tmpFile = tempnam(sys_get_temp_dir(), 'receipt_');
    $handle = fopen($tmpFile, 'w');
    
    // Format receipt
    $receipt = '';
    
    // Header
    $receipt .= str_repeat("=", 40) . "\n";
    $receipt .= "STRUK PEMBELIAN\n";
    $receipt .= str_repeat("=", 40) . "\n\n";
    
    // Transaction info
    $receipt .= "ID Transaksi  : " . ($data['transaction_id'] ?? '-') . "\n";
    $receipt .= "Kasir         : " . ($data['cashier'] ?? 'Umum') . "\n";
    $receipt .= "Tanggal       : " . date('d/m/Y H:i:s') . "\n";
    $receipt .= str_repeat("-", 40) . "\n\n";
    
    // Items header
    $receipt .= sprintf("%-20s %5s %10s\n", "Item", "Qty", "Harga");
    $receipt .= str_repeat("-", 40) . "\n";
    
    // Items
    $totalAmount = 0;
    if (!empty($data['items']) && is_array($data['items'])) {
        foreach ($data['items'] as $item) {
            $itemName = $item['name'] ?? 'Unknown Item';
            $qty = $item['qty'] ?? 1;
            $price = $item['price'] ?? 0;
            $itemTotal = $qty * $price;
            $totalAmount += $itemTotal;
            
            // Truncate nama jika terlalu panjang
            $itemName = substr($itemName, 0, 20);
            
            $receipt .= sprintf("%-20s %5d %10d\n", $itemName, $qty, $price);
        }
    }
    
    $receipt .= str_repeat("-", 40) . "\n";
    
    // Total dan payment
    $receipt .= sprintf("%-20s %15d\n", "Subtotal", $totalAmount);
    $receipt .= sprintf("%-20s %15d\n", "Diskon", $data['discount'] ?? 0);
    
    $finalAmount = $totalAmount - ($data['discount'] ?? 0);
    $receipt .= str_repeat("=", 40) . "\n";
    $receipt .= sprintf("%-20s %15d\n", "TOTAL", $finalAmount);
    $receipt .= str_repeat("=", 40) . "\n";
    
    // Payment method and amount
    $receipt .= sprintf("%-20s %10s\n", "Metode Bayar", $data['payment_method'] ?? 'CASH');
    $receipt .= sprintf("%-20s %15d\n", "Jumlah Bayar", $data['payment_amount'] ?? 0);
    
    $change = ($data['payment_amount'] ?? 0) - $finalAmount;
    $receipt .= sprintf("%-20s %15d\n", "Kembalian", max(0, $change));
    
    // Footer
    $receipt .= "\n" . str_repeat("-", 40) . "\n";
    $receipt .= str_repeat(" ", 10) . "Terima Kasih!\n";
    $receipt .= str_repeat(" ", 5) . "Barang yang dibeli tidak bisa ditukar\n";
    $receipt .= str_repeat("-", 40) . "\n\n\n";
    
    fwrite($handle, $receipt);
    fclose($handle);
    
    return $tmpFile;
}

/**
 * Print receipt untuk Windows
 */
function printReceiptWindows($printerName, $tmpFile)
{
    try {
        // Gunakan escpos library untuk Windows
        $connector = new \Mike42\Escpos\PrintConnectors\WindowsPrintConnector($printerName);
        $printer = new \Mike42\Escpos\Printer($connector);
        
        // Read and print content
        $content = file_get_contents($tmpFile);
        $printer->text($content);
        $printer->cut();
        $printer->close();
        
        @unlink($tmpFile);
    } catch (Exception $e) {
        @unlink($tmpFile);
        throw new Exception("Windows printing gagal: " . $e->getMessage());
    }
}

/**
 * Print receipt untuk macOS menggunakan 'lp' command
 */
function printReceiptMac($printerName, $tmpFile)
{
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
 * Print receipt untuk Linux menggunakan device atau 'lp' command
 */
function printReceiptLinux($printerName, $tmpFile)
{
    try {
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
            
            $content = file_get_contents($tmpFile);
            fwrite($handle, $content);
            fclose($handle);
        } else {
            // Gunakan lp command
            $command = "lp -d " . escapeshellarg($printerName) . " " . escapeshellarg($tmpFile) . " 2>&1";
            $output = array();
            $returnCode = 0;
            
            exec($command, $output, $returnCode);
            
            if ($returnCode !== 0) {
                throw new Exception("Linux printing gagal: " . implode(" ", $output));
            }
        }
        
        @unlink($tmpFile);
    } catch (Exception $e) {
        @unlink($tmpFile);
        throw $e;
    }
}