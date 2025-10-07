<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
require_once 'includes/db.php';

// Require login
requireLogin();

$currentUser = getCurrentUser();

// Get forecast data
$historicalData = getHistoricalData(12);
$financialForecasts = generateFinancialForecasts(12);
$categoryForecasts = getCategoryForecasts(6);
$financialAlerts = generateFinancialAlerts();

// Get investment projections
$currentIncome = getTotalIncomeByMonth(date('Y-m'));
$monthlyInvestment = $currentIncome * 0.2; // Assuming 20% investment
$investmentProjections = getInvestmentProjections(0, $monthlyInvestment, 20, 12);
$scenarioAnalysis = getScenarioAnalysis($monthlyInvestment, 10);

// Goal predictions
$goalPredictions = [
    'education' => predictGoalAchievement(2000000, 0, 15000, 8), // 20L for education
    'retirement' => predictGoalAchievement(10000000, 0, 25000, 12), // 1Cr for retirement
    'home' => predictGoalAchievement(1500000, 0, 20000, 8) // 15L for home down payment
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Financial Forecast & Predictions - <?php echo APP_NAME; ?></title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- DataTables CSS (No Bootstrap) -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Trending UI CSS -->
    <link rel="stylesheet" href="assets/css/trending-ui.css">
    
    <!-- Custom Styles -->
    <link rel="stylesheet" href="assets/css/dashboard-styles.css">
    
    <style>
        /* Forecast Page Specific Styles */
        .forecast-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }

        .forecast-header {
            text-align: center;
            margin-bottom: 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px 20px;
            border-radius: 16px;
        }

        .forecast-header h1 {
            font-size: 2.5rem;
            margin: 0 0 10px 0;
            font-weight: 700;
        }

        .forecast-header p {
            font-size: 1.1rem;
            opacity: 0.9;
            margin: 0;
        }

        .alerts-section {
            margin-bottom: 30px;
        }

        .alert-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 16px;
            border-left: 4px solid;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .alert-card.critical {
            border-left-color: #ef4444;
            background: #fef2f2;
        }

        .alert-card.warning {
            border-left-color: #f59e0b;
            background: #fffbeb;
        }

        .alert-card.info {
            border-left-color: #3b82f6;
            background: #eff6ff;
        }

        .forecast-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 24px;
            margin-bottom: 40px;
        }

        .forecast-card {
            background: white;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.1);
            border: 1px solid #e5e7eb;
        }

        .forecast-card h3 {
            color: #1f2937;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .chart-container {
            position: relative;
            height: 300px;
            margin: 20px 0;
        }

        .prediction-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .prediction-table th,
        .prediction-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }

        .prediction-table th {
            background: #f9fafb;
            font-weight: 600;
            color: #374151;
        }

        .confidence-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }

        .confidence-high {
            background: #dcfce7;
            color: #166534;
        }

        .confidence-medium {
            background: #fef3c7;
            color: #92400e;
        }

        .confidence-low {
            background: #fee2e2;
            color: #991b1b;
        }

        .trend-indicator {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }

        .trend-up {
            background: #dcfce7;
            color: #166534;
        }

        .trend-down {
            background: #fee2e2;
            color: #991b1b;
        }

        .trend-stable {
            background: #f3f4f6;
            color: #374151;
        }

        .scenario-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 16px;
            margin-top: 20px;
        }

        .scenario-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 16px;
            text-align: center;
        }

        .scenario-card.positive {
            background: #f0fdf4;
            border-color: #bbf7d0;
        }

        .scenario-card.negative {
            background: #fef2f2;
            border-color: #fecaca;
        }

        .goal-progress {
            background: #f8fafc;
            border-radius: 8px;
            padding: 16px;
            margin: 16px 0;
        }

        .progress-bar {
            background: #e5e7eb;
            border-radius: 4px;
            height: 8px;
            overflow: hidden;
            margin: 8px 0;
        }

        .progress-fill {
            background: linear-gradient(90deg, #22c55e, #16a34a);
            height: 100%;
            transition: width 0.3s ease;
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #3b82f6;
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            margin-bottom: 20px;
            transition: background 0.2s;
        }

        .back-button:hover {
            background: #2563eb;
            color: white;
            text-decoration: none;
        }

        @media (max-width: 768px) {
            .forecast-grid {
                grid-template-columns: 1fr;
            }
            
            .scenario-grid {
                grid-template-columns: 1fr;
            }
            
            .forecast-header h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <header class="header">
            <div class="header-content">
                <h1><i class="fas fa-wallet"></i> <?php echo APP_NAME; ?></h1>
                <div class="header-stats">
                    <div class="header-actions">
                        <a href="index.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Dashboard
                        </a>
                        <?php if (isAdmin()): ?>
                        <a href="pages/admin.php" class="btn btn-secondary">
                            <i class="fas fa-user-shield"></i> Admin
                        </a>
                        <?php endif; ?>
                        <div class="user-dropdown" id="userDropdown">
                            <div class="user-name">
                                <i class="fas fa-user-circle"></i>
                                <span><?php echo htmlspecialchars($currentUser['full_name']); ?></span>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="dropdown-menu">
                                <a href="logout.php" class="dropdown-item logout">
                                    <i class="fas fa-sign-out-alt"></i>
                                    <span>Logout</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <div class="forecast-header">
            <h1><i class="fas fa-crystal-ball"></i> Financial Forecast & Predictions</h1>
            <p>AI-powered insights into your financial future based on historical trends and market analysis</p>
        </div>

        <!-- Financial Alerts -->
        <?php if (!empty($financialAlerts)): ?>
        <div class="alerts-section">
            <h2><i class="fas fa-exclamation-triangle"></i> Financial Alerts</h2>
            <?php foreach ($financialAlerts as $alert): ?>
            <div class="alert-card <?php echo $alert['type']; ?>">
                <h4><?php echo $alert['title']; ?></h4>
                <p><strong><?php echo $alert['message']; ?></strong></p>
                <p><em>Action: <?php echo $alert['action']; ?></em></p>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="forecast-grid">
            <!-- Financial Trends Forecast -->
            <div class="forecast-card">
                <h3><i class="fas fa-chart-line"></i> Financial Trends Forecast</h3>
                <div class="chart-container">
                    <canvas id="trendsChart"></canvas>
                </div>
                <p class="text-sm text-gray-600">12-month projection based on historical data and linear regression analysis</p>
            </div>

            <!-- Net Worth Projection -->
            <div class="forecast-card">
                <h3><i class="fas fa-wallet"></i> Net Worth Projection</h3>
                <div class="chart-container">
                    <canvas id="netWorthChart"></canvas>
                </div>
                <?php if (!empty($financialForecasts)): ?>
                <div class="mt-4">
                    <p><strong>12-Month Projection:</strong></p>
                    <p>Current: ₹<?php echo number_format($historicalData[0]['net_worth'] ?? 0); ?></p>
                    <p>Projected: ₹<?php echo number_format(end($financialForecasts)['net_worth']); ?></p>
                    <p>Growth: <?php 
                        $currentNW = $historicalData[0]['net_worth'] ?? 0;
                        $projectedNW = end($financialForecasts)['net_worth'];
                        $growth = $currentNW > 0 ? (($projectedNW - $currentNW) / $currentNW) * 100 : 0;
                        echo ($growth >= 0 ? '+' : '') . number_format($growth, 1) . '%';
                    ?></p>
                </div>
                <?php endif; ?>
            </div>

            <!-- Investment Growth Projections -->
            <div class="forecast-card">
                <h3><i class="fas fa-seedling"></i> Investment Growth (20 Years)</h3>
                <div class="chart-container">
                    <canvas id="investmentChart"></canvas>
                </div>
                <div class="mt-4">
                    <p><strong>Monthly Investment:</strong> ₹<?php echo number_format($monthlyInvestment); ?></p>
                    <p><strong>Total Invested:</strong> ₹<?php echo number_format($investmentProjections['total_invested']); ?></p>
                    <p><strong>Final Value:</strong> ₹<?php echo number_format($investmentProjections['final_value']); ?></p>
                    <p><strong>Total Gains:</strong> ₹<?php echo number_format($investmentProjections['total_gains']); ?></p>
                </div>
            </div>

            <!-- Market Scenario Analysis -->
            <div class="forecast-card">
                <h3><i class="fas fa-chart-area"></i> Market Scenario Analysis</h3>
                <p class="mb-4">10-year projections under different market conditions</p>
                <div class="scenario-grid">
                    <?php foreach ($scenarioAnalysis as $scenario): ?>
                    <div class="scenario-card <?php echo $scenario['gains_loss'] >= 0 ? 'positive' : 'negative'; ?>">
                        <h5><?php echo $scenario['name']; ?></h5>
                        <p><strong>₹<?php echo number_format($scenario['final_value']); ?></strong></p>
                        <p class="text-sm">
                            <?php echo ($scenario['gains_loss'] >= 0 ? '+' : '') . number_format($scenario['gains_loss']); ?>
                            (<?php echo ($scenario['roi_percentage'] >= 0 ? '+' : '') . $scenario['roi_percentage']; ?>%)
                        </p>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Goal Achievement Predictions -->
        <div class="forecast-card">
            <h3><i class="fas fa-target"></i> Goal Achievement Predictions</h3>
            <div class="forecast-grid">
                <?php 
                $goalNames = ['education' => 'Child Education (₹20L)', 'retirement' => 'Retirement Fund (₹1Cr)', 'home' => 'Home Down Payment (₹15L)'];
                foreach ($goalPredictions as $goalKey => $prediction): 
                ?>
                <div class="goal-progress">
                    <h4><?php echo $goalNames[$goalKey]; ?></h4>
                    <?php if ($prediction['achievable']): ?>
                    <p><strong>Achievable in <?php echo $prediction['years_to_achieve']; ?> years</strong></p>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: 100%"></div>
                    </div>
                    <p class="text-sm">Monthly SIP: ₹<?php echo number_format($prediction['monthly_contribution_needed']); ?></p>
                    <?php else: ?>
                    <p><strong>Requires higher contribution</strong></p>
                    <p class="text-sm">Recommended Monthly SIP: ₹<?php echo number_format($prediction['monthly_contribution_needed']); ?></p>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Category-wise Expense Forecasts -->
        <?php if (!empty($categoryForecasts)): ?>
        <div class="forecast-card">
            <h3><i class="fas fa-tags"></i> Category Expense Forecasts</h3>
            <table class="prediction-table">
                <thead>
                    <tr>
                        <th>Category</th>
                        <th>Current Avg</th>
                        <th>Trend</th>
                        <th>6-Month Forecast</th>
                        <th>Confidence</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categoryForecasts as $category => $forecast): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($category); ?></strong></td>
                        <td>₹<?php echo number_format($forecast['historical_avg']); ?></td>
                        <td>
                            <span class="trend-indicator trend-<?php echo $forecast['trend_direction'] === 'increasing' ? 'up' : ($forecast['trend_direction'] === 'decreasing' ? 'down' : 'stable'); ?>">
                                <i class="fas fa-<?php echo $forecast['trend_direction'] === 'increasing' ? 'arrow-up' : ($forecast['trend_direction'] === 'decreasing' ? 'arrow-down' : 'minus'); ?>"></i>
                                <?php echo ucfirst($forecast['trend_direction']); ?>
                            </span>
                        </td>
                        <td>₹<?php echo number_format(end($forecast['forecasts'])['predicted_amount']); ?></td>
                        <td>
                            <span class="confidence-badge confidence-<?php echo $forecast['confidence'] >= 70 ? 'high' : ($forecast['confidence'] >= 40 ? 'medium' : 'low'); ?>">
                                <?php echo $forecast['confidence']; ?>%
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>

        <!-- Detailed Forecast Table -->
        <?php if (!empty($financialForecasts)): ?>
        <div class="forecast-card">
            <h3><i class="fas fa-table"></i> Detailed 12-Month Forecast</h3>
            <table class="prediction-table">
                <thead>
                    <tr>
                        <th>Month</th>
                        <th>Income</th>
                        <th>Expenses</th>
                        <th>Savings</th>
                        <th>Net Worth</th>
                        <th>Confidence</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (array_slice($financialForecasts, 0, 6) as $forecast): ?>
                    <tr>
                        <td><strong><?php echo $forecast['month_name']; ?></strong></td>
                        <td>₹<?php echo number_format($forecast['income']); ?></td>
                        <td>₹<?php echo number_format($forecast['expenses']); ?></td>
                        <td class="<?php echo $forecast['savings'] >= 0 ? 'text-green-600' : 'text-red-600'; ?>">
                            ₹<?php echo number_format($forecast['savings']); ?>
                        </td>
                        <td>₹<?php echo number_format($forecast['net_worth']); ?></td>
                        <td>
                            <span class="confidence-badge confidence-<?php echo $forecast['confidence']['net_worth'] >= 70 ? 'high' : ($forecast['confidence']['net_worth'] >= 40 ? 'medium' : 'low'); ?>">
                                <?php echo $forecast['confidence']['net_worth']; ?>%
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>

    <script>
        // Chart configurations and data
        const historicalData = <?php echo json_encode($historicalData); ?>;
        const forecastData = <?php echo json_encode($financialForecasts); ?>;
        const investmentData = <?php echo json_encode($investmentProjections['projections']); ?>;

        // Trends Chart
        const trendsCtx = document.getElementById('trendsChart').getContext('2d');
        new Chart(trendsCtx, {
            type: 'line',
            data: {
                labels: [...historicalData.map(d => d.month_name), ...forecastData.slice(0, 6).map(d => d.month_name)],
                datasets: [{
                    label: 'Income',
                    data: [...historicalData.map(d => d.income), ...forecastData.slice(0, 6).map(d => d.income)],
                    borderColor: '#22c55e',
                    backgroundColor: 'rgba(34, 197, 94, 0.1)',
                    tension: 0.4
                }, {
                    label: 'Expenses',
                    data: [...historicalData.map(d => d.expenses), ...forecastData.slice(0, 6).map(d => d.expenses)],
                    borderColor: '#ef4444',
                    backgroundColor: 'rgba(239, 68, 68, 0.1)',
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '₹' + (value/1000).toFixed(0) + 'K';
                            }
                        }
                    }
                }
            }
        });

        // Net Worth Chart
        const netWorthCtx = document.getElementById('netWorthChart').getContext('2d');
        new Chart(netWorthCtx, {
            type: 'line',
            data: {
                labels: [...historicalData.map(d => d.month_name), ...forecastData.slice(0, 6).map(d => d.month_name)],
                datasets: [{
                    label: 'Net Worth',
                    data: [...historicalData.map(d => d.net_worth), ...forecastData.slice(0, 6).map(d => d.net_worth)],
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        ticks: {
                            callback: function(value) {
                                return '₹' + (value/100000).toFixed(1) + 'L';
                            }
                        }
                    }
                }
            }
        });

        // Investment Growth Chart
        const investmentCtx = document.getElementById('investmentChart').getContext('2d');
        new Chart(investmentCtx, {
            type: 'bar',
            data: {
                labels: investmentData.map(d => 'Year ' + d.year),
                datasets: [{
                    label: 'Total Invested',
                    data: investmentData.map(d => d.total_invested),
                    backgroundColor: '#f59e0b'
                }, {
                    label: 'Current Value',
                    data: investmentData.map(d => d.current_value),
                    backgroundColor: '#22c55e'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '₹' + (value/100000).toFixed(1) + 'L';
                            }
                        }
                    }
                }
            }
        });
    </script>
    </div>

    <?php
    $basePath = "";
    include 'includes/footer.php';
    ?>

    <!-- jQuery (required for DataTables) -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    
    <!-- DataTables Buttons -->
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
    
    <!-- Custom Scripts -->
    <script src="assets/js/script.js"></script>
    <script>
        // User Dropdown Toggle (with Bootstrap compatibility)
        (function() {
            'use strict';
            
            function initUserDropdown() {
                const userDropdown = document.getElementById('userDropdown');
                if (!userDropdown) return;
                
                const userName = userDropdown.querySelector('.user-name');
                if (!userName) return;
                
                userName.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    e.stopImmediatePropagation();
                    
                    const isActive = userDropdown.classList.contains('active');
                    document.querySelectorAll('.user-dropdown.active').forEach(dd => dd.classList.remove('active'));
                    if (!isActive) userDropdown.classList.add('active');
                    
                    return false;
                }, true);
                
                document.addEventListener('click', function(e) {
                    if (!userDropdown.contains(e.target)) {
                        userDropdown.classList.remove('active');
                    }
                }, true);
            }
            
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initUserDropdown);
            } else {
                initUserDropdown();
            }
        })();

        // Initialize DataTables for forecast tables
        $(document).ready(function() {
            if ($('.prediction-table').length > 0) {
                $('.prediction-table').DataTable({
                    responsive: true,
                    pageLength: 10,
                    lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
                    order: [[0, 'asc']],
                    language: {
                        search: "_INPUT_",
                        searchPlaceholder: "Search...",
                        lengthMenu: "Show _MENU_ entries",
                        info: "Showing _START_ to _END_ of _TOTAL_ entries"
                    },
                    buttons: [
                        {
                            extend: 'copy',
                            text: '<i class="fas fa-copy me-1"></i> Copy',
                            className: 'btn btn-sm btn-secondary'
                        },
                        {
                            extend: 'excel',
                            text: '<i class="fas fa-file-excel me-1"></i> Excel',
                            className: 'btn btn-sm btn-success'
                        },
                        {
                            extend: 'pdf',
                            text: '<i class="fas fa-file-pdf me-1"></i> PDF',
                            className: 'btn btn-sm btn-danger'
                        },
                        {
                            extend: 'print',
                            text: '<i class="fas fa-print me-1"></i> Print',
                            className: 'btn btn-sm btn-info'
                        }
                    ],
                    dom: 'lfBrtip'
                });
            }
        });
    </script>
</body>
</html>
