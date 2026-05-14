<?php
$pageTitle = 'Home Loans';
$pageSubtitle = 'Track and manage home loan payments';
require_once '../includes/config.php';
require_once '../includes/header.php';

$db = getDB();
$loans = $db->query("SELECT *, DATEDIFF(DATE_ADD(start_date, INTERVAL loan_term_months MONTH), CURDATE()) AS days_left FROM home_loans ORDER BY created_at DESC")->fetchAll();
$totalBalance = array_sum(array_column(array_filter($loans, fn($l) => $l['status'] === 'active'), 'remaining_balance'));
$totalPaid    = array_sum(array_column($loans, 'total_paid'));
?>

<div class="section-header">
    <h1 class="section-title"><span class="icon">🏦</span> Home Loans</h1>
    <button class="btn btn-primary" onclick="openModal('addLoanModal')">+ Add Loan</button>
</div>

<div class="stats-grid" style="grid-template-columns:repeat(3,1fr)">
    <div class="stat-card indigo">
        <span class="stat-icon">🏦</span>
        <div class="stat-value">Rs. <?= number_format($totalBalance, 0) ?></div>
        <div class="stat-label">Total Remaining Balance</div>
    </div>
    <div class="stat-card emerald">
        <span class="stat-icon">✅</span>
        <div class="stat-value">Rs. <?= number_format($totalPaid, 0) ?></div>
        <div class="stat-label">Total Amount Paid</div>
    </div>
    <div class="stat-card amber">
        <span class="stat-icon">📋</span>
        <div class="stat-value"><?= count($loans) ?></div>
        <div class="stat-label">Total Loans</div>
    </div>
</div>

<?php if (empty($loans)): ?>
<div class="card"><div class="empty-state"><div class="empty-icon">🏦</div><h3>No loans added</h3><p>Click "Add Loan" to add your first home loan</p></div></div>
<?php else: ?>
<?php foreach ($loans as $loan): ?>
<?php
    $pct = $loan['principal_amount'] > 0 ? round(($loan['total_paid'] / $loan['principal_amount']) * 100) : 0;
    $statusClass = ['active'=>'badge-info','completed'=>'badge-success','defaulted'=>'badge-danger'][$loan['status']] ?? 'badge-gray';
?>
<div class="card mb-16">
    <div class="card-header">
        <div>
            <div class="card-title">🏦 <?= htmlspecialchars($loan['loan_name']) ?></div>
            <div style="color:var(--text-muted);font-size:12px;margin-top:3px"><?= htmlspecialchars($loan['lender_name']) ?></div>
        </div>
        <div style="display:flex;gap:8px;align-items:center">
            <span class="badge <?= $statusClass ?>"><?= ucfirst($loan['status']) ?></span>
            <button class="btn btn-outline btn-sm" onclick="openPaymentModal(<?= $loan['id'] ?>,'home')">💳 Pay</button>
            <button class="btn btn-outline btn-sm" onclick="viewPayments(<?= $loan['id'] ?>,'home')">📋 History</button>
        </div>
    </div>
    <div class="card-body">
        <div class="form-row-3">
            <div>
                <div class="form-label">Principal</div>
                <div class="fw-700">Rs. <?= number_format($loan['principal_amount'], 2) ?></div>
            </div>
            <div>
                <div class="form-label">Interest Rate</div>
                <div class="fw-700"><?= $loan['interest_rate'] ?>% / year</div>
            </div>
            <div>
                <div class="form-label">Monthly Installment</div>
                <div class="fw-700 text-amber">Rs. <?= number_format($loan['monthly_installment'], 2) ?></div>
            </div>
            <div>
                <div class="form-label">Remaining Balance</div>
                <div class="fw-700 text-rose">Rs. <?= number_format($loan['remaining_balance'], 2) ?></div>
            </div>
            <div>
                <div class="form-label">Total Paid</div>
                <div class="fw-700 text-emerald">Rs. <?= number_format($loan['total_paid'], 2) ?></div>
            </div>
            <div>
                <div class="form-label">Start Date</div>
                <div class="fw-700"><?= date('d M Y', strtotime($loan['start_date'])) ?></div>
            </div>
        </div>
        <!-- Progress -->
        <div style="margin-top:16px">
            <div style="display:flex;justify-content:space-between;font-size:12px;color:var(--text-muted);margin-bottom:4px">
                <span>Repayment Progress</span>
                <span><?= $pct ?>%</span>
            </div>
            <div class="progress-bar">
                <div class="progress-fill" style="width:<?= $pct ?>%;background:var(--grad-home)"></div>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>
<?php endif; ?>

<!-- ADD LOAN MODAL -->
<div class="modal-overlay" id="addLoanModal">
<div class="modal">
    <div class="modal-header">
        <div class="modal-title">🏦 Add Home Loan</div>
        <button class="modal-close" onclick="closeModal('addLoanModal')">×</button>
    </div>
    <form id="addLoanForm" onsubmit="submitLoan(event)">
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Loan Name *</label>
                <input type="text" class="form-control" name="loan_name" placeholder="e.g. Bank of Ceylon Home Loan" required>
            </div>
            <div class="form-group">
                <label class="form-label">Lender Name *</label>
                <input type="text" class="form-control" name="lender_name" placeholder="Bank / Person name" required>
            </div>
        </div>
        <div class="form-row-3">
            <div class="form-group">
                <label class="form-label">Principal Amount (Rs.) *</label>
                <input type="number" class="form-control" name="principal_amount" step="0.01" min="1" required>
            </div>
            <div class="form-group">
                <label class="form-label">Interest Rate (% / year) *</label>
                <input type="number" class="form-control" name="interest_rate" step="0.01" min="0" required>
            </div>
            <div class="form-group">
                <label class="form-label">Loan Term (months) *</label>
                <input type="number" class="form-control" name="loan_term_months" min="1" required>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Start Date *</label>
                <input type="date" class="form-control" name="start_date" data-today required>
            </div>
            <div class="form-group">
                <label class="form-label">Monthly Installment (Rs.) *</label>
                <input type="number" class="form-control" name="monthly_installment" step="0.01" min="0" required>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Notes</label>
            <textarea class="form-control" name="notes" rows="2" placeholder="Additional notes..."></textarea>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" onclick="closeModal('addLoanModal')">Cancel</button>
            <button type="submit" class="btn btn-primary">💾 Save Loan</button>
        </div>
    </form>
</div>
</div>

<!-- PAYMENT MODAL -->
<div class="modal-overlay" id="paymentModal">
<div class="modal">
    <div class="modal-header">
        <div class="modal-title">💳 Add Loan Payment</div>
        <button class="modal-close" onclick="closeModal('paymentModal')">×</button>
    </div>
    <form id="paymentForm" onsubmit="submitPayment(event)">
        <input type="hidden" name="loan_id" id="payLoanId">
        <input type="hidden" name="loan_type" id="payLoanType">
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Payment Date *</label>
                <input type="date" class="form-control" name="payment_date" data-today required>
            </div>
            <div class="form-group">
                <label class="form-label">Amount Paid (Rs.) *</label>
                <input type="number" class="form-control" name="amount_paid" step="0.01" min="0.01" required>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Principal Portion (Rs.)</label>
                <input type="number" class="form-control" name="principal_portion" step="0.01" min="0">
            </div>
            <div class="form-group">
                <label class="form-label">Interest Portion (Rs.)</label>
                <input type="number" class="form-control" name="interest_portion" step="0.01" min="0">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Remaining Balance (Rs.) *</label>
                <input type="number" class="form-control" name="remaining_balance" step="0.01" min="0" required>
            </div>
            <div class="form-group">
                <label class="form-label">Receipt No</label>
                <input type="text" class="form-control" name="receipt_no" placeholder="Optional">
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Notes</label>
            <textarea class="form-control" name="notes" rows="2"></textarea>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" onclick="closeModal('paymentModal')">Cancel</button>
            <button type="submit" class="btn btn-success">✅ Record Payment</button>
        </div>
    </form>
</div>
</div>

<?php
$extraJs = "
async function submitLoan(e) {
    e.preventDefault();
    const data = Object.fromEntries(new FormData(e.target));
    const res = await apiRequest('/Bike_Repair_Management_System-main/home_shop_management/api/loans.php', 'POST', {...data, action:'add', loan_type:'home'});
    if(res.success){ showToast('Loan added successfully!'); closeModal('addLoanModal'); location.reload(); }
    else showToast(res.error||'Failed to add loan','error');
}
function openPaymentModal(loanId, loanType) {
    document.getElementById('payLoanId').value = loanId;
    document.getElementById('payLoanType').value = loanType;
    openModal('paymentModal');
}
async function submitPayment(e) {
    e.preventDefault();
    const data = Object.fromEntries(new FormData(e.target));
    const res = await apiRequest('/Bike_Repair_Management_System-main/home_shop_management/api/loans.php', 'POST', {...data, action:'payment'});
    if(res.success){ showToast('Payment recorded!'); closeModal('paymentModal'); location.reload(); }
    else showToast(res.error||'Failed','error');
}
async function viewPayments(loanId, loanType) {
    window.location.href = '/Bike_Repair_Management_System-main/home_shop_management/pages/loan_payments.php?id='+loanId+'&type='+loanType;
}
";
require_once '../includes/footer.php';
?>
