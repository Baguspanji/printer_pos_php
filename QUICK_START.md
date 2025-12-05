# PHP Printer Application - Windows EXE Build Guide

## Overview

Your PHP printer application has been configured to build as a Windows executable using multiple methods. Choose the approach that best fits your workflow.

## Quick Decision Tree

```
Are you developing on macOS/Linux?
├─ YES → Use Box method (fastest, most reliable)
│        Command: cd build && ./build.sh
│
└─ NO → Are you on Windows?
        ├─ YES → Use Box or PyInstaller method
        │        Commands: build.bat or python build_exe.py
        │
        └─ Want a self-contained EXE?
           └─ Use PyInstaller method
              (includes PHP runtime, no dependencies needed)
```

## The Three Build Methods

### Method 1: Box (Recommended) ⭐

**What it does:** Packages your PHP app into a PHAR archive (PHP Archive)

**Pros:**
- ✅ Smallest output (~10-20 MB)
- ✅ Fast build time
- ✅ Works on macOS, Linux, Windows
- ✅ Official PHP standard

**Cons:**
- ❌ Requires PHP installed on Windows to run

**Setup:**
```bash
# macOS
brew install box
composer install
cd build && ./build.sh

# Windows
composer install
cd build && build.bat
```

**Result:** `build/printer-app.phar`

**Run on Windows:** `php printer-app.phar`

---

### Method 2: PyInstaller ⭐⭐

**What it does:** Packages your app with Python and PHP runtime into an EXE

**Pros:**
- ✅ Self-contained (PHP included)
- ✅ Single .exe file
- ✅ Works on any Windows machine without dependencies
- ✅ Windows users love it

**Cons:**
- ❌ Larger output (~50-100 MB)
- ❌ Requires Python on build machine
- ❌ Longer build time

**Setup:**
```bash
pip install PyInstaller
composer install
python3 build/build_exe.py --onefile
```

**Result:** `build/dist/printer-app.exe`

**Run on Windows:** `printer-app.exe` (just double-click!)

---

### Method 3: Manual Batch Wrapper

**What it does:** Creates a simple .bat file that launches your PHP code

**Pros:**
- ✅ Minimal setup
- ✅ Easy to understand
- ✅ Small file size

**Cons:**
- ❌ Requires PHP installed
- ❌ Less professional appearance
- ❌ Manual steps required

**Setup:** Manually create `launcher.bat` in your project

---

## Step-by-Step: Build Your First EXE

### Step 1: Verify Prerequisites

**On macOS/Linux:**
```bash
php --version    # Should output PHP 7.2+
composer --version
box --version    # For Box method
```

**On Windows:**
```batch
php --version    REM Should output PHP 7.2+
composer --version
box --version    REM For Box method (optional)
python --version REM For PyInstaller method (optional)
```

### Step 2: Install Dependencies

```bash
composer install
```

### Step 3: Choose Your Build Method

#### Using Box (Fastest):
```bash
cd build
./build.sh  # macOS/Linux
# or
build.bat   # Windows
```

#### Using PyInstaller (Best for Windows Users):
```bash
python3 build/build_exe.py --onefile
```

### Step 4: Test Your Build

**For Box output:**
```bash
php build/printer-app.phar
```

**For PyInstaller output:**
```bash
./build/dist/printer-app.exe
```

### Step 5: Configure for Your Printers

Before deploying, update `.env`:
```env
PRINTER_NAME=YourPrinterName
PRINTER_TYPE=windows
PRINTER_AUTO_DETECT=true
```

## File Structure

```
php_printer/
├── build/                      # ← BUILD FILES HERE
│   ├── build.sh               # Box builder (macOS/Linux)
│   ├── build.bat              # Box builder (Windows)
│   ├── build_exe.py           # PyInstaller builder
│   ├── run.sh                 # Run app (macOS/Linux)
│   ├── run.bat                # Run app (Windows)
│   ├── setup.sh               # Verify setup (macOS/Linux)
│   ├── setup.bat              # Verify setup (Windows)
│   ├── box.json               # Box configuration
│   └── README.md              # Build documentation
│
├── box.json                   # Box configuration
├── composer.json              # PHP dependencies
├── index.php                  # Main application
├── .env.example              # Example configuration
│
├── src/                       # Your source code
├── config/                    # Configuration files
├── api/                       # API endpoints
└── vendor/                    # Dependencies (created by composer install)
```

## Deployment to Windows

### If using Box method:

1. Copy `printer-app.phar` to Windows
2. Ensure PHP CLI is installed on target Windows machine
3. Create `run.bat`:
   ```batch
   @echo off
   php printer-app.phar %*
   pause
   ```
4. Double-click `run.bat` to run

### If using PyInstaller method:

1. Copy `printer-app.exe` to Windows
2. Double-click to run (no dependencies needed!)
3. Optional: Create shortcut for easy access

## Updating Your Application

After making code changes:

1. Update version in your code if needed
2. Run build again:
   ```bash
   ./build.sh  # or build.bat on Windows
   ```
3. Test thoroughly before deployment
4. Deploy new EXE/PHAR file

## Troubleshooting

### "Box not found"
```bash
# Install Box
brew install box  # macOS
# or
composer global require box-project/box
```

### "PHP not found"
1. Download PHP CLI: https://windows.php.net/download/
2. Add PHP directory to Windows PATH
3. Verify: `php --version`

### "Printer detection failed"
1. Ensure printer is installed in Windows
2. Check printer name in Settings > Devices > Printers
3. Update PRINTER_NAME in `.env`

### "PyInstaller not found"
```bash
pip install PyInstaller
```

### Build hangs or fails
- Try: `composer install --no-scripts`
- Clear cache: `rm -rf vendor build/`
- Run again: `./build.sh`

## Performance Tips

### Reduce Output Size

```bash
# Don't build with dev dependencies
composer install --no-dev

# Then rebuild
./build.sh
```

### Faster Builds

- Use Box method (fastest)
- Rebuild only when necessary
- Remove unnecessary vendor packages

## Security

⚠️ **Important:** 
- Never hardcode passwords or API keys in the code
- Use `.env` files for sensitive configuration
- Keep `.env` out of version control
- Consider encrypting sensitive config files
- Users should keep their `.env` file private

## Advanced: Create Windows Installer

To make it more professional, create an installer using NSIS or Inno Setup:

**NSIS Example:**
```nsis
OutFile "PrinterApp-Setup.exe"
InstallDir "$PROGRAMFILES\PrinterApp"

Section "Install"
  SetOutPath "$INSTDIR"
  File "build/printer-app.phar"
  File ".env.example"
  CreateShortCut "$SMPROGRAMS\PrinterApp.lnk" "$INSTDIR\printer-app.phar"
SectionEnd
```

## Next Steps

1. ✅ Run `cd build && ./setup.sh` to verify your setup
2. ✅ Choose your build method
3. ✅ Run the build: `./build.sh` (Box) or `python3 build_exe.py` (PyInstaller)
4. ✅ Test the output
5. ✅ Deploy to Windows!

## Support Resources

- **Box Documentation:** https://github.com/box-project/box
- **PyInstaller Docs:** https://pyinstaller.readthedocs.io/
- **PHP Downloads:** https://windows.php.net/download/
- **Your Library (escpos-php):** https://github.com/mike42/escpos-php

## Summary

| Aspect | Box | PyInstaller |
|--------|-----|-------------|
| Output Size | 10-20 MB | 50-100 MB |
| Setup Time | Fast | Medium |
| Build Time | Fast | Slow |
| Dependencies | PHP required | None |
| User Experience | CLI | Double-click |
| Recommended | Dev machines | End users |

---

**Good luck building! 🚀**

For detailed information, see:
- `BUILD_WINDOWS_EXE.md` - Comprehensive methods
- `build/README.md` - Build system documentation
