@echo off
REM ============================================
REM  Printer App Launcher - Windows Batch
REM ============================================

setlocal enabledelayedexpansion

REM Get the directory where this script is located
set SCRIPT_DIR=%~dp0

REM Navigate to parent directory (project root)
cd /d "%SCRIPT_DIR%.."

REM Check if PHP is installed
where php >nul 2>nul
if %ERRORLEVEL% NEQ 0 (
    echo ERROR: PHP is not installed or not in PATH
    echo.
    echo Please install PHP or add it to your system PATH
    echo Download from: https://windows.php.net/download/
    echo.
    pause
    exit /b 1
)

REM Check if PHAR file exists
if not exist "build\printer-app.phar" (
    echo ERROR: build\printer-app.phar not found
    echo.
    echo Please run build.bat first to compile the application
    echo.
    pause
    exit /b 1
)

REM Run the application
echo Running PHP Printer Application...
echo ============================================
echo.

php build\printer-app.phar %*

REM Capture exit code
set EXIT_CODE=%ERRORLEVEL%

echo.
echo ============================================
echo Exit code: %EXIT_CODE%
pause

exit /b %EXIT_CODE%
