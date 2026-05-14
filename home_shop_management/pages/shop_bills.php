<?php
$pageTitle = 'Shop Utility Bills';
$pageSubtitle = 'Track electricity, water, rent & other shop bills';
require_once '../includes/config.php';
require_once '../includes/header.php';

$db = getDB();
$filter = $_GET['type'] ?? 'all';
$whereClause = $filter !== 'all' ? "WHERE bill_type = :type" : "WHERE 1=1";
$stmt = $db->prepare("SELECT * FROM shop_bills $whereClause ORDER BY bill_month DESC, due_date ASC");
if ($filter !== 'all') $stmt->bindParam(':type', $filter);
$stmt->execute();
$bills = $stmt->fetchAll();

$pendingTotal  = $db->query("SELECT COALESCE(SUM(bill_amount),0) FROM shop_bills WHERE status='pending'")->fetchColumn();
$overdueTotal  = $db->query("SELECT COALESCE(SUM(bill_amount),0) FROM shop_bills WHERE status='overdue'")->fetchColumn();
$paidThisMonth = $db->query("SELECT COALESCE(SUM(paid_amount),0) FROM shop_bills WHERE status='paid' AND MONTH(bill_month)=MONTH(CURDATE()) AND YEAR(bill_month)=YEAR(CURDATE())")->fetchColumn();
?>

<div class="section-header">
    <h1 class="section-title"><span class="icon">💡</span> Shop Utility Bills</h1>
    <button class="btn btn-primary" onclick="openModal('addShopBillModal')">+ Add Bill</button>
</div>

<div class="stats-grid" style="grid-template-columns:repeat(3,1fr)">
    <div class="stat-card rose">
        <span class="stat-icon">⏳</span>
        <div class="stat-value">Rs. <?= number_format($pendingTotal, 0) ?></div>
        <div class="stat-label">Pending Bills</div>
    </div>
    <div class="stat-card amber">
        <span class="stat-icon">🚨</span>
        <div class="stat-value">Rs. <?= number_format($overdueTotal, 0) ?></div>
        <div class="stat-label">Overdue Bills</div>
    </div>
    <div class="stat-card emerald">
        <span class="stat-icon">✅</span>
        <div class="stat-value">Rs. <?= number_format($paidThisMonth, 0) ?></div>
        <div class="stat-label">Paid This Month</div>
    </div>
</div>

<!-- Filter Tabs -->
<div style="display:flex;gap:8px;margin-bottom:20px;flex-wrap:wrap">
    <?php foreach (['all','electricity','water','internet','rent','telephone','other'] as $t): ?>
    <a href="?type=<?= $t ?>" class="btn btn-sm <?= $filter === $t ? 'btn-primary' : 'btn-outline' ?>">
        <?= ['all'=>'All','electricity'=>'⚡ Electricity','water'=>'💧 Water','internet'=>'🌐 Internet','rent'=>'🏠 Rent','telephone'=>'📞 Phone','other'=>'📦 Other'][$t] ?>
    </a>
    <?php endforeach; ?>
</div>

<div class="card">
    <div class="card-header">
        <div class="card-title">📋 Bills List</div>
        <span class="badge badge-info"><?= count($bills) ?> records</span>
    </div>
    <div class="table-wrapper">
        <?php if (empty($bills)): ?>
        <div class="empty-state"><div class="empty-icon">⚡</div><h3>No shop bills found</h3><p>Add a bill to get started</p></div>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Month</th>
                    <th>Account No</th>
                    <th>Amount</th>
                    <th>Due Date</th>
                    <th>Status</th>
                    <th>Paid Amount</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bills as $b): ?>
                <?php
                    $typeIcons = ['electricity'=>'⚡','water'=>'💧','internet'=>'🌐','rent'=>'🏠','telephone'=>'📞','other'=>'📦'];
                    $statusClass = ['pending'=>'badge-warning','paid'=>'badge-success','overdue'=>'badge-danger'][$b['status']] ?? 'badge-gray';
                    $isOverdue = $b['status'] === 'pending' && strtotime($b['due_date']) < time();
                ?>
                <tr>
                    <td><?= $typeIcons[$b['bill_type']] ?? '📦' ?> <?= ucfirst($b['bill_type']) ?></td>
                    <td><?= date('M Y', strtotime($b['bill_month'])) ?></td>
                    <td><?= htmlspecialchars($b['account_number'] ?? '-') ?></td>
                    <td class="fw-700">Rs. <?= number_format($b['bill_amount'], 2) ?></td>
                    <td class="<?= $isOverdue ? 'text-rose' : '' ?>"><?= date('d M Y', strtotime($b['due_date'])) ?></td>
                    <td><span class="badge <?= $statusClass ?>"><?= ucfirst($b['status']) ?></span></td>
                    <td><?= $b['paid_amount'] ? 'Rs. ' . number_format($b['paid_amount'], 2) : '-' ?></td>
                    <td>
                        <div style="display:flex;gap:4px">
                            <?php if ($b['status'] !== 'paid'): ?>
                            <button class="btn btn-success btn-sm" onclick="markPaid(<?= $b['id'] ?>, 'shop')">✅ Pay</button>
                            <?php endif; ?>
                            <button class="btn btn-danger btn-sm" onclick="deleteBill(<?= $b['id'] ?>, 'shop')">🗑</button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<!-- ADD BILL MODAL -->
<div class="modal-overlay" id="addShopBillModal">
<div class="modal">
    <div class="modal-header">
        <div class="modal-title">💡 Add Shop Bill</div>
        <button class="modal-close" onclick="closeModal('addShopBillModal')">×</button>
    </div>
    <form id="addShopBillForm" onsubmit="submitBill(event)">
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Bill Type *</label>
                <select class="form-control" name="bill_type" required>
                    <option value="electricity">⚡ Electricity</option>
                    <option value="water">💧 Water</option>
                    <option value="internet">🌐 Internet</option>
                    <option value="rent">🏠 Rent</option>
                    <option value="telephone">📞 Telephone</option>
                    <option value="other">📦 Other</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Account Number</label>
                <input type="text" class="form-control" name="account_number" placeholder="Optional">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Bill Month *</label>
                <input type="month" class="form-control" name="bill_month" data-current-month required>
            </div>
            <div class="form-group">
                <label class="form-label">Bill Amount (Rs.) *</label>
                <input type="number" class="form-control" name="bill_amount" step="0.01" min="0.01" required>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Due Date *</label>
                <input type="date" class="form-control" name="due_date" data-today required>
            </div>
            <div class="form-group">
                <label class="form-label">Units Consumed</label>
                <input type="number" class="form-control" name="units_consumed" step="0.01" min="0" placeholder="Optional">
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Notes</label>
            <textarea class="form-control" name="notes" rows="2" placeholder="Optional notes..."></textarea>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" onclick="closeModal('addShopBillModal')">Cancel</button>
            <button type="submit" class="btn btn-primary">💾 Save Bill</button>
        </div>
    </form>
</div>
</div>

<!-- PAY MODAL -->
<div class="modal-overlay" id="payBillModal">
<div class="modal" style="max-width:400px">
    <div class="modal-header">
        <div class="modal-title">💳 Mark Bill as Paid</div>
        <button class="modal-close" onclick="closeModal('payBillModal')">×</button>
    </div>
    <form id="payBillForm" onsubmit="submitPayBill(event)">
        <input type="hidden" name="bill_id" id="payBillId">
        <input type="hidden" name="bill_source" id="payBillSource">
        <div class="form-group">
            <label class="form-label">Paid Date *</label>
            <input type="date" class="form-control" name="paid_date" data-today required>
        </div>
        <div class="form-group">
            <label class="form-label">Paid Amount (Rs.) *</label>
            <input type="number" class="form-control" name="paid_amount" step="0.01" min="0.01" required>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" onclick="closeModal('payBillModal')">Cancel</button>
            <button type="submit" class="btn btn-success">✅ Confirm Payment</button>
        </div>
    </form>
</div>
</div>

<?php
$extraJs = "
async function submitBill(e) {
    e.preventDefault();
    const data = Object.fromEntries(new FormData(e.target));
    if(data.bill_month && data.bill_month.length === 7) data.bill_month = data.bill_month + '-01';
    const res = await apiRequest('/Bike_Repair_Management_System-main/home_shop_management/api/bills.php','POST',{...data,action:'add',source:'shop'});
    if(res.success){ showToast('Bill added!'); closeModal('addShopBillModal'); location.reload(); }
    else showToast(res.error||'Failed','error');
}
function markPaid(id, source) {
    document.getElementById('payBillId').value = id;
    document.getElementById('payBillSource').value = source;
    openModal('payBillModal');
}
async function submitPayBill(e) {
    e.preventDefault();
    const data = Object.fromEntries(new FormData(e.target));
    const res = await apiRequest('/Bike_Repair_Management_System-main/home_shop_management/api/bills.php','POST',{...data,action:'pay'});
    if(res.success){ showToast('Bill marked as paid!'); closeModal('payBillModal'); location.reload(); }
    else showToast(res.error||'Failed','error');
}
async function deleteBill(id, source) {
    confirmDelete('Delete this bill record?', async () => {
        const res = await apiRequest('/Bike_Repair_Management_System-main/home_shop_management/api/bills.php','POST',{action:'delete',bill_id:id,source});
        if(res.success){ showToast('Deleted','warning'); location.reload(); }
        else showToast(res.error||'Failed','error');
    });
}
";
require_once '../includes/footer.php';
?>
