<?php
require_once '../includes/config.php';
header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$action = $input['action'] ?? '';

$db = getDB();

try {
    switch ($action) {
        case 'add':
            $type = $input['loan_type'] === 'home' ? 'home_loans' : 'shop_loans';
            $stmt = $db->prepare("INSERT INTO `$type` 
                (loan_name,lender_name,principal_amount,interest_rate,loan_term_months,start_date,monthly_installment,remaining_balance,notes)
                VALUES (:loan_name,:lender,:principal,:rate,:term,:start,:installment,:remaining,:notes)");
            $stmt->execute([
                ':loan_name'   => $input['loan_name'],
                ':lender'      => $input['lender_name'],
                ':principal'   => $input['principal_amount'],
                ':rate'        => $input['interest_rate'],
                ':term'        => $input['loan_term_months'],
                ':start'       => $input['start_date'],
                ':installment' => $input['monthly_installment'],
                ':remaining'   => $input['principal_amount'],
                ':notes'       => $input['notes'] ?? '',
            ]);
            jsonResponse(['success' => true, 'id' => $db->lastInsertId()]);
            break;

        case 'payment':
            $type = $input['loan_type'] === 'home' ? 'home_loans' : 'shop_loans';
            $paymentsTable = $input['loan_type'] === 'home' ? 'home_loan_payments' : 'shop_loan_payments';
            $loanId = (int)$input['loan_id'];
            $amountPaid = (float)$input['amount_paid'];
            $remainingBalance = (float)$input['remaining_balance'];
            
            $db->beginTransaction();
            // Insert payment
            $stmt = $db->prepare("INSERT INTO `$paymentsTable` (loan_id,payment_date,amount_paid,principal_portion,interest_portion,remaining_balance,receipt_no,notes)
                VALUES (:lid,:date,:amt,:pp,:ip,:rb,:rec,:notes)");
            $stmt->execute([
                ':lid'   => $loanId,
                ':date'  => $input['payment_date'],
                ':amt'   => $amountPaid,
                ':pp'    => $input['principal_portion'] ?? 0,
                ':ip'    => $input['interest_portion'] ?? 0,
                ':rb'    => $remainingBalance,
                ':rec'   => $input['receipt_no'] ?? '',
                ':notes' => $input['notes'] ?? '',
            ]);
            // Update loan
            $newStatus = $remainingBalance <= 0 ? 'completed' : 'active';
            $db->prepare("UPDATE `$type` SET total_paid=total_paid+:amt, remaining_balance=:rb, status=:st WHERE id=:id")
               ->execute([':amt'=>$amountPaid, ':rb'=>$remainingBalance, ':st'=>$newStatus, ':id'=>$loanId]);
            $db->commit();
            jsonResponse(['success' => true]);
            break;

        case 'delete':
            $type = $input['loan_type'] === 'home' ? 'home_loans' : 'shop_loans';
            $db->prepare("DELETE FROM `$type` WHERE id=:id")->execute([':id' => (int)$input['id']]);
            jsonResponse(['success' => true]);
            break;

        default:
            jsonResponse(['success' => false, 'error' => 'Invalid action'], 400);
    }
} catch (PDOException $e) {
    jsonResponse(['success' => false, 'error' => $e->getMessage()], 500);
}
