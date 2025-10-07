@echo off
echo ========================================
echo Personal Finance Manager - Simple Version
echo ========================================
echo.
echo Starting Simple React App (No npm required)...
echo.

REM Check if XAMPP is running
tasklist /FI "IMAGENAME eq httpd.exe" 2>NUL | find /I /N "httpd.exe">NUL
if "%ERRORLEVEL%"=="0" (
    echo ✓ XAMPP Apache is running
) else (
    echo Starting XAMPP Apache server...
    start "" "C:\xampp\xampp-control.exe"
    timeout /t 3 >nul
)

echo.
echo ========================================
echo Opening Simple React App:
echo ========================================
echo.
echo 🌟 http://localhost/expense-manager/simple-react.html
echo.
echo Features:
echo ✅ Same UI as your PHP app
echo ✅ Working tab switching
echo ✅ Functional buttons
echo ✅ No npm required
echo ✅ No packages needed
echo ✅ Works in any browser
echo.

start http://localhost/expense-manager/simple-react.html

echo.
echo App is now running! 🎉
pause
