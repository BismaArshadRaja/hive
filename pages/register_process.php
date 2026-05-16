<?php
include __DIR__ . '/db/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $first_name = trim($_POST['first_name'] ?? '');
    $last_name  = trim($_POST['last_name']  ?? '');
    $email      = trim($_POST['email']      ?? '');
    $phone      = trim($_POST['phone']      ?? '');
    $city       = trim($_POST['city']       ?? '');
    $raw_pass   = $_POST['password']        ?? '';
    $full_name  = $first_name . " " . $last_name;

    $errors = [];

    if (empty($first_name) || empty($last_name))
        $errors[] = "Full name is required.";

    if (!filter_var($email, FILTER_VALIDATE_EMAIL))
        $errors[] = "Please enter a valid email address.";

    if (strlen($raw_pass) < 6)
        $errors[] = "Password must be at least 6 characters long.";

    if (!preg_match('/^\+?[\d\s\-]{10,15}$/', $phone))
        $errors[] = "Please enter a valid phone number.";

    if (!empty($errors)) {
        $msg = implode("\\n", $errors);
        echo "<script>alert('$msg'); window.history.back();</script>";
        exit();
    }

    $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) > 0) {
        echo "<script>alert('This email is already registered. Please login instead.'); window.history.back();</script>";
        mysqli_stmt_close($stmt);
        exit();
    }
    mysqli_stmt_close($stmt);

    $hashed_password = password_hash($raw_pass, PASSWORD_BCRYPT);

    $stmt = mysqli_prepare($conn,
        "INSERT INTO users (full_name, email, password, phone, city, role, status)
         VALUES (?, ?, ?, ?, ?, 'investor', 'pending')"
    );
    mysqli_stmt_bind_param($stmt, "sssss", $full_name, $email, $hashed_password, $phone, $city);

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>
            alert('Registration Successful!\\nYour account is pending Admin approval. You will be notified once approved.');
            window.location = 'pages/login.html';
        </script>";
    } else {
        echo "<script>alert('Registration failed. Please try again later.'); window.history.back();</script>";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
}
?>