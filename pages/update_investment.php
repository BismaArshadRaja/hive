<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../db/db.php';
requireRole('admin');

$id     = intval($_POST['id']     ?? 0);
$amount = floatval($_POST['amount'] ?? 0);
$status = trim($_POST['status']   ?? '');

if (!$id) jsonResponse(false, 'Invalid investment ID');

$allowed = ['pending','active','pending_sale','distributed','rejected'];
if (!in_array($status, $allowed)) $status = 'active';

$stmt = mysqli_prepare($conn,
    "UPDATE investments SET investment_amount=?, status=? WHERE id=?"
);
mysqli_stmt_bind_param($stmt, "dsi", $amount, $status, $id);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

jsonResponse(true, 'Investment updated successfully');
?>