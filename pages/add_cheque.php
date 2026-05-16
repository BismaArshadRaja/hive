<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../db/db.php';
requireRole('admin');

$investor_id = intval($_POST['investor_id'] ?? 0);
$property_id = intval($_POST['property_id'] ?? 0);
$cheque_no   = trim($_POST['cheque_number'] ?? '');
$bank        = trim($_POST['bank_name']     ?? '');
$amount      = floatval($_POST['amount']    ?? 0);
$issue_date  = trim($_POST['issue_date']    ?? date('Y-m-d'));
$valid_until = trim($_POST['valid_until']   ?? '');

if (!$investor_id || !$property_id || empty($bank) || $amount <= 0 || empty($valid_until))
    jsonResponse(false, 'All cheque fields are required');

// Auto-generate cheque number if empty
if (empty($cheque_no)) {
    $res = mysqli_query($conn, "SELECT COUNT(*)+1 AS cnt FROM cheques");
    $row = mysqli_fetch_assoc($res);
    $cheque_no = 'CHQ-' . str_pad($row['cnt'], 3, '0', STR_PAD_LEFT);
}

$stmt = mysqli_prepare($conn,
    "INSERT INTO cheques (investor_id, property_id, cheque_number, bank_name, amount, issue_date, valid_until, status)
     VALUES (?, ?, ?, ?, ?, ?, ?, 'Active')"
);
mysqli_stmt_bind_param($stmt, "iissds s", $investor_id, $property_id, $cheque_no, $bank, $amount, $issue_date, $valid_until);

// Fix bind
$stmt2 = mysqli_prepare($conn,
    "INSERT INTO cheques (investor_id, property_id, cheque_number, bank_name, amount, issue_date, valid_until, status)
     VALUES (?, ?, ?, ?, ?, ?, ?, 'Active')"
);
mysqli_stmt_bind_param($stmt2, "iissdss", $investor_id, $property_id, $cheque_no, $bank, $amount, $issue_date, $valid_until);
mysqli_stmt_execute($stmt2);
$new_id = mysqli_insert_id($conn);
mysqli_stmt_close($stmt2);
mysqli_stmt_close($stmt);

jsonResponse(true, 'Cheque issued successfully', ['id' => $new_id, 'cheque_number' => $cheque_no]);
?>