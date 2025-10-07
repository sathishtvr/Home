@echo off
echo ========================================
echo Personal Finance Manager - File Cleanup
echo ========================================
echo.

echo This script will remove unwanted files and organize your project.
echo.
echo Files to be removed:
echo - Old test files
echo - Duplicate documentation
echo - Temporary files
echo - Development artifacts
echo - Unused templates
echo.

set /p confirm="Do you want to continue? (Y/N): "
if /i "%confirm%" NEQ "Y" (
    echo Cleanup cancelled.
    pause
    exit /b
)

echo.
echo Starting cleanup...
echo.

REM Remove old test files
echo Removing test files...
if exist "test_db.php" del "test_db.php" && echo   ✓ Removed test_db.php
if exist "setup_db.php" del "setup_db.php" && echo   ✓ Removed setup_db.php
if exist "test-table.html" del "test-table.html" && echo   ✓ Removed test-table.html
if exist "test-add.php" del "test-add.php" && echo   ✓ Removed test-add.php
if exist "test-connection.php" del "test-connection.php" && echo   ✓ Removed test-connection.php
if exist "check-setup.php" del "check-setup.php" && echo   ✓ Removed check-setup.php
if exist "diagnose.php" del "diagnose.php" && echo   ✓ Removed diagnose.php
if exist "debug-month.php" del "debug-month.php" && echo   ✓ Removed debug-month.php

REM Remove duplicate/old admin files
echo.
echo Removing duplicate admin files...
if exist "admin.php" del "admin.php" && echo   ✓ Removed admin.php (moved to pages/)
if exist "debug-admin.php" del "debug-admin.php" && echo   ✓ Removed debug-admin.php (moved to pages/)
if exist "admin-db.php" del "admin-db.php" && echo   ✓ Removed admin-db.php
if exist "index-db.php" del "index-db.php" && echo   ✓ Removed index-db.php
if exist "verify-db.php" del "verify-db.php" && echo   ✓ Removed verify-db.php

REM Remove old template files
echo.
echo Removing old template files...
if exist "bootstrap-template.html" del "bootstrap-template.html" && echo   ✓ Removed bootstrap-template.html
if exist "modern-dashboard.html" del "modern-dashboard.html" && echo   ✓ Removed modern-dashboard.html
if exist "table-with-filters.html" del "table-with-filters.html" && echo   ✓ Removed table-with-filters.html
if exist "UNIVERSAL_TABLE_TEMPLATE.html" del "UNIVERSAL_TABLE_TEMPLATE.html" && echo   ✓ Removed UNIVERSAL_TABLE_TEMPLATE.html

REM Remove duplicate documentation
echo.
echo Removing duplicate documentation...
if exist "BOOTSTRAP_GUIDE.md" del "BOOTSTRAP_GUIDE.md" && echo   ✓ Removed BOOTSTRAP_GUIDE.md
if exist "HEADER_FOOTER_USAGE.md" del "HEADER_FOOTER_USAGE.md" && echo   ✓ Removed HEADER_FOOTER_USAGE.md
if exist "QUICK_REFERENCE.md" del "QUICK_REFERENCE.md" && echo   ✓ Removed QUICK_REFERENCE.md
if exist "TABLE_PLUGIN_GUIDE.md" del "TABLE_PLUGIN_GUIDE.md" && echo   ✓ Removed TABLE_PLUGIN_GUIDE.md
if exist "UNIVERSAL_TABLE_GUIDE.md" del "UNIVERSAL_TABLE_GUIDE.md" && echo   ✓ Removed UNIVERSAL_TABLE_GUIDE.md

REM Remove old utility files
echo.
echo Removing old utility files...
if exist "organize-tests.php" del "organize-tests.php" && echo   ✓ Removed organize-tests.php
if exist "reset-data.php" del "reset-data.php" && echo   ✓ Removed reset-data.php
if exist "db-functions.php" del "db-functions.php" && echo   ✓ Removed db-functions.php

REM Remove old CSS/JS files (if they exist in root)
echo.
echo Removing misplaced assets...
if exist "styles.css" del "styles.css" && echo   ✓ Removed styles.css (use assets/css/)
if exist "admin-styles.css" del "admin-styles.css" && echo   ✓ Removed admin-styles.css (use assets/css/)
if exist "script.js" del "script.js" && echo   ✓ Removed script.js (use assets/js/)
if exist "admin-script.js" del "admin-script.js" && echo   ✓ Removed admin-script.js (use assets/js/)

REM Clean up tests directory
echo.
echo Cleaning tests directory...
if exist "tests\test-*.php" del "tests\test-*.php" && echo   ✓ Removed old test files from tests/
if exist "tests\*.html" del "tests\*.html" && echo   ✓ Removed HTML test files from tests/

REM Remove temporary files
echo.
echo Removing temporary files...
if exist "*.tmp" del "*.tmp" && echo   ✓ Removed temporary files
if exist "*.log" del "*.log" && echo   ✓ Removed log files
if exist "*.bak" del "*.bak" && echo   ✓ Removed backup files
if exist "*~" del "*~" && echo   ✓ Removed editor backup files

REM Remove empty directories
echo.
echo Removing empty directories...
for /d %%i in (temp tmp cache old backup_old) do (
    if exist "%%i" (
        rmdir "%%i" 2>nul && echo   ✓ Removed empty directory: %%i
    )
)

REM Create .gitignore if it doesn't exist
echo.
echo Creating .gitignore file...
if not exist ".gitignore" (
    echo # Personal Finance Manager - Git Ignore File > .gitignore
    echo. >> .gitignore
    echo # Configuration files with sensitive data >> .gitignore
    echo includes/config.php >> .gitignore
    echo .env >> .gitignore
    echo. >> .gitignore
    echo # Logs >> .gitignore
    echo logs/*.log >> .gitignore
    echo *.log >> .gitignore
    echo. >> .gitignore
    echo # Temporary files >> .gitignore
    echo temp/ >> .gitignore
    echo tmp/ >> .gitignore
    echo cache/ >> .gitignore
    echo *.tmp >> .gitignore
    echo. >> .gitignore
    echo # Backup files >> .gitignore
    echo backup/*.sql >> .gitignore
    echo backup/*.zip >> .gitignore
    echo *.backup >> .gitignore
    echo *.bak >> .gitignore
    echo. >> .gitignore
    echo # IDE files >> .gitignore
    echo .vscode/ >> .gitignore
    echo .idea/ >> .gitignore
    echo *.swp >> .gitignore
    echo *.swo >> .gitignore
    echo *~ >> .gitignore
    echo. >> .gitignore
    echo # OS files >> .gitignore
    echo .DS_Store >> .gitignore
    echo Thumbs.db >> .gitignore
    echo desktop.ini >> .gitignore
    echo. >> .gitignore
    echo # Node modules ^(if using npm^) >> .gitignore
    echo node_modules/ >> .gitignore
    echo. >> .gitignore
    echo # Composer vendor ^(if using Composer^) >> .gitignore
    echo vendor/ >> .gitignore
    echo. >> .gitignore
    echo # Database dumps >> .gitignore
    echo *.sql.gz >> .gitignore
    echo dump.sql >> .gitignore
    
    echo   ✓ Created .gitignore file
) else (
    echo   ℹ .gitignore already exists
)

echo.
echo ========================================
echo Cleanup Complete!
echo ========================================
echo.

echo 📁 Current project structure:
echo   ├── 🏠 Root Files ^(index.php, login.php, etc.^)
echo   ├── 📄 pages/ ^(admin.php, utilities^)
echo   ├── 🔧 includes/ ^(config.php, auth.php, db.php^)
echo   ├── 🧩 components/ ^(UI components^)
echo   ├── 🎨 assets/ ^(CSS, JS, images^)
echo   ├── 🗄️ sql/ ^(database files^)
echo   ├── 📚 docs/ ^(documentation^)
echo   ├── 🚀 install/ ^(installation wizard^)
echo   ├── 🧪 tests/ ^(test files^)
echo   ├── 🎨 frontend/ ^(React.js app^)
echo   ├── 🔧 api/ ^(Laravel API^)
echo   └── 📝 logs/ ^(application logs^)
echo.

echo ✅ Removed unwanted files
echo ✅ Organized project structure
echo ✅ Created .gitignore file
echo ✅ Project is now clean and organized
echo.

echo Next steps:
echo   1. Test the application: http://localhost/expense-manager/
echo   2. Run system test: http://localhost/expense-manager/system-test.php
echo   3. Check quick setup: http://localhost/expense-manager/quick-setup.php
echo.

pause
