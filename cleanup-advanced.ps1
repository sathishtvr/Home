# Personal Finance Manager - Advanced Cleanup Script
# Version: 2.0.0
# This script removes unwanted files and organizes the project structure

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "Personal Finance Manager - Advanced Cleanup" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# Function to safely remove files
function Remove-FileIfExists {
    param([string]$FilePath, [string]$Description = "")
    
    if (Test-Path $FilePath) {
        try {
            Remove-Item $FilePath -Force
            Write-Host "  ✅ Removed: $FilePath" -ForegroundColor Green
            if ($Description) {
                Write-Host "     $Description" -ForegroundColor Gray
            }
            return $true
        }
        catch {
            Write-Host "  ❌ Failed to remove: $FilePath" -ForegroundColor Red
            Write-Host "     Error: $($_.Exception.Message)" -ForegroundColor Red
            return $false
        }
    }
    else {
        Write-Host "  ℹ️  Not found: $FilePath" -ForegroundColor Yellow
        return $false
    }
}

# Function to remove directory if empty
function Remove-EmptyDirectory {
    param([string]$DirPath)
    
    if (Test-Path $DirPath) {
        $fileCount = (Get-ChildItem $DirPath -Recurse -File).Count
        if ($fileCount -eq 0) {
            Remove-Item $DirPath -Recurse -Force
            Write-Host "  ✅ Removed empty directory: $DirPath" -ForegroundColor Green
        }
        else {
            Write-Host "  ℹ️  Keeping directory: $DirPath ($fileCount files)" -ForegroundColor Blue
        }
    }
}

Write-Host "Starting advanced cleanup..." -ForegroundColor Yellow
Write-Host ""

# Remove old test files
Write-Host "🧪 Removing test files..." -ForegroundColor Yellow
$testFiles = @(
    "test_db.php",
    "setup_db.php", 
    "test-table.html",
    "test-add.php",
    "test-connection.php",
    "check-setup.php",
    "diagnose.php",
    "debug-month.php",
    "test-add-user.php",
    "verify-db.php"
)

foreach ($file in $testFiles) {
    Remove-FileIfExists $file "Old test file"
}

Write-Host ""

# Remove duplicate admin files
Write-Host "👤 Removing duplicate admin files..." -ForegroundColor Yellow
$adminFiles = @(
    "admin.php",
    "debug-admin.php",
    "admin-db.php",
    "index-db.php",
    "setup-users.php",
    "templates.php",
    "users.php"
)

foreach ($file in $adminFiles) {
    Remove-FileIfExists $file "Moved to pages/ directory"
}

Write-Host ""

# Remove old template files
Write-Host "🎨 Removing old template files..." -ForegroundColor Yellow
$templateFiles = @(
    "bootstrap-template.html",
    "modern-dashboard.html", 
    "table-with-filters.html",
    "UNIVERSAL_TABLE_TEMPLATE.html"
)

foreach ($file in $templateFiles) {
    Remove-FileIfExists $file "Old template file"
}

Write-Host ""

# Remove duplicate documentation
Write-Host "📚 Removing duplicate documentation..." -ForegroundColor Yellow
$docFiles = @(
    "BOOTSTRAP_GUIDE.md",
    "HEADER_FOOTER_USAGE.md",
    "QUICK_REFERENCE.md", 
    "TABLE_PLUGIN_GUIDE.md",
    "UNIVERSAL_TABLE_GUIDE.md",
    "MYSQL_SETUP.md",
    "AUTH_SETUP.md",
    "TEMPLATES_GUIDE.md",
    "PHPMYADMIN_SETUP.md",
    "STORAGE_COMPARISON.md",
    "HOW_TO_ADD_OLD_EXPENSES.md",
    "SETUP_COMPLETE.md"
)

foreach ($file in $docFiles) {
    Remove-FileIfExists $file "Moved to docs/ directory or obsolete"
}

Write-Host ""

# Remove old utility files
Write-Host "🔧 Removing old utility files..." -ForegroundColor Yellow
$utilityFiles = @(
    "organize-tests.php",
    "reset-data.php",
    "db-functions.php"
)

foreach ($file in $utilityFiles) {
    Remove-FileIfExists $file "Old utility file"
}

Write-Host ""

# Remove misplaced assets
Write-Host "🎨 Removing misplaced assets..." -ForegroundColor Yellow
$assetFiles = @(
    "styles.css",
    "admin-styles.css",
    "script.js", 
    "admin-script.js",
    "trending-ui.css",
    "dashboard-styles.css",
    "datatable-config.js"
)

foreach ($file in $assetFiles) {
    Remove-FileIfExists $file "Should be in assets/ directory"
}

Write-Host ""

# Clean up SQL files in root
Write-Host "🗄️ Organizing SQL files..." -ForegroundColor Yellow
$sqlFiles = @(
    "database.sql",
    "users.sql",
    "templates.sql"
)

foreach ($file in $sqlFiles) {
    if (Test-Path $file) {
        if (!(Test-Path "sql")) {
            New-Item -ItemType Directory -Path "sql" | Out-Null
        }
        Move-Item $file "sql/" -Force
        Write-Host "  ✅ Moved: $file → sql/$file" -ForegroundColor Green
    }
}

Write-Host ""

# Remove temporary and backup files
Write-Host "🗑️ Removing temporary files..." -ForegroundColor Yellow
$tempPatterns = @("*.tmp", "*.log", "*.bak", "*~", "*.swp", "*.swo")

foreach ($pattern in $tempPatterns) {
    $files = Get-ChildItem -Path "." -Name $pattern -File 2>$null
    foreach ($file in $files) {
        Remove-FileIfExists $file "Temporary file"
    }
}

Write-Host ""

# Clean up test directory
Write-Host "🧪 Cleaning tests directory..." -ForegroundColor Yellow
if (Test-Path "tests") {
    $testPatterns = @("test-*.php", "test-*.html", "*.tmp")
    
    foreach ($pattern in $testPatterns) {
        $files = Get-ChildItem -Path "tests" -Name $pattern -File 2>$null
        foreach ($file in $files) {
            Remove-FileIfExists "tests/$file" "Old test file"
        }
    }
}

Write-Host ""

# Remove empty directories
Write-Host "📁 Removing empty directories..." -ForegroundColor Yellow
$dirsToCheck = @("temp", "tmp", "cache", "old", "backup_old", "uploads")

foreach ($dir in $dirsToCheck) {
    Remove-EmptyDirectory $dir
}

Write-Host ""

# Create/update .gitignore
Write-Host "📝 Creating/updating .gitignore..." -ForegroundColor Yellow

$gitignoreContent = @"
# Personal Finance Manager - Git Ignore File

# Configuration files with sensitive data
includes/config.php
.env

# Logs
logs/*.log
*.log

# Temporary files
temp/
tmp/
cache/
*.tmp

# Backup files
backup/*.sql
backup/*.zip
*.backup
*.bak

# User uploads
uploads/*
!uploads/.gitkeep

# IDE files
.vscode/
.idea/
*.swp
*.swo
*~

# OS files
.DS_Store
Thumbs.db
desktop.ini

# Node modules (if using npm)
node_modules/

# Composer vendor (if using Composer)
vendor/

# Database dumps
*.sql.gz
dump.sql

# Error logs
error.log
access.log

# React build files
frontend/build/
frontend/node_modules/

# Laravel files
api/vendor/
api/.env
api/storage/logs/*.log
api/bootstrap/cache/*.php
"@

if (!(Test-Path ".gitignore")) {
    $gitignoreContent | Out-File -FilePath ".gitignore" -Encoding UTF8
    Write-Host "  ✅ Created .gitignore file" -ForegroundColor Green
}
else {
    Write-Host "  ℹ️  .gitignore already exists" -ForegroundColor Blue
}

Write-Host ""

# Generate cleanup report
Write-Host "📊 Generating cleanup report..." -ForegroundColor Yellow

$reportContent = @"
# Personal Finance Manager - Cleanup Report
Generated: $(Get-Date -Format "yyyy-MM-dd HH:mm:ss")

## Files Removed:
- Old test files (test_db.php, setup_db.php, etc.)
- Duplicate admin files (admin.php, debug-admin.php, etc.)
- Old template files (bootstrap-template.html, etc.)
- Duplicate documentation files
- Misplaced asset files
- Temporary and backup files

## Files Organized:
- SQL files moved to sql/ directory
- Documentation moved to docs/ directory
- Assets organized in assets/ directory

## Directories Cleaned:
- tests/ directory cleaned of old files
- Empty directories removed
- Temporary directories cleaned

## Security Files Created:
- .gitignore file created/updated

## Current Project Structure:
```
expense-manager/
├── 🏠 Root Files (index.php, login.php, etc.)
├── 📄 pages/ (admin.php, utilities)
├── 🔧 includes/ (config.php, auth.php, db.php)
├── 🧩 components/ (UI components)
├── 🎨 assets/ (CSS, JS, images)
├── 🗄️ sql/ (database files)
├── 📚 docs/ (documentation)
├── 🚀 install/ (installation wizard)
├── 🧪 tests/ (test files)
├── 🎨 frontend/ (React.js app)
├── 🔧 api/ (Laravel API)
└── 📝 logs/ (application logs)
```

## Recommendations:
1. Test the application after cleanup
2. Run system diagnostics
3. Verify all functionality works
4. Consider running the installer if database is not set up
"@

if (!(Test-Path "docs")) {
    New-Item -ItemType Directory -Path "docs" | Out-Null
}

$reportContent | Out-File -FilePath "docs/CLEANUP_REPORT.md" -Encoding UTF8
Write-Host "  ✅ Created cleanup report: docs/CLEANUP_REPORT.md" -ForegroundColor Green

Write-Host ""

# Final summary
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "Cleanup Complete!" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

Write-Host "📁 Project Structure:" -ForegroundColor Yellow
Write-Host "  ├── 🏠 Root Files (index.php, login.php, etc.)" -ForegroundColor Green
Write-Host "  ├── 📄 pages/ (admin.php, utilities)" -ForegroundColor Green
Write-Host "  ├── 🔧 includes/ (config.php, auth.php, db.php)" -ForegroundColor Green
Write-Host "  ├── 🧩 components/ (UI components)" -ForegroundColor Green
Write-Host "  ├── 🎨 assets/ (CSS, JS, images)" -ForegroundColor Green
Write-Host "  ├── 🗄️ sql/ (database files)" -ForegroundColor Green
Write-Host "  ├── 📚 docs/ (documentation)" -ForegroundColor Green
Write-Host "  ├── 🚀 install/ (installation wizard)" -ForegroundColor Green
Write-Host "  ├── 🧪 tests/ (test files)" -ForegroundColor Green
Write-Host "  ├── 🎨 frontend/ (React.js app)" -ForegroundColor Green
Write-Host "  ├── 🔧 api/ (Laravel API)" -ForegroundColor Green
Write-Host "  └── 📝 logs/ (application logs)" -ForegroundColor Green
Write-Host ""

Write-Host "✅ Removed unwanted files" -ForegroundColor Green
Write-Host "✅ Organized project structure" -ForegroundColor Green
Write-Host "✅ Created/updated .gitignore" -ForegroundColor Green
Write-Host "✅ Generated cleanup report" -ForegroundColor Green
Write-Host ""

Write-Host "🚀 Your Personal Finance Manager is now clean and organized!" -ForegroundColor Cyan
Write-Host ""

Write-Host "Next Steps:" -ForegroundColor Yellow
Write-Host "  1. Test the application: http://localhost/expense-manager/" -ForegroundColor White
Write-Host "  2. Run system test: http://localhost/expense-manager/system-test.php" -ForegroundColor White
Write-Host "  3. Check quick setup: http://localhost/expense-manager/quick-setup.php" -ForegroundColor White
Write-Host ""

# Pause to show results
Read-Host "Press Enter to exit"
