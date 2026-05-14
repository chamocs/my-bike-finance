<?php
require_once '../includes/config.php';
header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$action = $input['action'] ?? '';
$db = getDB();

try {
    switch ($action) {
        case 'mark':
            // Use REPLACE to allow re-marking the same date
            $stmt = $db->prepare("INSERT INTO attendance (employee_id,attendance_date,check_in,check_out,status,ot_hours,notes)
                VALUES (:eid,:date,:in,:out,:status,:ot,:notes)
                ON DUPLICATE KEY UPDATE check_in=VALUES(check_in),check_out=VALUES(check_out),status=VALUES(status),ot_hours=VALUES(ot_hours),notes=VALUES(notes)");
            $stmt->execute([
                ':eid'    => (int)$input['employee_id'],
                ':date'   => $input['attendance_date'],
                ':in'     => !empty($input['check_in'])  ? $input['check_in']  : null,
                ':out'    => !empty($input['check_out']) ? $input['check_out'] : null,
                ':status' => $input['status'] ?? 'present',
                ':ot'     => $input['ot_hours'] ?? 0,
                ':notes'  => $input['notes'] ?? '',
            ]);
            jsonResponse(['success' => true]);
            break;

        case 'bulk_mark':
            // Mark attendance for multiple employees
            $db->beginTransaction();
            foreach ($input['records'] as $rec) {
                $stmt = $db->prepare("INSERT INTO attendance (employee_id,attendance_date,status,ot_hours)
                    VALUES (:eid,:date,:status,:ot)
                    ON DUPLICATE KEY UPDATE status=VALUES(status),ot_hours=VALUES(ot_hours)");
                $stmt->execute([
                    ':eid'    => (int)$rec['employee_id'],
                    ':date'   => $input['date'],
                    ':status' => $rec['status'],
                    ':ot'     => $rec['ot_hours'] ?? 0,
                ]);
            }
            $db->commit();
            jsonResponse(['success' => true]);
            break;

        case 'delete':
            $db->prepare("DELETE FROM attendance WHERE id=:id")->execute([':id' => (int)$input['id']]);
            jsonResponse(['success' => true]);
            break;

        case 'get_month':
            $stmt = $db->prepare("SELECT * FROM attendance WHERE employee_id=:eid AND YEAR(attendance_date)=:y AND MONTH(attendance_date)=:m ORDER BY attendance_date");
            $stmt->execute([':eid'=>(int)$input['employee_id'], ':y'=>$input['year'], ':m'=>$input['month']]);
            jsonResponse(['success' => true, 'data' => $stmt->fetchAll()]);
            break;

        default:
            jsonResponse(['success' => false, 'error' => 'Invalid action'], 400);
    }
} catch (PDOException $e) {
    jsonResponse(['success' => false, 'error' => $e->getMessage()], 500);
}
