<?php
require_once 'config.php';
requireLogin();

$db = getDB();

// Count pending book requests
$reqResult  = $db->query("SELECT COUNT(*) AS cnt FROM book_requests WHERE status = 'pending'");
$pendingReqs = $reqResult ? $reqResult->fetch_assoc()['cnt'] : 0;

// Count total users (admin only)
$totalUsers = 0;
if ($_SESSION['role'] === 'admin') {
    $uRes       = $db->query("SELECT COUNT(*) AS cnt FROM users");
    $totalUsers = $uRes ? $uRes->fetch_assoc()['cnt'] : 0;
}

// Recent book requests (last 5)
$recentReqs = $db->query(
    "SELECT student_name, book_name, branch, status, submitted_at
     FROM book_requests ORDER BY submitted_at DESC LIMIT 5"
);

$db->close();

$statusColors = ['pending' => '#856404', 'approved' => '#155724', 'rejected' => '#721c24'];
$statusBg     = ['pending' => '#fff3cd', 'approved' => '#d4edda',  'rejected' => '#f8d7da'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — <?= htmlspecialchars(SITE_NAME) ?></title>
    <link rel="icon" href="in_house_library.ico">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f4f6f9; color: #333; }

        /* ── Header ── */
        header {
            background: #4d769a; color: white;
            padding: 1rem 2rem;
            display: flex; align-items: center; justify-content: space-between;
        }
        header h1 { font-size: 1.4rem; }
        .header-user { font-size: 0.9rem; }
        .header-user a {
            color: #ffe0cc; text-decoration: none;
            margin-left: 1rem; font-weight: 600;
        }
        .header-user a:hover { color: white; }

        /* ── Nav ── */
        nav { background: #3a5f7d; }
        nav ul { list-style: none; display: flex; flex-wrap: wrap; }
        nav ul li a {
            display: block; padding: 0.7rem 1.2rem;
            color: white; text-decoration: none; font-size: 0.9rem;
            transition: background 0.2s;
        }
        nav ul li a:hover { background: #4d769a; }

        /* ── Main ── */
        main { max-width: 1200px; margin: 2rem auto; padding: 0 1.5rem; }
        .welcome { font-size: 1.3rem; margin-bottom: 1.5rem; }
        .welcome span { color: #4d769a; font-weight: 700; }

        /* ── Stats cards ── */
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem; margin-bottom: 2rem; }
        .stat-card {
            background: white; border-radius: 10px; padding: 1.5rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08); text-align: center;
        }
        .stat-card .num { font-size: 2.5rem; font-weight: 700; color: #4d769a; }
        .stat-card .lbl { font-size: 0.85rem; color: #666; margin-top: 0.3rem; }

        /* ── Section ── */
        .section { background: white; border-radius: 10px; padding: 1.5rem; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 1.5rem; }
        .section h2 { font-size: 1.1rem; margin-bottom: 1rem; color: #4d769a; border-bottom: 1px solid #eee; padding-bottom: 0.6rem; }

        /* ── Table ── */
        table { width: 100%; border-collapse: collapse; font-size: 0.9rem; }
        th { background: #f0f4f8; padding: 0.6rem 0.8rem; text-align: left; font-weight: 600; color: #555; }
        td { padding: 0.6rem 0.8rem; border-bottom: 1px solid #f0f0f0; }
        tr:last-child td { border-bottom: none; }
        .badge {
            display: inline-block; padding: 0.2rem 0.6rem;
            border-radius: 12px; font-size: 0.78rem; font-weight: 600;
        }

        /* ── Quick links ── */
        .quick-links { display: flex; gap: 0.75rem; flex-wrap: wrap; }
        .quick-link {
            display: inline-block; padding: 0.6rem 1.2rem;
            background: #4d769a; color: white; border-radius: 6px;
            text-decoration: none; font-size: 0.9rem; font-weight: 600;
            transition: background 0.2s;
        }
        .quick-link:hover { background: #3a5f7d; }

        footer { text-align: center; padding: 1.5rem; color: #888; font-size: 0.85rem; margin-top: 2rem; }
    </style>
</head>
<body>

<header>
    <h1>📚 <?= htmlspecialchars(SITE_NAME) ?></h1>
    <div class="header-user">
        Welcome, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>
        (<?= htmlspecialchars($_SESSION['role']) ?>)
        <a href="logout.php">Sign Out</a>
    </div>
</header>

<nav>
    <ul>
        <li><a href="dashboard.php">🏠 Dashboard</a></li>
        <li><a href="Inhouse_Library-1.html">📖 Library Home</a></li>
        <li><a href="computer_science_books.html">💻 CS Books</a></li>
        <li><a href="request.html">📋 Request a Book</a></li>
        <?php if ($_SESSION['role'] === 'admin'): ?>
        <li><a href="admin_requests.php">⚙ Manage Requests</a></li>
        <?php endif; ?>
    </ul>
</nav>

<main>
    <p class="welcome">Good day, <span><?= htmlspecialchars($_SESSION['username']) ?></span>! Here's your library overview.</p>

    <!-- Stats -->
    <div class="stats">
        <div class="stat-card">
            <div class="num"><?= $pendingReqs ?></div>
            <div class="lbl">Pending Book Requests</div>
        </div>
        <?php if ($_SESSION['role'] === 'admin'): ?>
        <div class="stat-card">
            <div class="num"><?= $totalUsers ?></div>
            <div class="lbl">Registered Users</div>
        </div>
        <?php endif; ?>
        <div class="stat-card">
            <div class="num">5</div>
            <div class="lbl">Article Categories</div>
        </div>
        <div class="stat-card">
            <div class="num">3</div>
            <div class="lbl">Book Categories</div>
        </div>
    </div>

    <!-- Quick links -->
    <div class="section">
        <h2>Quick Links</h2>
        <div class="quick-links">
            <a href="computer_science_books.html" class="quick-link">💻 CS Books</a>
            <a href="chemical_books.html" class="quick-link">🧪 Chemical Books</a>
            <a href="Quantum_computer_article.html" class="quick-link">⚛ Quantum Article</a>
            <a href="request.html" class="quick-link">📋 Request a Book</a>
            <a href="Faculty_resume.html" class="quick-link">👤 Faculty</a>
        </div>
    </div>

    <!-- Recent requests -->
    <div class="section">
        <h2>Recent Book Requests</h2>
        <?php if ($recentReqs && $recentReqs->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Book</th>
                    <th>Branch</th>
                    <th>Status</th>
                    <th>Submitted</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($row = $recentReqs->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['student_name']) ?></td>
                    <td><?= htmlspecialchars($row['book_name']) ?></td>
                    <td><?= htmlspecialchars($row['branch']) ?></td>
                    <td>
                        <span class="badge" style="background:<?= $statusBg[$row['status']] ?>;color:<?= $statusColors[$row['status']] ?>">
                            <?= htmlspecialchars($row['status']) ?>
                        </span>
                    </td>
                    <td><?= date('d M Y', strtotime($row['submitted_at'])) ?></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
            <p style="color:#888;font-size:0.9rem">No book requests yet. <a href="request.html">Submit one!</a></p>
        <?php endif; ?>
    </div>
</main>

<footer>&copy; <?= date('Y') ?> <?= htmlspecialchars(SITE_NAME) ?></footer>

</body>
</html>
