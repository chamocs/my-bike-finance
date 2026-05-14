<?php
require_once '../includes/config.php';

$loanId = $_GET['id'] ?? null;
$type = $_GET['type'] ?? 'home'; // home or shop

if (!$loanId) {
    header('Location: index.php');
    exit;
}

$db = getDB();

if ($type === 'home') {
    $loanStmt = $db->prepare("SELECT * FROM home_loans WHERE id = :id");
    $payStmt = $db->prepare("SELECT * FROM home_loan_payments WHERE loan_id = :id ORDER BY payment_date DESC");
    $pageTitle = 'Home Loan Payment History';
} else {
    $loanStmt = $db->prepare("SELECT * FROM shop_loans WHERE id = :id");
    $payStmt = $db->prepare("SELECT * FROM shop_loan_payments WHERE loan_id = :id ORDER BY payment_date DESC");
    $pageTitle = 'Shop Loan Payment History';
}

$loanStmt->execute([':id' => $loanId]);
$loan = $loanStmt->fetch();

if (!$loan) {
    die("Loan not found.");
}

$payStmt->execute([':id' => $loanId]);
$payments = $payStmt->fetchAll();

$pageSubtitle = "Payments for " . htmlspecialchars($loan['loan_name']);
require_once '../includes/header.php';
?>

<div class="section-header">
    <h1 class="section-title"><span class="icon">📋</span> Payment History</h1>
    <a href="<?= $type === 'home' ? 'home_loans.php' : 'shop_loans.php' ?>" class="btn btn-outline">⬅ Back to Loans</a>
</div>

<div class="card mb-24">
    <div class="card-header">
        <div class="card-title">🏦 Loan Details: <?= htmlspecialchars($loan['loan_name']) ?></div>
    </div>
    <div class="card-body">
        <div class="form-row-3">
            <div>
                <div class="form-label">Principal</div>
                <div class="fw-700">Rs. <?= number_format($loan['principal_amount'], 2) ?></div>
            </div>
            <div>
                <div class="form-label">Total Paid</div>
                <div class="fw-700 text-emerald">Rs. <?= number_format($loan['total_paid'], 2) ?></div>
            </div>
            <div>
                <div class="form-label">Remaining Balance</div>
                <div class="fw-700 text-rose">Rs. <?= number_format($loan['remaining_balance'], 2) ?></div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="card-title">💳 Payments List</div>
        <span class="badge badge-info"><?= count($payments) ?> payments</span>
    </div>
    <div class="table-wrapper">
        <?php if (empty($payments)): ?>
        <div class="empty-state">
            <div class="empty-icon">💳</div>
            <h3>No payments found</h3>
            <p>Go back to the loans page to record a payment.</p>
        </div>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Receipt No</th>
                    <th>Amount Paid</th>
                    <th>Principal</th>
                    <th>Interest</th>
                    <th>Remaining Balance</th>
                    <th>Notes</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($payments as $p): ?>
                <tr>
                    <td><?= date('d M Y', strtotime($p['payment_date'])) ?></td>
                    <td><?= htmlspecialchars($p['receipt_no'] ?? '-') ?></td>
                    <td class="fw-700 text-emerald">Rs. <?= number_format($p['amount_paid'], 2) ?></td>
                    <td>Rs. <?= number_format($p['principal_portion'], 2) ?></td>
                    <td>Rs. <?= number_format($p['interest_portion'], 2) ?></td>
                    <td class="fw-700 text-rose">Rs. <?= number_format($p['remaining_balance'], 2) ?></td>
                    <td><div style="max-width:200px; font-size: 12px; color: var(--text-secondary);"><?= htmlspecialchars($p['notes']) ?></div></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
