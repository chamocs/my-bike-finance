<?php
require_once '../includes/config.php';
header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$action = $input['action'] ?? '';
$db = getDB();

try {
    switch ($action) {
        case 'add':
            $stmt = $db->prepare("INSERT INTO employees 
                (employee_code,full_name,phone,email,address,position,department,join_date,base_salary,salary_type,daily_rate,ot_rate_per_hour,bank_name,bank_account,nic,notes)
                VALUES (:code,:name,:phone,:email,:addr,:pos,:dept,:join,:salary,:stype,:daily,:ot,:bank,:bacc,:nic,:notes)");
            $stmt->execute([
                ':code'   => $input['employee_code'],
                ':name'   => $input['full_name'],
                ':phone'  => $input['phone'] ?? null,
                ':email'  => $input['email'] ?? null,
                ':addr'   => $input['address'] ?? null,
                ':pos'    => $input['position'],
                ':dept'   => $input['department'] ?? null,
                ':join'   => $input['join_date'],
                ':salary' => $input['base_salary'],
                ':stype'  => $input['salary_type'] ?? 'monthly',
                ':daily'  => $input['daily_rate'] ?? 0,
                ':ot'     => $input['ot_rate_per_hour'] ?? 0,
                ':bank'   => $input['bank_name'] ?? null,
                ':bacc'   => $input['bank_account'] ?? null,
                ':nic'    => $input['nic'] ?? null,
                ':notes'  => $input['notes'] ?? '',
            ]);
            jsonResponse(['success' => true, 'id' => $db->lastInsertId()]);
            break;

        case 'update':
            $stmt = $db->prepare("UPDATE employees SET full_name=:name,phone=:phone,position=:pos,department=:dept,base_salary=:salary,salary_type=:stype,daily_rate=:daily,ot_rate_per_hour=:ot,status=:status,bank_name=:bank,bank_account=:bacc,nic=:nic,notes=:notes WHERE id=:id");
            $stmt->execute([
                ':name'   => $input['full_name'],
                ':phone'  => $input['phone'] ?? null,
                ':pos'    => $input['position'],
                ':dept'   => $input['department'] ?? null,
                ':salary' => $input['base_salary'],
                ':stype'  => $input['salary_type'] ?? 'monthly',
                ':daily'  => $input['daily_rate'] ?? 0,
                ':ot'     => $input['ot_rate_per_hour'] ?? 0,
                ':status' => $input['status'] ?? 'active',
                ':bank'   => $input['bank_name'] ?? null,
                ':bacc'   => $input['bank_account'] ?? null,
                ':nic'    => $input['nic'] ?? null,
                ':notes'  => $input['notes'] ?? '',
                ':id'     => (int)$input['id'],
            ]);
            jsonResponse(['success' => true]);
            break;

        case 'delete':
            $db->prepare("DELETE FROM employees WHERE id=:id")->execute([':id' => (int)$input['id']]);
            jsonResponse(['success' => true]);
            break;

        case 'get':
            $stmt = $db->prepare("SELECT * FROM employees WHERE id=:id");
            $stmt->execute([':id' => (int)$input['id']]);
            $emp = $stmt->fetch();
            jsonResponse(['success' => true, 'data' => $emp]);
            break;

        default:
            jsonResponse(['success' => false, 'error' => 'Invalid action'], 400);
    }
} catch (PDOException $e) {
    $msg = $e->getMessage();
    if (str_contains($msg, 'Duplicate entry')) {
        jsonResponse(['success' => false, 'error' => 'Employee code already exists'], 400);
    }
    jsonResponse(['success' => false, 'error' => $msg], 500);
}
