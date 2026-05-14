<?php
$pageTitle = 'Shop Income';
$pageSubtitle = 'Track shop income and revenue';
require_once '../includes/config.php';
require_once '../includes/header.php';

$db = getDB();
$filterMonth = $_GET['month'] ?? date('Y-m');
[$fYear, $fMonth] = explode('-', $filterMonth);

$income = $db->prepare("SELECT * FROM shop_income WHERE YEAR(income_date)=:y AND MONTH(income_date)=:m ORDER BY income_date DESC");
$income->execute([':y'=>$fYear, ':m'=>$fMonth]);
$incomeList = $income->fetchAll();

$monthTotal = array_sum(array_column($incomeList, 'amount'));
$ytdTotal   = $db->prepare("SELECT COALESCE(SUM(amount),0) FROM shop_income WHERE YEAR(income_date)=:y");
$ytdTotal->execute([':y'=>$fYear]);
$ytdTotal = $ytdTotal->fetchColumn();

$categories = $db->query("SELECT name FROM shop_income_categories ORDER BY name")->fetchAll(PDO::FETCH_COLUMN);
?>

<div class="section-header">
    <h1 class="section-title"><span class="icon">📈</span> Shop Income</h1>
    <button class="btn btn-success" onclick="openModal('addIncomeModal')">+ Add Income</button>
</div>

<div class="stats-grid" style="grid-template-columns:repeat(3,1fr)">
    <div class="stat-card emerald">
        <span class="stat-icon">📈</span>
        <div class="stat-value">Rs. <?= number_format($monthTotal, 0) ?></div>
        <div class="stat-label">Income This Month</div>
    </div>
    <div class="stat-card indigo">
        <span class="stat-icon">📊</span>
        <div class="stat-value">Rs. <?= number_format($ytdTotal, 0) ?></div>
        <div class="stat-label">Year-to-Date Income</div>
    </div>
    <div class="stat-card amber">
        <span class="stat-icon">📋</span>
        <div class="stat-value"><?= count($incomeList) ?></div>
        <div class="stat-label">Transactions</div>
    </div>
</div>

<!-- Month Filter -->
<div class="card mb-24">
    <div class="card-body">
        <form method="GET" style="display:flex;gap:16px;align-items:flex-end">
            <div class="form-group" style="margin-bottom:0">
                <label class="form-label">Month</label>
                <input type="month" class="form-control" name="month" value="<?= $filterMonth ?>">
            </div>
            <button type="submit" class="btn btn-primary">🔍 Filter</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="card-title">📋 Income Records - <?= date('F Y', mktime(0,0,0,$fMonth,1,$fYear)) ?></div>
        <span class="badge badge-success">Total: Rs. <?= number_format($monthTotal, 2) ?></span>
    </div>
    <div class="table-wrapper">
        <?php if (empty($incomeList)): ?>
        <div class="empty-state"><div class="empty-icon">📈</div><h3>No income records</h3><p>Click "Add Income" to record a transaction</p></div>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Category</th>
                    <th>Description</th>
                    <th>Customer</th>
                    <th>Payment</th>
                    <th class="text-right">Amount</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($incomeList as $i): ?>
                <tr>
                    <td><?= date('d M Y', strtotime($i['income_date'])) ?></td>
                    <td><span class="badge badge-success"><?= htmlspecialchars($i['category']) ?></span></td>
                    <td><?= htmlspecialchars($i['description']) ?></td>
                    <td><?= htmlspecialchars($i['customer_name'] ?? '-') ?></td>
                    <td style="text-transform:capitalize"><?= str_replace('_',' ',$i['payment_method']) ?></td>
                    <td class="text-right fw-700 text-emerald">Rs. <?= number_format($i['amount'], 2) ?></td>
                    <td>
                        <button class="btn btn-danger btn-sm" onclick="deleteIncome(<?= $i['id'] ?>)">🗑</button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<!-- ADD INCOME MODAL -->
<div class="modal-overlay" id="addIncomeModal">
<div class="modal">
    <div class="modal-header">
        <div class="modal-title">📈 Add Income</div>
        <button class="modal-close" onclick="closeModal('addIncomeModal')">×</button>
    </div>
    <form id="addIncomeForm" onsubmit="submitIncome(event)">
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Category *</label>
                <select class="form-control" name="category" required>
                    <?php foreach ($categories as $cat): ?>
                    <option><?= htmlspecialchars($cat) ?></option>
                    <?php endforeach; ?>
                    <option value="__custom__">+ Custom</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Amount (Rs.) *</label>
                <input type="number" class="form-control" name="amount" step="0.01" min="0.01" required>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Description *</label>
            <input type="text" class="form-control" name="description" required>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Date *</label>
                <input type="date" class="form-control" name="income_date" data-today required>
            </div>
            <div class="form-group">
                <label class="form-label">Payment Method</label>
                <select class="form-control" name="payment_method">
                    <option value="cash">💵 Cash</option>
                    <option value="bank_transfer">🏦 Bank Transfer</option>
                    <option value="card">💳 Card</option>
                    <option value="cheque">📄 Cheque</option>
                </select>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Customer Name</label>
                <input type="text" class="form-control" name="customer_name" placeholder="Optional">
            </div>
            <div class="form-group">
                <label class="form-label">Reference No</label>
                <input type="text" class="form-control" name="reference_no" placeholder="Optional">
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Notes</label>
            <textarea class="form-control" name="notes" rows="2"></textarea>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" onclick="closeModal('addIncomeModal')">Cancel</button>
            <button type="submit" class="btn btn-success">💾 Save Income</button>
        </div>
    </form>
</div>
</div>

<?php
$extraJs = "
async function submitIncome(e) {
    e.preventDefault();
    const data = Object.fromEntries(new FormData(e.target));
    const res = await apiRequest('/Bike_Repair_Management_System-main/home_shop_management/api/transactions.php','POST',{...data,action:'add_income'});
    if(res.success){ showToast('Income recorded!'); closeModal('addIncomeModal'); location.reload(); }
    else showToast(res.error||'Failed','error');
}
async function deleteIncome(id) {
    confirmDelete('Delete this income record?', async () => {
        const res = await apiRequest('/Bike_Repair_Management_System-main/home_shop_management/api/transactions.php','POST',{action:'delete_income',id});
        if(res.success){ showToast('Deleted','warning'); location.reload(); }
        else showToast(res.error||'Failed','error');
    });
}
";
require_once '../includes/footer.php';
?>
