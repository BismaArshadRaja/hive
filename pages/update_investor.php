<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../db/db.php';
requireRole('admin');

$id    = intval($_POST['id']    ?? 0);
$name  = trim($_POST['name']   ?? '');
$email = trim($_POST['email']  ?? '');
$phone = trim($_POST['phone']  ?? '');
$city  = trim($_POST['city']   ?? '');
$cnic  = trim($_POST['cnic']   ?? '');

if (!$id || empty($name) || empty($email)) jsonResponse(false, 'ID, name and email are required');

$stmt = mysqli_prepare($conn,
    "UPDATE users SET full_name=?, email=?, phone=?, cnic=?, city=? WHERE id=? AND role='investor'"
);
mysqli_stmt_bind_param($stmt, "sssssi", $name, $email, $phone, $cnic, $city, $id);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

jsonResponse(true, 'Investor updated successfully');
?>