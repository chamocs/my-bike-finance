<?php
$pageTitle = 'Attendance';
$pageSubtitle = 'Mark and view employee attendance';
require_once '../includes/config.php';
require_once '../includes/header.php';

$db = getDB();
$selectedMonth = $_GET['month'] ?? date('Y-m');
$selectedEmp   = $_GET['emp_id'] ?? 'all';
[$year, $month] = explode('-', $selectedMonth);

$employees = $db->query("SELECT id, full_name, employee_code FROM employees WHERE status='active' ORDER BY full_name")->fetchAll();

// Get all attendance for selected month
$attQuery = $selectedEmp !== 'all'
    ? $db->prepare("SELECT a.*, e.full_name FROM attendance a JOIN employees e ON a.employee_id=e.id WHERE YEAR(a.attendance_date)=:y AND MONTH(a.attendance_date)=:m AND a.employee_id=:eid ORDER BY a.attendance_date DESC")
    : $db->prepare("SELECT a.*, e.full_name FROM attendance a JOIN employees e ON a.employee_id=e.id WHERE YEAR(a.attendance_date)=:y AND MONTH(a.attendance_date)=:m ORDER BY a.attendance_date DESC, e.full_name");
if ($selectedEmp !== 'all') {
    $attQuery->execute([':y'=>$year, ':m'=>$month, ':eid'=>$selectedEmp]);
} else {
    $attQuery->execute([':y'=>$year, ':m'=>$month]);
}
$attendanceRecords = $attQuery->fetchAll();

// Summary per employee
$summaryQuery = $db->prepare("
    SELECT e.id, e.full_name, e.employee_code,
        COUNT(CASE WHEN a.status='present' THEN 1 END) as present,
        COUNT(CASE WHEN a.status='absent' THEN 1 END) as absent,
        COUNT(CASE WHEN a.status='half_day' THEN 1 END) as half_day,
        COUNT(CASE WHEN a.status='leave' THEN 1 END) as leave_days,
        COALESCE(SUM(a.ot_hours),0) as total_ot
    FROM employees e
    LEFT JOIN attendance a ON e.id=a.employee_id AND YEAR(a.attendance_date)=:y AND MONTH(a.attendance_date)=:m
    WHERE e.status='active'
    GROUP BY e.id, e.full_name, e.employee_code
");
$summaryQuery->execute([':y'=>$year, ':m'=>$month]);
$summary = $summaryQuery->fetchAll();

$daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
?>

<div class="section-header">
    <h1 class="section-title"><span class="icon">📅</span> Attendance</h1>
    <button class="btn btn-primary" onclick="openModal('markAttModal')">+ Mark Attendance</button>
</div>

<!-- Filters -->
<div class="card mb-24">
    <div class="card-body">
        <form method="GET" style="display:flex;gap:16px;flex-wrap:wrap;align-items:flex-end">
            <div class="form-group" style="margin-bottom:0;flex:1;min-width:180px">
                <label class="form-label">Month</label>
                <input type="month" class="form-control" name="month" value="<?= $selectedMonth ?>">
            </div>
            <div class="form-group" style="margin-bottom:0;flex:1;min-width:200px">
                <label class="form-label">Employee</label>
                <select class="form-control" name="emp_id">
                    <option value="all">All Employees</option>
                    <?php foreach ($employees as $e): ?>
                    <option value="<?= $e['id'] ?>" <?= $selectedEmp == $e['id'] ? 'selected' : '' ?>><?= htmlspecialchars($e['full_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">🔍 Filter</button>
        </form>
    </div>
</div>

<!-- Monthly Summary -->
<div class="card mb-24">
    <div class="card-header">
        <div class="card-title">📊 Monthly Summary - <?= date('F Y', mktime(0,0,0,$month,1,$year)) ?></div>
    </div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Employee</th>
                    <th>Code</th>
                    <th class="text-center">Present</th>
                    <th class="text-center">Absent</th>
                    <th class="text-center">Half Day</th>
                    <th class="text-center">Leave</th>
                    <th class="text-center">OT Hours</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($summary as $s): ?>
                <tr>
                    <td class="fw-600"><?= htmlspecialchars($s['full_name']) ?></td>
                    <td><?= htmlspecialchars($s['employee_code']) ?></td>
                    <td class="text-center"><span class="badge badge-success"><?= $s['present'] ?></span></td>
                    <td class="text-center"><span class="badge badge-danger"><?= $s['absent'] ?></span></td>
                    <td class="text-center"><span class="badge badge-warning"><?= $s['half_day'] ?></span></td>
                    <td class="text-center"><span class="badge badge-purple"><?= $s['leave_days'] ?></span></td>
                    <td class="text-center"><?= $s['total_ot'] ?> hrs</td>
                    <td><a href="?emp_id=<?= $s['id'] ?>&month=<?= $selectedMonth ?>" class="btn btn-outline btn-sm">View</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Attendance Detail -->
<?php if ($selectedEmp !== 'all'): ?>
<?php
    // Build calendar
    $attByDate = [];
    foreach ($attendanceRecords as $a) {
        $attByDate[$a['attendance_date']] = $a;
    }
?>
<div class="card">
    <div class="card-header">
        <div class="card-title">📆 Attendance Calendar</div>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
            <span class="badge badge-success">✅ Present</span>
            <span class="badge badge-danger">❌ Absent</span>
            <span class="badge badge-warning">⚡ Half Day</span>
            <span class="badge badge-purple">🌴 Leave</span>
            <span class="badge badge-info">🎉 Holiday</span>
        </div>
    </div>
    <div class="card-body">
        <div class="attendance-grid">
            <?php for ($day = 1; $day <= $daysInMonth; $day++): ?>
            <?php
                $dateStr = sprintf('%04d-%02d-%02d', $year, $month, $day);
                $att = $attByDate[$dateStr] ?? null;
                $dayOfWeek = date('N', strtotime($dateStr)); // 7 = Sunday
                if ($att) {
                    $cls = ['present'=>'att-present','absent'=>'att-absent','half_day'=>'att-half','leave'=>'att-leave','holiday'=>'att-holiday'][$att['status']];
                } elseif ($dayOfWeek == 7) {
                    $cls = 'att-holiday';
                } else {
                    $cls = 'att-empty';
                }
            ?>
            <div class="att-day <?= $cls ?>" title="<?= $dateStr . ($att ? ' - '.ucfirst($att['status']) : '') ?>"><?= $day ?></div>
            <?php endfor; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- MARK ATTENDANCE MODAL -->
<div class="modal-overlay" id="markAttModal">
<div class="modal">
    <div class="modal-header">
        <div class="modal-title">📅 Mark Attendance</div>
        <button class="modal-close" onclick="closeModal('markAttModal')">×</button>
    </div>
    <form id="markAttForm" onsubmit="submitAttendance(event)">
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Employee *</label>
                <select class="form-control" name="employee_id" required>
                    <option value="">Select Employee</option>
                    <?php foreach ($employees as $e): ?>
                    <option value="<?= $e['id'] ?>"><?= htmlspecialchars($e['full_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Date *</label>
                <input type="date" class="form-control" name="attendance_date" data-today required>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Status *</label>
                <select class="form-control" name="status" required>
                    <option value="present">✅ Present</option>
                    <option value="absent">❌ Absent</option>
                    <option value="half_day">⚡ Half Day</option>
                    <option value="leave">🌴 Leave</option>
                    <option value="holiday">🎉 Holiday</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">OT Hours</label>
                <input type="number" class="form-control" name="ot_hours" step="0.5" min="0" value="0">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Check In</label>
                <input type="time" class="form-control" name="check_in">
            </div>
            <div class="form-group">
                <label class="form-label">Check Out</label>
                <input type="time" class="form-control" name="check_out">
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Notes</label>
            <input type="text" class="form-control" name="notes" placeholder="Optional">
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" onclick="closeModal('markAttModal')">Cancel</button>
            <button type="submit" class="btn btn-primary">💾 Save</button>
        </div>
    </form>
</div>
</div>

<?php
$extraJs = "
async function submitAttendance(e) {
    e.preventDefault();
    const data = Object.fromEntries(new FormData(e.target));
    const res = await apiRequest('/Bike_Repair_Management_System-main/home_shop_management/api/attendance.php','POST',{...data,action:'mark'});
    if(res.success){ showToast('Attendance saved!'); closeModal('markAttModal'); location.reload(); }
    else showToast(res.error||'Failed','error');
}
";
require_once '../includes/footer.php';
?>
