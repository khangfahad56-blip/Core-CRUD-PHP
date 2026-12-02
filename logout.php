<?php
// logout.php — session destroy + redirect
// (This is your logic — placed here as a starting point.)

// session_start();
// $_SESSION = [];
// if (ini_get("session.use_cookies")) {
//     $params = session_get_cookie_params();
//     setcookie(session_name(), '', time() - 42000,
//         $params["path"], $params["domain"],
//         $params["secure"], $params["httponly"]
//     );
// }
// session_destroy();
// header('Location: login.php');
// exit;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logging out · UserHub</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif; }
        body {
            min-height: 100vh;
            background: linear-gradient(145deg, #f0f4ff 0%, #e8eeff 100%);
            display: flex; align-items: center; justify-content: center;
            padding: 1.5rem 1rem;
        }
        .card {
            background: white; border-radius: 2rem; padding: 2.5rem 2.2rem;
            box-shadow: 0 20px 40px -12px rgba(0, 20, 60, 0.15);
            width: 100%; max-width: 520px; text-align: center;
        }
        .card h2 { font-size: 1.8rem; font-weight: 600; margin-bottom: 0.6rem; color: #0b1e4a; }
        .card p { color: #5a6a85; font-size: 1rem; margin-bottom: 2rem; }
        .btn {
            display: inline-flex; align-items: center; justify-content: center;
            padding: 0.9rem 2rem; border: none; border-radius: 2.5rem;
            font-weight: 600; font-size: 1rem;
            background: linear-gradient(135deg, #1e4bd2, #3a7bd5);
            color: white; cursor: pointer; text-decoration: none;
            box-shadow: 0 8px 16px -6px rgba(30, 75, 210, 0.4);
            transition: transform 0.15s, box-shadow 0.2s;
        }
        .btn:hover { transform: translateY(-2px); box-shadow: 0 12px 24px -8px rgba(30, 75, 210, 0.5); }
        .message {
            padding: 1rem 1.4rem; border-radius: 1.2rem; margin-bottom: 1.8rem;
            font-size: 0.95rem; font-weight: 500; border-left: 5px solid;
        }
        .message.success { background: #e6f7ec; color: #0d6832; border-left-color: #1e8e4b; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Logged out</h2>
        <p>Your session has ended. You can log back in any time.</p>

        <!-- PHP message placeholder: echo <div class="message success">You have been logged out.</div> -->

        <a href="login.php" class="btn">Back to Login</a>
    </div>
</body>
</html>