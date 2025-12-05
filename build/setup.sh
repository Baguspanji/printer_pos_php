#!/bin/bash

# ============================================
# Quick Build Setup Assistant
# Sets up everything needed to build Windows EXE
# ============================================

set -e

SCRIPT_DIR="$( cd "$( dirname "${BASH_SOURCE[0]}" )" && pwd )"
PROJECT_DIR="$(dirname "$SCRIPT_DIR")"

cd "$PROJECT_DIR"

echo ""
echo "╔════════════════════════════════════════════════════════════╗"
echo "║  PHP Printer App - Build Setup Assistant                  ║"
echo "╚════════════════════════════════════════════════════════════╝"
echo ""

# Function to check if command exists
command_exists() {
    command -v "$1" >/dev/null 2>&1
}

# Detect OS
OS_TYPE=$(uname -s)
case "$OS_TYPE" in
    Darwin*)
        OS="macOS"
        ;;
    Linux*)
        OS="Linux"
        ;;
    MINGW*|MSYS*|CYGWIN*)
        OS="Windows"
        ;;
    *)
        OS="Unknown"
        ;;
esac

echo "[*] Detected OS: $OS"
echo ""

# Step 1: Check PHP
echo "[1/4] Checking PHP installation..."
if command_exists php; then
    PHP_VERSION=$(php -v | head -n1)
    echo "  ✓ PHP found:"
    echo "    $PHP_VERSION"
else
    echo "  ✗ PHP not found"
    echo "    Install: brew install php (macOS) or sudo apt install php-cli (Linux)"
fi

echo ""
echo "[2/4] Checking build tools..."

# Check for Box
if command_exists box; then
    echo "  ✓ Box found ($(box --version))"
    BOX_AVAILABLE=true
else
    echo "  ✗ Box not found"
    echo "    Install: brew install box (macOS)"
    echo "    Or: composer global require box-project/box"
    BOX_AVAILABLE=false
fi

# Check for Composer
if command_exists composer; then
    echo "  ✓ Composer found"
    COMPOSER_AVAILABLE=true
else
    echo "  ✗ Composer not found"
    echo "    Install from: https://getcomposer.org/download/"
    COMPOSER_AVAILABLE=false
fi

# Check for Python
if command_exists python3; then
    PYTHON_VERSION=$(python3 --version)
    echo "  ✓ Python3 found ($PYTHON_VERSION)"
    
    if python3 -c "import PyInstaller" 2>/dev/null; then
        echo "    - PyInstaller available"
        PYINSTALLER_AVAILABLE=true
    else
        echo "    - PyInstaller not found"
        PYINSTALLER_AVAILABLE=false
    fi
else
    echo "  ✗ Python3 not found"
fi

echo ""
echo "[3/4] Project structure..."

# Check project files
for file in "index.php" "composer.json" "box.json"; do
    if [ -f "$PROJECT_DIR/$file" ]; then
        echo "  ✓ $file"
    else
        echo "  ✗ Missing $file"
    fi
done

# Check dependencies
if [ -d "vendor" ]; then
    echo "  ✓ Dependencies installed (vendor/)"
else
    echo "  ⚠ Dependencies not installed (vendor/)"
    echo "    Run: composer install"
fi

echo ""
echo "[4/4] Build methods available..."
echo ""

if [ "$BOX_AVAILABLE" = true ]; then
    echo "  ✓ Method 1: Box (RECOMMENDED)"
    echo "    Command: cd build && ./build.sh"
    echo "    Output: build/printer-app.phar"
    echo ""
fi

if [ "$PYINSTALLER_AVAILABLE" = true ]; then
    echo "  ✓ Method 2: PyInstaller"
    echo "    Command: python3 build/build_exe.py --onefile"
    echo "    Output: build/dist/printer-app.exe"
    echo ""
fi

echo "  ✓ Method 3: Manual Batch Script"
echo "    Command: Copy run.bat to Windows & run it"
echo ""

echo "╔════════════════════════════════════════════════════════════╗"
echo "║  Setup Complete!                                           ║"
echo "╚════════════════════════════════════════════════════════════╝"
echo ""

if [ "$BOX_AVAILABLE" = true ]; then
    echo "Next steps:"
    echo "  1. Install dependencies: composer install"
    echo "  2. Build the application: cd build && ./build.sh"
    echo "  3. Run on Windows: copy build/printer-app.phar to Windows"
    echo "  4. Run with: php printer-app.phar"
else
    echo "To get started:"
    echo "  1. Install Box: brew install box"
    echo "  2. Install dependencies: composer install"
    echo "  3. Run setup again to verify installation"
fi

echo ""
