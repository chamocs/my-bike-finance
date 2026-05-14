<?php
// shop_loans.php - mirrors home_loans.php but uses shop_loans table
$pageTitle = 'Shop Loan';
$pageSubtitle = 'Manage shop loans and repayments';
require_once '../includes/config.php';
require_once '../includes/header.php';

$db = getDB();
$loans = $db->query("SELECT * FROM shop_loans ORDER BY created_at DESC")->fetchAll();
$totalBalance = array_sum(array_column(array_filter($loans, fn($l) => $l['status'] === 'active'), 'remaining_balance'));
$totalPaid    = array_sum(array_column($loans, 'total_paid'));
?>

<div class="section-header">
    <h1 class="section-title"><span class="icon">🏦</span> Shop Loan</h1>
    <button class="btn btn-primary" onclick="openModal('addShopLoanModal')">+ Add Loan</button>
</div>

<div class="stats-grid" style="grid-template-columns:repeat(3,1fr)">
    <div class="stat-card amber"><span class="stat-icon">🏦</span><div class="stat-value">Rs. <?= number_format($totalBalance, 0) ?></div><div class="stat-label">Total Remaining</div></div>
    <div class="stat-card emerald"><span class="stat-icon">✅</span><div class="stat-value">Rs. <?= number_format($totalPaid, 0) ?></div><div class="stat-label">Total Paid</div></div>
    <div class="stat-card indigo"><span class="stat-icon">📋</span><div class="stat-value"><?= count($loans) ?></div><div class="stat-label">Total Loans</div></div>
</div>

<?php if (empty($loans)): ?>
<div class="card"><div class="empty-state"><div class="empty-icon">🏦</div><h3>No shop loans</h3><p>Click "Add Loan" to add your first shop loan</p></div></div>
<?php else: ?>
<?php foreach ($loans as $loan): ?>
<?php $pct = $loan['principal_amount'] > 0 ? round(($loan['total_paid'] / $loan['principal_amount']) * 100) : 0; ?>
<div class="card mb-16">
    <div class="card-header">
        <div><div class="card-title">🏦 <?= htmlspecialchars($loan['loan_name']) ?></div><div style="font-size:12px;color:var(--text-muted)"><?= htmlspecialchars($loan['lender_name']) ?><?= $loan['purpose'] ? ' - '.$loan['purpose'] : '' ?></div></div>
        <div style="display:flex;gap:8px">
            <span class="badge <?= $loan['status'] === 'active' ? 'badge-info' : ($loan['status'] === 'completed' ? 'badge-success' : 'badge-danger') ?>"><?= ucfirst($loan['status']) ?></span>
            <button class="btn btn-outline btn-sm" onclick="openPayModal(<?= $loan['id'] ?>,'shop')">💳 Pay</button>
        </div>
    </div>
    <div class="card-body">
        <div class="form-row-3">
            <div><div class="form-label">Principal</div><div class="fw-700">Rs. <?= number_format($loan['principal_amount'], 2) ?></div></div>
            <div><div class="form-label">Interest Rate</div><div class="fw-700"><?= $loan['interest_rate'] ?>%/yr</div></div>
            <div><div class="form-label">Monthly Installment</div><div class="fw-700 text-amber">Rs. <?= number_format($loan['monthly_installment'], 2) ?></div></div>
            <div><div class="form-label">Remaining</div><div class="fw-700 text-rose">Rs. <?= number_format($loan['remaining_balance'], 2) ?></div></div>
            <div><div class="form-label">Total Paid</div><div class="fw-700 text-emerald">Rs. <?= number_format($loan['total_paid'], 2) ?></div></div>
            <div><div class="form-label">Start Date</div><div class="fw-700"><?= date('d M Y', strtotime($loan['start_date'])) ?></div></div>
        </div>
        <div style="margin-top:12px"><div style="display:flex;justify-content:space-between;font-size:12px;color:var(--text-muted);margin-bottom:4px"><span>Progress</span><span><?= $pct ?>%</span></div>
            <div class="progress-bar"><div class="progress-fill" style="width:<?= $pct ?>%;background:var(--grad-shop)"></div></div>
        </div>
    </div>
</div>
<?php endforeach; ?>
<?php endif; ?>

<!-- ADD MODAL -->
<div class="modal-overlay" id="addShopLoanModal"><div class="modal">
    <div class="modal-header"><div class="modal-title">🏦 Add Shop Loan</div><button class="modal-close" onclick="closeModal('addShopLoanModal')">×</button></div>
    <form id="addShopLoanForm" onsubmit="submitShopLoan(event)">
        <div class="form-row">
            <div class="form-group"><label class="form-label">Loan Name *</label><input type="text" class="form-control" name="loan_name" required></div>
            <div class="form-group"><label class="form-label">Lender *</label><input type="text" class="form-control" name="lender_name" required></div>
        </div>
        <div class="form-group"><label class="form-label">Purpose</label><input type="text" class="form-control" name="purpose" placeholder="e.g. Equipment purchase"></div>
        <div class="form-row-3">
            <div class="form-group"><label class="form-label">Principal (Rs.) *</label><input type="number" class="form-control" name="principal_amount" step="0.01" min="1" required></div>
            <div class="form-group"><label class="form-label">Interest (% / yr) *</label><input type="number" class="form-control" name="interest_rate" step="0.01" min="0" required></div>
            <div class="form-group"><label class="form-label">Term (months) *</label><input type="number" class="form-control" name="loan_term_months" min="1" required></div>
        </div>
        <div class="form-row">
            <div class="form-group"><label class="form-label">Start Date *</label><input type="date" class="form-control" name="start_date" data-today required></div>
            <div class="form-group"><label class="form-label">Monthly Installment (Rs.) *</label><input type="number" class="form-control" name="monthly_installment" step="0.01" required></div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" onclick="closeModal('addShopLoanModal')">Cancel</button>
            <button type="submit" class="btn btn-primary">💾 Save</button>
        </div>
    </form>
</div></div>

<!-- PAYMENT MODAL -->
<div class="modal-overlay" id="shopPayModal"><div class="modal" style="max-width:400px">
    <div class="modal-header"><div class="modal-title">💳 Record Payment</div><button class="modal-close" onclick="closeModal('shopPayModal')">×</button></div>
    <form id="shopPayForm" onsubmit="submitShopPayment(event)">
        <input type="hidden" name="loan_id" id="shopPayId">
        <input type="hidden" name="loan_type" value="shop">
        <div class="form-row"><div class="form-group"><label class="form-label">Payment Date *</label><input type="date" class="form-control" name="payment_date" data-today required></div><div class="form-group"><label class="form-label">Amount (Rs.) *</label><input type="number" class="form-control" name="amount_paid" step="0.01" required></div></div>
        <div class="form-group"><label class="form-label">Remaining Balance (Rs.) *</label><input type="number" class="form-control" name="remaining_balance" step="0.01" required></div>
        <div class="modal-footer"><button type="button" class="btn btn-outline" onclick="closeModal('shopPayModal')">Cancel</button><button type="submit" class="btn btn-success">✅ Record</button></div>
    </form>
</div></div>

<?php
$extraJs = "
async function submitShopLoan(e) {
    e.preventDefault();
    const data = Object.fromEntries(new FormData(e.target));
    const res = await apiRequest('/Bike_Repair_Management_System-main/home_shop_management/api/loans.php','POST',{...data,action:'add',loan_type:'shop'});
    if(res.success){ showToast('Loan added!'); closeModal('addShopLoanModal'); location.reload(); }
    else showToast(res.error||'Failed','error');
}
function openPayModal(id) { document.getElementById('shopPayId').value=id; openModal('shopPayModal'); }
async function submitShopPayment(e) {
    e.preventDefault();
    const data = Object.fromEntries(new FormData(e.target));
    const res = await apiRequest('/Bike_Repair_Management_System-main/home_shop_management/api/loans.php','POST',{...data,action:'payment'});
    if(res.success){ showToast('Payment recorded!'); closeModal('shopPayModal'); location.reload(); }
    else showToast(res.error||'Failed','error');
}
";
require_once '../includes/footer.php';
?>
