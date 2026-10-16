<?php
require_once 'config.php';
startSession();

$success = false;
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fname    = trim($_POST['fname']    ?? '');
    $enumber  = trim($_POST['ENumber']  ?? '');
    $branch   = trim($_POST['branch']   ?? '');
    $course   = trim($_POST['course']   ?? '');
    $subject  = trim($_POST['sugges']   ?? '');
    $book     = trim($_POST['book']     ?? '');
    $edition  = trim($_POST['edition']  ?? '');
    $author   = trim($_POST['author']   ?? '');

    if (!$fname || !$enumber || !$branch || !$course || !$subject || !$book) {
        $error = 'Please fill in all required fields.';
    } else {
        $db   = getDB();

        // ── Prepared statement — no SQL injection ──────────────────
        $stmt = $db->prepare(
            "INSERT INTO book_requests
             (student_name, enrollment_number, branch, course, subject, book_name, edition, author)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param('ssssssss', $fname, $enumber, $branch, $course, $subject, $book, $edition, $author);

        if ($stmt->execute()) {
            $success = true;
        } else {
            $error = 'Could not save request. Please try again.';
        }

        $stmt->close();
        $db->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request a Book — <?= htmlspecialchars(SITE_NAME) ?></title>
    <link rel="icon" href="in_house_library.ico">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: cursive; background-color: #95b9d9; min-height: 100vh; padding: 2rem 1rem; }
        .container { max-width: 640px; margin: 0 auto; background: white; border-radius: 12px; padding: 2rem; box-shadow: 0 4px 16px rgba(0,0,0,0.15); }
        h1 { text-align: center; color: #3a5f7d; margin-bottom: 1.5rem; font-size: 1.5rem; }
        .form-row { margin-bottom: 1.1rem; }
        label { display: block; margin-bottom: 0.4rem; font-weight: 600; color: #444; }
        input[type="text"] {
            width: 100%; padding: 0.6rem 0.8rem;
            border: 1px solid #ccc; border-radius: 6px;
            font-size: 0.95rem;
        }
        input:focus { border-color: #4d769a; outline: none; }
        .required { color: #c0392b; }
        button {
            background-color: #a94d50; border: none; border-radius: 20px;
            color: white; padding: 0.75rem 2rem;
            font-size: 1rem; cursor: pointer; display: block; margin: 1.5rem auto 0;
        }
        button:hover { background-color: #8b3a3d; }
        .success { background: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 1rem; border-radius: 8px; text-align: center; margin-bottom: 1rem; }
        .error-box { background: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; padding: 1rem; border-radius: 8px; margin-bottom: 1rem; }
        .back { display: block; text-align: center; margin-top: 1rem; color: #4d769a; }
    </style>
</head>
<body>
<div class="container">
    <h1>📋 Application for Recommended Book</h1>

    <?php if ($success): ?>
        <div class="success">
            ✅ Your request has been submitted successfully!<br>
            The library team will review and respond soon.
        </div>
        <a href="Inhouse_Library-1.html" class="back">← Back to Library</a>
    <?php else: ?>
        <?php if ($error): ?><div class="error-box"><?= htmlspecialchars($error) ?></div><?php endif; ?>

        <form method="POST" action="">
            <div class="form-row">
                <label>Student Name <span class="required">*</span></label>
                <input type="text" name="fname" value="<?= htmlspecialchars($_POST['fname'] ?? '') ?>" required>
            </div>
            <div class="form-row">
                <label>Enrollment Number <span class="required">*</span></label>
                <input type="text" name="ENumber" value="<?= htmlspecialchars($_POST['ENumber'] ?? '') ?>" required>
            </div>
            <div class="form-row">
                <label>Branch <span class="required">*</span></label>
                <input type="text" name="branch" value="<?= htmlspecialchars($_POST['branch'] ?? '') ?>" placeholder="e.g. Computer Science Engineering" required>
            </div>
            <div class="form-row">
                <label>Course <span class="required">*</span></label>
                <input type="text" name="course" value="<?= htmlspecialchars($_POST['course'] ?? '') ?>" placeholder="e.g. B.Tech / M.Tech / BCA" required>
            </div>
            <div class="form-row">
                <label>Subject of the Book <span class="required">*</span></label>
                <input type="text" name="sugges" value="<?= htmlspecialchars($_POST['sugges'] ?? '') ?>" required>
            </div>
            <div class="form-row">
                <label>Book Name <span class="required">*</span></label>
                <input type="text" name="book" value="<?= htmlspecialchars($_POST['book'] ?? '') ?>" required>
            </div>
            <div class="form-row">
                <label>Edition</label>
                <input type="text" name="edition" value="<?= htmlspecialchars($_POST['edition'] ?? '') ?>" placeholder="e.g. 3rd Edition">
            </div>
            <div class="form-row">
                <label>Author Name</label>
                <input type="text" name="author" value="<?= htmlspecialchars($_POST['author'] ?? '') ?>">
            </div>
            <button type="submit">Submit Request</button>
        </form>
        <a href="Inhouse_Library-1.html" class="back">← Back to Library</a>
    <?php endif; ?>
</div>
</body>
</html>
