<?php
$pageTitle = 'Shop Expenses';
$pageSubtitle = 'Track shop expenditures and costs';
require_once '../includes/config.php';
require_once '../includes/header.php';

$db = getDB();
$filterMonth = $_GET['month'] ?? date('Y-m');
[$fYear, $fMonth] = explode('-', $filterMonth);

$stmt = $db->prepare("SELECT * FROM shop_expenses WHERE YEAR(expense_date)=:y AND MONTH(expense_date)=:m ORDER BY expense_date DESC");
$stmt->execute([':y'=>$fYear, ':m'=>$fMonth]);
$expenses = $stmt->fetchAll();
$monthTotal = array_sum(array_column($expenses, 'amount'));
$categories = $db->query("SELECT name FROM shop_expense_categories ORDER BY name")->fetchAll(PDO::FETCH_COLUMN);
?>

<div class="section-header">
    <h1 class="section-title"><span class="icon">📉</span> Shop Expenses</h1>
    <button class="btn btn-danger" onclick="openModal('addShopExpModal')">+ Add Expense</button>
</div>

<div class="stats-grid" style="grid-template-columns:repeat(2,1fr)">
    <div class="stat-card rose"><span class="stat-icon">📉</span><div class="stat-value">Rs. <?= number_format($monthTotal, 0) ?></div><div class="stat-label">Total This Month</div></div>
    <div class="stat-card amber"><span class="stat-icon">📋</span><div class="stat-value"><?= count($expenses) ?></div><div class="stat-label">Transactions</div></div>
</div>

<div class="card mb-24"><div class="card-body"><form method="GET" style="display:flex;gap:16px;align-items:flex-end">
    <div class="form-group" style="margin-bottom:0"><label class="form-label">Month</label><input type="month" class="form-control" name="month" value="<?= $filterMonth ?>"></div>
    <button type="submit" class="btn btn-primary">🔍 Filter</button>
</form></div></div>

<div class="card">
    <div class="card-header"><div class="card-title">📋 Shop Expenses - <?= date('F Y', mktime(0,0,0,$fMonth,1,$fYear)) ?></div><span class="badge badge-danger">Total: Rs. <?= number_format($monthTotal, 2) ?></span></div>
    <div class="table-wrapper">
        <?php if (empty($expenses)): ?>
        <div class="empty-state"><div class="empty-icon">📉</div><h3>No expenses this month</h3></div>
        <?php else: ?>
        <table>
            <thead><tr><th>Date</th><th>Category</th><th>Description</th><th>Supplier</th><th>Invoice</th><th class="text-right">Amount</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($expenses as $e): ?>
                <tr>
                    <td><?= date('d M Y', strtotime($e['expense_date'])) ?></td>
                    <td><span class="badge badge-purple"><?= htmlspecialchars($e['category']) ?></span></td>
                    <td><?= htmlspecialchars($e['description']) ?></td>
                    <td><?= htmlspecialchars($e['supplier_name'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($e['invoice_no'] ?? '-') ?></td>
                    <td class="text-right fw-700 text-rose">Rs. <?= number_format($e['amount'], 2) ?></td>
                    <td><button class="btn btn-danger btn-sm" onclick="deleteShopExp(<?= $e['id'] ?>)">🗑</button></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<div class="modal-overlay" id="addShopExpModal">
<div class="modal">
    <div class="modal-header"><div class="modal-title">📉 Add Shop Expense</div><button class="modal-close" onclick="closeModal('addShopExpModal')">×</button></div>
    <form id="addShopExpForm" onsubmit="submitShopExp(event)">
        <div class="form-row">
            <div class="form-group"><label class="form-label">Category *</label>
                <select class="form-control" name="category" required>
                    <?php foreach ($categories as $c): ?><option><?= htmlspecialchars($c) ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="form-group"><label class="form-label">Amount (Rs.) *</label><input type="number" class="form-control" name="amount" step="0.01" min="0.01" required></div>
        </div>
        <div class="form-group"><label class="form-label">Description *</label><input type="text" class="form-control" name="description" required></div>
        <div class="form-row">
            <div class="form-group"><label class="form-label">Date *</label><input type="date" class="form-control" name="expense_date" data-today required></div>
            <div class="form-group"><label class="form-label">Payment Method</label>
                <select class="form-control" name="payment_method"><option value="cash">💵 Cash</option><option value="bank_transfer">🏦 Bank</option><option value="card">💳 Card</option><option value="cheque">📄 Cheque</option></select>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group"><label class="form-label">Supplier</label><input type="text" class="form-control" name="supplier_name"></div>
            <div class="form-group"><label class="form-label">Invoice No</label><input type="text" class="form-control" name="invoice_no"></div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" onclick="closeModal('addShopExpModal')">Cancel</button>
            <button type="submit" class="btn btn-danger">💾 Save</button>
        </div>
    </form>
</div>
</div>

<?php
$extraJs = "
async function submitShopExp(e) {
    e.preventDefault();
    const data = Object.fromEntries(new FormData(e.target));
    const res = await apiRequest('/Bike_Repair_Management_System-main/home_shop_management/api/transactions.php','POST',{...data,action:'add_expense'});
    if(res.success){ showToast('Expense saved!'); closeModal('addShopExpModal'); location.reload(); }
    else showToast(res.error||'Failed','error');
}
async function deleteShopExp(id) {
    confirmDelete('Delete this expense?', async () => {
        const res = await apiRequest('/Bike_Repair_Management_System-main/home_shop_management/api/transactions.php','POST',{action:'delete_expense',id});
        if(res.success){ showToast('Deleted','warning'); location.reload(); }
        else showToast(res.error||'Failed','error');
    });
}
";
require_once '../includes/footer.php';
?>
