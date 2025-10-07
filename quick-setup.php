<?php
/**
 * Quick Setup Script for Personal Finance Manager
 * 
 * This script helps users quickly set up the application
 * by checking requirements and guiding them to the right setup method
 */

// Check if already configured
$isConfigured = file_exists('includes/config.php') && filesize('includes/config.php') > 100;
$hasDatabase = false;

if ($isConfigured) {
    try {
        require_once 'includes/config.php';
        $pdo = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
            DB_USER,
            defined('DB_PASS') ? DB_PASS : '',
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        $hasDatabase = true;
    } catch (Exception $e) {
        $hasDatabase = false;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quick Setup - Personal Finance Manager</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .setup-container {
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 800px;
            overflow: hidden;
        }

        .setup-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px;
            text-align: center;
        }

        .setup-header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        .setup-header p {
            opacity: 0.9;
            font-size: 1.1rem;
        }

        .setup-content {
            padding: 40px;
        }

        .status-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 24px;
        }

        .status-card.success {
            background: #f0fdf4;
            border-color: #bbf7d0;
        }

        .status-card.warning {
            background: #fffbeb;
            border-color: #fde68a;
        }

        .status-card.error {
            background: #fef2f2;
            border-color: #fecaca;
        }

        .status-icon {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
            font-size: 24px;
        }

        .status-card.success .status-icon {
            background: #dcfce7;
            color: #16a34a;
        }

        .status-card.warning .status-icon {
            background: #fef3c7;
            color: #d97706;
        }

        .status-card.error .status-icon {
            background: #fee2e2;
            color: #dc2626;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 16px;
        }

        .btn-primary {
            background: #3b82f6;
            color: white;
        }

        .btn-primary:hover {
            background: #2563eb;
            text-decoration: none;
            color: white;
        }

        .btn-success {
            background: #22c55e;
            color: white;
        }

        .btn-success:hover {
            background: #16a34a;
            text-decoration: none;
            color: white;
        }

        .btn-warning {
            background: #f59e0b;
            color: white;
        }

        .btn-secondary {
            background: #6b7280;
            color: white;
        }

        .setup-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin: 24px 0;
        }

        .option-card {
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            padding: 24px;
            text-align: center;
            transition: all 0.2s;
        }

        .option-card:hover {
            border-color: #3b82f6;
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
        }

        .option-icon {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            font-size: 28px;
        }

        .requirements {
            background: #f8fafc;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }

        .requirement {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 0;
        }

        .req-pass { color: #22c55e; }
        .req-fail { color: #ef4444; }
        .req-warn { color: #f59e0b; }

        @media (max-width: 768px) {
            .setup-header h1 {
                font-size: 2rem;
            }
            
            .setup-content {
                padding: 20px;
            }
            
            .setup-options {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="setup-container">
        <div class="setup-header">
            <h1><i class="fas fa-wallet"></i> Personal Finance Manager</h1>
            <p>Complete Financial Management with AI-Powered Insights</p>
        </div>

        <div class="setup-content">
            <?php if ($isConfigured && $hasDatabase): ?>
            <!-- Already Configured -->
            <div class="status-card success">
                <div class="status-icon">
                    <i class="fas fa-check"></i>
                </div>
                <h2>🎉 System Ready!</h2>
                <p>Your Personal Finance Manager is already configured and ready to use.</p>
                <div style="margin-top: 20px;">
                    <a href="index-new.php" class="btn btn-success">
                        <i class="fas fa-rocket"></i> Launch Application
                    </a>
                    <a href="login.php" class="btn btn-primary">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                    <a href="forecast.php" class="btn btn-secondary">
                        <i class="fas fa-crystal-ball"></i> Forecasting
                    </a>
                </div>
            </div>

            <?php elseif ($isConfigured && !$hasDatabase): ?>
            <!-- Config exists but database issue -->
            <div class="status-card warning">
                <div class="status-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <h2>⚠️ Database Issue</h2>
                <p>Configuration file exists but database connection failed. Please check your database settings.</p>
                <div style="margin-top: 20px;">
                    <a href="install.php?step=2" class="btn btn-warning">
                        <i class="fas fa-database"></i> Fix Database
                    </a>
                    <a href="system-test.php" class="btn btn-secondary">
                        <i class="fas fa-bug"></i> Run Tests
                    </a>
                </div>
            </div>

            <?php else: ?>
            <!-- Not configured -->
            <div class="status-card error">
                <div class="status-icon">
                    <i class="fas fa-cog"></i>
                </div>
                <h2>🚀 Setup Required</h2>
                <p>Welcome! Your Personal Finance Manager needs to be set up. Choose your preferred installation method below.</p>
            </div>

            <!-- System Requirements Check -->
            <div class="requirements">
                <h3><i class="fas fa-clipboard-check"></i> System Requirements</h3>
                <?php
                $requirements = [
                    'PHP Version' => [
                        'check' => version_compare(PHP_VERSION, '7.4.0', '>='),
                        'current' => PHP_VERSION,
                        'required' => '7.4.0+'
                    ],
                    'PDO Extension' => [
                        'check' => extension_loaded('pdo'),
                        'current' => extension_loaded('pdo') ? 'Enabled' : 'Disabled',
                        'required' => 'Enabled'
                    ],
                    'PDO MySQL' => [
                        'check' => extension_loaded('pdo_mysql'),
                        'current' => extension_loaded('pdo_mysql') ? 'Enabled' : 'Disabled',
                        'required' => 'Enabled'
                    ],
                    'JSON Extension' => [
                        'check' => extension_loaded('json'),
                        'current' => extension_loaded('json') ? 'Enabled' : 'Disabled',
                        'required' => 'Enabled'
                    ],
                    'File Permissions' => [
                        'check' => is_writable('.'),
                        'current' => is_writable('.') ? 'Writable' : 'Not Writable',
                        'required' => 'Writable'
                    ]
                ];

                $allPass = true;
                foreach ($requirements as $name => $req) {
                    $class = $req['check'] ? 'req-pass' : 'req-fail';
                    $icon = $req['check'] ? 'fa-check' : 'fa-times';
                    if (!$req['check']) $allPass = false;
                    
                    echo "<div class='requirement'>";
                    echo "<i class='fas $icon $class'></i>";
                    echo "<strong>$name:</strong> {$req['current']} (Required: {$req['required']})";
                    echo "</div>";
                }
                ?>
            </div>

            <!-- Setup Options -->
            <div class="setup-options">
                <div class="option-card">
                    <div class="option-icon">
                        <i class="fas fa-magic"></i>
                    </div>
                    <h3>Automatic Setup</h3>
                    <p>Easy web-based installer with step-by-step guidance. Recommended for beginners.</p>
                    <div style="margin-top: 16px;">
                        <?php if ($allPass): ?>
                        <a href="install.php" class="btn btn-primary">
                            <i class="fas fa-rocket"></i> Start Installer
                        </a>
                        <?php else: ?>
                        <span class="btn btn-secondary" style="opacity: 0.5; cursor: not-allowed;">
                            <i class="fas fa-times"></i> Requirements Not Met
                        </span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="option-card">
                    <div class="option-icon">
                        <i class="fas fa-code"></i>
                    </div>
                    <h3>Manual Setup</h3>
                    <p>Follow detailed installation guide for custom configurations and advanced users.</p>
                    <div style="margin-top: 16px;">
                        <a href="INSTALLATION.md" class="btn btn-secondary" target="_blank">
                            <i class="fas fa-book"></i> View Guide
                        </a>
                    </div>
                </div>

                <div class="option-card">
                    <div class="option-icon">
                        <i class="fas fa-bug"></i>
                    </div>
                    <h3>System Test</h3>
                    <p>Run comprehensive tests to check system status and troubleshoot issues.</p>
                    <div style="margin-top: 16px;">
                        <a href="system-test.php" class="btn btn-warning">
                            <i class="fas fa-stethoscope"></i> Run Tests
                        </a>
                    </div>
                </div>
            </div>

            <?php endif; ?>

            <!-- Additional Resources -->
            <div style="background: #f1f5f9; border-radius: 8px; padding: 20px; margin-top: 24px;">
                <h3><i class="fas fa-info-circle"></i> Need Help?</h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-top: 16px;">
                    <div>
                        <strong>📚 Documentation</strong><br>
                        <a href="README.md" target="_blank">README.md</a> - Complete overview<br>
                        <a href="INSTALLATION.md" target="_blank">INSTALLATION.md</a> - Setup guide
                    </div>
                    <div>
                        <strong>🔧 Tools</strong><br>
                        <a href="system-test.php">System Test</a> - Check status<br>
                        <a href="install.php">Web Installer</a> - Guided setup
                    </div>
                    <div>
                        <strong>💡 Features</strong><br>
                        • AI-powered financial insights<br>
                        • 12-month forecasting<br>
                        • Loan management tools<br>
                        • Goal-based planning
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
