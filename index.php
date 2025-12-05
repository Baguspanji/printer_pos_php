<?php
require __DIR__ . '/vendor/autoload.php';

use Mike42\Escpos\Printer;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;
use POS\PrinterDetector;
use Dotenv\Dotenv;

// Load environment variables jika tersedia
if (file_exists(__DIR__ . '/.env')) {
    $dotenv = Dotenv::createImmutable(__DIR__);
    $dotenv->load();
}

try {
    echo "=== DETEKSI PRINTER ===\n\n";
    
    // Inisialisasi deteksi printer
    $printerConfig = config('printer');
    $detector = new PrinterDetector($printerConfig);
    
    // Deteksi printer yang tersedia
    echo "Mendeteksi printer yang tersedia...\n";
    $availablePrinters = $detector->detectAvailablePrinters();
    
    echo "Printer yang ditemukan:\n";
    if (empty($availablePrinters)) {
        echo "  - Tidak ada printer yang ditemukan\n";
    } else {
        foreach ($availablePrinters as $idx => $printer) {
            echo "  " . ($idx + 1) . ". {$printer['name']} ({$printer['type']})\n";
        }
    }
    
    echo "\n";
    
    // Dapatkan printer yang aktif
    try {
        $activePrinter = $detector->getActivePrinter();
        echo "✓ Printer aktif: {$activePrinter}\n\n";
    } catch (Exception $e) {
        echo "✗ Error: {$e->getMessage()}\n\n";
        die("Tidak dapat menemukan printer yang aktif. Silakan konfigurasi printer terlebih dahulu.\n");
    }
    
    // Validasi koneksi printer
    echo "Validasi koneksi printer...\n";
    if ($detector->validatePrinterConnection($activePrinter)) {
        echo "✓ Koneksi printer valid\n\n";
    } else {
        echo "✗ Koneksi printer tidak valid\n\n";
        die("Tidak dapat terhubung ke printer: {$activePrinter}\n");
    }
    
    // Mulai pencetakan
    echo "Memulai pencetakan...\n\n";
    
    $connector = new WindowsPrintConnector($activePrinter);
    $printer = new Printer($connector);

    // 1. Header
    $printer->setJustification(Printer::JUSTIFY_CENTER);
    $printer->text("TOKO SEMBAKO JAYA\n");
    $printer->text("Jl. Raya Teknologi No. 10\n");
    $printer->text("--------------------------------\n");

    // 2. Isi Transaksi (Reset ke kiri)
    $printer->setJustification(Printer::JUSTIFY_LEFT);
    $printer->text("Item          Qty    Harga\n");
    $printer->text("--------------------------------\n");
    
    // Contoh Item (Nama, Qty, Total)
    $printer->text("Minyak Goreng  1    24.000\n");
    $printer->text("Beras 5kg      1    70.000\n");
    $printer->text("--------------------------------\n");
    
    // 3. Total
    $printer->setJustification(Printer::JUSTIFY_RIGHT);
    $printer->text("TOTAL: Rp 94.000\n");
    $printer->text("Bayar: Rp 100.000\n");
    $printer->text("Kembali: Rp 6.000\n");

    // 4. Footer & Cut
    $printer->setJustification(Printer::JUSTIFY_CENTER);
    $printer->text("\nTerima Kasih!\n");
    $printer->feed(3); // Feed kertas 3 baris
    $printer->cut();   // Potong kertas
    
    // 5. Close koneksi
    $printer->close();
    
    echo "✓ Struk berhasil dicetak!\n";

} catch (Exception $e) {
    echo "✗ Gagal mencetak: " . $e->getMessage() . "\n";
    exit(1);
}