<?php
require_once 'config.php';
startSession();

// Already logged in? Go to dashboard
if (!empty($_SESSION['user_id'])) {
    redirect('dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please enter both username and password.';
    } else {
        $db   = getDB();

        // ── Prepared statement — no SQL injection ──────────────────
        $stmt = $db->prepare(
            "SELECT id, username, password, role FROM users WHERE username = ? LIMIT 1"
        );
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                // ── Login successful ─────────────────────────────
                $_SESSION['user_id']  = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role']     = $user['role'];
                session_regenerate_id(true);    // prevent session fixation
                redirect('dashboard.php');
            } else {
                $error = 'Invalid username or password.';
            }
        } else {
            // Use same message to prevent username enumeration
            $error = 'Invalid username or password.';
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
    <title>Login — <?= htmlspecialchars(SITE_NAME) ?></title>
    <link rel="icon" href="in_house_library.ico">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: Arial, sans-serif;
            background: url('GSFC_LOGIN_BACKGROUND.jpeg') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            background: rgba(255,255,255,0.95);
            padding: 2.5rem 2rem;
            border-radius: 12px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.25);
            width: 100%;
            max-width: 400px;
        }
        .logo { text-align: center; margin-bottom: 1.5rem; }
        .logo h1 { font-size: 1.5rem; color: #333; }
        .logo p  { color: #666; font-size: 0.85rem; margin-top: 0.3rem; }
        label { display: block; margin-bottom: 0.4rem; font-weight: 600; color: #444; font-size: 0.9rem; }
        input[type="text"], input[type="password"] {
            width: 100%; padding: 0.65rem 0.8rem;
            border: 1px solid #ccc; border-radius: 6px;
            font-size: 0.95rem; margin-bottom: 1.2rem;
            transition: border-color 0.2s;
        }
        input:focus { border-color: #007bff; outline: none; }
        .btn {
            width: 100%; padding: 0.75rem;
            background: #007bff; color: white;
            border: none; border-radius: 6px;
            font-size: 1rem; font-weight: 600;
            cursor: pointer; transition: background 0.2s;
        }
        .btn:hover { background: #0056b3; }
        .error {
            background: #fff3f3; border: 1px solid #f5c6cb;
            color: #842029; padding: 0.65rem 0.8rem;
            border-radius: 6px; margin-bottom: 1rem;
            font-size: 0.9rem;
        }
        .footer-link { text-align: center; margin-top: 1.2rem; font-size: 0.85rem; color: #666; }
        .footer-link a { color: #007bff; text-decoration: none; }
        .hint { background: #f0f8ff; border: 1px solid #b8daff; color: #004085;
                padding: 0.5rem 0.75rem; border-radius: 6px; font-size: 0.82rem;
                margin-bottom: 1.2rem; }
    </style>
</head>
<body>
<div class="card">
    <div class="logo">
        <h1>📚 Inhouse Library</h1>
        <p>GSFC University</p>
    </div>

    <div class="hint">
        <strong>Default admin login:</strong><br>
        Username: <code>admin</code> &nbsp; Password: <code>Admin@123</code>
    </div>

    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <label for="username">Username</label>
        <input type="text" id="username" name="username"
               value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
               required autocomplete="username" placeholder="Enter your username">

        <label for="password">Password</label>
        <input type="password" id="password" name="password"
               required autocomplete="current-password" placeholder="••••••••">

        <button type="submit" class="btn">Sign In</button>
    </form>

    <div class="footer-link">
        <a href="Inhouse_Library-1.html">Browse library without login</a>
    </div>
</div>
</body>
</html>
