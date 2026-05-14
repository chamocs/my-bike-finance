<?php
$pageTitle = 'Income & Outcome Report';
$pageSubtitle = 'Monthly and yearly financial reports';
require_once '../includes/config.php';
require_once '../includes/header.php';

$db = getDB();
$filterMonth = $_GET['month'] ?? date('Y-m');
$filterYear  = $_GET['year']  ?? date('Y');
[$fYear, $fMonth] = explode('-', $filterMonth);

// Monthly shop P&L
$shopIncome   = $db->prepare("SELECT COALESCE(SUM(amount),0) FROM shop_income WHERE YEAR(income_date)=:y AND MONTH(income_date)=:m");
$shopIncome->execute([':y'=>$fYear, ':m'=>$fMonth]);
$shopIncome = $shopIncome->fetchColumn();

$shopExpenses = $db->prepare("SELECT COALESCE(SUM(amount),0) FROM shop_expenses WHERE YEAR(expense_date)=:y AND MONTH(expense_date)=:m");
$shopExpenses->execute([':y'=>$fYear, ':m'=>$fMonth]);
$shopExpenses = $shopExpenses->fetchColumn();

$shopBillsAmt = $db->prepare("SELECT COALESCE(SUM(paid_amount),0) FROM shop_bills WHERE status='paid' AND YEAR(bill_month)=:y AND MONTH(bill_month)=:m");
$shopBillsAmt->execute([':y'=>$fYear, ':m'=>$fMonth]);
$shopBillsAmt = $shopBillsAmt->fetchColumn();

$salaryAmt = $db->prepare("SELECT COALESCE(SUM(net_salary),0) FROM salary_records WHERE status='paid' AND YEAR(salary_month)=:y AND MONTH(salary_month)=:m");
$salaryAmt->execute([':y'=>$fYear, ':m'=>$fMonth]);
$salaryAmt = $salaryAmt->fetchColumn();

$shopLoanPayments = $db->prepare("SELECT COALESCE(SUM(amount_paid),0) FROM shop_loan_payments WHERE YEAR(payment_date)=:y AND MONTH(payment_date)=:m");
$shopLoanPayments->execute([':y'=>$fYear, ':m'=>$fMonth]);
$shopLoanPayments = $shopLoanPayments->fetchColumn();

$totalShopOut = $shopExpenses + $shopBillsAmt + $salaryAmt + $shopLoanPayments;
$shopProfit   = $shopIncome - $totalShopOut;

// Monthly home expenses
$homeLoanPayments = $db->prepare("SELECT COALESCE(SUM(amount_paid),0) FROM home_loan_payments WHERE YEAR(payment_date)=:y AND MONTH(payment_date)=:m");
$homeLoanPayments->execute([':y'=>$fYear, ':m'=>$fMonth]);
$homeLoanPayments = $homeLoanPayments->fetchColumn();

$homeBillsAmt = $db->prepare("SELECT COALESCE(SUM(paid_amount),0) FROM home_bills WHERE status='paid' AND YEAR(bill_month)=:y AND MONTH(bill_month)=:m");
$homeBillsAmt->execute([':y'=>$fYear, ':m'=>$fMonth]);
$homeBillsAmt = $homeBillsAmt->fetchColumn();

$homeExpenses = $db->prepare("SELECT COALESCE(SUM(amount),0) FROM home_expenses WHERE YEAR(expense_date)=:y AND MONTH(expense_date)=:m");
$homeExpenses->execute([':y'=>$fYear, ':m'=>$fMonth]);
$homeExpenses = $homeExpenses->fetchColumn();

$totalHomeOut = $homeLoanPayments + $homeBillsAmt + $homeExpenses;

// Yearly chart data
$monthlyData = $db->prepare("
    SELECT m, 
        COALESCE(i.inc,0) as income,
        COALESCE(e.exp,0) as expenses
    FROM (SELECT 1 m UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9 UNION SELECT 10 UNION SELECT 11 UNION SELECT 12) months
    LEFT JOIN (SELECT MONTH(income_date) m, SUM(amount) inc FROM shop_income WHERE YEAR(income_date)=:y GROUP BY MONTH(income_date)) i USING(m)
    LEFT JOIN (SELECT MONTH(expense_date) m, SUM(amount) exp FROM shop_expenses WHERE YEAR(expense_date)=:y GROUP BY MONTH(expense_date)) e USING(m)
    ORDER BY m
");
$monthlyData->execute([':y'=>$fYear]);
$monthlyData = $monthlyData->fetchAll();

$chartLabels  = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
$chartIncome  = array_column($monthlyData, 'income');
$chartExpense = array_column($monthlyData, 'expenses');

// Income by category
$incCatData = $db->prepare("SELECT category, SUM(amount) as total FROM shop_income WHERE YEAR(income_date)=:y AND MONTH(income_date)=:m GROUP BY category ORDER BY total DESC");
$incCatData->execute([':y'=>$fYear, ':m'=>$fMonth]);
$incCatData = $incCatData->fetchAll();

// Expense by category
$expCatData = $db->prepare("SELECT category, SUM(amount) as total FROM shop_expenses WHERE YEAR(expense_date)=:y AND MONTH(expense_date)=:m GROUP BY category ORDER BY total DESC");
$expCatData->execute([':y'=>$fYear, ':m'=>$fMonth]);
$expCatData = $expCatData->fetchAll();
?>

<div class="section-header">
    <h1 class="section-title"><span class="icon">📋</span> Income & Outcome Report</h1>
    <a href="?month=<?= $filterMonth ?>&print=1" target="_blank" class="btn btn-outline">🖨️ Print</a>
</div>

<!-- Filter -->
<div class="card mb-24">
    <div class="card-body">
        <form method="GET" style="display:flex;gap:16px;align-items:flex-end;flex-wrap:wrap">
            <div class="form-group" style="margin-bottom:0">
                <label class="form-label">Report Month</label>
                <input type="month" class="form-control" name="month" value="<?= $filterMonth ?>">
            </div>
            <button type="submit" class="btn btn-primary">📊 Generate Report</button>
        </form>
    </div>
</div>

<!-- SHOP P&L -->
<div class="grid-2 mb-24">
    <div class="card">
        <div class="card-header">
            <div class="card-title">🏪 Shop P&L - <?= date('F Y', mktime(0,0,0,$fMonth,1,$fYear)) ?></div>
            <span class="badge <?= $shopProfit >= 0 ? 'badge-success' : 'badge-danger' ?>"><?= $shopProfit >= 0 ? 'PROFIT' : 'LOSS' ?></span>
        </div>
        <div class="card-body">
            <div class="summary-row">
                <span class="label">📈 Total Income</span>
                <span class="value text-emerald">Rs. <?= number_format($shopIncome, 2) ?></span>
            </div>
            <hr class="divider">
            <div class="summary-row">
                <span class="label">📦 Stock/Other Expenses</span>
                <span class="value text-rose">Rs. <?= number_format($shopExpenses, 2) ?></span>
            </div>
            <div class="summary-row">
                <span class="label">💡 Shop Bills</span>
                <span class="value text-rose">Rs. <?= number_format($shopBillsAmt, 2) ?></span>
            </div>
            <div class="summary-row">
                <span class="label">💰 Salaries Paid</span>
                <span class="value text-rose">Rs. <?= number_format($salaryAmt, 2) ?></span>
            </div>
            <div class="summary-row">
                <span class="label">🏦 Loan Payments</span>
                <span class="value text-rose">Rs. <?= number_format($shopLoanPayments, 2) ?></span>
            </div>
            <hr class="divider">
            <div class="summary-row">
                <span class="label fw-700">Total Expenses</span>
                <span class="value text-rose fw-700">Rs. <?= number_format($totalShopOut, 2) ?></span>
            </div>
            <hr class="divider">
            <div class="summary-row" style="padding:12px 0">
                <span class="label" style="font-size:1rem;font-weight:800"><?= $shopProfit >= 0 ? '💚 Net Profit' : '🔴 Net Loss' ?></span>
                <span class="value fw-700" style="font-size:1.2rem;color:<?= $shopProfit >= 0 ? 'var(--emerald)' : 'var(--rose)' ?>">
                    Rs. <?= number_format(abs($shopProfit), 2) ?>
                </span>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-title">🏠 Home Expenses - <?= date('F Y', mktime(0,0,0,$fMonth,1,$fYear)) ?></div>
        </div>
        <div class="card-body">
            <div class="summary-row">
                <span class="label">🏦 Loan Payments</span>
                <span class="value">Rs. <?= number_format($homeLoanPayments, 2) ?></span>
            </div>
            <div class="summary-row">
                <span class="label">⚡ Utility Bills</span>
                <span class="value">Rs. <?= number_format($homeBillsAmt, 2) ?></span>
            </div>
            <div class="summary-row">
                <span class="label">🛒 Other Expenses</span>
                <span class="value">Rs. <?= number_format($homeExpenses, 2) ?></span>
            </div>
            <hr class="divider">
            <div class="summary-row" style="padding:12px 0">
                <span class="label fw-700" style="font-size:1rem">Total Home Spending</span>
                <span class="value fw-700" style="font-size:1.2rem;color:var(--rose)">Rs. <?= number_format($totalHomeOut, 2) ?></span>
            </div>
            <hr class="divider">
            <!-- Progress bars for home bills -->
            <?php if ($totalHomeOut > 0): ?>
            <?php foreach ([
                ['Loan Payments', $homeLoanPayments, '#6366f1'],
                ['Utility Bills', $homeBillsAmt, '#0ea5e9'],
                ['Other Expenses', $homeExpenses, '#f59e0b'],
            ] as [$label, $amt, $color]): ?>
            <?php if ($amt > 0): ?>
            <div style="margin-bottom:12px">
                <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:4px">
                    <span style="color:var(--text-secondary)"><?= $label ?></span>
                    <span style="color:var(--text-muted)"><?= round(($amt/$totalHomeOut)*100) ?>%</span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width:<?= round(($amt/$totalHomeOut)*100) ?>%;background:<?= $color ?>"></div>
                </div>
            </div>
            <?php endif; ?>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Yearly Chart -->
<div class="card mb-24">
    <div class="card-header">
        <div class="card-title">📊 Shop Income vs Expenses (<?= $fYear ?>)</div>
    </div>
    <div class="card-body">
        <div class="chart-container" style="height:300px">
            <canvas id="yearlyChart"></canvas>
        </div>
    </div>
</div>

<!-- Category Breakdown -->
<div class="grid-2">
    <div class="card">
        <div class="card-header"><div class="card-title">📈 Income by Category</div></div>
        <div class="card-body">
            <?php if (empty($incCatData)): ?>
            <div class="empty-state" style="padding:24px"><div class="empty-icon">📊</div><h3>No data</h3></div>
            <?php else: ?>
            <?php foreach ($incCatData as $cat): ?>
            <div style="margin-bottom:14px">
                <div style="display:flex;justify-content:space-between;margin-bottom:4px">
                    <span><?= htmlspecialchars($cat['category']) ?></span>
                    <span class="fw-700 text-emerald">Rs. <?= number_format($cat['total'], 2) ?></span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width:<?= $shopIncome > 0 ? round(($cat['total']/$shopIncome)*100) : 0 ?>%;background:var(--grad-shop)"></div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><div class="card-title">📉 Expenses by Category</div></div>
        <div class="card-body">
            <?php if (empty($expCatData)): ?>
            <div class="empty-state" style="padding:24px"><div class="empty-icon">📊</div><h3>No data</h3></div>
            <?php else: ?>
            <?php foreach ($expCatData as $cat): ?>
            <div style="margin-bottom:14px">
                <div style="display:flex;justify-content:space-between;margin-bottom:4px">
                    <span><?= htmlspecialchars($cat['category']) ?></span>
                    <span class="fw-700 text-rose">Rs. <?= number_format($cat['total'], 2) ?></span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width:<?= $shopExpenses > 0 ? round(($cat['total']/$shopExpenses)*100) : 0 ?>%;background:var(--grad-danger)"></div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
$extraJs = "
const ctx = document.getElementById('yearlyChart');
if(ctx){
    new Chart(ctx,{
        type:'line',
        data:{
            labels:" . json_encode($chartLabels) . ",
            datasets:[
                {label:'Income',data:" . json_encode(array_values($chartIncome)) . ",borderColor:'#10b981',backgroundColor:'rgba(16,185,129,0.1)',fill:true,tension:0.4,pointBackgroundColor:'#10b981',pointRadius:4},
                {label:'Expenses',data:" . json_encode(array_values($chartExpense)) . ",borderColor:'#f43f5e',backgroundColor:'rgba(244,63,94,0.1)',fill:true,tension:0.4,pointBackgroundColor:'#f43f5e',pointRadius:4}
            ]
        },
        options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{labels:{color:'#94a3b8'}}},scales:{x:{ticks:{color:'#64748b'},grid:{color:'rgba(255,255,255,0.04)'}},y:{ticks:{color:'#64748b'},grid:{color:'rgba(255,255,255,0.04)'}}}}
    });
}
";
require_once '../includes/footer.php';
?>
