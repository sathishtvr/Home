<?php
/**
 * Expense Manager Installation Script
 * 
 * This script will guide you through the installation process:
 * 1. Check system requirements
 * 2. Create database and tables
 * 3. Set up configuration
 * 4. Create admin user
 * 5. Import sample data (optional)
 */

session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Installation steps
$steps = [
    1 => 'System Requirements Check',
    2 => 'Database Configuration', 
    3 => 'Database Setup',
    4 => 'Admin User Creation',
    5 => 'Sample Data Import',
    6 => 'Installation Complete'
];

$currentStep = isset($_GET['step']) ? (int)$_GET['step'] : 1;

// Check if already installed
if (file_exists('includes/config.php') && !isset($_GET['force'])) {
    $config = file_get_contents('includes/config.php');
    if (strpos($config, 'DB_HOST') !== false && !isset($_GET['reinstall'])) {
        header('Location: index.php');
        exit;
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Install Expense Manager</title>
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
        }

        .installer {
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 800px;
            margin: 20px;
            overflow: hidden;
        }

        .installer-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .installer-header h1 {
            font-size: 2rem;
            margin-bottom: 10px;
        }

        .installer-header p {
            opacity: 0.9;
        }

        .progress-bar {
            background: rgba(255,255,255,0.2);
            height: 6px;
            border-radius: 3px;
            margin-top: 20px;
            overflow: hidden;
        }

        .progress-fill {
            background: white;
            height: 100%;
            border-radius: 3px;
            transition: width 0.3s ease;
        }

        .steps-nav {
            display: flex;
            justify-content: space-between;
            padding: 20px 30px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }

        .step {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: #64748b;
        }

        .step.active {
            color: #3b82f6;
            font-weight: 600;
        }

        .step.completed {
            color: #22c55e;
        }

        .step-number {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 600;
        }

        .step.active .step-number {
            background: #3b82f6;
            color: white;
        }

        .step.completed .step-number {
            background: #22c55e;
            color: white;
        }

        .installer-content {
            padding: 40px;
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #374151;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.2s;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #3b82f6;
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: #3b82f6;
            color: white;
        }

        .btn-primary:hover {
            background: #2563eb;
        }

        .btn-secondary {
            background: #6b7280;
            color: white;
        }

        .btn-success {
            background: #22c55e;
            color: white;
        }

        .alert {
            padding: 16px;
            border-radius: 8px;
            margin-bottom: 24px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .alert-error {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .alert-warning {
            background: #fffbeb;
            color: #92400e;
            border: 1px solid #fde68a;
        }

        .requirement {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #e5e7eb;
        }

        .requirement:last-child {
            border-bottom: none;
        }

        .requirement-status {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-pass {
            background: #dcfce7;
            color: #166534;
        }

        .status-fail {
            background: #fef2f2;
            color: #991b1b;
        }

        .installer-footer {
            padding: 20px 40px;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .code-block {
            background: #1f2937;
            color: #f9fafb;
            padding: 16px;
            border-radius: 8px;
            font-family: 'Courier New', monospace;
            font-size: 14px;
            overflow-x: auto;
            margin: 16px 0;
        }

        @media (max-width: 768px) {
            .steps-nav {
                flex-direction: column;
                gap: 12px;
            }
            
            .installer-content {
                padding: 20px;
            }
            
            .installer-footer {
                padding: 20px;
                flex-direction: column;
                gap: 16px;
            }
        }
    </style>
</head>
<body>
    <div class="installer">
        <div class="installer-header">
            <h1><i class="fas fa-wallet"></i> Expense Manager</h1>
            <p>Complete Personal Finance Management System</p>
            <div class="progress-bar">
                <div class="progress-fill" style="width: <?php echo ($currentStep / 6) * 100; ?>%"></div>
            </div>
        </div>

        <div class="steps-nav">
            <?php foreach ($steps as $stepNum => $stepName): ?>
            <div class="step <?php echo $stepNum == $currentStep ? 'active' : ($stepNum < $currentStep ? 'completed' : ''); ?>">
                <div class="step-number">
                    <?php if ($stepNum < $currentStep): ?>
                        <i class="fas fa-check"></i>
                    <?php else: ?>
                        <?php echo $stepNum; ?>
                    <?php endif; ?>
                </div>
                <span><?php echo $stepName; ?></span>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="installer-content">
            <?php
            switch ($currentStep) {
                case 1:
                    include 'install/step1-requirements.php';
                    break;
                case 2:
                    include 'install/step2-database.php';
                    break;
                case 3:
                    include 'install/step3-setup.php';
                    break;
                case 4:
                    include 'install/step4-admin.php';
                    break;
                case 5:
                    include 'install/step5-sample.php';
                    break;
                case 6:
                    include 'install/step6-complete.php';
                    break;
                default:
                    echo '<h2>Invalid Step</h2>';
                    echo '<p>Please start from step 1.</p>';
                    echo '<a href="?step=1" class="btn btn-primary">Start Installation</a>';
            }
            ?>
        </div>
    </div>
</body>
</html>
