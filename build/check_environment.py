#!/usr/bin/env python3
"""
Installation helper script for PHP Printer App Windows EXE builder
Detects missing components and provides installation instructions
"""

import os
import sys
import subprocess
import platform

class BuildEnvironmentCheck:
    def __init__(self):
        self.os_type = platform.system()
        self.results = {
            'php': False,
            'composer': False,
            'box': False,
            'python': False,
            'pyinstaller': False,
        }
    
    def check_command(self, cmd):
        """Check if a command is available"""
        try:
            subprocess.run([cmd, '--version'], 
                         capture_output=True, 
                         check=True,
                         timeout=5)
            return True
        except:
            return False
    
    def check_python_module(self, module):
        """Check if a Python module is installed"""
        try:
            __import__(module)
            return True
        except ImportError:
            return False
    
    def run_checks(self):
        """Run all environment checks"""
        print("\n" + "="*60)
        print("PHP Printer App - Build Environment Check")
        print("="*60 + "\n")
        
        # Check OS
        print(f"Operating System: {self.os_type}")
        print(f"Python Version: {sys.version.split()[0]}\n")
        
        # Check each tool
        print("Checking build tools...\n")
        
        # PHP
        if self.check_command('php'):
            print("✓ PHP CLI found")
            self.results['php'] = True
            try:
                version = subprocess.run(['php', '-v'], 
                                       capture_output=True, 
                                       text=True).stdout.split('\n')[0]
                print(f"  {version}")
            except:
                pass
        else:
            print("✗ PHP CLI not found")
            self.print_install_php()
        
        print()
        
        # Composer
        if self.check_command('composer'):
            print("✓ Composer found")
            self.results['composer'] = True
        else:
            print("✗ Composer not found")
            self.print_install_composer()
        
        print()
        
        # Box
        if self.check_command('box'):
            print("✓ Box found")
            self.results['box'] = True
        else:
            print("⚠ Box not found (optional, for PHAR method)")
            self.print_install_box()
        
        print()
        
        # Python
        if self.check_command('python3'):
            print("✓ Python3 found")
            self.results['python'] = True
        else:
            print("⚠ Python3 not found (optional, for PyInstaller method)")
        
        print()
        
        # PyInstaller
        if self.results['python'] and self.check_python_module('PyInstaller'):
            print("✓ PyInstaller found")
            self.results['pyinstaller'] = True
        else:
            if self.results['python']:
                print("⚠ PyInstaller not found (optional, for EXE method)")
                print("  Install with: pip install PyInstaller")
        
        print("\n" + "="*60)
        self.print_summary()
        print("="*60 + "\n")
    
    def print_install_php(self):
        if self.os_type == 'Darwin':
            print("  Install: brew install php")
        elif self.os_type == 'Linux':
            print("  Install: sudo apt-get install php-cli")
        else:  # Windows
            print("  Download: https://windows.php.net/download/")
            print("  Add PHP directory to system PATH")
    
    def print_install_composer(self):
        print("  Download: https://getcomposer.org/download/")
        print("  Or with Brew (macOS): brew install composer")
    
    def print_install_box(self):
        if self.os_type == 'Darwin':
            print("  Install: brew install box")
        else:
            print("  Install: composer global require box-project/box")
        print("  Or download: https://github.com/box-project/box/releases")
    
    def print_summary(self):
        print("\nBuild Methods Available:\n")
        
        if self.results['php'] and self.results['composer'] and self.results['box']:
            print("✓ Box method (RECOMMENDED)")
            print("  Command: cd build && ./build.sh")
            print("  Output: build/printer-app.phar (~10-20 MB)")
        
        if self.results['python'] and self.results['pyinstaller'] and self.results['php']:
            print("\n✓ PyInstaller method")
            print("  Command: python3 build/build_exe.py --onefile")
            print("  Output: build/dist/printer-app.exe (~50-100 MB)")
        
        print("\n" + "-"*60)
        print("\nNext Steps:")
        
        if self.results['composer']:
            print("1. Run: composer install")
        
        if self.results['box']:
            print("2. Run: cd build && ./build.sh")
        elif self.results['python'] and self.results['pyinstaller']:
            print("2. Run: python3 build/build_exe.py --onefile")
        else:
            print("2. Install missing dependencies (see above)")
        
        print("3. Test your build")
        print("4. Deploy to Windows!")

if __name__ == '__main__':
    checker = BuildEnvironmentCheck()
    checker.run_checks()
