# Building Windows EXE from PHP Printer Application

This directory contains build scripts and configuration to convert your PHP printer application into a Windows executable.

## Quick Start

### Method 1: Using Box (Recommended for macOS/Linux developers)

```bash
# 1. Install Box
brew install box  # macOS
# or: composer global require box-project/box

# 2. Install dependencies
composer install

# 3. Build
cd build
./build.sh

# Output: build/printer-app.phar
```

### Method 2: Direct Build on Windows

```batch
REM 1. Install dependencies
composer install

REM 2. Run build script
cd build
build.bat

REM Output: build\printer-app.phar
```

### Method 3: Python PyInstaller (Alternative)

```bash
# Install dependencies
pip install PyInstaller
composer install

# Build
python3 build/build_exe.py --onefile

# Output: build/dist/printer-app.exe
```

## What's Included

### Build Scripts

| File | Purpose | OS |
|------|---------|-----|
| `setup.sh` | Verify environment setup | macOS/Linux |
| `setup.bat` | Verify environment setup | Windows |
| `build.sh` | Compile application | macOS/Linux |
| `build.bat` | Compile application | Windows |
| `run.sh` | Run the application | macOS/Linux |
| `run.bat` | Run the application | Windows |

### Configuration Files

| File | Purpose |
|------|---------|
| `box.json` | Box configuration for PHAR compilation |
| `build_exe.py` | PyInstaller build script |

## Prerequisites

### For Box Method (Recommended)

- **PHP CLI 7.2+** - Available from https://www.php.net/downloads
- **Box** - PHP Application Compiler
  - Install: `brew install box` (macOS)
  - Or: `composer global require box-project/box`
  - Or: Download from https://github.com/box-project/box/releases

### For PyInstaller Method

- **Python 3.6+** - Available from https://www.python.org/downloads
- **PyInstaller** - Install with: `pip install PyInstaller`
- **PHP CLI 7.2+** - For runtime

### For Manual Method

- **PHP CLI 7.2+** - For runtime
- **Batch/Shell scripting knowledge**

## Installation

### Step 1: Verify Prerequisites

```bash
# macOS/Linux
cd build
chmod +x setup.sh
./setup.sh

# Windows
cd build
setup.bat
```

### Step 2: Install PHP Dependencies

```bash
composer install
```

### Step 3: Install Box (Recommended Method)

**macOS:**
```bash
brew install box
```

**Using Composer:**
```bash
composer global require box-project/box
# Make sure ~/.composer/vendor/bin is in your PATH
```

**Manual:**
- Download from: https://github.com/box-project/box/releases
- Extract to a location in your PATH

## Building

### Using Box (Recommended)

```bash
cd build
./build.sh  # macOS/Linux
# or
build.bat   # Windows
```

This creates: `build/printer-app.phar`

### Using PyInstaller

```bash
python3 build/build_exe.py --onefile
```

This creates: `build/dist/printer-app.exe`

### Manual Method

Create a batch file wrapper around your PHP code.

## Output Files

### Box Method
- **Format:** PHAR (PHP Archive)
- **File:** `build/printer-app.phar`
- **Size:** ~10-20 MB
- **Requires:** PHP CLI installed on target system
- **Run:** `php printer-app.phar`

### PyInstaller Method
- **Format:** Executable
- **File:** `build/dist/printer-app.exe`
- **Size:** ~50-100 MB (includes PHP runtime)
- **Requires:** Nothing (self-contained)
- **Run:** `printer-app.exe`

### Manual Method
- **Format:** Batch file wrapper
- **File:** `launcher.bat`
- **Size:** Minimal
- **Requires:** PHP CLI installed
- **Run:** `launcher.bat`

## Running the Application

### On Windows with Box Output

```batch
REM Requires PHP installed
php printer-app.phar
```

### On Windows with PyInstaller Output

```batch
REM Self-contained, no PHP required
printer-app.exe
```

### With Arguments

```batch
php printer-app.phar --help
python-app.exe --help
```

## Configuration

Before running, configure your printer settings in `.env`:

```env
PRINTER_NAME=POS-80
PRINTER_TYPE=windows
PRINTER_AUTO_DETECT=true
```

Or edit `config/printer.config.php` directly.

## Troubleshooting

### "Box command not found"
- Verify Box is installed: `box --version`
- Add to PATH if needed
- Try: `composer global require box-project/box`

### "PHP not found"
- Ensure PHP CLI is installed and in PATH
- On Windows: download from https://windows.php.net/download/
- Verify: `php -v`

### "Printer not detected"
- Ensure printer is installed in Windows
- Check printer name in Settings > Devices > Printers
- Update `.env` with correct printer name

### "Permission denied"
- Run terminal as Administrator (Windows)
- Check file permissions (Linux/macOS)
- Ensure .env is readable

### Build fails with encoding errors
- Ensure UTF-8 encoding in PHP files
- Run: `composer install --no-scripts`

## File Size Optimization

To reduce the PHAR/EXE size:

```bash
# Install without dev dependencies
composer install --no-dev

# Remove unused vendor packages
rm -rf vendor/graham-campbell  # if not needed

# Rebuild
./build.sh
```

## Creating a Windows Installer

For distribution, consider wrapping the EXE in an installer:

### Using NSIS (Nullsoft Scriptable Install System)

```nsis
; installer.nsi
OutFile "PrinterApp-Setup.exe"
InstallDir "$PROGRAMFILES\PrinterApp"

Section "Install"
  SetOutPath "$INSTDIR"
  File "build/printer-app.phar"
  File "README.md"
  CreateShortCut "$SMPROGRAMS\PrinterApp.lnk" "$INSTDIR\printer-app.phar"
SectionEnd
```

### Using Inno Setup

Graphical installer builder: http://www.innosetup.com/

## Distribution

### For End Users

1. **Box Method:** Include both `printer-app.phar` and PHP CLI installer
2. **PyInstaller:** Include `printer-app.exe` only (self-contained)
3. **Installer:** Create .msi or .exe installer package

### Recommended Distribution Package

```
PrinterApp-1.0.0/
├── printer-app.exe          (PyInstaller output)
├── README.md
├── .env.example
├── LICENSE
└── install.bat              (Optional)
```

## Security Considerations

1. **Do NOT embed credentials** in the application
2. Use `.env` files for sensitive data
3. Keep `.env` out of version control
4. Sign the executable if distributing
5. Consider encrypting sensitive config files

## Advanced Options

### Custom Box Configuration

Edit `box.json` to:
- Include additional files
- Exclude unnecessary packages
- Change output compression
- Modify the shebang

### Custom PyInstaller Options

Edit `build_exe.py` to:
- Change output directory
- Modify icon/version info
- Add hidden imports
- Customize tree structure

## Support

For issues with:

- **Box:** https://github.com/box-project/box
- **PyInstaller:** https://pyinstaller.readthedocs.io/
- **PHP:** https://www.php.net/support
- **Printer library:** https://github.com/mike42/escpos-php

## License

This build system is provided as-is. Your application license applies to the compiled output.
