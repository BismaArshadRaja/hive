<?php
require_once __DIR__ . '/../db/db.php';
require_once __DIR__ . '/auth.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    jsonResponse(false, 'Unauthenticated');
}

$role    = $_SESSION['role'];
$user_id = intval($_SESSION['user_id']);

// ─── ADMIN DASHBOARD ────────────────────────────────────────────────────────
if ($role === 'admin') {

    // Summary stats
    $stats = [];

    // Properties table does not exist yet
    $stats['total_properties'] = 0;

    // Total investment
    $r = mysqli_query($conn, "SELECT COALESCE(SUM(investment_amount),0) AS s FROM investments");

    if (!$r) {
        die(mysqli_error($conn));
    }

    $stats['total_investment'] = (float) mysqli_fetch_assoc($r)['s'];

    // Total expenses
    $r = mysqli_query($conn, "SELECT COALESCE(SUM(amount),0) AS s FROM expenses");

    if (!$r) {
        die(mysqli_error($conn));
    }

    $stats['total_expenses'] = (float) mysqli_fetch_assoc($r)['s'];

    // Pending investors
    $r = mysqli_query($conn, "SELECT COUNT(*) AS c FROM users WHERE role='investor' AND status='pending'");

    if (!$r) {
        die(mysqli_error($conn));
    }

    $stats['pending_investors'] = (int) mysqli_fetch_assoc($r)['c'];

    // Active investors
    $r = mysqli_query($conn, "SELECT COUNT(*) AS c FROM users WHERE role='investor' AND status='approved'");

    if (!$r) {
        die(mysqli_error($conn));
    }

    $stats['active_investors'] = (int) mysqli_fetch_assoc($r)['c'];

    // Cheques table does not exist yet
    $stats['active_cheques'] = 0;

    // Empty properties array
    $properties = [];

    // Investors list
$investors = [];

$res = mysqli_query($conn,
    "SELECT 
        u.id,
        u.full_name,
        u.email,
        u.role,
        u.status,
        u.created_at,
        COALESCE(SUM(i.investment_amount),0) AS total_invested
     FROM users u
     LEFT JOIN investments i ON i.investor_id = u.id
     WHERE u.role = 'investor'
     GROUP BY u.id
     ORDER BY u.created_at DESC"
);

if (!$res) {
    die(mysqli_error($conn));
}

while ($row = mysqli_fetch_assoc($res)) {
    $investors[] = $row;
}

    // Investments list
    $investments = [];

    $res = mysqli_query($conn,
        "SELECT 
            inv.*,
            u.full_name AS investor_name
         FROM investments inv
         JOIN users u ON u.id = inv.investor_id
         ORDER BY inv.id DESC"
    );

    if (!$res) {
        die(mysqli_error($conn));
    }

    while ($row = mysqli_fetch_assoc($res)) {
        $investments[] = $row;
    }

    // Empty cheques array
    $cheques = [];

    // Expenses list
    $expenses = [];

    $res = mysqli_query($conn,
        "SELECT * FROM expenses
         ORDER BY id DESC"
    );

    if (!$res) {
        die(mysqli_error($conn));
    }

    while ($row = mysqli_fetch_assoc($res)) {
        $expenses[] = $row;
    }

    // Messages list
    $messages = [];

    $res = mysqli_query($conn,
        "SELECT * FROM messages
         ORDER BY sent_at DESC
         LIMIT 50"
    );

    if (!$res) {
        die(mysqli_error($conn));
    }

    while ($row = mysqli_fetch_assoc($res)) {
        $messages[] = $row;
    }

    jsonResponse(true, 'Admin data loaded', [
        'stats'       => $stats,
        'properties'  => $properties,
        'investors'   => $investors,
        'investments' => $investments,
        'cheques'     => $cheques,
        'expenses'    => $expenses,
        'messages'    => $messages,
    ]);
}

// ─── INVESTOR DASHBOARD ──────────────────────────────────────────────────────
if ($role === 'investor') {

    // Profile
    $stmt = mysqli_prepare($conn,
        "SELECT id, full_name, email, phone, cnic, city, status
         FROM users
         WHERE id=?"
    );

    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);

    $profile = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    mysqli_stmt_close($stmt);

    // Stats
    $stats = [];

    $stmt = mysqli_prepare($conn,
        "SELECT 
            COALESCE(SUM(investment_amount),0) AS s,
            COUNT(*) AS c
         FROM investments
         WHERE investor_id=?"
    );

    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);

    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    mysqli_stmt_close($stmt);

    $stats['total_invested'] = (float) $row['s'];
    $stats['active_investments'] = (int) $row['c'];

    // No cheques table yet
    $stats['active_cheques'] = 0;

    // Estimated profit
    $stats['estimated_profit'] = 0;

    // Investments
    $investments = [];

    $stmt = mysqli_prepare($conn,
        "SELECT *
         FROM investments
         WHERE investor_id=?
         ORDER BY id DESC"
    );

    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);

    $res = mysqli_stmt_get_result($stmt);

    while ($row = mysqli_fetch_assoc($res)) {
        $investments[] = $row;
    }

    mysqli_stmt_close($stmt);

    // Empty arrays
    $cheques = [];
    $properties = [];

    jsonResponse(true, 'Investor data loaded', [
        'profile'     => $profile,
        'stats'       => $stats,
        'investments' => $investments,
        'cheques'     => $cheques,
        'properties'  => $properties,
    ]);
}

jsonResponse(false, 'Unknown role');
?>