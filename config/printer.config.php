<?php
/**
 * Konfigurasi Printer POS
 */

return [
    // Pengaturan koneksi printer
    'printer' => [
        // Nama printer yang akan digunakan
        'name' => env('PRINTER_NAME', 'POS-80'),
        
        // Tipe koneksi: 'windows', 'linux', 'usb', 'network'
        'type' => env('PRINTER_TYPE', 'windows'),
        
        // IP Address untuk koneksi network/ethernet
        'ip' => env('PRINTER_IP', '192.168.1.100'),
        
        // Port untuk koneksi network
        'port' => env('PRINTER_PORT', 9100),
        
        // Path untuk koneksi USB di Linux
        'usb_path' => env('PRINTER_USB_PATH', '/dev/usb/lp0'),
        
        // LPT Port untuk koneksi parallel di Windows
        'lpt_port' => env('PRINTER_LPT_PORT', 'LPT1'),
    ],
    
    // Deteksi printer otomatis
    'auto_detect' => env('PRINTER_AUTO_DETECT', true),
    
    // Timeout untuk deteksi printer (dalam detik)
    'detection_timeout' => env('PRINTER_DETECTION_TIMEOUT', 5),
    
    // Printer yang tersedia untuk fallback
    'available_printers' => [
        'windows' => [
            'POS-80',
            'POS-58',
            'Thermal Printer',
        ],
        'linux' => [
            '/dev/usb/lp0',
            '/dev/usb/lp1',
            '/dev/lp0',
        ],
    ],
];
