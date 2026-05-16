<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../db/db.php';
requireRole('admin');

$title  = trim($_POST['title']       ?? '');
$loc    = trim($_POST['location']    ?? '');
$budget = floatval($_POST['budget']  ?? 0);
$status = trim($_POST['status']      ?? 'Planning');
$desc   = trim($_POST['description'] ?? '');

if (empty($title) || empty($loc) || $budget <= 0)
    jsonResponse(false, 'Title, location and budget are required');

$allowed = ['Planning','Construction','Sold'];
if (!in_array($status, $allowed)) $status = 'Planning';

$stmt = mysqli_prepare($conn,
    "INSERT INTO properties (title, location, total_budget, current_status, description)
     VALUES (?, ?, ?, ?, ?)"
);
mysqli_stmt_bind_param($stmt, "ssdss", $title, $loc, $budget, $status, $desc);
mysqli_stmt_execute($stmt);
$new_id = mysqli_insert_id($conn);
mysqli_stmt_close($stmt);

jsonResponse(true, 'Property added successfully', [
    'id'      => $new_id,
    'title'   => $title,
    'location'=> $loc,
    'budget'  => $budget,
    'status'  => $status
]);
?>