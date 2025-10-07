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
    
    <!-- Custom Styles -->
    <link rel="stylesheet" href="assets/css/dashboard-styles.css">
</head>
<body>
    <div class="container">
        <?php include 'components/header.php'; ?>
        
        <?php include 'components/dashboard-stats.php'; ?>

        <?php include 'components/navigation.php'; ?>

        <?php include 'components/income-tab.php'; ?>

        <?php include 'components/expenses-tab.php'; ?>

        <?php include 'components/assets-tab.php'; ?>

        <?php include 'components/liabilities-tab.php'; ?>

        <?php include 'components/reports-tab.php'; ?>

        <?php include 'components/suggestions-tab.php'; ?>

        <?php include 'components/summary-tab.php'; ?>

        <?php include 'components/history-tab.php'; ?>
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
                const newMonth = prompt('Enter new month (YYYY-MM):');
                if (newMonth && /^\d{4}-\d{2}$/.test(newMonth)) {
                    window.location.href = '?month=' + newMonth;
                }
            } else {
                window.location.href = '?month=' + month;
            }
        }
        
        // Tab functionality
        $(document).ready(function() {
            // Initialize DataTables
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
