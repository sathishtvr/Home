@echo off
echo ========================================
echo Personal Finance Manager - Server Startup
echo ========================================
echo.

echo Checking XAMPP status...
echo.

REM Check if Apache is running
tasklist /FI "IMAGENAME eq httpd.exe" 2>NUL | find /I /N "httpd.exe">NUL
if "%ERRORLEVEL%"=="0" (
    echo ✓ Apache is running
) else (
    echo ✗ Apache is not running
    echo Starting Apache...
    start "" "C:\xampp\apache_start.bat"
    timeout /t 3 >nul
)

echo.

REM Check if MySQL is running
tasklist /FI "IMAGENAME eq mysqld.exe" 2>NUL | find /I /N "mysqld.exe">NUL
if "%ERRORLEVEL%"=="0" (
    echo ✓ MySQL is running
) else (
    echo ✗ MySQL is not running
    echo Starting MySQL...
    start "" "C:\xampp\mysql_start.bat"
    timeout /t 3 >nul
)

echo.
echo ========================================
echo Server Status Check Complete
echo ========================================
echo.

echo Available URLs:
echo ✓ Main Application: http://localhost/expense-manager/
echo ✓ Modular Version: http://localhost/expense-manager/index-new.php
echo ✓ Quick Setup: http://localhost/expense-manager/quick-setup.php
echo ✓ System Test: http://localhost/expense-manager/system-test.php
echo ✓ Installation: http://localhost/expense-manager/install.php
echo.

echo Opening application in browser...
start http://localhost/expense-manager/quick-setup.php

echo.
echo Press any key to exit...
pause >nul
