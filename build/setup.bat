@echo off
REM ============================================
REM  Quick Build Setup Assistant (Windows)
REM ============================================

setlocal enabledelayedexpansion

cls
echo.
echo ╔════════════════════════════════════════════════════════════╗
echo ║  PHP Printer App - Build Setup Assistant                  ║
echo ╚════════════════════════════════════════════════════════════╝
echo.

REM Step 1: Check PHP
echo [1/4] Checking PHP installation...
where php >nul 2>nul
if %ERRORLEVEL% EQU 0 (
    for /f "tokens=*" %%i in ('php -v 2^>nul') do (
        echo   [OK] PHP: %%i
        goto php_found
    )
) else (
    echo   [FAIL] PHP not found
    echo   Install from: https://windows.php.net/download/
)
:php_found

echo.
echo [2/4] Checking build tools...

where composer >nul 2>nul
if %ERRORLEVEL% EQU 0 (
    echo   [OK] Composer found
) else (
    echo   [FAIL] Composer not found
    echo   Install from: https://getcomposer.org/download/
)

where box >nul 2>nul
if %ERRORLEVEL% EQU 0 (
    for /f "tokens=*" %%i in ('box --version 2^>nul') do (
        echo   [OK] Box: %%i
    )
) else (
    echo   [FAIL] Box not found
    echo   Install: choco install box (if using Chocolatey)
)

echo.
echo [3/4] Project structure...

if exist index.php (echo   [OK] index.php) else (echo   [FAIL] index.php)
if exist composer.json (echo   [OK] composer.json) else (echo   [FAIL] composer.json)
if exist box.json (echo   [OK] box.json) else (echo   [FAIL] box.json)

if exist vendor\ (
    echo   [OK] Dependencies installed
) else (
    echo   [WARN] Dependencies not installed - Run: composer install
)

echo.
echo [4/4] Build methods...
echo   - Method 1: Box (RECOMMENDED) - run build.bat
echo   - Method 2: PHP directly - php index.php
echo.

echo ╔════════════════════════════════════════════════════════════╗
echo ║  Setup Complete!                                           ║
echo ╚════════════════════════════════════════════════════════════╝
echo.

echo Next steps:
echo   1. composer install
echo   2. build.bat
echo   3. Copy build\printer-app.phar to Windows
echo.

pause
