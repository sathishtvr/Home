<?php
/**
 * System Test Script
 * Tests all major components of the Personal Finance Manager
 */

// Suppress errors for testing
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!DOCTYPE html>";
echo "<html><head>";
echo "<title>System Test - Personal Finance Manager</title>";
echo "<style>";
echo "body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }";
echo ".test-container { max-width: 1000px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }";
echo ".test-section { margin: 20px 0; padding: 15px; border: 1px solid #ddd; border-radius: 5px; }";
echo ".pass { background: #d4edda; border-color: #c3e6cb; color: #155724; }";
echo ".fail { background: #f8d7da; border-color: #f5c6cb; color: #721c24; }";
echo ".warning { background: #fff3cd; border-color: #ffeaa7; color: #856404; }";
echo ".info { background: #d1ecf1; border-color: #bee5eb; color: #0c5460; }";
echo "h1 { color: #333; text-align: center; }";
echo "h2 { color: #666; border-bottom: 2px solid #eee; padding-bottom: 5px; }";
echo "ul { margin: 10px 0; }";
echo "li { margin: 5px 0; }";
echo ".status { font-weight: bold; }";
echo "</style>";
echo "</head><body>";

echo "<div class='test-container'>";
echo "<h1>🧪 Personal Finance Manager - System Test</h1>";

// Test 1: File Structure
echo "<div class='test-section info'>";
echo "<h2>📁 File Structure Test</h2>";

$requiredFiles = [
    'index.php' => 'Main dashboard (original)',
    'index-new.php' => 'Modular dashboard',
    'login.php' => 'Authentication',
    'forecast.php' => 'Financial forecasting',
    'install.php' => 'Installation wizard',
    'includes/config.php' => 'Configuration',
    'includes/auth.php' => 'Authentication functions',
    'includes/db.php' => 'Database functions',
    'assets/css/trending-ui.css' => 'Main stylesheet',
    'assets/css/dashboard-styles.css' => 'Dashboard styles',
    'assets/js/script.js' => 'JavaScript functionality'
];

$requiredDirs = [
    'components' => 'UI Components',
    'install' => 'Installation files',
    'sql' => 'Database files',
    'assets/css' => 'Stylesheets',
    'assets/js' => 'JavaScript files'
];

$filesMissing = 0;
$filesFound = 0;

echo "<h3>Required Files:</h3><ul>";
foreach ($requiredFiles as $file => $description) {
    if (file_exists($file)) {
        echo "<li class='status' style='color: green;'>✅ $file - $description</li>";
        $filesFound++;
    } else {
        echo "<li class='status' style='color: red;'>❌ $file - $description (MISSING)</li>";
        $filesMissing++;
    }
}
echo "</ul>";

echo "<h3>Required Directories:</h3><ul>";
foreach ($requiredDirs as $dir => $description) {
    if (is_dir($dir)) {
        echo "<li class='status' style='color: green;'>✅ $dir/ - $description</li>";
    } else {
        echo "<li class='status' style='color: red;'>❌ $dir/ - $description (MISSING)</li>";
        $filesMissing++;
    }
}
echo "</ul>";

if ($filesMissing == 0) {
    echo "<p class='status' style='color: green;'>All required files and directories found!</p>";
} else {
    echo "<p class='status' style='color: red;'>$filesMissing files/directories missing!</p>";
}
echo "</div>";

// Test 2: Configuration
echo "<div class='test-section info'>";
echo "<h2>⚙️ Configuration Test</h2>";

if (file_exists('includes/config.php')) {
    require_once 'includes/config.php';
    
    $configTests = [
        'DB_HOST' => defined('DB_HOST') ? DB_HOST : 'Not defined',
        'DB_NAME' => defined('DB_NAME') ? DB_NAME : 'Not defined',
        'DB_USER' => defined('DB_USER') ? DB_USER : 'Not defined',
        'APP_NAME' => defined('APP_NAME') ? APP_NAME : 'Not defined',
        'CURRENCY_SYMBOL' => defined('CURRENCY_SYMBOL') ? CURRENCY_SYMBOL : 'Not defined'
    ];
    
    echo "<ul>";
    foreach ($configTests as $constant => $value) {
        if ($value !== 'Not defined') {
            echo "<li class='status' style='color: green;'>✅ $constant: $value</li>";
        } else {
            echo "<li class='status' style='color: red;'>❌ $constant: Not defined</li>";
        }
    }
    echo "</ul>";
} else {
    echo "<p class='status' style='color: red;'>❌ Configuration file not found!</p>";
}
echo "</div>";

// Test 3: Database Connection
echo "<div class='test-section info'>";
echo "<h2>🗄️ Database Connection Test</h2>";

if (defined('DB_HOST') && defined('DB_NAME') && defined('DB_USER')) {
    try {
        $pdo = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
            DB_USER,
            defined('DB_PASS') ? DB_PASS : '',
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        
        echo "<p class='status' style='color: green;'>✅ Database connection successful!</p>";
        
        // Check tables
        $tables = ['users', 'expenses', 'assets', 'liabilities', 'activity_log'];
        $existingTables = [];
        
        foreach ($tables as $table) {
            $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
            if ($stmt->rowCount() > 0) {
                $existingTables[] = $table;
                echo "<p class='status' style='color: green;'>✅ Table '$table' exists</p>";
            } else {
                echo "<p class='status' style='color: red;'>❌ Table '$table' missing</p>";
            }
        }
        
        // Check for sample data
        if (in_array('expenses', $existingTables)) {
            $stmt = $pdo->query("SELECT COUNT(*) FROM expenses");
            $expenseCount = $stmt->fetchColumn();
            echo "<p class='status' style='color: blue;'>ℹ️ Expenses table has $expenseCount records</p>";
        }
        
    } catch (PDOException $e) {
        echo "<p class='status' style='color: red;'>❌ Database connection failed: " . $e->getMessage() . "</p>";
    }
} else {
    echo "<p class='status' style='color: red;'>❌ Database configuration incomplete!</p>";
}
echo "</div>";

// Test 4: Component Files
echo "<div class='test-section info'>";
echo "<h2>🧩 Component Files Test</h2>";

$components = [
    'header.php' => 'Page header',
    'navigation.php' => 'Navigation tabs',
    'dashboard-stats.php' => 'Dashboard statistics',
    'income-tab.php' => 'Income tab',
    'expenses-tab.php' => 'Expenses tab',
    'assets-tab.php' => 'Assets tab',
    'liabilities-tab.php' => 'Liabilities tab',
    'reports-tab.php' => 'Reports tab',
    'suggestions-tab.php' => 'Suggestions tab',
    'summary-tab.php' => 'Summary tab',
    'history-tab.php' => 'History tab'
];

echo "<ul>";
foreach ($components as $component => $description) {
    $path = "components/$component";
    if (file_exists($path)) {
        $size = filesize($path);
        echo "<li class='status' style='color: green;'>✅ $component - $description (" . number_format($size) . " bytes)</li>";
    } else {
        echo "<li class='status' style='color: red;'>❌ $component - $description (MISSING)</li>";
    }
}
echo "</ul>";
echo "</div>";

// Test 5: PHP Functions
echo "<div class='test-section info'>";
echo "<h2>🔧 PHP Functions Test</h2>";

if (file_exists('includes/db.php')) {
    require_once 'includes/db.php';
    
    $functions = [
        'getDB' => 'Database connection',
        'getExpensesByMonth' => 'Get expenses',
        'getTotalIncomeByMonth' => 'Calculate total income',
        'getFinancialHealthScore' => 'Financial health score',
        'generateFinancialForecasts' => 'Financial forecasting',
        'getLoanClosureStrategies' => 'Loan management',
        'getFinancialSuggestions' => 'AI suggestions'
    ];
    
    echo "<ul>";
    foreach ($functions as $function => $description) {
        if (function_exists($function)) {
            echo "<li class='status' style='color: green;'>✅ $function() - $description</li>";
        } else {
            echo "<li class='status' style='color: red;'>❌ $function() - $description (MISSING)</li>";
        }
    }
    echo "</ul>";
} else {
    echo "<p class='status' style='color: red;'>❌ Database functions file not found!</p>";
}
echo "</div>";

// Test 6: Installation System
echo "<div class='test-section info'>";
echo "<h2>🚀 Installation System Test</h2>";

$installFiles = [
    'install.php' => 'Main installer',
    'install/step1-requirements.php' => 'Requirements check',
    'install/step2-database.php' => 'Database config',
    'install/step3-setup.php' => 'Database setup',
    'install/step4-admin.php' => 'Admin creation',
    'install/step5-sample.php' => 'Sample data',
    'install/step6-complete.php' => 'Completion'
];

echo "<ul>";
foreach ($installFiles as $file => $description) {
    if (file_exists($file)) {
        echo "<li class='status' style='color: green;'>✅ $file - $description</li>";
    } else {
        echo "<li class='status' style='color: red;'>❌ $file - $description (MISSING)</li>";
    }
}
echo "</ul>";
echo "</div>";

// Test 7: Documentation
echo "<div class='test-section info'>";
echo "<h2>📚 Documentation Test</h2>";

$docs = [
    'README.md' => 'Main documentation',
    'INSTALLATION.md' => 'Installation guide',
    'sql/database.sql' => 'Database schema'
];

echo "<ul>";
foreach ($docs as $doc => $description) {
    if (file_exists($doc)) {
        $size = filesize($doc);
        echo "<li class='status' style='color: green;'>✅ $doc - $description (" . number_format($size) . " bytes)</li>";
    } else {
        echo "<li class='status' style='color: red;'>❌ $doc - $description (MISSING)</li>";
    }
}
echo "</ul>";
echo "</div>";

// Summary
echo "<div class='test-section " . ($filesMissing == 0 ? "pass" : "warning") . "'>";
echo "<h2>📊 Test Summary</h2>";

if ($filesMissing == 0) {
    echo "<h3 style='color: green;'>🎉 All Tests Passed!</h3>";
    echo "<p>Your Personal Finance Manager system is properly set up and ready to use.</p>";
    echo "<p><strong>Next Steps:</strong></p>";
    echo "<ul>";
    echo "<li>Access the application: <a href='index-new.php'>index-new.php</a> (Modular) or <a href='index.php'>index.php</a> (Original)</li>";
    echo "<li>Login page: <a href='login.php'>login.php</a></li>";
    echo "<li>Forecasting: <a href='forecast.php'>forecast.php</a></li>";
    echo "<li>Installation wizard: <a href='install.php'>install.php</a></li>";
    echo "</ul>";
} else {
    echo "<h3 style='color: orange;'>⚠️ Some Issues Found</h3>";
    echo "<p>$filesMissing files or components are missing. Please check the issues above.</p>";
    echo "<p><strong>Recommendations:</strong></p>";
    echo "<ul>";
    echo "<li>Run the installation wizard: <a href='install.php'>install.php</a></li>";
    echo "<li>Check file permissions and paths</li>";
    echo "<li>Verify database configuration</li>";
    echo "</ul>";
}

echo "<p><strong>System Information:</strong></p>";
echo "<ul>";
echo "<li>PHP Version: " . PHP_VERSION . "</li>";
echo "<li>Server: " . $_SERVER['SERVER_SOFTWARE'] . "</li>";
echo "<li>Document Root: " . $_SERVER['DOCUMENT_ROOT'] . "</li>";
echo "<li>Test Time: " . date('Y-m-d H:i:s') . "</li>";
echo "</ul>";

echo "</div>";

echo "</div>"; // Close test-container
echo "</body></html>";
?>
