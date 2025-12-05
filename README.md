# POS Printer dengan Deteksi Otomatis

Aplikasi PHP untuk pencetakan struk menggunakan printer thermal dengan fitur deteksi printer otomatis.

## Fitur

- ✓ Deteksi printer otomatis berdasarkan sistem operasi (Windows, Linux, macOS)
- ✓ Validasi koneksi printer sebelum pencetakan
- ✓ Fallback ke printer tersedia jika printer default tidak ditemukan
- ✓ Konfigurasi melalui file `.env`
- ✓ Support multiple printer connections (Windows, USB, Network, LPT)

## Instalasi

1. **Clone atau extract repository ini**

2. **Install dependencies**
```bash
composer install
```

3. **Setup file `.env`**
```bash
cp .env.example .env
```

4. **Edit `.env` dengan konfigurasi printer Anda:**
```
PRINTER_NAME=POS-80
PRINTER_TYPE=windows
PRINTER_AUTO_DETECT=true
```

## Konfigurasi

### File `config/printer.config.php`

Berisi konfigurasi default untuk printer:

```php
'printer' => [
    'name' => env('PRINTER_NAME', 'POS-80'),      // Nama printer
    'type' => env('PRINTER_TYPE', 'windows'),     // Tipe: windows, linux, usb, network
    'ip' => env('PRINTER_IP', '192.168.1.100'),   // IP untuk network printer
    'port' => env('PRINTER_PORT', 9100),          // Port untuk network printer
    'usb_path' => env('PRINTER_USB_PATH', '/dev/usb/lp0'), // Path USB di Linux
    'lpt_port' => env('PRINTER_LPT_PORT', 'LPT1'), // LPT Port di Windows
],
```

## Cara Penggunaan

### 1. Deteksi Printer Manual

```php
<?php
require 'vendor/autoload.php';

use POS\PrinterDetector;

$detector = new PrinterDetector();

// Dapatkan semua printer yang tersedia
$printers = $detector->detectAvailablePrinters();

echo "Printer tersedia:\n";
foreach ($printers as $printer) {
    echo "- {$printer['name']} ({$printer['type']})\n";
}

// Dapatkan printer yang aktif
try {
    $activePrinter = $detector->getActivePrinter();
    echo "Printer aktif: " . $activePrinter;
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
```

### 2. Validasi Koneksi Printer

```php
<?php
use POS\PrinterDetector;

$detector = new PrinterDetector();

if ($detector->validatePrinterConnection('POS-80')) {
    echo "Koneksi valid!";
} else {
    echo "Koneksi gagal!";
}
```

### 3. Pencetakan Struk

```php
<?php
require 'vendor/autoload.php';

use Mike42\Escpos\Printer;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;
use POS\PrinterDetector;

// Load .env
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

// Deteksi printer
$detector = new PrinterDetector(config('printer'));
$printerName = $detector->getActivePrinter();

// Cetak struk
$connector = new WindowsPrintConnector($printerName);
$printer = new Printer($connector);

$printer->setJustification(Printer::JUSTIFY_CENTER);
$printer->text("TOKO SEMBAKO JAYA\n");
$printer->text("Terima Kasih!\n");
$printer->cut();
$printer->close();

echo "Struk berhasil dicetak!";
```

## Struktur Project

```
php_printer/
├── config/
│   └── printer.config.php      # Konfigurasi printer
├── src/
│   ├── PrinterDetector.php     # Class deteksi printer
│   └── helpers.php              # Helper functions
├── index.php                    # Script utama pencetakan
├── .env.example                 # Template .env
├── composer.json                # Dependencies
└── vendor/
    └── autoload.php             # Autoloader
```

## Dukungan Sistem Operasi

### Windows
- Menggunakan WMI untuk deteksi printer
- Fallback ke PowerShell jika WMI tidak tersedia
- Support Windows Print Spooler

### Linux
- Menggunakan `lpstat` untuk deteksi printer
- Mengecek device `/dev/usb/lp0`, `/dev/usb/lp1`, `/dev/lp0`
- Memerlukan permission write ke device

### macOS
- Menggunakan `lpstat` untuk deteksi printer
- Support untuk USB dan network printer

## Error Handling

Aplikasi akan memberikan feedback jelas ketika:
- ✗ Tidak ada printer yang ditemukan
- ✗ Koneksi printer gagal
- ✗ Printer default tidak tersedia

## Dependencies

- **PHP >= 7.2**
- **mike42/escpos-php** ^3.0 - Library untuk komunikasi ESC/POS
- **vlucas/phpdotenv** ^5.0 - Untuk loading environment variables

## Troubleshooting

### Printer Tidak Terdeteksi di Windows
1. Pastikan printer sudah di-share dan aktif
2. Cek nama printer di `Settings > Devices > Printers & scanners`
3. Update `PRINTER_NAME` di `.env` dengan nama yang benar

### Printer Tidak Terdeteksi di Linux
1. Install CUPS: `sudo apt-get install cups`
2. Cek printer: `lpstat -p`
3. Update `PRINTER_USB_PATH` di `.env` dengan path yang benar

### Koneksi Gagal
1. Cek status printer (power on, online)
2. Verifikasi nama printer di system
3. Pastikan user memiliki permission untuk mengakses printer

## License

MIT License

## Author

POS Team
