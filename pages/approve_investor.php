<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../db/db.php';
requireRole('admin');

$id = intval($_POST['id'] ?? 0);
if (!$id) jsonResponse(false, 'Invalid investor ID');

$stmt = mysqli_prepare($conn, "UPDATE users SET status='approved' WHERE id=? AND role='investor'");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$affected = mysqli_stmt_affected_rows($stmt);
mysqli_stmt_close($stmt);

if ($affected > 0) {
    jsonResponse(true, 'Investor approved successfully');
} else {
    jsonResponse(false, 'Investor not found or already approved');
}
?>