"""
Wrapper script for cx_Freeze to run PHP application

This script is called by the EXE and launches the PHP application
"""

import subprocess
import sys
import os

def main():
    app_dir = os.path.dirname(sys.executable)
    php_path = os.path.join(app_dir, 'php.exe')
    script_path = os.path.join(app_dir, 'index.php')
    
    if not os.path.exists(php_path):
        print("ERROR: PHP executable not found")
        return 1
    
    try:
        result = subprocess.run([php_path, script_path] + sys.argv[1:])
        return result.returncode
    except Exception as e:
        print(f"ERROR: Failed to run application: {e}")
        return 1

if __name__ == '__main__':
    sys.exit(main())
