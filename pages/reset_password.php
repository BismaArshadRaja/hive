<?php
header('Content-Type: application/json');
include __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

$token    = trim($_POST['token']    ?? '');
$password = trim($_POST['password'] ?? '');

if (empty($token) || strlen($password) < 6) {
    echo json_encode(['success' => false, 'message' => 'Token and password (min 6 chars) required']);
    exit();
}

// Validate token
$stmt = mysqli_prepare($conn,
    "SELECT email FROM password_resets
     WHERE token = ? AND used = 0 AND expires_at > NOW()"
);
mysqli_stmt_bind_param($stmt, "s", $token);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row    = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$row) {
    echo json_encode(['success' => false, 'message' => 'Invalid or expired reset link. Please request a new one.']);
    exit();
}

$email  = $row['email'];
$hashed = password_hash($password, PASSWORD_BCRYPT);

// Update password
$stmt = mysqli_prepare($conn, "UPDATE users SET password = ? WHERE email = ?");
mysqli_stmt_bind_param($stmt, "ss", $hashed, $email);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

// Mark token as used
$stmt = mysqli_prepare($conn, "UPDATE password_resets SET used = 1 WHERE token = ?");
mysqli_stmt_bind_param($stmt, "s", $token);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

echo json_encode(['success' => true, 'message' => 'Password updated successfully. You can now log in.']);
?>