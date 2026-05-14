<?php
require_once '../includes/config.php';
header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$action = $input['action'] ?? '';
$db = getDB();

try {
    switch ($action) {
        case 'add_income':
            $stmt = $db->prepare("INSERT INTO shop_income (category,description,amount,income_date,payment_method,customer_name,reference_no,notes)
                VALUES (:cat,:desc,:amt,:date,:method,:cust,:ref,:notes)");
            $stmt->execute([
                ':cat'    => $input['category'],
                ':desc'   => $input['description'],
                ':amt'    => $input['amount'],
                ':date'   => $input['income_date'],
                ':method' => $input['payment_method'] ?? 'cash',
                ':cust'   => $input['customer_name'] ?? null,
                ':ref'    => $input['reference_no'] ?? null,
                ':notes'  => $input['notes'] ?? '',
            ]);
            jsonResponse(['success' => true, 'id' => $db->lastInsertId()]);
            break;

        case 'delete_income':
            $db->prepare("DELETE FROM shop_income WHERE id=:id")->execute([':id' => (int)$input['id']]);
            jsonResponse(['success' => true]);
            break;

        case 'add_expense':
            $stmt = $db->prepare("INSERT INTO shop_expenses (category,description,amount,expense_date,payment_method,supplier_name,invoice_no,notes)
                VALUES (:cat,:desc,:amt,:date,:method,:supp,:inv,:notes)");
            $stmt->execute([
                ':cat'    => $input['category'],
                ':desc'   => $input['description'],
                ':amt'    => $input['amount'],
                ':date'   => $input['expense_date'],
                ':method' => $input['payment_method'] ?? 'cash',
                ':supp'   => $input['supplier_name'] ?? null,
                ':inv'    => $input['invoice_no'] ?? null,
                ':notes'  => $input['notes'] ?? '',
            ]);
            jsonResponse(['success' => true, 'id' => $db->lastInsertId()]);
            break;

        case 'delete_expense':
            $db->prepare("DELETE FROM shop_expenses WHERE id=:id")->execute([':id' => (int)$input['id']]);
            jsonResponse(['success' => true]);
            break;

        case 'add_home_expense':
            $stmt = $db->prepare("INSERT INTO home_expenses (category,description,amount,expense_date,payment_method,receipt_no,notes)
                VALUES (:cat,:desc,:amt,:date,:method,:rec,:notes)");
            $stmt->execute([
                ':cat'    => $input['category'],
                ':desc'   => $input['description'],
                ':amt'    => $input['amount'],
                ':date'   => $input['expense_date'],
                ':method' => $input['payment_method'] ?? 'cash',
                ':rec'    => $input['receipt_no'] ?? null,
                ':notes'  => $input['notes'] ?? '',
            ]);
            jsonResponse(['success' => true, 'id' => $db->lastInsertId()]);
            break;

        case 'delete_home_expense':
            $db->prepare("DELETE FROM home_expenses WHERE id=:id")->execute([':id' => (int)$input['id']]);
            jsonResponse(['success' => true]);
            break;

        default:
            jsonResponse(['success' => false, 'error' => 'Invalid action'], 400);
    }
} catch (PDOException $e) {
    jsonResponse(['success' => false, 'error' => $e->getMessage()], 500);
}
