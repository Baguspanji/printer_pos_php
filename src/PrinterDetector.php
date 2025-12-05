<?php
/**
 * Deteksi dan validasi printer yang tersedia
 */

namespace POS;

use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;
use Mike42\Escpos\PrintConnectors\FilePrintConnector;
use Exception;

class PrinterDetector
{
    private $config;
    private $detectedPrinters = [];
    private $activePrinter = null;

    public function __construct($config = [])
    {
        $this->config = array_merge($this->getDefaultConfig(), $config);
    }

    /**
     * Deteksi printer yang tersedia berdasarkan sistem operasi
     */
    public function detectAvailablePrinters(): array
    {
        $os = $this->getOperatingSystem();
        
        switch ($os) {
            case 'windows':
                return $this->detectWindowsPrinters();
            case 'linux':
                return $this->detectLinuxPrinters();
            case 'darwin':
                return $this->detectMacPrinters();
            default:
                throw new Exception("Sistem operasi tidak didukung: $os");
        }
    }

    /**
     * Deteksi printer Windows menggunakan WMI atau registry
     */
    private function detectWindowsPrinters(): array
    {
        $printers = [];
        
        try {
            // Coba menggunakan WMI untuk mendapatkan daftar printer
            $output = [];
            $return = 0;
            
            exec('wmic printer list brief /format:csv', $output, $return);
            
            if ($return === 0 && !empty($output)) {
                // Parse output WMI
                foreach ($output as $line) {
                    if (trim($line) && $line !== 'Node,Name,Status') {
                        $parts = str_getcsv($line);
                        if (isset($parts[1]) && !empty($parts[1])) {
                            $printers[] = trim($parts[1]);
                        }
                    }
                }
            }
        } catch (Exception $e) {
            // Jika WMI gagal, coba menggunakan print queue default
            $output = [];
            exec('Get-Printer -Name * | Select-Object -ExpandProperty Name 2>nul', $output);
            $printers = array_filter(array_map('trim', $output));
        }
        
        // Jika masih kosong, gunakan default yang dikonfigurasi
        if (empty($printers)) {
            $printers = $this->config['available_printers']['windows'] ?? [];
        }
        
        $this->detectedPrinters = array_map(function($name) {
            return [
                'name' => $name,
                'type' => 'windows',
                'status' => 'unknown',
                'available' => true,
            ];
        }, $printers);
        
        return $this->detectedPrinters;
    }

    /**
     * Deteksi printer Linux menggunakan lpstat atau checking device
     */
    private function detectLinuxPrinters(): array
    {
        $printers = [];
        
        try {
            // Coba menggunakan lpstat
            $output = [];
            exec('lpstat -p -d 2>/dev/null', $output);
            
            foreach ($output as $line) {
                if (strpos($line, 'printer') !== false) {
                    preg_match('/printer ([\w-]+)/', $line, $matches);
                    if (isset($matches[1])) {
                        $printers[] = [
                            'name' => $matches[1],
                            'type' => 'linux',
                            'status' => 'available',
                            'available' => true,
                        ];
                    }
                }
            }
        } catch (Exception $e) {
            // Lanjut ke pemeriksaan device
        }
        
        // Cek device USB dan parallel
        $devicePaths = $this->config['available_printers']['linux'] ?? [];
        foreach ($devicePaths as $path) {
            if (file_exists($path) && is_writable($path)) {
                $printers[] = [
                    'name' => $path,
                    'type' => 'linux',
                    'status' => 'available',
                    'available' => true,
                ];
            }
        }
        
        $this->detectedPrinters = $printers;
        return $this->detectedPrinters;
    }

    /**
     * Deteksi printer macOS
     */
    private function detectMacPrinters(): array
    {
        $printers = [];
        
        try {
            $output = [];
            exec('lpstat -p | grep printer', $output);
            
            foreach ($output as $line) {
                preg_match('/printer ([\w-]+)/', $line, $matches);
                if (isset($matches[1])) {
                    $printers[] = [
                        'name' => $matches[1],
                        'type' => 'darwin',
                        'status' => 'available',
                        'available' => true,
                    ];
                }
            }
        } catch (Exception $e) {
            // Silent fail
        }
        
        $this->detectedPrinters = $printers;
        return $this->detectedPrinters;
    }

    /**
     * Validasi koneksi ke printer tertentu
     */
    public function validatePrinterConnection($printerName): bool
    {
        if (empty($printerName)) {
            return false;
        }

        $os = $this->getOperatingSystem();
        
        try {
            if ($os === 'windows') {
                return $this->validateWindowsPrinter($printerName);
            } elseif ($os === 'linux') {
                return $this->validateLinuxPrinter($printerName);
            } elseif ($os === 'darwin') {
                return $this->validateMacPrinter($printerName);
            }
        } catch (Exception $e) {
            // Silent fail
        }
        
        return false;
    }

    /**
     * Validasi printer Windows
     */
    private function validateWindowsPrinter($printerName): bool
    {
        try {
            $output = [];
            $return = 0;
            @exec('wmic printer list brief /format:csv 2>nul', $output, $return);
            
            if ($return === 0) {
                foreach ($output as $line) {
                    if (strpos($line, $printerName) !== false) {
                        return true;
                    }
                }
            }
            
            try {
                $connector = new WindowsPrintConnector($printerName);
                return true;
            } catch (Exception $e) {
                // Silent
            }
        } catch (Exception $e) {
            // Silent
        }
        
        return false;
    }

    /**
     * Validasi printer Linux
     */
    private function validateLinuxPrinter($printerName): bool
    {
        if (strpos($printerName, '/dev/') === 0) {
            return file_exists($printerName);
        }
        
        $output = [];
        @exec('lpstat -p 2>/dev/null', $output);
        
        foreach ($output as $line) {
            if (strpos($line, $printerName) !== false) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * Validasi printer macOS
     */
    private function validateMacPrinter($printerName): bool
    {
        $output = [];
        @exec('lpstat -p 2>/dev/null', $output);
        
        foreach ($output as $line) {
            if (strpos($line, $printerName) !== false) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * Dapatkan printer yang tersedia dan aktif
     */
    public function getActivePrinter()
    {
        if ($this->activePrinter !== null) {
            return $this->activePrinter;
        }
        
        // Coba printer yang dikonfigurasi
        $configuredPrinter = $this->config['printer']['name'];
        
        if ($this->validatePrinterConnection($configuredPrinter)) {
            $this->activePrinter = $configuredPrinter;
            return $this->activePrinter;
        }
        
        // Fallback ke printer pertama yang tersedia
        $this->detectAvailablePrinters();
        
        if (!empty($this->detectedPrinters)) {
            $this->activePrinter = $this->detectedPrinters[0]['name'];
            return $this->activePrinter;
        }
        
        throw new Exception('Tidak ada printer yang tersedia');
    }

    /**
     * Dapatkan semua printer yang terdeteksi
     */
    public function getDetectedPrinters(): array
    {
        return $this->detectedPrinters;
    }

    /**
     * Dapatkan sistem operasi
     */
    private function getOperatingSystem(): string
    {
        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            return 'windows';
        } elseif (strtoupper(PHP_OS) === 'DARWIN') {
            return 'darwin';
        } else {
            return 'linux';
        }
    }

    /**
     * Dapatkan konfigurasi default
     */
    private function getDefaultConfig(): array
    {
        return [
            'printer' => [
                'name' => 'POS-80',
                'type' => 'windows',
                'ip' => '192.168.1.100',
                'port' => 9100,
                'usb_path' => '/dev/usb/lp0',
                'lpt_port' => 'LPT1',
            ],
            'auto_detect' => true,
            'detection_timeout' => 5,
            'available_printers' => [
                'windows' => ['POS-80', 'POS-58', 'Thermal Printer'],
                'linux' => ['/dev/usb/lp0', '/dev/usb/lp1', '/dev/lp0'],
            ],
        ];
    }
}
