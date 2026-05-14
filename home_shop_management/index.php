<?php
$pageTitle = 'Dashboard - Home & Shop Manager';
$pageSubtitle = 'Financial overview for ' . date('F Y');
require_once 'includes/config.php';
require_once 'includes/header.php';

$db = getDB();

// ---- Dashboard Stats ----
// Home stats
$homeLoanBalance = $db->query("SELECT COALESCE(SUM(remaining_balance),0) AS total FROM home_loans WHERE status='active'")->fetchColumn();
$homeBillsPending = $db->query("SELECT COALESCE(SUM(bill_amount),0) AS total FROM home_bills WHERE status='pending'")->fetchColumn();
$homeExpensesMonth = $db->query("SELECT COALESCE(SUM(amount),0) AS total FROM home_expenses WHERE MONTH(expense_date)=MONTH(CURDATE()) AND YEAR(expense_date)=YEAR(CURDATE())")->fetchColumn();

// Shop stats
$shopLoanBalance = $db->query("SELECT COALESCE(SUM(remaining_balance),0) AS total FROM shop_loans WHERE status='active'")->fetchColumn();
$shopIncomeMonth = $db->query("SELECT COALESCE(SUM(amount),0) AS total FROM shop_income WHERE MONTH(income_date)=MONTH(CURDATE()) AND YEAR(income_date)=YEAR(CURDATE())")->fetchColumn();
$shopExpensesMonth = $db->query("SELECT COALESCE(SUM(amount),0) AS total FROM shop_expenses WHERE MONTH(expense_date)=MONTH(CURDATE()) AND YEAR(expense_date)=YEAR(CURDATE())")->fetchColumn();
$shopProfit = $shopIncomeMonth - $shopExpensesMonth;
$totalEmployees = $db->query("SELECT COUNT(*) FROM employees WHERE status='active'")->fetchColumn();

// Pending bills
$pendingHomeBills = $db->query("SELECT COUNT(*) FROM home_bills WHERE status IN('pending','overdue')")->fetchColumn();
$pendingShopBills = $db->query("SELECT COUNT(*) FROM shop_bills WHERE status IN('pending','overdue')")->fetchColumn();
$pendingSalaries  = $db->query("SELECT COUNT(*) FROM salary_records WHERE status='pending'")->fetchColumn();

// Monthly income chart data (last 6 months)
$incomeData = $db->query("
    SELECT DATE_FORMAT(income_date,'%b') as month, SUM(amount) as total
    FROM shop_income
    WHERE income_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
    GROUP BY MONTH(income_date), DATE_FORMAT(income_date,'%b')
    ORDER BY MONTH(income_date)
")->fetchAll();

$expenseData = $db->query("
    SELECT DATE_FORMAT(expense_date,'%b') as month, SUM(amount) as total
    FROM shop_expenses
    WHERE expense_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
    GROUP BY MONTH(expense_date), DATE_FORMAT(expense_date,'%b')
    ORDER BY MONTH(expense_date)
")->fetchAll();

// Home bills by type this year
$billsByType = $db->query("
    SELECT bill_type, COALESCE(SUM(paid_amount),0) as total
    FROM home_bills
    WHERE YEAR(bill_month)=YEAR(CURDATE()) AND status='paid'
    GROUP BY bill_type
")->fetchAll();

// Recent transactions
$recentIncome = $db->query("SELECT 'income' as type, description, amount, income_date as date, category FROM shop_income ORDER BY created_at DESC LIMIT 5")->fetchAll();
$recentExpense = $db->query("SELECT 'expense' as type, description, amount, expense_date as date, category FROM shop_expenses ORDER BY created_at DESC LIMIT 5")->fetchAll();
$recentTransactions = array_merge($recentIncome, $recentExpense);
usort($recentTransactions, fn($a, $b) => strcmp($b['date'], $a['date']));
$recentTransactions = array_slice($recentTransactions, 0, 8);
?>

<!-- ===== HERO BANNER ===== -->
<div class="dashboard-hero">
    <div>
        <div class="hero-title">Welcome Back! 👋</div>
        <div class="hero-subtitle">Here's your financial summary for <?= date('F Y') ?></div>
        <div style="margin-top:14px; display:flex; gap:10px; flex-wrap:wrap;">
            <?php if ($pendingHomeBills > 0): ?>
            <span class="badge badge-warning">⚡ <?= $pendingHomeBills ?> home bill<?= $pendingHomeBills > 1 ? 's' : '' ?> pending</span>
            <?php endif; ?>
            <?php if ($pendingShopBills > 0): ?>
            <span class="badge badge-warning">💡 <?= $pendingShopBills ?> shop bill<?= $pendingShopBills > 1 ? 's' : '' ?> pending</span>
            <?php endif; ?>
            <?php if ($pendingSalaries > 0): ?>
            <span class="badge badge-danger">💰 <?= $pendingSalaries ?> salary payment<?= $pendingSalaries > 1 ? 's' : '' ?> pending</span>
            <?php endif; ?>
            <?php if ($pendingHomeBills === 0 && $pendingShopBills === 0 && $pendingSalaries === 0): ?>
            <span class="badge badge-success">✅ All payments up to date</span>
            <?php endif; ?>
        </div>
    </div>
    <div class="hero-emoji">📊</div>
</div>

<!-- ===== QUICK ACTIONS ===== -->
<div class="quick-actions">
    <a href="<?= getPageUrl('pages/home_bills.php') ?>" class="quick-action">
        <div class="qa-icon">⚡</div>
        <div class="qa-label">Pay Home Bill</div>
    </a>
    <a href="<?= getPageUrl('pages/attendance.php') ?>" class="quick-action">
        <div class="qa-icon">📅</div>
        <div class="qa-label">Mark Attendance</div>
    </a>
    <a href="<?= getPageUrl('pages/income.php') ?>" class="quick-action">
        <div class="qa-icon">📈</div>
        <div class="qa-label">Add Income</div>
    </a>
    <a href="<?= getPageUrl('pages/expenses.php') ?>" class="quick-action">
        <div class="qa-icon">📉</div>
        <div class="qa-label">Add Expense</div>
    </a>
    <a href="<?= getPageUrl('pages/salary.php') ?>" class="quick-action">
        <div class="qa-icon">💰</div>
        <div class="qa-label">Process Salary</div>
    </a>
    <a href="<?= getPageUrl('pages/reports.php') ?>" class="quick-action">
        <div class="qa-icon">📋</div>
        <div class="qa-label">View Report</div>
    </a>
</div>

<!-- ===== STATS GRID ===== -->
<div class="stats-grid">
    <div class="stat-card indigo">
        <span class="stat-icon">🏦</span>
        <div class="stat-value"><?= 'Rs. ' . number_format($homeLoanBalance, 0) ?></div>
        <div class="stat-label">Home Loan Balance</div>
    </div>
    <div class="stat-card rose">
        <span class="stat-icon">⚡</span>
        <div class="stat-value"><?= 'Rs. ' . number_format($homeBillsPending, 0) ?></div>
        <div class="stat-label">Home Bills Pending</div>
    </div>
    <div class="stat-card amber">
        <span class="stat-icon">🏪</span>
        <div class="stat-value"><?= 'Rs. ' . number_format($shopLoanBalance, 0) ?></div>
        <div class="stat-label">Shop Loan Balance</div>
    </div>
    <div class="stat-card emerald">
        <span class="stat-icon">📈</span>
        <div class="stat-value"><?= 'Rs. ' . number_format($shopIncomeMonth, 0) ?></div>
        <div class="stat-label">Shop Income (This Month)</div>
    </div>
    <div class="stat-card rose">
        <span class="stat-icon">📉</span>
        <div class="stat-value"><?= 'Rs. ' . number_format($shopExpensesMonth, 0) ?></div>
        <div class="stat-label">Shop Expenses (This Month)</div>
    </div>
    <div class="stat-card <?= $shopProfit >= 0 ? 'emerald' : 'rose' ?>">
        <span class="stat-icon"><?= $shopProfit >= 0 ? '💚' : '🔴' ?></span>
        <div class="stat-value"><?= 'Rs. ' . number_format(abs($shopProfit), 0) ?></div>
        <div class="stat-label">Net Profit <?= $shopProfit < 0 ? '(Loss)' : '' ?> (This Month)</div>
    </div>
    <div class="stat-card indigo">
        <span class="stat-icon">👥</span>
        <div class="stat-value"><?= $totalEmployees ?></div>
        <div class="stat-label">Active Employees</div>
    </div>
    <div class="stat-card amber">
        <span class="stat-icon">🏠</span>
        <div class="stat-value"><?= 'Rs. ' . number_format($homeExpensesMonth, 0) ?></div>
        <div class="stat-label">Home Expenses (This Month)</div>
    </div>
</div>

<!-- ===== CHARTS ROW ===== -->
<div class="grid-2 mb-24">
    <!-- Income vs Expense Chart -->
    <div class="card">
        <div class="card-header">
            <div class="card-title">📊 Shop Income vs Expenses</div>
            <span class="badge badge-info">Last 6 Months</span>
        </div>
        <div class="card-body">
            <div class="chart-container">
                <canvas id="incomeExpenseChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Home Bills Donut -->
    <div class="card">
        <div class="card-header">
            <div class="card-title">🏠 Home Bills Breakdown</div>
            <span class="badge badge-info"><?= date('Y') ?></span>
        </div>
        <div class="card-body">
            <div class="chart-container">
                <canvas id="homeBillsChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- ===== RECENT TRANSACTIONS ===== -->
<div class="card">
    <div class="card-header">
        <div class="card-title">🕐 Recent Transactions</div>
        <a href="<?= getPageUrl('pages/reports.php') ?>" class="btn btn-outline btn-sm">View All</a>
    </div>
    <div class="table-wrapper">
        <?php if (empty($recentTransactions)): ?>
        <div class="empty-state">
            <div class="empty-icon">📋</div>
            <h3>No transactions yet</h3>
            <p>Start adding income or expenses to see them here</p>
        </div>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Type</th>
                    <th>Category</th>
                    <th>Description</th>
                    <th class="text-right">Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentTransactions as $t): ?>
                <tr>
                    <td><?= htmlspecialchars(date('d M Y', strtotime($t['date']))) ?></td>
                    <td>
                        <?php if ($t['type'] === 'income'): ?>
                        <span class="badge badge-success">📈 Income</span>
                        <?php else: ?>
                        <span class="badge badge-danger">📉 Expense</span>
                        <?php endif; ?>
                    </td>
                    <td><span style="color:var(--text-secondary)"><?= htmlspecialchars($t['category']) ?></span></td>
                    <td><?= htmlspecialchars($t['description']) ?></td>
                    <td class="text-right fw-700 <?= $t['type'] === 'income' ? 'text-emerald' : 'text-rose' ?>">
                        <?= ($t['type'] === 'income' ? '+' : '-') . ' Rs. ' . number_format($t['amount'], 2) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<?php
// Chart data for JS
$chartMonths    = array_column($incomeData, 'month');
$chartIncome    = array_column($incomeData, 'total');
$chartExpMonths = array_column($expenseData, 'month');
$chartExpense   = array_column($expenseData, 'total');

// Merge months
$allMonths = array_unique(array_merge($chartMonths, $chartExpMonths));
$incomeMap  = array_combine($chartMonths ?: [], $chartIncome ?: []);
$expenseMap = array_combine($chartExpMonths ?: [], $chartExpense ?: []);
$incomeVals  = array_map(fn($m) => $incomeMap[$m] ?? 0, $allMonths);
$expenseVals = array_map(fn($m) => $expenseMap[$m] ?? 0, $allMonths);

$billLabels = array_map('ucfirst', array_column($billsByType, 'bill_type'));
$billValues = array_column($billsByType, 'total');

$extraJs = "
const ctx1 = document.getElementById('incomeExpenseChart');
if(ctx1){
    new Chart(ctx1,{
        type:'bar',
        data:{
            labels:" . json_encode(array_values($allMonths)) . ",
            datasets:[
                {label:'Income',data:" . json_encode(array_values($incomeVals)) . ",backgroundColor:'rgba(16,185,129,0.7)',borderRadius:6},
                {label:'Expenses',data:" . json_encode(array_values($expenseVals)) . ",backgroundColor:'rgba(244,63,94,0.6)',borderRadius:6}
            ]
        },
        options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{labels:{color:'#94a3b8'}}},scales:{x:{ticks:{color:'#64748b'},grid:{color:'rgba(255,255,255,0.04)'}},y:{ticks:{color:'#64748b'},grid:{color:'rgba(255,255,255,0.04)'}}}}
    });
}
const ctx2 = document.getElementById('homeBillsChart');
if(ctx2){
    const hasData = " . (count($billLabels) > 0 ? 'true' : 'false') . ";
    if(hasData){
        new Chart(ctx2,{
            type:'doughnut',
            data:{
                labels:" . json_encode($billLabels) . ",
                datasets:[{data:" . json_encode($billValues) . ",backgroundColor:['rgba(99,102,241,0.8)','rgba(14,165,233,0.8)','rgba(16,185,129,0.8)','rgba(245,158,11,0.8)','rgba(244,63,94,0.8)'],borderWidth:0}]
            },
            options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{position:'bottom',labels:{color:'#94a3b8',padding:16}}}}
        });
    } else {
        ctx2.parentElement.innerHTML='<div class=\"empty-state\"><div class=\"empty-icon\">📊</div><h3>No bill data</h3><p>Add paid bills to see breakdown</p></div>';
    }
}
";
?>

<?php require_once 'includes/footer.php'; ?>
