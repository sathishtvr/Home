<?php
/**
 * Troubleshooting Script for Personal Finance Manager
 * This script helps diagnose and fix common server issues
 */

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Troubleshooting - Personal Finance Manager</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        
        .content {
            padding: 30px;
        }
        
        .check-section {
            margin-bottom: 30px;
            padding: 20px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            background: #f9f9f9;
        }
        
        .check-section h3 {
            color: #333;
            margin-bottom: 15px;
            font-size: 1.3rem;
        }
        
        .status {
            display: flex;
            align-items: center;
            margin: 10px 0;
            padding: 10px;
            border-radius: 5px;
        }
        
        .status.pass {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .status.fail {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .status.warning {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        
        .status-icon {
            margin-right: 10px;
            font-weight: bold;
            font-size: 1.2rem;
        }
        
        .solution {
            background: #e3f2fd;
            border: 1px solid #bbdefb;
            border-radius: 5px;
            padding: 15px;
            margin-top: 10px;
        }
        
        .solution h4 {
            color: #1976d2;
            margin-bottom: 10px;
        }
        
        .code {
            background: #f5f5f5;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 10px;
            font-family: 'Courier New', monospace;
            font-size: 14px;
            margin: 10px 0;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            margin: 10px 10px 10px 0;
            transition: all 0.3s ease;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }
        
        .btn-secondary {
            background: #6c757d;
        }
        
        .quick-links {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            margin-top: 30px;
        }
        
        .quick-link {
            padding: 15px;
            background: white;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .quick-link:hover {
            border-color: #667eea;
            transform: translateY(-2px);
        }
        
        .quick-link a {
            text-decoration: none;
            color: #333;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔧 Troubleshooting</h1>
            <p>Personal Finance Manager - Server Diagnostics</p>
        </div>
        
        <div class="content">
            <!-- PHP Version Check -->
            <div class="check-section">
                <h3>PHP Configuration</h3>
                
                <?php
                $phpVersion = PHP_VERSION;
                $requiredVersion = '7.4.0';
                $phpOk = version_compare($phpVersion, $requiredVersion, '>=');
                ?>
                
                <div class="status <?php echo $phpOk ? 'pass' : 'fail'; ?>">
                    <span class="status-icon"><?php echo $phpOk ? '✓' : '✗'; ?></span>
                    <div>
                        <strong>PHP Version:</strong> <?php echo $phpVersion; ?>
                        <?php if (!$phpOk): ?>
                        <br><small>Required: PHP <?php echo $requiredVersion; ?> or higher</small>
                        <?php endif; ?>
                    </div>
                </div>
                
                <?php
                $extensions = ['pdo', 'pdo_mysql', 'json', 'mbstring', 'openssl'];
                foreach ($extensions as $ext) {
                    $loaded = extension_loaded($ext);
                    echo '<div class="status ' . ($loaded ? 'pass' : 'fail') . '">';
                    echo '<span class="status-icon">' . ($loaded ? '✓' : '✗') . '</span>';
                    echo '<div><strong>' . strtoupper($ext) . ' Extension:</strong> ' . ($loaded ? 'Loaded' : 'Not Loaded') . '</div>';
                    echo '</div>';
                }
                ?>
            </div>
            
            <!-- Server Status Check -->
            <div class="check-section">
                <h3>Server Status</h3>
                
                <div class="status pass">
                    <span class="status-icon">✓</span>
                    <div><strong>Web Server:</strong> Running (You can see this page)</div>
                </div>
                
                <div class="status pass">
                    <span class="status-icon">✓</span>
                    <div><strong>Document Root:</strong> <?php echo $_SERVER['DOCUMENT_ROOT']; ?></div>
                </div>
                
                <div class="status pass">
                    <span class="status-icon">✓</span>
                    <div><strong>Current URL:</strong> <?php echo 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?></div>
                </div>
            </div>
            
            <!-- File Permissions Check -->
            <div class="check-section">
                <h3>File Permissions</h3>
                
                <?php
                $checkPaths = [
                    '.' => 'Application Root',
                    'includes' => 'Includes Directory',
                    'assets' => 'Assets Directory',
                    'logs' => 'Logs Directory (if exists)',
                ];
                
                foreach ($checkPaths as $path => $description) {
                    if (file_exists($path)) {
                        $writable = is_writable($path);
                        echo '<div class="status ' . ($writable ? 'pass' : 'warning') . '">';
                        echo '<span class="status-icon">' . ($writable ? '✓' : '⚠') . '</span>';
                        echo '<div><strong>' . $description . ':</strong> ' . ($writable ? 'Writable' : 'Read-only') . '</div>';
                        echo '</div>';
                    } else {
                        echo '<div class="status warning">';
                        echo '<span class="status-icon">⚠</span>';
                        echo '<div><strong>' . $description . ':</strong> Not found</div>';
                        echo '</div>';
                    }
                }
                ?>
            </div>
            
            <!-- Database Connection Check -->
            <div class="check-section">
                <h3>Database Connection</h3>
                
                <?php
                $configFile = 'includes/config.php';
                if (file_exists($configFile)) {
                    echo '<div class="status pass">';
                    echo '<span class="status-icon">✓</span>';
                    echo '<div><strong>Configuration File:</strong> Found</div>';
                    echo '</div>';
                    
                    try {
                        require_once $configFile;
                        
                        if (defined('DB_HOST') && defined('DB_NAME') && defined('DB_USER')) {
                            try {
                                $pdo = new PDO(
                                    "mysql:host=" . DB_HOST . ";charset=utf8mb4",
                                    DB_USER,
                                    defined('DB_PASS') ? DB_PASS : '',
                                    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
                                );
                                
                                echo '<div class="status pass">';
                                echo '<span class="status-icon">✓</span>';
                                echo '<div><strong>Database Server:</strong> Connected to ' . DB_HOST . '</div>';
                                echo '</div>';
                                
                                // Check if database exists
                                try {
                                    $pdo->exec("USE " . DB_NAME);
                                    echo '<div class="status pass">';
                                    echo '<span class="status-icon">✓</span>';
                                    echo '<div><strong>Database:</strong> ' . DB_NAME . ' exists</div>';
                                    echo '</div>';
                                    
                                    // Check tables
                                    $tables = ['users', 'expenses', 'assets', 'liabilities'];
                                    $existingTables = [];
                                    
                                    foreach ($tables as $table) {
                                        $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
                                        if ($stmt->rowCount() > 0) {
                                            $existingTables[] = $table;
                                        }
                                    }
                                    
                                    if (count($existingTables) > 0) {
                                        echo '<div class="status pass">';
                                        echo '<span class="status-icon">✓</span>';
                                        echo '<div><strong>Database Tables:</strong> ' . implode(', ', $existingTables) . '</div>';
                                        echo '</div>';
                                    } else {
                                        echo '<div class="status warning">';
                                        echo '<span class="status-icon">⚠</span>';
                                        echo '<div><strong>Database Tables:</strong> No tables found - Run installer</div>';
                                        echo '</div>';
                                    }
                                    
                                } catch (PDOException $e) {
                                    echo '<div class="status fail">';
                                    echo '<span class="status-icon">✗</span>';
                                    echo '<div><strong>Database:</strong> ' . DB_NAME . ' does not exist</div>';
                                    echo '</div>';
                                }
                                
                            } catch (PDOException $e) {
                                echo '<div class="status fail">';
                                echo '<span class="status-icon">✗</span>';
                                echo '<div><strong>Database Connection:</strong> Failed - ' . $e->getMessage() . '</div>';
                                echo '</div>';
                            }
                        } else {
                            echo '<div class="status fail">';
                            echo '<span class="status-icon">✗</span>';
                            echo '<div><strong>Database Configuration:</strong> Missing database constants</div>';
                            echo '</div>';
                        }
                        
                    } catch (Exception $e) {
                        echo '<div class="status fail">';
                        echo '<span class="status-icon">✗</span>';
                        echo '<div><strong>Configuration Error:</strong> ' . $e->getMessage() . '</div>';
                        echo '</div>';
                    }
                } else {
                    echo '<div class="status fail">';
                    echo '<span class="status-icon">✗</span>';
                    echo '<div><strong>Configuration File:</strong> Not found</div>';
                    echo '</div>';
                }
                ?>
            </div>
            
            <!-- Common Solutions -->
            <div class="check-section">
                <h3>Common Solutions</h3>
                
                <div class="solution">
                    <h4>🚀 XAMPP Not Running</h4>
                    <p>If you're getting "connection refused" errors:</p>
                    <ol>
                        <li>Open XAMPP Control Panel</li>
                        <li>Start Apache and MySQL services</li>
                        <li>Check that Apache is running on port 80</li>
                        <li>Check that MySQL is running on port 3306</li>
                    </ol>
                    <div class="code">
                        Alternative: Run start-server.bat in the application folder
                    </div>
                </div>
                
                <div class="solution">
                    <h4>🔧 Port Conflicts</h4>
                    <p>If ports 80 or 3306 are already in use:</p>
                    <ol>
                        <li>Change Apache port in XAMPP config (httpd.conf)</li>
                        <li>Change MySQL port in XAMPP config (my.ini)</li>
                        <li>Or stop conflicting services (Skype, IIS, etc.)</li>
                    </ol>
                </div>
                
                <div class="solution">
                    <h4>📁 File Path Issues</h4>
                    <p>Make sure the application is in the correct location:</p>
                    <div class="code">
                        C:\xampp\htdocs\expense-manager\
                    </div>
                    <p>Access via: <strong>http://localhost/expense-manager/</strong></p>
                </div>
                
                <div class="solution">
                    <h4>🗄️ Database Setup</h4>
                    <p>If database is not configured:</p>
                    <ol>
                        <li>Run the installation wizard</li>
                        <li>Or manually create database and import SQL file</li>
                        <li>Update includes/config.php with database credentials</li>
                    </ol>
                </div>
            </div>
            
            <!-- Quick Links -->
            <div class="quick-links">
                <div class="quick-link">
                    <a href="quick-setup.php">
                        <h4>🚀 Quick Setup</h4>
                        <p>Smart setup wizard</p>
                    </a>
                </div>
                
                <div class="quick-link">
                    <a href="install.php">
                        <h4>⚙️ Full Installer</h4>
                        <p>Complete installation</p>
                    </a>
                </div>
                
                <div class="quick-link">
                    <a href="system-test.php">
                        <h4>🧪 System Test</h4>
                        <p>Comprehensive testing</p>
                    </a>
                </div>
                
                <div class="quick-link">
                    <a href="index-new.php">
                        <h4>📊 Dashboard</h4>
                        <p>Main application</p>
                    </a>
                </div>
            </div>
            
            <div style="margin-top: 30px; text-align: center;">
                <a href="javascript:location.reload()" class="btn">🔄 Refresh Diagnostics</a>
                <a href="http://localhost/phpmyadmin" class="btn btn-secondary" target="_blank">📊 phpMyAdmin</a>
            </div>
        </div>
    </div>
</body>
</html>
