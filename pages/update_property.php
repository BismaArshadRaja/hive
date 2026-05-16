<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../db/db.php';
requireRole('admin');

$id     = intval($_POST['id']          ?? 0);
$title  = trim($_POST['title']         ?? '');
$loc    = trim($_POST['location']      ?? '');
$budget = floatval($_POST['budget']    ?? 0);
$status = trim($_POST['status']        ?? 'Planning');
$desc   = trim($_POST['description']   ?? '');

if (!$id || empty($title)) jsonResponse(false, 'ID and title are required');

$stmt = mysqli_prepare($conn,
    "UPDATE properties SET title=?, location=?, total_budget=?, current_status=?, description=? WHERE id=?"
);
mysqli_stmt_bind_param($stmt, "ssdssi", $title, $loc, $budget, $status, $desc, $id);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

jsonResponse(true, 'Property updated successfully');
?>