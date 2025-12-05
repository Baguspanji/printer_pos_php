#!/bin/bash

# ============================================
# PHP Printer App - Windows EXE Builder
# Using Box - PHP Application Compiler
# For macOS/Linux development environment
# ============================================

set -e

echo ""
echo "Building PHP Printer Application..."
echo "============================================"
echo ""

# Check if Box is installed
if ! command -v box &> /dev/null; then
    echo "ERROR: Box is not installed or not in PATH"
    echo ""
    echo "Install Box:"
    echo "  - Homebrew: brew install box"
    echo "  - Composer: composer global require box-project/box"
    echo "  - Direct: https://github.com/box-project/box/releases"
    echo ""
    exit 1
fi

echo "[1/4] Validating environment..."
if [ ! -f box.json ]; then
    echo "ERROR: box.json not found in current directory"
    exit 1
fi
echo "  - box.json found: OK"
echo "  - Box command: OK"

echo ""
echo "[2/4] Cleaning previous builds..."
if [ -f build/printer-app.phar ]; then
    rm build/printer-app.phar
    echo "  - Removed old PHAR file"
fi

echo ""
echo "[3/4] Compiling application..."
box compile --config=box.json

if [ ! -f build/printer-app.phar ]; then
    echo "ERROR: PHAR file was not created"
    exit 1
fi

echo ""
echo "[4/4] Post-processing..."
echo "  - PHAR file created: build/printer-app.phar"

FILE_SIZE=$(stat -f%z build/printer-app.phar 2>/dev/null || stat -c%s build/printer-app.phar 2>/dev/null)
echo "  - File size: $(numfmt --to=iec-i --suffix=B $FILE_SIZE 2>/dev/null || echo $FILE_SIZE bytes)"

echo ""
echo "============================================"
echo "Build completed successfully!"
echo "============================================"
echo ""
echo "Output: build/printer-app.phar"
echo ""
echo "Running the application:"
echo "  php build/printer-app.phar"
echo ""
