@echo off
echo ========================================
echo Personal Finance Manager - Fully Functional
echo ========================================
echo.
echo Starting Fully Functional React App (API Connected)...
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
echo Opening Fully Functional React App:
echo ========================================
echo.
echo 🚀 http://localhost/expense-manager/react-app/exact-replica.html
echo.
echo Features:
echo ✅ Same beautiful UI as your PHP app
echo ✅ Connected to PHP API backend
echo ✅ Full CRUD operations (Add, Edit, Delete)
echo ✅ Real-time data loading
echo ✅ Working tab switching
echo ✅ Functional buttons
echo ✅ DataTables with search and export
echo ✅ Error handling and loading states
echo ✅ No npm required - works in browser!
echo.

start http://localhost/expense-manager/react-app/exact-replica.html

echo.
echo App is now running! 🎉
echo.
echo Use the Add buttons to add new items
echo Edit and Delete buttons work with API
echo Data is saved to your PHP backend
echo.
pause
