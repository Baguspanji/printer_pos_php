#!/usr/bin/env python3
"""
Alternative: Build PHP App as Windows EXE using cx_Freeze

Usage:
    python build_exe_cx_freeze.py

This method packages PHP CLI with your application
"""

import os
import sys
from cx_Freeze import setup, Executable

# Application metadata
APPLICATION_NAME = "PHP Printer App"
APPLICATION_VERSION = "1.0.0"
PHP_HOME = os.environ.get('PHP_HOME', 'C:\\php')

# Include files
include_files = [
    ('index.php', 'index.php'),
    ('config', 'config'),
    ('src', 'src'),
    ('api', 'api'),
    ('vendor', 'vendor'),
    ('.env.example', '.env.example'),
]

# Build options
build_options = {
    'include_files': include_files,
    'packages': ['encodings'],
    'excludes': ['tkinter', 'unittest', 'pydoc'],
}

# Executable
base = 'Win32GUI' if sys.platform == 'win32' else None
executables = [
    Executable(
        'run_app.py',
        base=base,
        target_name='printer-app.exe',
        icon=None,
    )
]

setup(
    name=APPLICATION_NAME,
    version=APPLICATION_VERSION,
    description='POS Printer Application with Auto-Detection',
    author='Your Name',
    options={
        'build_exe': build_options
    },
    executables=executables
)
