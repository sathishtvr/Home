<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
require_once 'includes/db.php';

// Require login
requireLogin();

$currentUser = getCurrentUser();

// Get selected month or use current month
$selectedMonth = $_GET['month'] ?? date('Y-m');

// Validate month format (YYYY-MM)
if (!preg_match('/^\d{4}-\d{2}$/', $selectedMonth)) {
    $selectedMonth = date('Y-m');
}

// Get available months
$availableMonths = getAvailableMonths();

// If selected month doesn't have data and it's a new month, offer to copy from previous
if (!monthHasData($selectedMonth) && !empty($availableMonths)) {
    $previousMonth = $availableMonths[0];
    if (isset($_GET['copy_from_previous']) && $_GET['copy_from_previous'] === 'yes') {
        copyMonthData($previousMonth, $selectedMonth);
        header('Location: index.php?month=' . $selectedMonth);
        exit;
    }
}

// Get data for selected month
$expenses = getExpensesByMonth($selectedMonth);
$assets = getAssetsByMonth($selectedMonth);
$liabilities = getLiabilitiesByMonth($selectedMonth);
$totalIncome = getTotalIncomeByMonth($selectedMonth);
$totalExpenses = getTotalExpensesByMonth($selectedMonth);
$totalAssets = getTotalAssetsByMonth($selectedMonth);
$totalLiabilities = getTotalLiabilitiesByMonth($selectedMonth);
$netWorth = getNetWorthByMonth($selectedMonth);
$expensesByCategory = getExpensesByCategoryByMonth($selectedMonth);
$monthlyComparison = getMonthlyComparison();

// Get report data
$incomeVsExpensesReport = getIncomeVsExpensesReport(6);
$categoryExpenseAnalysis = getCategoryExpenseAnalysis(3);
$budgetAnalysis = getBudgetAnalysis($selectedMonth);
$cashFlowAnalysis = getCashFlowAnalysis(12);
$financialHealthScore = getFinancialHealthScore($selectedMonth);

// Get suggestions data
$financialSuggestions = getFinancialSuggestions($selectedMonth);
$goalBasedSuggestions = getGoalBasedSuggestions($totalIncome, $totalExpenses, 35); // Assuming age 35
$investmentRecommendations = getInvestmentRecommendations(35, $totalIncome);

// Get loan management data
$loanClosureStrategies = getLoanClosureStrategies($selectedMonth);
$debtPayoffStrategies = getDebtPayoffStrategies($selectedMonth);
$loanOptimizationTips = getLoanOptimizationTips($selectedMonth);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_NAME; ?></title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- DataTables CSS (No Bootstrap) -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">
    
    <!-- Trending UI CSS -->
    <link rel="stylesheet" href="assets/css/trending-ui.css">
    <style>
        /* Compact Dashboard Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: #FFFFFF;
            border-radius: 12px;
            padding: 20px;
            border: 1px solid #E1DFDD;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            transition: all 0.2s ease;
            position: relative;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.1);
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }

        .stat-label {
            font-size: 12px;
            font-weight: 600;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            color: #FFFFFF;
        }

        .stat-icon.green { background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%); }
        .stat-icon.red { background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); }
        .stat-icon.blue { background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); }
        .stat-icon.orange { background: linear-gradient(135deg, #f97316 0%, #ea580c 100%); }

        .stat-value {
            font-size: 24px;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 12px;
        }
        .stat-change {
            display: flex;
            align-items: center;
        }

        .amount.positive {
            color: #22c55e;
        }
        /* Compact Asset & liability Cards */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 16px;
            margin-top: 24px;
        }

        .asset-card, .liability-card {
            background: #FFFFFF;
            border-radius: 12px;
            padding: 20px;
            border: 1px solid #E1DFDD;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            transition: all 0.2s ease;
            position: relative;
            display: flex;
            gap: 16px;
            align-items: center;
        }

        .asset-card:hover, .liability-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.1);
        }

        .card-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: #FFFFFF;
            flex-shrink: 0;
        }

        .asset-card .card-icon { background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%); }
        .liability-card .card-icon { background: linear-gradient(135deg, #f97316 0%, #ea580c 100%); }

        .card-content {
            flex: 1;
            min-width: 0;
        }

        .card-content h3 {
            font-size: 16px;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 4px;
            line-height: 1.3;
        }

        .card-content .category {
            font-size: 11px;
            color: #6b7280;
            margin-bottom: 6px;
        }

        .card-content .value {
            font-size: 18px;
            font-weight: 700;
            color: #22c55e;
        }

        .liability-card .card-content .value {
            color: #dc2626;
        }

        /* Compact Summary Cards */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 16px;
            margin-bottom: 32px;
        }

        .summary-card {
            background: #FFFFFF;
            border-radius: 12px;
            padding: 20px;
        }
            flex-shrink: 0;
        }

        .summary-icon.positive { background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%); }
        .summary-icon.negative { background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); }
        .summary-icon.warning { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); }

        .summary-info h3 {
            font-size: 14px;
            font-weight: 600;
            color: #6b7280;
            margin-bottom: 6px;
        }

        .summary-amount {
            font-size: 20px;
            font-weight: 700;
            color: #1f2937;
        }

        .summary-amount.positive { color: #16a34a; }
        .summary-amount.negative { color: #dc2626; }

        .history-charts {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 32px;
        }

        .chart-card {
            background: #FFFFFF;
            border-radius: 12px;
            padding: 20px;
            border: 1px solid #E1DFDD;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            transition: all 0.2s ease;
        }

        .chart-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.1);
        }

        .chart-card h3 {
            font-size: 16px;
            font-weight: 700;
            color: #1f2937;
            margin: 0 0 20px 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .simple-chart {
            display: flex;
            align-items: flex-end;
            justify-content: space-around;
            height: 180px;
            gap: 8px;
            padding: 10px 0;
            background: rgba(0, 0, 0, 0.02);
            border-radius: 8px;
        }

        .chart-bar-container {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            height: 100%;
        }

        .chart-bar {
            width: 100%;
            max-width: 40px;
            background: #3b82f6;
            border-radius: 4px 4px 0 0;
            position: relative;
            transition: all 0.2s ease;
            display: flex;
            align-items: flex-start;
            justify-content: center;
            padding-top: 8px;
            cursor: pointer;
        }

        .chart-bar:hover {
            opacity: 0.8;
            transform: scaleY(1.05);
        }

        .chart-bar.positive {
            background: #22c55e;
        }

        .chart-bar.negative {
            background: #ef4444;
        }

        .chart-bar.expense-bar {
            background: #f97316;
        }

        .chart-value {
            font-size: 10px;
            font-weight: 700;
            color: white;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.5);
        }

        .chart-label {
            font-size: 11px;
            font-weight: 600;
            color: #6b7280;
            text-align: center;
        }

        /* Reports Section Styling */
        .report-section {
            background: #FFFFFF;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 24px;
            border: 1px solid #E1DFDD;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        }

        .report-section h3 {
            font-size: 18px;
            font-weight: 700;
            color: #1f2937;
            margin: 0 0 20px 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Financial Health Score */
        .health-score-container {
            display: grid;
            grid-template-columns: 200px 1fr;
            gap: 32px;
            align-items: center;
        }

        .health-score-circle {
            width: 160px;
            height: 160px;
            border-radius: 50%;
            background: conic-gradient(#22c55e 0deg, #22c55e calc(var(--score-percentage, 0) * 3.6deg), #e5e7eb calc(var(--score-percentage, 0) * 3.6deg), #e5e7eb 360deg);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .score-display {
            width: 120px;
            height: 120px;
            background: #FFFFFF;
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .score-number {
            font-size: 32px;
            font-weight: 700;
            color: #1f2937;
            line-height: 1;
        }

        .score-total {
            font-size: 14px;
            color: #6b7280;
        }

        .score-grade {
            font-size: 18px;
            font-weight: 700;
            color: #22c55e;
            margin-top: 4px;
        }

        .score-status {
            font-size: 12px;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .health-factors {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .factor-item {
            display: grid;
            grid-template-columns: 1fr 200px 100px;
            gap: 16px;
            align-items: center;
        }

        .factor-name {
            font-weight: 600;
            color: #1f2937;
        }

        .factor-progress {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .factor-score {
            font-size: 12px;
            font-weight: 600;
            color: #6b7280;
        }

        .factor-value {
            font-size: 14px;
            font-weight: 600;
            color: #1f2937;
            text-align: right;
        }

        /* Budget Analysis */
        .budget-overview {
            margin-bottom: 24px;
        }

        .budget-summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .budget-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px;
            background: #f8fafc;
            border-radius: 8px;
        }

        .budget-item .label {
            font-weight: 600;
            color: #6b7280;
        }

        .budget-item .value {
            font-weight: 700;
            color: #1f2937;
        }

        .budget-categories {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .budget-category-item {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 16px;
        }

        .category-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .category-name {
            font-weight: 600;
            color: #1f2937;
        }

        .category-amount {
            font-weight: 600;
            color: #1f2937;
        }

        .category-percentage {
            font-weight: 700;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
        }

        .category-percentage.good {
            background: #dcfce7;
            color: #16a34a;
        }

        .category-percentage.over {
            background: #fef2f2;
            color: #dc2626;
        }

        .category-progress {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .category-progress .progress-bar {
            flex: 1;
        }

        .category-progress .progress-fill.good {
            background: #22c55e;
        }

        .category-progress .progress-fill.over {
            background: #ef4444;
        }

        .recommended {
            font-size: 12px;
            color: #6b7280;
            white-space: nowrap;
        }

        /* Savings Rate Styling */
        .savings-rate.excellent {
            color: #16a34a;
            font-weight: 700;
        }

        .savings-rate.good {
            color: #ca8a04;
            font-weight: 600;
        }

        .savings-rate.poor {
            color: #dc2626;
            font-weight: 600;
        }

        .value.excellent {
            color: #16a34a;
        }

        .value.good {
            color: #ca8a04;
        }

        .value.poor {
            color: #dc2626;
        }

        /* Cash Flow Chart */
        .cash-flow-chart {
            margin-bottom: 24px;
        }

        .cash-flow-bars {
            display: flex;
            align-items: flex-end;
            justify-content: space-around;
            height: 200px;
            gap: 8px;
            padding: 20px 0;
            background: rgba(0, 0, 0, 0.02);
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .cash-flow-bar-container {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            height: 100%;
        }

        .cash-flow-bar {
            width: 100%;
            max-width: 40px;
            border-radius: 4px 4px 0 0;
            position: relative;
            transition: all 0.2s ease;
            display: flex;
            align-items: flex-start;
            justify-content: center;
            padding-top: 8px;
            cursor: pointer;
        }

        .cash-flow-bar.positive {
            background: #22c55e;
        }

        .cash-flow-bar.negative {
            background: #ef4444;
        }

        .cash-flow-bar:hover {
            opacity: 0.8;
            transform: scaleY(1.05);
        }

        .flow-value {
            font-size: 10px;
            font-weight: 700;
            color: white;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.5);
        }

        .flow-label {
            font-size: 11px;
            font-weight: 600;
            color: #6b7280;
            text-align: center;
        }

        /* Status Badges */
        .status-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-badge.positive {
            background: #dcfce7;
            color: #16a34a;
        }

        .status-badge.negative {
            background: #fef2f2;
            color: #dc2626;
        }
        .amount.negative {
            color: #dc2626;
        }

        /* Navigation Tabs */
        .nav-tabs {
            display: flex;
            gap: 8px;
            margin-bottom: 32px;
            padding: 8px;
            background: #f8fafc;
            border-radius: 12px;
            overflow-x: auto;
        }

        .tab-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px 20px;
            border: none;
            background: transparent;
            color: #6b7280;
            font-weight: 500;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
            white-space: nowrap;
            text-decoration: none;
            font-size: 14px;
        }

        .tab-btn:hover {
            background: #e5e7eb;
            color: #374151;
            text-decoration: none;
        }

        .tab-btn.active {
            background: #3b82f6;
            color: white;
            box-shadow: 0 2px 4px rgba(59, 130, 246, 0.2);
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .suggestion-category {
            background: #FFFFFF;
            border-radius: 12px;
            padding: 24px;
            border: 1px solid #E1DFDD;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        }

        .suggestion-category h3 {
            font-size: 18px;
            font-weight: 700;
            color: #1f2937;
            margin: 0 0 20px 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .suggestion-card {
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 16px;
            border-left: 4px solid;
        }

        .suggestion-card.success {
            background: #f0fdf4;
            border-left-color: #22c55e;
        }

        .suggestion-card.warning {
            background: #fffbeb;
            border-left-color: #f59e0b;
        }

        .suggestion-card.critical {
            background: #fef2f2;
            border-left-color: #ef4444;
        }

        .suggestion-card.opportunity {
            background: #eff6ff;
            border-left-color: #3b82f6;
        }

        .suggestion-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }

        .suggestion-icon {
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .suggestion-card.success .suggestion-icon {
            color: #22c55e;
        }

        .suggestion-card.warning .suggestion-icon {
            color: #f59e0b;
        }

        .suggestion-card.critical .suggestion-icon {
            color: #ef4444;
        }

        .suggestion-card.opportunity .suggestion-icon {
            color: #3b82f6;
        }

        .suggestion-title {
            flex: 1;
            font-weight: 600;
            color: #1f2937;
        }

        .priority-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .priority-badge.critical {
            background: #fef2f2;
            color: #dc2626;
        }

        .priority-badge.high {
            background: #fff7ed;
            color: #ea580c;
        }

        .priority-badge.medium {
            background: #fffbeb;
            color: #d97706;
        }

        .priority-badge.low {
            background: #f0fdf4;
            color: #16a34a;
        }

        .suggestion-content {
            color: #4b5563;
        }

        .suggestion-description {
            margin: 0 0 12px 0;
            line-height: 1.5;
        }

        .suggestion-action {
            font-size: 14px;
            padding: 12px;
            background: rgba(0, 0, 0, 0.02);
            border-radius: 6px;
        }

        /* Goals Section */
        .goals-section, .investment-section {
            background: #FFFFFF;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 24px;
            border: 1px solid #E1DFDD;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        }

        .goals-section h3, .investment-section h3 {
            font-size: 18px;
            font-weight: 700;
            color: #1f2937;
            margin: 0 0 20px 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .goals-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 20px;
        }

        .goal-card {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 20px;
            background: #fafafa;
        }

        .goal-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }

        .goal-icon {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            background: #3b82f6;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .goal-header h4 {
            flex: 1;
            margin: 0;
            font-size: 16px;
            font-weight: 600;
            color: #1f2937;
        }

        .feasibility-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .feasibility-badge.achievable {
            background: #dcfce7;
            color: #16a34a;
        }

        .feasibility-badge.challenging {
            background: #fef2f2;
            color: #dc2626;
        }

        .goal-details {
            margin-bottom: 16px;
        }

        .goal-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px solid #e5e7eb;
        }

        .goal-item:last-child {
            border-bottom: none;
        }

        .goal-item .label {
            font-weight: 500;
            color: #6b7280;
        }

        .goal-item .value {
            font-weight: 600;
            color: #1f2937;
        }

        .goal-recommendation {
            background: #f8fafc;
            padding: 12px;
            border-radius: 6px;
            font-size: 14px;
        }

        .goal-recommendation p {
            margin: 4px 0 0 0;
            color: #4b5563;
        }

        /* Investment Allocation */
        .investment-allocation {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
        }

        .allocation-summary {
            background: #f8fafc;
            padding: 20px;
            border-radius: 8px;
        }

        .allocation-summary h4 {
            margin: 0 0 16px 0;
            color: #1f2937;
        }

        .allocation-chart {
            margin-bottom: 16px;
        }

        .allocation-item {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }

        .allocation-bar {
            height: 20px;
            border-radius: 4px;
            min-width: 20px;
        }

        .allocation-bar.equity {
            background: #22c55e;
        }

        .allocation-bar.debt {
            background: #3b82f6;
        }

        .monthly-investment {
            padding: 12px;
            background: #e0f2fe;
            border-radius: 6px;
            text-align: center;
            color: #0369a1;
        }

        .investment-breakdown {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .investment-category {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 16px;
        }

        .investment-category h5 {
            margin: 0 0 12px 0;
            color: #1f2937;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .investment-category ul {
            margin: 0;
            padding-left: 20px;
            color: #4b5563;
        }

        .investment-category li {
            margin-bottom: 4px;
        }

        /* Loan Management Section */
        .loan-management-section {
            background: #FFFFFF;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 24px;
            border: 1px solid #E1DFDD;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        }

        .loan-management-section h3, .loan-management-section h4 {
            color: #1f2937;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .debt-strategies, .loan-strategies, .optimization-tips {
            margin-bottom: 32px;
        }

        .strategy-comparison {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 16px;
        }

        .strategy-card {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 20px;
            background: #fafafa;
        }

        .strategy-card.avalanche {
            border-left: 4px solid #ef4444;
        }

        .strategy-card.snowball {
            border-left: 4px solid #3b82f6;
        }

        .strategy-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }

        .strategy-header h5 {
            margin: 0;
            color: #1f2937;
        }

        .strategy-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .strategy-badge.optimal {
            background: #fef2f2;
            color: #dc2626;
        }

        .strategy-badge.motivational {
            background: #eff6ff;
            color: #2563eb;
        }

        .debt-order {
            margin-top: 12px;
            padding: 12px;
            background: rgba(0, 0, 0, 0.02);
            border-radius: 6px;
        }

        .debt-order ol {
            margin: 8px 0 0 0;
            padding-left: 20px;
        }

        .extra-payment-info {
            text-align: center;
            padding: 16px;
            background: #e0f2fe;
            border-radius: 8px;
            color: #0369a1;
        }

        .loan-strategy-card {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            background: #fafafa;
        }

        .loan-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid #e5e7eb;
        }

        .loan-header h5 {
            margin: 0;
            color: #1f2937;
        }

        .loan-details {
            display: flex;
            gap: 12px;
            font-size: 14px;
            color: #6b7280;
        }

        .strategies-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 16px;
        }

        .strategy-option {
            border: 1px solid #d1d5db;
            border-radius: 6px;
            padding: 16px;
            background: white;
        }

        .strategy-option.extra-payment {
            border-left: 4px solid #22c55e;
        }

        .strategy-option.lump-sum-payment {
            border-left: 4px solid #3b82f6;
        }

        .strategy-option.refinancing {
            border-left: 4px solid #f59e0b;
        }

        .strategy-type {
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 8px;
        }

        .strategy-desc {
            font-size: 14px;
            color: #4b5563;
            margin-bottom: 12px;
        }

        .strategy-metrics {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .metric {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
        }

        .metric .label {
            color: #6b7280;
        }

        .metric .value {
            font-weight: 600;
            color: #1f2937;
        }

        .metric .value.positive {
            color: #16a34a;
        }

        .metric .value.feasible {
            color: #16a34a;
        }

        .metric .value.challenging {
            color: #dc2626;
        }

        .tips-category {
            margin-bottom: 24px;
        }

        .tips-category h5 {
            color: #1f2937;
            margin-bottom: 16px;
        }

        .tips-category.emergency {
            border: 2px solid #fecaca;
            border-radius: 8px;
            padding: 20px;
            background: #fef2f2;
        }

        .emergency-notice {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 16px;
            border-left: 4px solid #dc2626;
        }

        .tips-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 16px;
        }

        .tip-card {
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            padding: 16px;
            background: white;
        }

        .tip-card.general {
            border-left: 4px solid #3b82f6;
        }

        .tip-card.specific {
            border-left: 4px solid #22c55e;
        }

        .tip-card.emergency {
            border-left: 4px solid #ef4444;
            background: #fefefe;
        }

        .tip-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .tip-header h6 {
            margin: 0;
            color: #1f2937;
            font-size: 14px;
        }

        .urgency-badge {
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            background: #fef2f2;
            color: #dc2626;
        }

        .tip-description {
            font-size: 14px;
            color: #4b5563;
            margin-bottom: 12px;
            line-height: 1.4;
        }

        .tip-benefit, .tip-implementation {
            font-size: 13px;
            margin-bottom: 8px;
        }

        .tip-benefit {
            color: #059669;
        }

        .tip-implementation {
            color: #7c3aed;
        }

        /* Forecast Navigation Link */
        .forecast-link {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
            color: white !important;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
        }

        .forecast-link:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
            color: white !important;
            text-decoration: none;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .cards-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .summary-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .history-charts {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .health-score-container {
                grid-template-columns: 1fr;
                gap: 20px;
                text-align: center;
            }

            .factor-item {
                grid-template-columns: 1fr;
                gap: 8px;
                text-align: center;
            }

            .budget-summary {
                grid-template-columns: 1fr;
            }

            .category-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }

            .suggestions-grid {
                grid-template-columns: 1fr;
            }

            .goals-grid {
                grid-template-columns: 1fr;
            }

            .investment-allocation {
                grid-template-columns: 1fr;
            }

            .strategy-comparison {
                grid-template-columns: 1fr;
            }

            .strategies-grid {
                grid-template-columns: 1fr;
            }

            .tips-grid {
                grid-template-columns: 1fr;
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
                    <div class="month-selector">
                        <i class="fas fa-calendar-alt"></i>
                        <select id="monthSelect" onchange="changeMonth(this.value)">
                            <?php foreach ($availableMonths as $month): ?>
                                <option value="<?php echo $month; ?>" <?php echo $month === $selectedMonth ? 'selected' : ''; ?>>
                                    <?php echo date('F Y', strtotime($month . '-01')); ?>
                                </option>
                            <?php endforeach; ?>
                            <option value="new">+ Add New Month</option>
                        </select>
                    </div>
                    <div class="header-actions">
                        <?php if (isAdmin()): ?>
                        <a href="pages/admin.php?month=<?php echo $selectedMonth; ?>" class="btn btn-secondary">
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

        <?php if (!monthHasData($selectedMonth) && !empty($availableMonths)): ?>
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i>
            No data found for <?php echo date('F Y', strtotime($selectedMonth . '-01')); ?>. 
            <a href="?month=<?php echo $selectedMonth; ?>&copy_from_previous=yes" style="color: inherit; text-decoration: underline; font-weight: bold;">
                Click here to copy data from <?php echo date('F Y', strtotime($availableMonths[0] . '-01')); ?>
            </a>
        </div>
        <?php endif; ?>

        <!-- Dashboard Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-label">Total Income</div>
                    <div class="stat-icon green">
                        <i class="fas fa-arrow-up"></i>
                    </div>
                </div>
                <div class="stat-value">
                    <?php echo CURRENCY_SYMBOL . number_format($totalIncome); ?>
                </div>
                <div class="stat-change positive">
                    <i class="fas fa-arrow-up"></i>
                    <span>Income</span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-label">Total Expenses</div>
                    <div class="stat-icon red">
                        <i class="fas fa-arrow-down"></i>
                    </div>
                </div>
                <div class="stat-value">
                    <?php 
                    $totalExpense = 0;
                    foreach ($expenses as $expense) {
                        if ($expense['type'] === 'expense') {
                            $totalExpense += $expense['amount'];
                        }
                    }
                    echo CURRENCY_SYMBOL . number_format($totalExpense);
                    ?>
                </div>
                <div class="stat-change negative">
                    <i class="fas fa-arrow-down"></i>
                    <span>Expenses</span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-label">Total Assets</div>
                    <div class="stat-icon blue">
                        <i class="fas fa-coins"></i>
                    </div>
                </div>
                <div class="stat-value"><?php echo CURRENCY_SYMBOL . number_format($totalAssets); ?></div>
                <div class="stat-change positive">
                    <i class="fas fa-chart-line"></i>
                    <span>Assets</span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-label">Total Liabilities</div>
                    <div class="stat-icon orange">
                        <i class="fas fa-credit-card"></i>
                    </div>
                </div>
                <div class="stat-value"><?php echo CURRENCY_SYMBOL . number_format($totalLiabilities); ?></div>
                <div class="stat-change negative">
                    <i class="fas fa-minus-circle"></i>
                    <span>Liabilities</span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-label">Net Worth</div>
                    <div class="stat-icon" style="background: linear-gradient(135deg, #6366f1 0%, #ec4899 100%);">
                        <i class="fas fa-wallet"></i>
                    </div>
                </div>
                <div class="stat-value"><?php echo CURRENCY_SYMBOL . number_format($netWorth); ?></div>
                <div class="stat-change <?php echo $netWorth >= 0 ? 'positive' : 'negative'; ?>">
                    <i class="fas fa-<?php echo $netWorth >= 0 ? 'arrow-up' : 'arrow-down'; ?>"></i>
                    <span>Net Worth</span>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="nav-tabs">
            <button class="tab-btn active" data-tab="income">
                <i class="fas fa-arrow-up"></i> Income
            </button>
            <button class="tab-btn" data-tab="expenses">
                <i class="fas fa-receipt"></i> Expenses
            </button>
            <button class="tab-btn" data-tab="assets">
                <i class="fas fa-coins"></i> Assets
            </button>
            <button class="tab-btn" data-tab="liabilities">
                <i class="fas fa-credit-card"></i> Liabilities
            </button>
            <button class="tab-btn" data-tab="reports">
                <i class="fas fa-chart-bar"></i> Reports
            </button>
            <button class="tab-btn" data-tab="suggestions">
                <i class="fas fa-lightbulb"></i> Suggestions
            </button>
            <button class="tab-btn" data-tab="summary">
                <i class="fas fa-chart-pie"></i> Summary
            </button>
            <button class="tab-btn" data-tab="history">
                <i class="fas fa-history"></i> History
            </button>
            <a href="forecast.php" class="tab-btn forecast-link">
                <i class="fas fa-crystal-ball"></i> Forecast
            </a>
        </nav>

        <!-- Income Tab -->
        <div class="tab-content active" id="income">
            <div class="section-header">
                <h2><i class="fas fa-arrow-up"></i> Monthly Income</h2>
                <div class="total-badge positive">
                    Total: <?php echo CURRENCY_SYMBOL . number_format($totalIncome); ?>
                </div>
            </div>

            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Income Source</th>
                            <th>Category</th>
                            <th class="text-right">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($expenses as $expense): ?>
                            <?php if ($expense['type'] === 'income'): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($expense['name']); ?></strong></td>
                                <td><span class="category-badge"><?php echo htmlspecialchars($expense['category']); ?></span></td>
                                <td class="text-right amount positive"><?php echo CURRENCY_SYMBOL . number_format($expense['amount']); ?></td>
                            </tr>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="2"><strong>Total Income</strong></td>
                            <td class="text-right"><strong class="total-amount positive"><?php echo CURRENCY_SYMBOL . number_format($totalIncome); ?></strong></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Expenses Tab -->
        <div class="tab-content" id="expenses">
            <div class="section-header">
                <h2><i class="fas fa-receipt"></i> Monthly Expenses</h2>
                <div class="total-badge">
                    Total: <?php echo CURRENCY_SYMBOL . number_format($totalExpenses); ?>
                </div>
            </div>
            
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Expense</th>
                            <th>Category</th>
                            <th class="text-right">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($expenses as $expense): ?>
                            <?php if ($expense['type'] === 'expense'): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($expense['name']); ?></strong></td>
                                <td><span class="category-badge"><?php echo htmlspecialchars($expense['category']); ?></span></td>
                                <td class="text-right amount"><?php echo CURRENCY_SYMBOL . number_format($expense['amount']); ?></td>
                            </tr>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="2"><strong>Total Expenses</strong></td>
                            <td class="text-right"><strong class="total-amount"><?php echo CURRENCY_SYMBOL . number_format($totalExpenses); ?></strong></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Assets Tab -->
        <div class="tab-content" id="assets">
            <div class="section-header">
                <h2><i class="fas fa-coins"></i> Assets</h2>
                <div class="total-badge positive colorWHite">
                    Total: <?php echo CURRENCY_SYMBOL . number_format($totalAssets); ?>
                </div>
            </div>
            
            <div class="cards-grid">
                <?php foreach ($assets as $asset): ?>
                <div class="asset-card">
                    <div class="card-icon">
                        <i class="fas fa-<?php 
                            echo match($asset['category']) {
                                'Real Estate' => 'home',
                                'Vehicle' => 'car',
                                'Precious Metals' => 'gem',
                                'Cash' => 'money-bill-wave',
                                'Investment' => 'chart-line',
                                default => 'box'
                            };
                        ?>"></i>
                    </div>
                    <div class="card-content">
                        <h3><?php echo htmlspecialchars($asset['name']); ?></h3>
                        <p class="category"><?php echo htmlspecialchars($asset['category']); ?></p>
                        <p class="value"><?php echo CURRENCY_SYMBOL . number_format($asset['value']); ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Liabilities Tab -->
        <div class="tab-content" id="liabilities">
            <div class="section-header">
                <h2><i class="fas fa-credit-card"></i> Liabilities</h2>
                <div class="total-badge negative">
                    Total: <?php echo CURRENCY_SYMBOL . number_format($totalLiabilities); ?>
                </div>
            </div>
            
            <div class="cards-grid">
                <?php foreach ($liabilities as $liability): ?>
                <div class="liability-card">
                    <div class="card-icon">
                        <i class="fas fa-<?php 
                            echo match($liability['category']) {
                                'Loan' => 'hand-holding-usd',
                                'Credit Card' => 'credit-card',
                                'Mortgage' => 'home',
                                'Personal Loan' => 'user',
                                'Vehicle Loan' => 'car',
                                default => 'money-bill-wave'
                            };
                        ?>"></i>
                    </div>
                    <div class="card-content">
                        <h3><?php echo htmlspecialchars($liability['name']); ?></h3>
                        <p class="category"><?php echo htmlspecialchars($liability['category']); ?> • <?php echo $liability['interest_rate']; ?>%</p>
                        <p class="value"><?php echo CURRENCY_SYMBOL . number_format($liability['amount']); ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Reports Tab -->
        <div class="tab-content" id="reports">
            <div class="section-header">
                <h2><i class="fas fa-chart-bar"></i> Financial Reports & Analytics</h2>
            </div>

            <!-- Financial Health Score -->
            <div class="report-section">
                <h3><i class="fas fa-heartbeat"></i> Financial Health Score</h3>
                <div class="health-score-container">
                    <div class="health-score-circle">
                        <div class="score-display">
                            <span class="score-number"><?php echo $financialHealthScore['score']; ?></span>
                            <span class="score-total">/<?php echo $financialHealthScore['max_score']; ?></span>
                            <div class="score-grade"><?php echo $financialHealthScore['grade']; ?></div>
                            <div class="score-status"><?php echo $financialHealthScore['status']; ?></div>
                        </div>
                    </div>
                    <div class="health-factors">
                        <?php foreach ($financialHealthScore['factors'] as $factor): ?>
                        <div class="factor-item">
                            <div class="factor-name"><?php echo $factor['name']; ?></div>
                            <div class="factor-progress">
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: <?php echo ($factor['score'] / $factor['max']) * 100; ?>%"></div>
                                </div>
                                <span class="factor-score"><?php echo $factor['score']; ?>/<?php echo $factor['max']; ?></span>
                            </div>
                            <div class="factor-value"><?php echo $factor['value']; ?></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Income vs Expenses Report -->
            <div class="report-section">
                <h3><i class="fas fa-balance-scale"></i> Income vs Expenses (Last 6 Months)</h3>
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Month</th>
                                <th class="text-right">Income</th>
                                <th class="text-right">Expenses</th>
                                <th class="text-right">Savings</th>
                                <th class="text-right">Savings Rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($incomeVsExpensesReport as $data): ?>
                            <tr>
                                <td><strong><?php echo $data['month_name']; ?></strong></td>
                                <td class="text-right amount positive"><?php echo CURRENCY_SYMBOL . number_format($data['income']); ?></td>
                                <td class="text-right amount"><?php echo CURRENCY_SYMBOL . number_format($data['expenses']); ?></td>
                                <td class="text-right amount <?php echo $data['savings'] >= 0 ? 'positive' : 'negative'; ?>">
                                    <?php echo CURRENCY_SYMBOL . number_format($data['savings']); ?>
                                </td>
                                <td class="text-right">
                                    <span class="savings-rate <?php echo $data['savings_rate'] >= 20 ? 'excellent' : ($data['savings_rate'] >= 10 ? 'good' : 'poor'); ?>">
                                        <?php echo number_format($data['savings_rate'], 1); ?>%
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Budget Analysis -->
            <div class="report-section">
                <h3><i class="fas fa-calculator"></i> Budget Analysis - <?php echo date('F Y', strtotime($selectedMonth . '-01')); ?></h3>
                <div class="budget-overview">
                    <div class="budget-summary">
                        <div class="budget-item">
                            <span class="label">Total Income:</span>
                            <span class="value positive"><?php echo CURRENCY_SYMBOL . number_format($budgetAnalysis['total_income']); ?></span>
                        </div>
                        <div class="budget-item">
                            <span class="label">Total Expenses:</span>
                            <span class="value"><?php echo CURRENCY_SYMBOL . number_format($budgetAnalysis['total_expenses']); ?></span>
                        </div>
                        <div class="budget-item">
                            <span class="label">Savings Rate:</span>
                            <span class="value <?php echo $budgetAnalysis['savings_rate'] >= 20 ? 'excellent' : ($budgetAnalysis['savings_rate'] >= 10 ? 'good' : 'poor'); ?>">
                                <?php echo number_format($budgetAnalysis['savings_rate'], 1); ?>%
                            </span>
                        </div>
                    </div>
                </div>
                
                <div class="budget-categories">
                    <?php foreach ($budgetAnalysis['categories'] as $category): ?>
                    <div class="budget-category-item">
                        <div class="category-header">
                            <span class="category-name"><?php echo $category['category']; ?></span>
                            <span class="category-amount"><?php echo CURRENCY_SYMBOL . number_format($category['amount']); ?></span>
                            <span class="category-percentage <?php echo $category['status']; ?>">
                                <?php echo number_format($category['percentage'], 1); ?>%
                            </span>
                        </div>
                        <div class="category-progress">
                            <div class="progress-bar">
                                <div class="progress-fill <?php echo $category['status']; ?>" 
                                     style="width: <?php echo min($category['percentage'], 100); ?>%"></div>
                            </div>
                            <span class="recommended">Recommended: <?php echo $category['recommended']; ?>%</span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Category Expense Analysis -->
            <div class="report-section">
                <h3><i class="fas fa-tags"></i> Category Expense Analysis (Last 3 Months)</h3>
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Category</th>
                                <th class="text-right">Total Amount</th>
                                <th class="text-right">Average</th>
                                <th class="text-center">Transactions</th>
                                <th class="text-right">Min Amount</th>
                                <th class="text-right">Max Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($categoryExpenseAnalysis as $category): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($category['category']); ?></strong></td>
                                <td class="text-right amount"><?php echo CURRENCY_SYMBOL . number_format($category['total_amount']); ?></td>
                                <td class="text-right"><?php echo CURRENCY_SYMBOL . number_format($category['avg_amount']); ?></td>
                                <td class="text-center"><?php echo $category['transaction_count']; ?></td>
                                <td class="text-right"><?php echo CURRENCY_SYMBOL . number_format($category['min_amount']); ?></td>
                                <td class="text-right"><?php echo CURRENCY_SYMBOL . number_format($category['max_amount']); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Cash Flow Analysis -->
            <div class="report-section">
                <h3><i class="fas fa-water"></i> Cash Flow Analysis (Last 12 Months)</h3>
                <div class="cash-flow-chart">
                    <?php 
                    $maxFlow = 0;
                    foreach ($cashFlowAnalysis as $data) {
                        $maxFlow = max($maxFlow, abs($data['net_cash_flow']));
                    }
                    ?>
                    <div class="cash-flow-bars">
                        <?php foreach (array_slice($cashFlowAnalysis, -6) as $data): ?>
                        <div class="cash-flow-bar-container">
                            <div class="cash-flow-bar <?php echo $data['cash_flow_status']; ?>" 
                                 style="height: <?php echo $maxFlow > 0 ? (abs($data['net_cash_flow']) / $maxFlow) * 100 : 0; ?>%">
                                <span class="flow-value">
                                    <?php echo CURRENCY_SYMBOL . number_format(abs($data['net_cash_flow']) / 1000, 0) . 'K'; ?>
                                </span>
                            </div>
                            <span class="flow-label"><?php echo date('M', strtotime($data['month'] . '-01')); ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Month</th>
                                <th class="text-right">Income</th>
                                <th class="text-right">Expenses</th>
                                <th class="text-right">Net Cash Flow</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_slice($cashFlowAnalysis, 0, 6) as $data): ?>
                            <tr>
                                <td><strong><?php echo $data['month_name']; ?></strong></td>
                                <td class="text-right amount positive"><?php echo CURRENCY_SYMBOL . number_format($data['income']); ?></td>
                                <td class="text-right amount"><?php echo CURRENCY_SYMBOL . number_format($data['expenses']); ?></td>
                                <td class="text-right amount <?php echo $data['cash_flow_status']; ?>">
                                    <?php echo CURRENCY_SYMBOL . number_format($data['net_cash_flow']); ?>
                                </td>
                                <td class="text-center">
                                    <span class="status-badge <?php echo $data['cash_flow_status']; ?>">
                                        <?php echo ucfirst($data['cash_flow_status']); ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Suggestions Tab -->
        <div class="tab-content" id="suggestions">
            <div class="section-header">
                <h2><i class="fas fa-lightbulb"></i> Financial Suggestions & Recommendations</h2>
            </div>

            <!-- Personal Financial Suggestions -->
            <div class="suggestions-grid">
                <!-- Education Suggestions -->
                <div class="suggestion-category">
                    <h3><i class="fas fa-graduation-cap"></i> Education & Skill Development</h3>
                    <?php foreach ($financialSuggestions['education'] as $suggestion): ?>
                    <div class="suggestion-card <?php echo $suggestion['type']; ?>">
                        <div class="suggestion-header">
                            <div class="suggestion-icon">
                                <i class="fas fa-<?php echo $suggestion['type'] === 'success' ? 'check-circle' : ($suggestion['type'] === 'warning' ? 'exclamation-triangle' : ($suggestion['type'] === 'critical' ? 'times-circle' : 'info-circle')); ?>"></i>
                            </div>
                            <div class="suggestion-title"><?php echo $suggestion['title']; ?></div>
                            <div class="priority-badge <?php echo $suggestion['priority']; ?>"><?php echo ucfirst($suggestion['priority']); ?></div>
                        </div>
                        <div class="suggestion-content">
                            <p class="suggestion-description"><?php echo $suggestion['description']; ?></p>
                            <div class="suggestion-action">
                                <strong>Action:</strong> <?php echo $suggestion['action']; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Investment Suggestions -->
                <div class="suggestion-category">
                    <h3><i class="fas fa-chart-line"></i> Investment Portfolio</h3>
                    <?php foreach ($financialSuggestions['investment'] as $suggestion): ?>
                    <div class="suggestion-card <?php echo $suggestion['type']; ?>">
                        <div class="suggestion-header">
                            <div class="suggestion-icon">
                                <i class="fas fa-<?php echo $suggestion['type'] === 'success' ? 'check-circle' : ($suggestion['type'] === 'warning' ? 'exclamation-triangle' : ($suggestion['type'] === 'critical' ? 'times-circle' : 'info-circle')); ?>"></i>
                            </div>
                            <div class="suggestion-title"><?php echo $suggestion['title']; ?></div>
                            <div class="priority-badge <?php echo $suggestion['priority']; ?>"><?php echo ucfirst($suggestion['priority']); ?></div>
                        </div>
                        <div class="suggestion-content">
                            <p class="suggestion-description"><?php echo $suggestion['description']; ?></p>
                            <div class="suggestion-action">
                                <strong>Action:</strong> <?php echo $suggestion['action']; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Savings Suggestions -->
                <div class="suggestion-category">
                    <h3><i class="fas fa-piggy-bank"></i> Savings & Emergency Fund</h3>
                    <?php foreach ($financialSuggestions['savings'] as $suggestion): ?>
                    <div class="suggestion-card <?php echo $suggestion['type']; ?>">
                        <div class="suggestion-header">
                            <div class="suggestion-icon">
                                <i class="fas fa-<?php echo $suggestion['type'] === 'success' ? 'check-circle' : ($suggestion['type'] === 'warning' ? 'exclamation-triangle' : ($suggestion['type'] === 'critical' ? 'times-circle' : 'info-circle')); ?>"></i>
                            </div>
                            <div class="suggestion-title"><?php echo $suggestion['title']; ?></div>
                            <div class="priority-badge <?php echo $suggestion['priority']; ?>"><?php echo ucfirst($suggestion['priority']); ?></div>
                        </div>
                        <div class="suggestion-content">
                            <p class="suggestion-description"><?php echo $suggestion['description']; ?></p>
                            <div class="suggestion-action">
                                <strong>Action:</strong> <?php echo $suggestion['action']; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>

                    <?php foreach ($financialSuggestions['emergency'] as $suggestion): ?>
                    <div class="suggestion-card <?php echo $suggestion['type']; ?>">
                        <div class="suggestion-header">
                            <div class="suggestion-icon">
                                <i class="fas fa-<?php echo $suggestion['type'] === 'success' ? 'check-circle' : ($suggestion['type'] === 'warning' ? 'exclamation-triangle' : ($suggestion['type'] === 'critical' ? 'times-circle' : 'info-circle')); ?>"></i>
                            </div>
                            <div class="suggestion-title"><?php echo $suggestion['title']; ?></div>
                            <div class="priority-badge <?php echo $suggestion['priority']; ?>"><?php echo ucfirst($suggestion['priority']); ?></div>
                        </div>
                        <div class="suggestion-content">
                            <p class="suggestion-description"><?php echo $suggestion['description']; ?></p>
                            <div class="suggestion-action">
                                <strong>Action:</strong> <?php echo $suggestion['action']; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Debt Management -->
                <div class="suggestion-category">
                    <h3><i class="fas fa-credit-card"></i> Debt Management</h3>
                    <?php foreach ($financialSuggestions['debt'] as $suggestion): ?>
                    <div class="suggestion-card <?php echo $suggestion['type']; ?>">
                        <div class="suggestion-header">
                            <div class="suggestion-icon">
                                <i class="fas fa-<?php echo $suggestion['type'] === 'success' ? 'check-circle' : ($suggestion['type'] === 'warning' ? 'exclamation-triangle' : ($suggestion['type'] === 'critical' ? 'times-circle' : 'info-circle')); ?>"></i>
                            </div>
                            <div class="suggestion-title"><?php echo $suggestion['title']; ?></div>
                            <div class="priority-badge <?php echo $suggestion['priority']; ?>"><?php echo ucfirst($suggestion['priority']); ?></div>
                        </div>
                        <div class="suggestion-content">
                            <p class="suggestion-description"><?php echo $suggestion['description']; ?></p>
                            <div class="suggestion-action">
                                <strong>Action:</strong> <?php echo $suggestion['action']; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Tax Saving -->
                <?php if (!empty($financialSuggestions['tax'])): ?>
                <div class="suggestion-category">
                    <h3><i class="fas fa-receipt"></i> Tax Saving</h3>
                    <?php foreach ($financialSuggestions['tax'] as $suggestion): ?>
                    <div class="suggestion-card <?php echo $suggestion['type']; ?>">
                        <div class="suggestion-header">
                            <div class="suggestion-icon">
                                <i class="fas fa-info-circle"></i>
                            </div>
                            <div class="suggestion-title"><?php echo $suggestion['title']; ?></div>
                            <div class="priority-badge <?php echo $suggestion['priority']; ?>"><?php echo ucfirst($suggestion['priority']); ?></div>
                        </div>
                        <div class="suggestion-content">
                            <p class="suggestion-description"><?php echo $suggestion['description']; ?></p>
                            <div class="suggestion-action">
                                <strong>Action:</strong> <?php echo $suggestion['action']; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>

            <!-- Goal-Based Financial Planning -->
            <div class="goals-section">
                <h3><i class="fas fa-target"></i> Goal-Based Financial Planning</h3>
                <div class="goals-grid">
                    <?php foreach ($goalBasedSuggestions as $goalKey => $goal): ?>
                    <div class="goal-card">
                        <div class="goal-header">
                            <div class="goal-icon">
                                <i class="fas fa-<?php echo $goalKey === 'child_education' ? 'graduation-cap' : ($goalKey === 'retirement' ? 'user-clock' : 'home'); ?>"></i>
                            </div>
                            <h4><?php echo $goal['goal']; ?></h4>
                            <div class="feasibility-badge <?php echo strtolower($goal['feasibility']); ?>">
                                <?php echo $goal['feasibility']; ?>
                            </div>
                        </div>
                        <div class="goal-details">
                            <div class="goal-item">
                                <span class="label">Target Amount:</span>
                                <span class="value">₹<?php echo number_format($goal['target_amount']); ?></span>
                            </div>
                            <div class="goal-item">
                                <span class="label">Time Horizon:</span>
                                <span class="value"><?php echo $goal['time_horizon']; ?></span>
                            </div>
                            <div class="goal-item">
                                <span class="label">Required Monthly SIP:</span>
                                <span class="value">₹<?php echo number_format($goal['required_monthly_sip']); ?></span>
                            </div>
                        </div>
                        <div class="goal-recommendation">
                            <strong>Recommendation:</strong>
                            <p><?php echo $goal['recommendation']; ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Investment Recommendations -->
            <div class="investment-section">
                <h3><i class="fas fa-chart-pie"></i> Personalized Investment Recommendations</h3>
                <div class="investment-allocation">
                    <div class="allocation-summary">
                        <h4>Recommended Asset Allocation</h4>
                        <div class="allocation-chart">
                            <div class="allocation-item">
                                <div class="allocation-bar equity" style="width: <?php echo $investmentRecommendations['asset_allocation']['equity']; ?>%"></div>
                                <span>Equity: <?php echo $investmentRecommendations['asset_allocation']['equity']; ?>%</span>
                            </div>
                            <div class="allocation-item">
                                <div class="allocation-bar debt" style="width: <?php echo $investmentRecommendations['asset_allocation']['debt']; ?>%"></div>
                                <span>Debt: <?php echo $investmentRecommendations['asset_allocation']['debt']; ?>%</span>
                            </div>
                        </div>
                        <div class="monthly-investment">
                            <strong>Recommended Monthly Investment: ₹<?php echo number_format($investmentRecommendations['monthly_investment']); ?></strong>
                        </div>
                    </div>

                    <div class="investment-breakdown">
                        <div class="investment-category">
                            <h5><i class="fas fa-arrow-trend-up"></i> Equity Investments (₹<?php echo number_format($investmentRecommendations['equity_funds']['amount']); ?>/month)</h5>
                            <ul>
                                <?php foreach ($investmentRecommendations['equity_funds']['suggestions'] as $suggestion): ?>
                                <li><?php echo $suggestion; ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <div class="investment-category">
                            <h5><i class="fas fa-shield-alt"></i> Debt Investments (₹<?php echo number_format($investmentRecommendations['debt_funds']['amount']); ?>/month)</h5>
                            <ul>
                                <?php foreach ($investmentRecommendations['debt_funds']['suggestions'] as $suggestion): ?>
                                <li><?php echo $suggestion; ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Loan Management & Quick Closure Tips -->
            <?php if (!empty($loanClosureStrategies)): ?>
            <div class="loan-management-section">
                <h3><i class="fas fa-university"></i> Loan Management & Quick Closure Strategies</h3>
                
                <!-- Debt Payoff Strategies -->
                <div class="debt-strategies">
                    <h4><i class="fas fa-strategy"></i> Debt Payoff Strategies</h4>
                    <div class="strategy-comparison">
                        <div class="strategy-card avalanche">
                            <div class="strategy-header">
                                <h5>🔥 Debt Avalanche Method</h5>
                                <div class="strategy-badge optimal">Mathematically Optimal</div>
                            </div>
                            <p><strong>Strategy:</strong> <?php echo $debtPayoffStrategies['avalanche']['strategy']; ?></p>
                            <p><strong>Benefit:</strong> <?php echo $debtPayoffStrategies['avalanche']['benefit']; ?></p>
                            <p><strong>Best For:</strong> <?php echo $debtPayoffStrategies['avalanche']['best_for']; ?></p>
                            <div class="debt-order">
                                <strong>Priority Order:</strong>
                                <ol>
                                    <?php foreach ($debtPayoffStrategies['avalanche']['order'] as $debt): ?>
                                    <li><?php echo $debt['name']; ?> - <?php echo $debt['interest_rate']; ?>% interest</li>
                                    <?php endforeach; ?>
                                </ol>
                            </div>
                        </div>
                        
                        <div class="strategy-card snowball">
                            <div class="strategy-header">
                                <h5>⛄ Debt Snowball Method</h5>
                                <div class="strategy-badge motivational">Motivational</div>
                            </div>
                            <p><strong>Strategy:</strong> <?php echo $debtPayoffStrategies['snowball']['strategy']; ?></p>
                            <p><strong>Benefit:</strong> <?php echo $debtPayoffStrategies['snowball']['benefit']; ?></p>
                            <p><strong>Best For:</strong> <?php echo $debtPayoffStrategies['snowball']['best_for']; ?></p>
                            <div class="debt-order">
                                <strong>Priority Order:</strong>
                                <ol>
                                    <?php foreach ($debtPayoffStrategies['snowball']['order'] as $debt): ?>
                                    <li><?php echo $debt['name']; ?> - ₹<?php echo number_format($debt['amount']); ?></li>
                                    <?php endforeach; ?>
                                </ol>
                            </div>
                        </div>
                    </div>
                    <div class="extra-payment-info">
                        <strong>Available for Extra Payments: ₹<?php echo number_format($debtPayoffStrategies['extra_payment_available']); ?> per month</strong>
                    </div>
                </div>

                <!-- Individual Loan Strategies -->
                <div class="loan-strategies">
                    <h4><i class="fas fa-calculator"></i> Individual Loan Closure Strategies</h4>
                    <?php foreach ($loanClosureStrategies as $loanStrategy): ?>
                    <div class="loan-strategy-card">
                        <div class="loan-header">
                            <h5><?php echo $loanStrategy['loan_name']; ?></h5>
                            <div class="loan-details">
                                <span>₹<?php echo number_format($loanStrategy['principal']); ?></span>
                                <span>@ <?php echo $loanStrategy['interest_rate']; ?>%</span>
                            </div>
                        </div>
                        
                        <div class="strategies-grid">
                            <?php foreach ($loanStrategy['strategies'] as $strategy): ?>
                            <div class="strategy-option <?php echo strtolower(str_replace(' ', '-', $strategy['type'])); ?>">
                                <div class="strategy-type"><?php echo $strategy['type']; ?></div>
                                <div class="strategy-desc"><?php echo $strategy['description']; ?></div>
                                <div class="strategy-metrics">
                                    <?php if (isset($strategy['time_to_close'])): ?>
                                    <div class="metric">
                                        <span class="label">Time to Close:</span>
                                        <span class="value"><?php echo $strategy['time_to_close']; ?> months</span>
                                    </div>
                                    <?php endif; ?>
                                    <?php if (isset($strategy['interest_saved'])): ?>
                                    <div class="metric">
                                        <span class="label">Interest Saved:</span>
                                        <span class="value positive">₹<?php echo number_format($strategy['interest_saved']); ?></span>
                                    </div>
                                    <?php endif; ?>
                                    <div class="metric">
                                        <span class="label">Feasibility:</span>
                                        <span class="value <?php echo strtolower($strategy['feasibility']); ?>"><?php echo $strategy['feasibility']; ?></span>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Loan Optimization Tips -->
                <div class="optimization-tips">
                    <h4><i class="fas fa-lightbulb"></i> Loan Optimization Tips</h4>
                    
                    <!-- General Tips -->
                    <div class="tips-category">
                        <h5>🎯 Universal Strategies (Apply to All Loans)</h5>
                        <div class="tips-grid">
                            <?php foreach ($loanOptimizationTips['general'] as $tip): ?>
                            <div class="tip-card general">
                                <div class="tip-header">
                                    <h6><?php echo $tip['title']; ?></h6>
                                </div>
                                <p class="tip-description"><?php echo $tip['description']; ?></p>
                                <div class="tip-benefit">
                                    <strong>Benefit:</strong> <?php echo $tip['benefit']; ?>
                                </div>
                                <div class="tip-implementation">
                                    <strong>How to:</strong> <?php echo $tip['implementation']; ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Loan-Specific Tips -->
                    <?php if (isset($loanOptimizationTips['loan_specific'])): ?>
                    <?php foreach ($loanOptimizationTips['loan_specific'] as $loanName => $tips): ?>
                    <div class="tips-category">
                        <h5>🏦 Specific Tips for <?php echo $loanName; ?></h5>
                        <div class="tips-grid">
                            <?php foreach ($tips as $tip): ?>
                            <div class="tip-card specific">
                                <div class="tip-header">
                                    <h6><?php echo $tip['title']; ?></h6>
                                </div>
                                <p class="tip-description"><?php echo $tip['description']; ?></p>
                                <div class="tip-benefit">
                                    <strong>Benefit:</strong> <?php echo $tip['benefit']; ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>

                    <!-- Emergency Strategies -->
                    <?php if (isset($loanOptimizationTips['emergency'])): ?>
                    <div class="tips-category emergency">
                        <h5>🚨 Emergency Debt Relief Strategies</h5>
                        <div class="emergency-notice">
                            <strong>⚠️ High Debt Alert:</strong> Your debt-to-income ratio suggests immediate action is needed.
                        </div>
                        <div class="tips-grid">
                            <?php foreach ($loanOptimizationTips['emergency'] as $tip): ?>
                            <div class="tip-card emergency">
                                <div class="tip-header">
                                    <h6><?php echo $tip['title']; ?></h6>
                                    <div class="urgency-badge"><?php echo $tip['urgency']; ?></div>
                                </div>
                                <p class="tip-description"><?php echo $tip['description']; ?></p>
                                <div class="tip-benefit">
                                    <strong>Benefit:</strong> <?php echo $tip['benefit']; ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Summary Tab -->
        <div class="tab-content" id="summary">
            <div class="section-header">
                <h2><i class="fas fa-chart-pie"></i> Financial Summary</h2>
            </div>
            
            <div class="summary-grid">
                <div class="summary-card">
                    <div class="summary-icon positive">
                        <i class="fas fa-coins"></i>
                    </div>
                    <div class="summary-info">
                        <h3>Total Assets</h3>
                        <p class="summary-amount positive"><?php echo CURRENCY_SYMBOL . number_format($totalAssets); ?></p>
                    </div>
                </div>
                
                <div class="summary-card">
                    <div class="summary-icon negative">
                        <i class="fas fa-credit-card"></i>
                    </div>
                    <div class="summary-info">
                        <h3>Total Liabilities</h3>
                        <p class="summary-amount negative"><?php echo CURRENCY_SYMBOL . number_format($totalLiabilities); ?></p>
                    </div>
                </div>
                
                <div class="summary-card">
                    <div class="summary-icon warning">
                        <i class="fas fa-receipt"></i>
                    </div>
                    <div class="summary-info">
                        <h3>Monthly Expenses</h3>
                        <p class="summary-amount"><?php echo CURRENCY_SYMBOL . number_format($totalExpenses); ?></p>
                    </div>
                </div>
                
                <div class="summary-card highlight">
                    <div class="summary-icon <?php echo $netWorth >= 0 ? 'positive' : 'negative'; ?>">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="summary-info">
                        <h3>Net Worth</h3>
                        <p class="summary-amount <?php echo $netWorth >= 0 ? 'positive' : 'negative'; ?>">
                            <?php echo CURRENCY_SYMBOL . number_format($netWorth); ?>
                        </p>
                    </div>
                </div>
            </div>

            <div class="category-breakdown">
                <h3><i class="fas fa-chart-bar"></i> Expenses by Category</h3>
                <div class="category-list">
                    <?php 
                    arsort($expensesByCategory);
                    foreach ($expensesByCategory as $category => $amount): 
                        $percentage = $totalExpenses > 0 ? ($amount / $totalExpenses) * 100 : 0;
                    ?>
                    <div class="category-item">
                        <div class="category-info">
                            <span class="category-name"><?php echo htmlspecialchars($category); ?></span>
                            <span class="category-amount"><?php echo CURRENCY_SYMBOL . number_format($amount); ?></span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: <?php echo $percentage; ?>%"></div>
                        </div>
                        <span class="category-percentage"><?php echo number_format($percentage, 1); ?>%</span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- History Tab -->
        <div class="tab-content" id="history">
            <div class="section-header">
                <h2><i class="fas fa-history"></i> Monthly History & Comparison</h2>
            </div>
            
            <div class="history-container">
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Month</th>
                                <th class="text-right">Expenses</th>
                                <th class="text-right">Assets</th>
                                <th class="text-right">Liabilities</th>
                                <th class="text-right">Net Worth</th>
                                <th class="text-center">Trend</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $previousNetWorth = null;
                            foreach ($monthlyComparison as $data): 
                                $trend = '';
                                $trendClass = '';
                                if ($previousNetWorth !== null) {
                                    if ($data['net_worth'] > $previousNetWorth) {
                                        $trend = '↑';
                                        $trendClass = 'trend-up';
                                    } elseif ($data['net_worth'] < $previousNetWorth) {
                                        $trend = '↓';
                                        $trendClass = 'trend-down';
                                    } else {
                                        $trend = '→';
                                        $trendClass = 'trend-neutral';
                                    }
                                }
                                $previousNetWorth = $data['net_worth'];
                            ?>
                            <tr onclick="window.location.href='?month=<?php echo $data['month']; ?>'" style="cursor: pointer;">
                                <td><strong><?php echo $data['month_name']; ?></strong></td>
                                <td class="text-right amount"><?php echo CURRENCY_SYMBOL . number_format($data['expenses']); ?></td>
                                <td class="text-right amount positive"><?php echo CURRENCY_SYMBOL . number_format($data['assets']); ?></td>
                                <td class="text-right amount negative"><?php echo CURRENCY_SYMBOL . number_format($data['liabilities']); ?></td>
                                <td class="text-right amount <?php echo $data['net_worth'] >= 0 ? 'positive' : 'negative'; ?>">
                                    <strong><?php echo CURRENCY_SYMBOL . number_format($data['net_worth']); ?></strong>
                                </td>
                                <td class="text-center">
                                    <span class="trend-indicator <?php echo $trendClass; ?>"><?php echo $trend; ?></span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="history-charts">
                    <div class="chart-card">
                        <h3><i class="fas fa-chart-line"></i> Net Worth Trend</h3>
                        <div class="simple-chart">
                            <?php 
                            if (!empty($monthlyComparison)) {
                                $maxNetWorth = max(array_column($monthlyComparison, 'net_worth'));
                                $minNetWorth = min(array_column($monthlyComparison, 'net_worth'));
                                $range = $maxNetWorth - $minNetWorth;
                                foreach (array_reverse($monthlyComparison) as $data): 
                                    $height = $range > 0 ? (($data['net_worth'] - $minNetWorth) / $range) * 100 : 50;
                                    $color = $data['net_worth'] >= 0 ? 'positive' : 'negative';
                            ?>
                            <div class="chart-bar-container">
                                <div class="chart-bar <?php echo $color; ?>" style="height: <?php echo max($height, 5) . '%'; ?>">
                                    <span class="chart-value"><?php echo number_format($data['net_worth'] / 100000, 1); ?>L</span>
                                </div>
                                <span class="chart-label"><?php echo date('M', strtotime($data['month'] . '-01')); ?></span>
                            </div>
                            <?php endforeach; } ?>
                        </div>
                    </div>

                    <div class="chart-card">
                        <h3><i class="fas fa-chart-bar"></i> Expenses Trend</h3>
                        <div class="simple-chart">
                            <?php 
                            if (!empty($monthlyComparison)) {
                                $maxExpenses = max(array_column($monthlyComparison, 'expenses'));
                                foreach (array_reverse($monthlyComparison) as $data): 
                                    $height = $maxExpenses > 0 ? ($data['expenses'] / $maxExpenses) * 100 : 0;
                            ?>
                            <div class="chart-bar-container">
                                <div class="chart-bar expense-bar" style="height: <?php echo max($height, 5) . '%'; ?>">
                                    <span class="chart-value"><?php echo number_format($data['expenses'] / 1000, 0); ?>K</span>
                                </div>
                                <span class="chart-label"><?php echo date('M', strtotime($data['month'] . '-01')); ?></span>
                            </div>
                            <?php endforeach; } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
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
        
        function changeMonth(month) {
            if (month === 'new') {
                const newMonth = prompt('Enter new month (YYYY-MM):', '<?php echo date('Y-m'); ?>');
                if (newMonth && /^\d{4}-\d{2}$/.test(newMonth)) {
                    window.location.href = '?month=' + newMonth;
                }
            } else {
                window.location.href = '?month=' + month;
            }
        }
        
        // Initialize DataTables
        $(document).ready(function() {
            // Initialize all tables with DataTables
            if ($('.data-table').length > 0) {
                $('.data-table').each(function() {
                    $(this).DataTable({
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
                });
                console.log('DataTables initialized for', $('.data-table').length, 'tables');
            }
            
            // Tab functionality
            $('.tab-btn').on('click', function(e) {
                if ($(this).is('a')) return; // Skip for forecast link
                
                e.preventDefault();
                const targetTab = $(this).data('tab');
                
                // Remove active class from all tabs and content
                $('.tab-btn').removeClass('active');
                $('.tab-content').removeClass('active');
                
                // Add active class to clicked tab and corresponding content
                $(this).addClass('active');
                $('#' + targetTab).addClass('active');
            });
        });
    </script>
</body>
</html>
