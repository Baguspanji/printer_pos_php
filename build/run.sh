#!/bin/bash

# ============================================
# Printer App Launcher - macOS/Linux
# ============================================

set -e

SCRIPT_DIR="$( cd "$( dirname "${BASH_SOURCE[0]}" )" && pwd )"
PROJECT_DIR="$(dirname "$SCRIPT_DIR")"

cd "$PROJECT_DIR"

# Check if PHP is installed
if ! command -v php &> /dev/null; then
    echo "ERROR: PHP is not installed or not in PATH"
    echo ""
    echo "Install PHP:"
    echo "  macOS:  brew install php"
    echo "  Ubuntu: sudo apt-get install php-cli"
    echo ""
    exit 1
fi

# Check if PHAR file exists
if [ ! -f "build/printer-app.phar" ]; then
    echo "ERROR: build/printer-app.phar not found"
    echo ""
    echo "Please run build.sh first to compile the application"
    echo ""
    exit 1
fi

# Run the application
echo "Running PHP Printer Application..."
echo "============================================"
echo ""

php build/printer-app.phar "$@"

EXIT_CODE=$?

echo ""
echo "============================================"
echo "Exit code: $EXIT_CODE"
exit $EXIT_CODE
