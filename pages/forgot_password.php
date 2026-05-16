<?php
header('Content-Type: application/json');
include __DIR__ . '/db.php';

/*
 * Run this SQL once to add the reset tokens table:
 *
 * CREATE TABLE IF NOT EXISTS password_resets (
 *   id         INT AUTO_INCREMENT PRIMARY KEY,
 *   email      VARCHAR(150) NOT NULL,
 *   token      VARCHAR(64)  NOT NULL,
 *   expires_at DATETIME     NOT NULL,
 *   used       TINYINT(1)   DEFAULT 0,
 *   created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
 * );
 */

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

$email = trim($_POST['email'] ?? '');

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Valid email address required']);
    exit();
}

// Check if email exists
$stmt = mysqli_prepare($conn, "SELECT id, full_name FROM users WHERE email = ? AND status != 'rejected'");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user   = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// Always return success (security: don't reveal whether email exists)
if (!$user) {
    echo json_encode(['success' => true, 'message' => 'If this email exists, a reset link has been sent.']);
    exit();
}

// Generate secure token
$token      = bin2hex(random_bytes(32));
$expires_at = date('Y-m-d H:i:s', strtotime('+1 hour'));

// Delete any old tokens for this email
mysqli_query($conn, "DELETE FROM password_resets WHERE email = '" . mysqli_real_escape_string($conn, $email) . "'");

// Store new token
$stmt = mysqli_prepare($conn,
    "INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, ?)"
);
mysqli_stmt_bind_param($stmt, "sss", $email, $token, $expires_at);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

// Build reset link
$reset_link = (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST']
            . dirname($_SERVER['REQUEST_URI']) . '/reset-password.html?token=' . $token;

// Send email
$to      = $email;
$subject = "Hive – Password Reset Request";
$message = "Hello {$user['full_name']},\n\n"
         . "We received a request to reset your Hive account password.\n\n"
         . "Click the link below to reset your password (valid for 1 hour):\n"
         . $reset_link . "\n\n"
         . "If you did not request this, please ignore this email.\n\n"
         . "— The Hive Team";

$headers = "From: no-reply@hivecv.com.pk\r\nReply-To: no-reply@hivecv.com.pk\r\nX-Mailer: PHP/" . phpversion();

$sent = mail($to, $subject, $message, $headers);

echo json_encode([
    'success' => true,
    'message' => 'If this email exists, a reset link has been sent.',
    // Remove 'debug_link' before going live in production
    'debug_link' => $reset_link
]);
?>