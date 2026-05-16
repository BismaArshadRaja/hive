<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../db/db.php';
requireRole('admin');

$prop_id  = intval($_POST['property_id']  ?? 0);
$item     = trim($_POST['item_name']      ?? '');
$desc     = trim($_POST['description']    ?? '');
$amount   = floatval($_POST['amount']     ?? 0);
$date     = trim($_POST['expense_date']   ?? date('Y-m-d'));
$added_by = intval($_SESSION['user_id']);

if (!$prop_id || empty($item) || $amount <= 0)
    jsonResponse(false, 'Property, item name and amount are required');

$stmt = mysqli_prepare($conn,
    "INSERT INTO expenses (property_id, item_name, description, amount, expense_date, added_by)
     VALUES (?, ?, ?, ?, ?, ?)"
);
mysqli_stmt_bind_param($stmt, "issdsi", $prop_id, $item, $desc, $amount, $date, $added_by);
mysqli_stmt_execute($stmt);
$new_id = mysqli_insert_id($conn);
mysqli_stmt_close($stmt);

jsonResponse(true, 'Expense added successfully', ['id' => $new_id]);
?>