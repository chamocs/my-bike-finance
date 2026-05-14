<?php
$pageTitle = 'Salary Management';
$pageSubtitle = 'Process and track employee salaries';
require_once '../includes/config.php';
require_once '../includes/header.php';

$db = getDB();
$selectedMonth = $_GET['month'] ?? date('Y-m');
[$year, $month] = explode('-', $selectedMonth);
$monthDate = "$year-$month-01";

$employees = $db->query("SELECT id, full_name, employee_code, base_salary, salary_type, daily_rate, ot_rate_per_hour FROM employees WHERE status='active' ORDER BY full_name")->fetchAll();

// Get salary records for this month
$salaryStmt = $db->prepare("SELECT sr.*, e.full_name, e.employee_code FROM salary_records sr JOIN employees e ON sr.employee_id=e.id WHERE sr.salary_month=:m ORDER BY e.full_name");
$salaryStmt->execute([':m' => $monthDate]);
$salaryRecords = $salaryStmt->fetchAll();

$totalPaid    = array_sum(array_column(array_filter($salaryRecords, fn($s) => $s['status'] === 'paid'), 'net_salary'));
$totalPending = array_sum(array_column(array_filter($salaryRecords, fn($s) => $s['status'] === 'pending'), 'net_salary'));
$empIds = array_column($salaryRecords, 'employee_id');

// Get attendance summary for month to auto-calculate
$attSummary = [];
foreach ($employees as $emp) {
    $stmt = $db->prepare("
        SELECT 
            COUNT(CASE WHEN status='present' THEN 1 END) as present,
            COUNT(CASE WHEN status='absent' THEN 1 END) as absent,
            COUNT(CASE WHEN status='half_day' THEN 1 END) as half_day,
            COUNT(CASE WHEN status='leave' THEN 1 END) as leave_days,
            COALESCE(SUM(ot_hours),0) as total_ot
        FROM attendance WHERE employee_id=:eid AND YEAR(attendance_date)=:y AND MONTH(attendance_date)=:m
    ");
    $stmt->execute([':eid'=>$emp['id'], ':y'=>$year, ':m'=>$month]);
    $attSummary[$emp['id']] = $stmt->fetch();
}
?>

<div class="section-header">
    <h1 class="section-title"><span class="icon">💰</span> Salary Management</h1>
    <button class="btn btn-primary" onclick="openModal('processSalaryModal')">+ Process Salary</button>
</div>

<!-- Month Picker -->
<div class="card mb-24">
    <div class="card-body">
        <form method="GET" style="display:flex;gap:16px;align-items:flex-end">
            <div class="form-group" style="margin-bottom:0">
                <label class="form-label">Select Month</label>
                <input type="month" class="form-control" name="month" value="<?= $selectedMonth ?>">
            </div>
            <button type="submit" class="btn btn-primary">🔍 Load</button>
        </form>
    </div>
</div>

<div class="stats-grid" style="grid-template-columns:repeat(3,1fr)">
    <div class="stat-card indigo">
        <span class="stat-icon">💰</span>
        <div class="stat-value">Rs. <?= number_format($totalPaid + $totalPending, 0) ?></div>
        <div class="stat-label">Total Payroll</div>
    </div>
    <div class="stat-card emerald">
        <span class="stat-icon">✅</span>
        <div class="stat-value">Rs. <?= number_format($totalPaid, 0) ?></div>
        <div class="stat-label">Paid</div>
    </div>
    <div class="stat-card rose">
        <span class="stat-icon">⏳</span>
        <div class="stat-value">Rs. <?= number_format($totalPending, 0) ?></div>
        <div class="stat-label">Pending</div>
    </div>
</div>

<?php if (empty($salaryRecords)): ?>
<div class="card">
    <div class="empty-state">
        <div class="empty-icon">💰</div>
        <h3>No salary records for <?= date('F Y', strtotime($monthDate)) ?></h3>
        <p>Click "Process Salary" to generate salary for this month</p>
    </div>
</div>
<?php else: ?>
<div class="card">
    <div class="card-header">
        <div class="card-title">💰 Salary Records - <?= date('F Y', strtotime($monthDate)) ?></div>
    </div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Employee</th>
                    <th class="text-center">Present</th>
                    <th class="text-center">Absent</th>
                    <th class="text-right">Base Salary</th>
                    <th class="text-right">OT</th>
                    <th class="text-right">Allowances</th>
                    <th class="text-right">Deductions</th>
                    <th class="text-right">Net Salary</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($salaryRecords as $s): ?>
                <tr>
                    <td>
                        <div class="fw-600"><?= htmlspecialchars($s['full_name']) ?></div>
                        <div style="font-size:11px;color:var(--text-muted)"><?= htmlspecialchars($s['employee_code']) ?></div>
                    </td>
                    <td class="text-center"><span class="badge badge-success"><?= $s['present_days'] ?></span></td>
                    <td class="text-center"><span class="badge badge-danger"><?= $s['absent_days'] ?></span></td>
                    <td class="text-right">Rs. <?= number_format($s['base_salary'], 2) ?></td>
                    <td class="text-right text-emerald">Rs. <?= number_format($s['ot_amount'], 2) ?></td>
                    <td class="text-right text-emerald">Rs. <?= number_format($s['allowances'], 2) ?></td>
                    <td class="text-right text-rose">Rs. <?= number_format($s['deductions'], 2) ?></td>
                    <td class="text-right fw-700">Rs. <?= number_format($s['net_salary'], 2) ?></td>
                    <td>
                        <span class="badge <?= $s['status'] === 'paid' ? 'badge-success' : 'badge-warning' ?>">
                            <?= ucfirst($s['status']) ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($s['status'] === 'pending'): ?>
                        <button class="btn btn-success btn-sm" onclick="markSalaryPaid(<?= $s['id'] ?>)">💳 Pay</button>
                        <?php else: ?>
                        <span style="font-size:12px;color:var(--text-muted)"><?= date('d M', strtotime($s['paid_date'])) ?></span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<!-- PROCESS SALARY MODAL -->
<div class="modal-overlay" id="processSalaryModal">
<div class="modal" style="max-width:640px">
    <div class="modal-header">
        <div class="modal-title">💰 Process Salary</div>
        <button class="modal-close" onclick="closeModal('processSalaryModal')">×</button>
    </div>
    <form id="processSalaryForm" onsubmit="submitSalary(event)">
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Employee *</label>
                <select class="form-control" name="employee_id" id="salEmpSel" onchange="autoFillSalary()" required>
                    <option value="">Select Employee</option>
                    <?php foreach ($employees as $e):
                        $att = $attSummary[$e['id']] ?? ['present'=>0,'absent'=>0,'half_day'=>0,'leave_days'=>0,'total_ot'=>0];
                    ?>
                    <option value="<?= $e['id'] ?>"
                        data-base="<?= $e['base_salary'] ?>"
                        data-ot-rate="<?= $e['ot_rate_per_hour'] ?>"
                        data-present="<?= $att['present'] ?>"
                        data-absent="<?= $att['absent'] ?>"
                        data-half="<?= $att['half_day'] ?>"
                        data-leave="<?= $att['leave_days'] ?>"
                        data-ot-hours="<?= $att['total_ot'] ?>">
                        <?= htmlspecialchars($e['full_name']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Salary Month *</label>
                <input type="month" class="form-control" name="salary_month" value="<?= $selectedMonth ?>" required>
            </div>
        </div>
        <div class="form-row-3">
            <div class="form-group">
                <label class="form-label">Present Days</label>
                <input type="number" class="form-control" name="present_days" id="salPresent" min="0" value="0">
            </div>
            <div class="form-group">
                <label class="form-label">Absent Days</label>
                <input type="number" class="form-control" name="absent_days" id="salAbsent" min="0" value="0">
            </div>
            <div class="form-group">
                <label class="form-label">OT Hours</label>
                <input type="number" class="form-control" name="ot_hours" id="salOT" min="0" step="0.5" value="0" onchange="calcNet()">
            </div>
        </div>
        <div class="form-row-3">
            <div class="form-group">
                <label class="form-label">Base Salary (Rs.)</label>
                <input type="number" class="form-control" name="base_salary" id="salBase" step="0.01" min="0" onchange="calcNet()" required>
            </div>
            <div class="form-group">
                <label class="form-label">OT Amount (Rs.)</label>
                <input type="number" class="form-control" name="ot_amount" id="salOTAmt" step="0.01" min="0" value="0" onchange="calcNet()">
            </div>
            <div class="form-group">
                <label class="form-label">Allowances (Rs.)</label>
                <input type="number" class="form-control" name="allowances" id="salAllow" step="0.01" min="0" value="0" onchange="calcNet()">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Deductions (Rs.)</label>
                <input type="number" class="form-control" name="deductions" id="salDeduct" step="0.01" min="0" value="0" onchange="calcNet()">
            </div>
            <div class="form-group">
                <label class="form-label">Net Salary (Rs.)</label>
                <input type="number" class="form-control" name="net_salary" id="salNet" step="0.01" readonly style="background:rgba(16,185,129,0.1);border-color:var(--emerald);color:var(--emerald);font-weight:700">
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Notes</label>
            <textarea class="form-control" name="notes" rows="2"></textarea>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" onclick="closeModal('processSalaryModal')">Cancel</button>
            <button type="submit" class="btn btn-primary">💾 Save Salary</button>
        </div>
    </form>
</div>
</div>

<?php
$extraJs = "
function autoFillSalary() {
    const sel = document.getElementById('salEmpSel');
    const opt = sel.options[sel.selectedIndex];
    if(!opt.value) return;
    document.getElementById('salBase').value = opt.dataset.base;
    document.getElementById('salPresent').value = opt.dataset.present;
    document.getElementById('salAbsent').value = opt.dataset.absent;
    document.getElementById('salOT').value = opt.dataset.otHours;
    const otAmt = (parseFloat(opt.dataset.otHours)||0) * (parseFloat(opt.dataset.otRate)||0);
    document.getElementById('salOTAmt').value = otAmt.toFixed(2);
    calcNet();
}
function calcNet() {
    const base = parseFloat(document.getElementById('salBase').value)||0;
    const ot   = parseFloat(document.getElementById('salOTAmt').value)||0;
    const allow= parseFloat(document.getElementById('salAllow').value)||0;
    const ded  = parseFloat(document.getElementById('salDeduct').value)||0;
    document.getElementById('salNet').value = (base + ot + allow - ded).toFixed(2);
}
async function submitSalary(e) {
    e.preventDefault();
    const data = Object.fromEntries(new FormData(e.target));
    if(data.salary_month && data.salary_month.length===7) data.salary_month = data.salary_month+'-01';
    const res = await apiRequest('/Bike_Repair_Management_System-main/home_shop_management/api/salary.php','POST',{...data,action:'process'});
    if(res.success){ showToast('Salary saved!'); closeModal('processSalaryModal'); location.reload(); }
    else showToast(res.error||'Failed','error');
}
async function markSalaryPaid(id) {
    const res = await apiRequest('/Bike_Repair_Management_System-main/home_shop_management/api/salary.php','POST',{action:'pay',id});
    if(res.success){ showToast('Salary marked as paid!'); location.reload(); }
    else showToast(res.error||'Failed','error');
}
";
require_once '../includes/footer.php';
?>
