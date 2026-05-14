<?php
require_once '../includes/config.php';
header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$action = $input['action'] ?? '';
$source = $input['source'] ?? 'home';
$table  = $source === 'home' ? 'home_bills' : 'shop_bills';
$db = getDB();

try {
    switch ($action) {
        case 'add':
            $stmt = $db->prepare("INSERT INTO `$table` (bill_type,bill_month,bill_amount,due_date,account_number,units_consumed,notes,status)
                VALUES (:type,:month,:amount,:due,:acct,:units,:notes,'pending')");
            $stmt->execute([
                ':type'   => $input['bill_type'],
                ':month'  => $input['bill_month'],
                ':amount' => $input['bill_amount'],
                ':due'    => $input['due_date'],
                ':acct'   => $input['account_number'] ?? null,
                ':units'  => !empty($input['units_consumed']) ? $input['units_consumed'] : null,
                ':notes'  => $input['notes'] ?? '',
            ]);
            jsonResponse(['success' => true, 'id' => $db->lastInsertId()]);
            break;

        case 'pay':
            $stmt = $db->prepare("UPDATE `$table` SET status='paid', paid_date=:date, paid_amount=:amount WHERE id=:id");
            $stmt->execute([
                ':date'   => $input['paid_date'],
                ':amount' => $input['paid_amount'],
                ':id'     => (int)$input['bill_id'],
            ]);
            jsonResponse(['success' => true]);
            break;

        case 'delete':
            $db->prepare("DELETE FROM `$table` WHERE id=:id")->execute([':id' => (int)$input['bill_id']]);
            jsonResponse(['success' => true]);
            break;

        case 'check_overdue':
            // Mark past due bills as overdue
            $db->prepare("UPDATE `$table` SET status='overdue' WHERE status='pending' AND due_date < CURDATE()")->execute();
            jsonResponse(['success' => true]);
            break;

        default:
            jsonResponse(['success' => false, 'error' => 'Invalid action'], 400);
    }
} catch (PDOException $e) {
    jsonResponse(['success' => false, 'error' => $e->getMessage()], 500);
}
