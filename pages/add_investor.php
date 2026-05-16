<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../db/db.php';
requireRole('admin');

$name   = trim($_POST['name']   ?? '');
$email  = trim($_POST['email']  ?? '');
$phone  = trim($_POST['phone']  ?? '');
$city   = trim($_POST['city']   ?? '');
$cnic   = trim($_POST['cnic']   ?? '');
$status = trim($_POST['status'] ?? 'pending');

if (empty($name) || empty($email)) jsonResponse(false, 'Name and email are required');
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) jsonResponse(false, 'Invalid email address');
if (!in_array($status, ['pending','approved'])) $status = 'pending';

// Check duplicate email
$chk = mysqli_prepare($conn, "SELECT id FROM users WHERE email=?");
mysqli_stmt_bind_param($chk, "s", $email);
mysqli_stmt_execute($chk);
mysqli_stmt_store_result($chk);
if (mysqli_stmt_num_rows($chk) > 0) {
    mysqli_stmt_close($chk);
    jsonResponse(false, 'This email is already registered');
}
mysqli_stmt_close($chk);

// Default password: Hive@123456
$hashed = password_hash('Hive@123456', PASSWORD_BCRYPT);

$stmt = mysqli_prepare($conn,
    "INSERT INTO users (full_name, email, password, phone, cnic, city, role, status)
     VALUES (?, ?, ?, ?, ?, ?, 'investor', ?)"
);
mysqli_stmt_bind_param($stmt, "sssssss", $name, $email, $hashed, $phone, $cnic, $city, $status);
mysqli_stmt_execute($stmt);
$new_id = mysqli_insert_id($conn);
mysqli_stmt_close($stmt);

jsonResponse(true, 'Investor added successfully', [
    'id'       => $new_id,
    'name'     => $name,
    'email'    => $email,
    'phone'    => $phone,
    'cnic'     => $cnic,
    'city'     => $city,
    'status'   => $status,
    'created'  => date('M d, Y')
]);
?>