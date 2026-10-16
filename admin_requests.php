<?php
require_once 'config.php';
requireLogin();

// Admin only
if ($_SESSION['role'] !== 'admin') {
    redirect('dashboard.php');
}

$db = getDB();
$message = '';

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['request_id'], $_POST['new_status'])) {
    $rid    = (int) $_POST['request_id'];
    $status = $_POST['new_status'];
    if (in_array($status, ['pending', 'approved', 'rejected'])) {
        $stmt = $db->prepare("UPDATE book_requests SET status = ? WHERE id = ?");
        $stmt->bind_param('si', $status, $rid);
        $stmt->execute();
        $stmt->close();
        $message = "Request #$rid updated to '$status'.";
    }
}

// Fetch all requests
$requests = $db->query("SELECT * FROM book_requests ORDER BY submitted_at DESC");
$db->close();

$statusColors = ['pending' => '#856404', 'approved' => '#155724', 'rejected' => '#721c24'];
$statusBg     = ['pending' => '#fff3cd', 'approved' => '#d4edda', 'rejected' => '#f8d7da'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Requests — <?= htmlspecialchars(SITE_NAME) ?></title>
    <link rel="icon" href="in_house_library.ico">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f4f6f9; }
        header { background: #4d769a; color: white; padding: 1rem 2rem; }
        header h1 { font-size: 1.3rem; }
        .back { display: inline-block; margin: 1.2rem 1.5rem; color: #4d769a; text-decoration: none; font-weight: 600; }
        main { max-width: 1200px; margin: 0 auto 2rem; padding: 0 1.5rem; }
        h2 { font-size: 1.2rem; margin-bottom: 1rem; color: #4d769a; }
        .msg { background: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 0.8rem 1rem; border-radius: 6px; margin-bottom: 1rem; }
        .table-wrap { background: white; border-radius: 10px; overflow: auto; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        table { width: 100%; border-collapse: collapse; font-size: 0.88rem; }
        th { background: #f0f4f8; padding: 0.7rem 0.8rem; text-align: left; font-weight: 600; color: #555; white-space: nowrap; }
        td { padding: 0.6rem 0.8rem; border-bottom: 1px solid #f0f0f0; vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        .badge { display: inline-block; padding: 0.2rem 0.6rem; border-radius: 12px; font-size: 0.78rem; font-weight: 600; }
        select { padding: 0.3rem 0.5rem; border-radius: 4px; border: 1px solid #ccc; font-size: 0.85rem; }
        .save-btn { padding: 0.3rem 0.75rem; background: #4d769a; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 0.85rem; }
        .save-btn:hover { background: #3a5f7d; }
    </style>
</head>
<body>
<header><h1>⚙ Admin — Manage Book Requests</h1></header>
<a href="dashboard.php" class="back">← Dashboard</a>

<main>
    <?php if ($message): ?><div class="msg"><?= htmlspecialchars($message) ?></div><?php endif; ?>

    <h2>All Book Requests</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Student</th>
                    <th>Enrollment</th>
                    <th>Branch</th>
                    <th>Book</th>
                    <th>Author</th>
                    <th>Status</th>
                    <th>Submitted</th>
                    <th>Update</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($requests && $requests->num_rows > 0): ?>
                <?php while ($row = $requests->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['student_name']) ?></td>
                    <td><?= htmlspecialchars($row['enrollment_number']) ?></td>
                    <td><?= htmlspecialchars($row['branch']) ?></td>
                    <td><?= htmlspecialchars($row['book_name']) ?><br><small style="color:#888"><?= htmlspecialchars($row['edition'] ?? '') ?></small></td>
                    <td><?= htmlspecialchars($row['author'] ?? '—') ?></td>
                    <td>
                        <span class="badge" style="background:<?= $statusBg[$row['status']] ?>;color:<?= $statusColors[$row['status']] ?>">
                            <?= htmlspecialchars($row['status']) ?>
                        </span>
                    </td>
                    <td><?= date('d M Y', strtotime($row['submitted_at'])) ?></td>
                    <td>
                        <form method="POST" action="" style="display:flex;gap:0.4rem;align-items:center">
                            <input type="hidden" name="request_id" value="<?= $row['id'] ?>">
                            <select name="new_status">
                                <option value="pending"  <?= $row['status']==='pending'  ?'selected':'' ?>>Pending</option>
                                <option value="approved" <?= $row['status']==='approved' ?'selected':'' ?>>Approved</option>
                                <option value="rejected" <?= $row['status']==='rejected' ?'selected':'' ?>>Rejected</option>
                            </select>
                            <button type="submit" class="save-btn">Save</button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="9" style="text-align:center;color:#888;padding:2rem">No book requests yet.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>
</body>
</html>
