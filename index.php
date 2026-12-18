<?php

declare(strict_types=1);

require __DIR__ . '/config.php';

if (admin_logged_in()) {
    redirect('admin.php');
}

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'Please enter both your username and password.';
    } elseif ($username === ADMIN_USERNAME && $password === ADMIN_PASSWORD) {
        session_regenerate_id(true);
        $_SESSION['admin'] = [
            'username'   => ADMIN_USERNAME,
            'role'       => 'Administrator',
            'login_time' => date('Y-m-d H:i:s'),
        ];
        redirect('admin.php');
    } else {
        $error = 'Invalid username or password. Please try again.';
    }
}

$notice = '';
if (isset($_GET['login'])) {
    $notice = 'Please sign in to open the Admin Area.';
} elseif (isset($_GET['logged_out'])) {
    $notice = 'You have been signed out successfully.';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In · UserHub</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>
    <div class="app-wrapper">
        <nav class="navbar">
            <a href="index.php" class="brand">
                <span class="brand-mark" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2l2.4 6.9L21 11l-6.6 2.1L12 20l-2.4-6.9L3 11l6.6-2.1z" />
                    </svg>
                </span>
                <span class="brand-text">UserHub</span>
            </a>
            <ul class="nav-links">
                <li><a href="index.php" class="active">Sign In</a></li>
                <li><a href="register.php">Create Account</a></li>
                <li><a href="admin.php">Admin Area</a></li>
            </ul>
        </nav>

        <div class="card auth-card">
            <div class="auth-badge" aria-hidden="true">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="4" y="11" width="16" height="10" rx="2" />
                    <path d="M8 11V7a4 4 0 0 1 8 0v4" />
                </svg>
            </div>

            <h2>Welcome back</h2>
            <p class="subhead">Sign in to manage the registered accounts in the Admin Area.</p>

            <?php if ($notice !== ''): ?>
                <div class="message info"><?= e($notice) ?></div>
            <?php endif; ?>

            <?php if ($error !== ''): ?>
                <div class="message error"><?= e($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="index.php" autocomplete="off">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="<?= e($username) ?>" placeholder="Enter your username" autocomplete="username" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="password-wrap">
                        <input type="password" id="password" name="password" placeholder="Enter your password" autocomplete="current-password" required>
                        <button type="button" class="toggle-pass" data-target="password" aria-label="Show password">Show</button>
                    </div>
                </div>

                <button type="submit" class="btn">Sign In</button>
            </form>

            <p class="auth-footer">
                New here? <a href="register.php">Create an account</a>
            </p>
        </div>
    </div>

    <script>
        document.querySelectorAll('.toggle-pass').forEach(function (button) {
            button.addEventListener('click', function () {
                var input = document.getElementById(button.dataset.target);
                if (!input) {
                    return;
                }
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                button.textContent = show ? 'Hide' : 'Show';
                button.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
            });
        });
    </script>
</body>

</html>
