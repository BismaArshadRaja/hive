<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthenticated']); exit();
}

require_once __DIR__ . '/../db/db.php';

$role = $_SESSION['role'];
$investor_id = ($role === 'admin')
    ? intval($_POST['investor_id'] ?? 0)
    : intval($_SESSION['user_id']);

$property_id = intval($_POST['property_id']  ?? 0);
$amount      = floatval($_POST['amount']      ?? 0);
$date        = trim($_POST['investment_date'] ?? date('Y-m-d'));
$method      = trim($_POST['payment_method'] ?? '');
$notes       = trim($_POST['notes'] ?? '');
$status      = ($role === 'admin') ? 'active' : 'pending';

if (!$investor_id || !$property_id || $amount <= 0) {
    echo json_encode(['success' => false, 'message' => 'Investor, property and amount required']); exit();
}

$stmt = mysqli_prepare($conn,
    "INSERT INTO investments (investor_id, property_id, investment_amount, investment_date, payment_method, notes, status)
     VALUES (?, ?, ?, ?, ?, ?, ?)"
);
mysqli_stmt_bind_param($stmt, "iidssss", $investor_id, $property_id, $amount, $date, $method, $notes, $status);
mysqli_stmt_execute($stmt);
$new_id = mysqli_insert_id($conn);
mysqli_stmt_close($stmt);

echo json_encode(['success' => true, 'message' => 'Investment recorded', 'id' => $new_id, 'status' => $status]);