#!/usr/bin/env python3
"""
PHP Printer Application Builder
Packages PHP application as Windows EXE using PyInstaller and PHP CLI

Usage:
    python build_exe.py [--php-path <path>] [--output <name>] [--onefile]

Options:
    --php-path   Path to PHP CLI executable (default: auto-detect)
    --output     Output executable name (default: printer-app.exe)
    --onefile    Build as single file (default: directory with dependencies)
"""

import os
import sys
import shutil
import subprocess
import argparse
from pathlib import Path

def find_php():
    """Find PHP CLI executable"""
    paths = ['php', 'php.exe', 'C:\\php\\php.exe']
    
    for php_path in paths:
        try:
            result = subprocess.run([php_path, '-v'], capture_output=True)
            if result.returncode == 0:
                return php_path
        except:
            pass
    return None

def run_command(cmd, description=""):
    """Run shell command and handle errors"""
    print(f"\n{'[*]' if description else ''} {description}")
    print(f"    Running: {' '.join(cmd)}")
    
    try:
        result = subprocess.run(cmd, check=True)
        return True
    except subprocess.CalledProcessError as e:
        print(f"ERROR: Command failed with exit code {e.returncode}")
        return False
    except FileNotFoundError as e:
        print(f"ERROR: Command not found: {e}")
        return False

def main():
    parser = argparse.ArgumentParser(
        description='Build PHP Printer App as Windows EXE',
        epilog='Example: python build_exe.py --output printer-app.exe --onefile'
    )
    parser.add_argument('--php-path', help='Path to PHP CLI executable')
    parser.add_argument('--output', default='printer-app.exe', 
                       help='Output executable name')
    parser.add_argument('--onefile', action='store_true',
                       help='Build as single file instead of directory')
    
    args = parser.parse_args()
    
    print("=" * 60)
    print("PHP Printer Application Builder (PyInstaller Method)")
    print("=" * 60)
    
    # Step 1: Verify dependencies
    print("\n[1/5] Verifying dependencies...")
    
    # Check for PyInstaller
    try:
        import PyInstaller
        print("  ✓ PyInstaller found")
    except ImportError:
        print("  ✗ PyInstaller not installed")
        print("    Install with: pip install PyInstaller")
        return 1
    
    # Find PHP
    php_path = args.php_path or find_php()
    if not php_path:
        print("  ✗ PHP CLI not found")
        print("    Specify with --php-path or install PHP")
        return 1
    
    print(f"  ✓ PHP found at: {php_path}")
    
    # Step 2: Validate project structure
    print("\n[2/5] Validating project structure...")
    
    required_files = ['index.php', 'composer.json']
    for file in required_files:
        if not os.path.exists(file):
            print(f"  ✗ Missing: {file}")
            return 1
        print(f"  ✓ Found: {file}")
    
    # Step 3: Create wrapper script
    print("\n[3/5] Creating wrapper script...")
    
    wrapper_path = 'build_wrapper.php'
    with open(wrapper_path, 'w') as f:
        f.write("""<?php
// Auto-generated wrapper for PyInstaller
define('APP_ROOT', __DIR__);
require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/index.php';
?>
""")
    print(f"  ✓ Created: {wrapper_path}")
    
    # Step 4: Build EXE with PyInstaller
    print("\n[4/5] Building executable with PyInstaller...")
    
    # Use python -m to run PyInstaller to avoid PATH issues
    pyinstaller_cmd = [
        sys.executable, '-m', 'PyInstaller',
        '--name', args.output.replace('.exe', ''),
        '--hidden-import=pkg_resources',
        '--collect-all', 'vendor',
        '--collect-all', 'config',
        '--collect-all', 'src',
        '--collect-all', 'api',
    ]
    
    if args.onefile:
        pyinstaller_cmd.append('--onefile')
    else:
        pyinstaller_cmd.append('--onedir')
    
    pyinstaller_cmd.extend([
        '--console',
        '--noconfirm',
        f'--distpath=build/dist',
        f'--workpath=build/temp',
        f'--specpath=build',
        wrapper_path
    ])
    
    if not run_command(pyinstaller_cmd, "Running PyInstaller"):
        return 1
    
    # Step 5: Verify output
    print("\n[5/5] Verifying build output...")
    
    exe_path = f'build/dist/{args.output.replace(".exe", "")}.exe'
    if os.path.exists(exe_path):
        size = os.path.getsize(exe_path)
        print(f"  ✓ Executable created: {exe_path}")
        print(f"  ✓ Size: {size / (1024*1024):.2f} MB")
    else:
        print(f"  ✗ Executable not found at {exe_path}")
        return 1
    
    # Cleanup
    os.remove(wrapper_path)
    
    print("\n" + "=" * 60)
    print("Build completed successfully!")
    print("=" * 60)
    print(f"\nOutput: {exe_path}")
    print(f"Run with: {exe_path}")
    print("\nNext steps:")
    print("  1. Test the application on Windows")
    print("  2. Configure .env file")
    print("  3. Ensure printer is configured")
    
    return 0

if __name__ == '__main__':
    sys.exit(main())
