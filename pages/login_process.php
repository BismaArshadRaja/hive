<?php
session_start();

require_once __DIR__ . '/../db/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email    = trim($_POST['email'] ?? '');
    $raw_pass = $_POST['password'] ?? '';

    if (empty($email) || empty($raw_pass)) {
        echo "<script>alert('Please enter both email and password.'); window.history.back();</script>";
        exit();
    }

    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $user   = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    if (!$user) {
        echo "<script>alert('No account found with this email address.'); window.history.back();</script>";
        exit();
    }

    // ✅ FIXED: password_verify() use karo — plain text compare nahi
    if (!password_verify($raw_pass, $user['password'])) {
        echo "<script>alert('Incorrect password. Please try again.'); window.history.back();</script>";
        exit();
    }

    if ($user['role'] !== 'admin' && $user['status'] !== 'approved') {

        if ($user['status'] === 'pending') {
            echo "<script>alert('Your account is pending Admin approval.'); window.history.back();</script>";
        } else {
            echo "<script>alert('Your account has been rejected.'); window.history.back();</script>";
        }

        exit();
    }

    $_SESSION['user_id']   = $user['id'];
    $_SESSION['full_name'] = $user['full_name'];
    $_SESSION['email']     = $user['email'];
    $_SESSION['role']      = $user['role'];

    if ($user['role'] === 'admin') {
        header("Location: admin-dashboard.php");
    } else {
        header("Location: investor-dashboard.php");
    }

    exit();
}
?>