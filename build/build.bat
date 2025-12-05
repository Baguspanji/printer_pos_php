@echo off
REM ============================================
REM  PHP Printer App - Windows EXE Builder
REM  Using Box - PHP Application Compiler
REM ============================================

setlocal enabledelayedexpansion

echo.
echo Building PHP Printer Application...
echo ============================================
echo.

REM Check if Box is installed
where box >nul 2>nul
if %ERRORLEVEL% NEQ 0 (
    echo ERROR: Box is not installed or not in PATH
    echo.
    echo Install Box from: https://github.com/box-project/box/releases
    echo Or install via Composer:
    echo   composer global require box-project/box
    echo.
    pause
    exit /b 1
)

echo [1/4] Validating environment...
if not exist box.json (
    echo ERROR: box.json not found in current directory
    pause
    exit /b 1
)
echo  - box.json found: OK
echo  - Box command: OK

echo.
echo [2/4] Cleaning previous builds...
if exist build\printer-app.phar (
    del build\printer-app.phar
    echo  - Removed old PHAR file
)

echo.
echo [3/4] Compiling application...
call box compile --config=box.json

if %ERRORLEVEL% NEQ 0 (
    echo.
    echo ERROR: Box compilation failed!
    pause
    exit /b 1
)

if not exist build\printer-app.phar (
    echo ERROR: PHAR file was not created
    pause
    exit /b 1
)

echo.
echo [4/4] Post-processing...
echo  - PHAR file created: build\printer-app.phar

echo.
echo ============================================
echo Build completed successfully!
echo ============================================
echo.
echo Output: build\printer-app.phar
echo Size: 
for /f %%A in ('dir /b build\printer-app.phar ^| findstr printer-app') do (
    dir /-C build\printer-app.phar | findstr printer-app
)
echo.
echo Running the application:
echo   php build\printer-app.phar
echo.
pause
