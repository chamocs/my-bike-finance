<?php
require_once '../includes/config.php';
header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$action = $input['action'] ?? '';
$db = getDB();

try {
    switch ($action) {
        case 'process':
            $monthDate = $input['salary_month'];
            if (strlen($monthDate) === 7) $monthDate .= '-01';
            
            // Check if already exists
            $check = $db->prepare("SELECT id FROM salary_records WHERE employee_id=:eid AND salary_month=:m");
            $check->execute([':eid'=>(int)$input['employee_id'], ':m'=>$monthDate]);
            if ($check->fetch()) {
                jsonResponse(['success' => false, 'error' => 'Salary for this employee and month already exists'], 400);
            }

            $stmt = $db->prepare("INSERT INTO salary_records 
                (employee_id,salary_month,present_days,absent_days,half_days,leave_days,ot_hours,base_salary,ot_amount,allowances,deductions,net_salary,notes)
                VALUES (:eid,:month,:present,:absent,:half,:leave,:ot,:base,:otamt,:allow,:deduct,:net,:notes)");
            $stmt->execute([
                ':eid'    => (int)$input['employee_id'],
                ':month'  => $monthDate,
                ':present'=> $input['present_days'] ?? 0,
                ':absent' => $input['absent_days'] ?? 0,
                ':half'   => $input['half_days'] ?? 0,
                ':leave'  => $input['leave_days'] ?? 0,
                ':ot'     => $input['ot_hours'] ?? 0,
                ':base'   => $input['base_salary'],
                ':otamt'  => $input['ot_amount'] ?? 0,
                ':allow'  => $input['allowances'] ?? 0,
                ':deduct' => $input['deductions'] ?? 0,
                ':net'    => $input['net_salary'],
                ':notes'  => $input['notes'] ?? '',
            ]);
            jsonResponse(['success' => true, 'id' => $db->lastInsertId()]);
            break;

        case 'pay':
            $stmt = $db->prepare("UPDATE salary_records SET status='paid', paid_date=CURDATE(), payment_method=:method WHERE id=:id");
            $stmt->execute([
                ':method' => $input['payment_method'] ?? 'cash',
                ':id'     => (int)$input['id'],
            ]);
            jsonResponse(['success' => true]);
            break;

        case 'delete':
            $db->prepare("DELETE FROM salary_records WHERE id=:id")->execute([':id' => (int)$input['id']]);
            jsonResponse(['success' => true]);
            break;

        default:
            jsonResponse(['success' => false, 'error' => 'Invalid action'], 400);
    }
} catch (PDOException $e) {
    jsonResponse(['success' => false, 'error' => $e->getMessage()], 500);
}
