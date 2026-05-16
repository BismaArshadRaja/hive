<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../db/db.php';
requireRole('admin');

$id = intval($_POST['id'] ?? 0);
if (!$id) jsonResponse(false, 'Invalid expense ID');

$stmt = mysqli_prepare($conn, "DELETE FROM expenses WHERE id=?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$affected = mysqli_stmt_affected_rows($stmt);
mysqli_stmt_close($stmt);

jsonResponse($affected > 0, $affected > 0 ? 'Expense deleted' : 'Not found');
?>