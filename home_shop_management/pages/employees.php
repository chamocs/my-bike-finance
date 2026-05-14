<?php
$pageTitle = 'Employees';
$pageSubtitle = 'Manage shop employees';
require_once '../includes/config.php';
require_once '../includes/header.php';

$db = getDB();
$employees = $db->query("SELECT * FROM employees ORDER BY status ASC, full_name ASC")->fetchAll();
$activeCount   = count(array_filter($employees, fn($e) => $e['status'] === 'active'));
$inactiveCount = count($employees) - $activeCount;
?>

<div class="section-header">
    <h1 class="section-title"><span class="icon">👥</span> Employees</h1>
    <button class="btn btn-primary" onclick="openModal('addEmpModal')">+ Add Employee</button>
</div>

<div class="stats-grid" style="grid-template-columns:repeat(3,1fr)">
    <div class="stat-card indigo">
        <span class="stat-icon">👥</span>
        <div class="stat-value"><?= count($employees) ?></div>
        <div class="stat-label">Total Employees</div>
    </div>
    <div class="stat-card emerald">
        <span class="stat-icon">✅</span>
        <div class="stat-value"><?= $activeCount ?></div>
        <div class="stat-label">Active</div>
    </div>
    <div class="stat-card rose">
        <span class="stat-icon">❌</span>
        <div class="stat-value"><?= $inactiveCount ?></div>
        <div class="stat-label">Inactive/Terminated</div>
    </div>
</div>

<?php if (empty($employees)): ?>
<div class="card"><div class="empty-state"><div class="empty-icon">👥</div><h3>No employees added</h3><p>Click "Add Employee" to get started</p></div></div>
<?php else: ?>
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:16px">
    <?php foreach ($employees as $emp): ?>
    <?php $statusClass = ['active'=>'badge-success','inactive'=>'badge-warning','terminated'=>'badge-danger'][$emp['status']] ?? 'badge-gray'; ?>
    <div class="card">
        <div class="card-header">
            <div style="display:flex;align-items:center;gap:12px">
                <div style="width:42px;height:42px;background:var(--grad-home);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0">
                    <?= strtoupper(substr($emp['full_name'], 0, 1)) ?>
                </div>
                <div>
                    <div class="fw-700"><?= htmlspecialchars($emp['full_name']) ?></div>
                    <div style="font-size:12px;color:var(--text-muted)"><?= htmlspecialchars($emp['position']) ?></div>
                </div>
            </div>
            <span class="badge <?= $statusClass ?>"><?= ucfirst($emp['status']) ?></span>
        </div>
        <div class="card-body">
            <div class="summary-row">
                <span class="label">Employee Code</span>
                <span class="value"><?= htmlspecialchars($emp['employee_code']) ?></span>
            </div>
            <div class="summary-row">
                <span class="label">Base Salary</span>
                <span class="value text-emerald">Rs. <?= number_format($emp['base_salary'], 2) ?></span>
            </div>
            <div class="summary-row">
                <span class="label">Salary Type</span>
                <span class="value"><?= ucfirst($emp['salary_type']) ?></span>
            </div>
            <?php if ($emp['phone']): ?>
            <div class="summary-row">
                <span class="label">Phone</span>
                <span class="value"><?= htmlspecialchars($emp['phone']) ?></span>
            </div>
            <?php endif; ?>
            <div class="summary-row">
                <span class="label">Join Date</span>
                <span class="value"><?= date('d M Y', strtotime($emp['join_date'])) ?></span>
            </div>
        </div>
        <div class="card-footer" style="display:flex;gap:8px">
            <a href="attendance.php?emp_id=<?= $emp['id'] ?>" class="btn btn-outline btn-sm flex-1 text-center">📅 Attendance</a>
            <button class="btn btn-outline btn-sm" onclick="editEmployee(<?= $emp['id'] ?>)">✏️</button>
            <button class="btn btn-danger btn-sm" onclick="deleteEmployee(<?= $emp['id'] ?>)">🗑</button>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- ADD EMPLOYEE MODAL -->
<div class="modal-overlay" id="addEmpModal">
<div class="modal" style="max-width:680px">
    <div class="modal-header">
        <div class="modal-title">👤 Add Employee</div>
        <button class="modal-close" onclick="closeModal('addEmpModal')">×</button>
    </div>
    <form id="addEmpForm" onsubmit="submitEmployee(event)">
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Full Name *</label>
                <input type="text" class="form-control" name="full_name" required>
            </div>
            <div class="form-group">
                <label class="form-label">Employee Code *</label>
                <input type="text" class="form-control" name="employee_code" placeholder="e.g. EMP001" required>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Position *</label>
                <input type="text" class="form-control" name="position" required>
            </div>
            <div class="form-group">
                <label class="form-label">Department</label>
                <input type="text" class="form-control" name="department">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Phone</label>
                <input type="text" class="form-control" name="phone">
            </div>
            <div class="form-group">
                <label class="form-label">NIC</label>
                <input type="text" class="form-control" name="nic">
            </div>
        </div>
        <div class="form-row-3">
            <div class="form-group">
                <label class="form-label">Salary Type *</label>
                <select class="form-control" name="salary_type" id="salaryType" onchange="updateSalaryFields()">
                    <option value="monthly">Monthly</option>
                    <option value="daily">Daily</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Base Salary (Rs.) *</label>
                <input type="number" class="form-control" name="base_salary" step="0.01" min="0" required>
            </div>
            <div class="form-group" id="dailyRateGroup" style="display:none">
                <label class="form-label">Daily Rate (Rs.)</label>
                <input type="number" class="form-control" name="daily_rate" step="0.01" min="0" value="0">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Join Date *</label>
                <input type="date" class="form-control" name="join_date" data-today required>
            </div>
            <div class="form-group">
                <label class="form-label">OT Rate/Hour (Rs.)</label>
                <input type="number" class="form-control" name="ot_rate_per_hour" step="0.01" min="0" value="0">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Bank Name</label>
                <input type="text" class="form-control" name="bank_name">
            </div>
            <div class="form-group">
                <label class="form-label">Bank Account</label>
                <input type="text" class="form-control" name="bank_account">
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" onclick="closeModal('addEmpModal')">Cancel</button>
            <button type="submit" class="btn btn-primary">💾 Save Employee</button>
        </div>
    </form>
</div>
</div>

<?php
$extraJs = "
function updateSalaryFields() {
    const type = document.getElementById('salaryType').value;
    document.getElementById('dailyRateGroup').style.display = type === 'daily' ? 'block' : 'none';
}
async function submitEmployee(e) {
    e.preventDefault();
    const data = Object.fromEntries(new FormData(e.target));
    const res = await apiRequest('/Bike_Repair_Management_System-main/home_shop_management/api/employees.php','POST',{...data,action:'add'});
    if(res.success){ showToast('Employee added!'); closeModal('addEmpModal'); location.reload(); }
    else showToast(res.error||'Failed','error');
}
async function deleteEmployee(id) {
    confirmDelete('Delete this employee and all related records?', async () => {
        const res = await apiRequest('/Bike_Repair_Management_System-main/home_shop_management/api/employees.php','POST',{action:'delete',id});
        if(res.success){ showToast('Employee deleted','warning'); location.reload(); }
        else showToast(res.error||'Failed','error');
    });
}
function editEmployee(id) {
    window.location.href = '/Bike_Repair_Management_System-main/home_shop_management/pages/employee_edit.php?id='+id;
}
";
require_once '../includes/footer.php';
?>
