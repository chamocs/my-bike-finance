<?php
require_once '../includes/config.php';

$empId = $_GET['id'] ?? null;
if (!$empId) {
    header('Location: employees.php');
    exit;
}

$db = getDB();
$stmt = $db->prepare("SELECT * FROM employees WHERE id = :id");
$stmt->execute([':id' => $empId]);
$emp = $stmt->fetch();

if (!$emp) {
    die("Employee not found.");
}

$pageTitle = 'Edit Employee';
$pageSubtitle = 'Modify details for ' . htmlspecialchars($emp['full_name']);
require_once '../includes/header.php';
?>

<div class="section-header">
    <h1 class="section-title"><span class="icon">👤</span> Edit Employee</h1>
    <a href="employees.php" class="btn btn-outline">⬅ Back to Employees</a>
</div>

<div class="card">
    <div class="card-body">
        <form id="editEmpForm" onsubmit="updateEmployee(event)">
            <input type="hidden" name="id" value="<?= $emp['id'] ?>">
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Full Name *</label>
                    <input type="text" class="form-control" name="full_name" value="<?= htmlspecialchars($emp['full_name']) ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Employee Code *</label>
                    <input type="text" class="form-control" name="employee_code" value="<?= htmlspecialchars($emp['employee_code']) ?>" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Position *</label>
                    <input type="text" class="form-control" name="position" value="<?= htmlspecialchars($emp['position']) ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Department</label>
                    <input type="text" class="form-control" name="department" value="<?= htmlspecialchars($emp['department']) ?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Phone</label>
                    <input type="text" class="form-control" name="phone" value="<?= htmlspecialchars($emp['phone']) ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">NIC</label>
                    <input type="text" class="form-control" name="nic" value="<?= htmlspecialchars($emp['nic']) ?>">
                </div>
            </div>
            <div class="form-row-3">
                <div class="form-group">
                    <label class="form-label">Salary Type *</label>
                    <select class="form-control" name="salary_type" id="salaryTypeEdit" onchange="updateSalaryFieldsEdit()">
                        <option value="monthly" <?= $emp['salary_type'] === 'monthly' ? 'selected' : '' ?>>Monthly</option>
                        <option value="daily" <?= $emp['salary_type'] === 'daily' ? 'selected' : '' ?>>Daily</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Base Salary (Rs.) *</label>
                    <input type="number" class="form-control" name="base_salary" step="0.01" value="<?= $emp['base_salary'] ?>" required>
                </div>
                <div class="form-group" id="dailyRateGroupEdit" style="display: <?= $emp['salary_type'] === 'daily' ? 'block' : 'none' ?>">
                    <label class="form-label">Daily Rate (Rs.)</label>
                    <input type="number" class="form-control" name="daily_rate" step="0.01" value="<?= $emp['daily_rate'] ?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select class="form-control" name="status">
                        <option value="active" <?= $emp['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                        <option value="inactive" <?= $emp['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                        <option value="terminated" <?= $emp['status'] === 'terminated' ? 'selected' : '' ?>>Terminated</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">OT Rate/Hour (Rs.)</label>
                    <input type="number" class="form-control" name="ot_rate_per_hour" step="0.01" value="<?= $emp['ot_rate_per_hour'] ?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Bank Name</label>
                    <input type="text" class="form-control" name="bank_name" value="<?= htmlspecialchars($emp['bank_name']) ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Bank Account</label>
                    <input type="text" class="form-control" name="bank_account" value="<?= htmlspecialchars($emp['bank_account']) ?>">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Notes</label>
                <textarea class="form-control" name="notes" rows="3"><?= htmlspecialchars($emp['notes']) ?></textarea>
            </div>
            <div class="mt-24" style="text-align: right;">
                <button type="submit" class="btn btn-primary">💾 Update Employee</button>
            </div>
        </form>
    </div>
</div>

<?php
$extraJs = "
function updateSalaryFieldsEdit() {
    const type = document.getElementById('salaryTypeEdit').value;
    document.getElementById('dailyRateGroupEdit').style.display = type === 'daily' ? 'block' : 'none';
}
async function updateEmployee(e) {
    e.preventDefault();
    const data = Object.fromEntries(new FormData(e.target));
    const res = await apiRequest('/Bike_Repair_Management_System-main/home_shop_management/api/employees.php','POST',{...data,action:'update'});
    if(res.success){ 
        showToast('Employee updated successfully!'); 
        setTimeout(() => window.location.href = 'employees.php', 1000);
    }
    else showToast(res.error||'Failed','error');
}
";
require_once '../includes/footer.php';
?>
