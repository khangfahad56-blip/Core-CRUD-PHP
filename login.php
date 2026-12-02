<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login · UserHub</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif; }
        body {
            min-height: 100vh;
            background: linear-gradient(145deg, #f0f4ff 0%, #e8eeff 100%);
            display: flex; flex-direction: column; align-items: center;
            padding: 1.5rem 1rem;
        }
        .app-wrapper { max-width: 1200px; width: 100%; }
        .navbar {
            display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;
            background: white; border-radius: 2.5rem; padding: 0.65rem 2rem; margin-bottom: 2.5rem;
            box-shadow: 0 8px 24px rgba(0, 30, 80, 0.08);
        }
        .nav-brand {
            font-weight: 600; font-size: 1.25rem;
            background: linear-gradient(135deg, #1e4bd2, #3a7bd5);
            -webkit-background-clip: text; background-clip: text; color: transparent;
        }
        .nav-links { display: flex; flex-wrap: wrap; gap: 0.4rem; list-style: none; }
        .nav-links a {
            display: inline-block; padding: 0.6rem 1.2rem; border-radius: 2rem;
            text-decoration: none; font-weight: 500; font-size: 0.95rem; color: #1f2a4a;
            transition: background 0.2s, color 0.2s;
        }
        .nav-links a:hover { background: #eef2fc; color: #0b1e4a; }
        .nav-links a.active {
            background: linear-gradient(135deg, #1e4bd2, #3a7bd5); color: white;
            box-shadow: 0 4px 10px rgba(30, 75, 210, 0.3);
        }
        .card {
            background: white; border-radius: 2rem; padding: 2.5rem 2.2rem;
            box-shadow: 0 20px 40px -12px rgba(0, 20, 60, 0.15);
            width: 100%; max-width: 620px; margin: 0 auto;
        }
        .card h2 { font-size: 1.9rem; font-weight: 600; margin-bottom: 0.4rem; color: #0b1e4a; }
        .card .subhead {
            color: #5a6a85; margin-bottom: 2rem; font-size: 0.95rem;
            border-left: 4px solid #3a7bd5; padding-left: 1rem;
        }
        .form-group { margin-bottom: 1.4rem; }
        label { display: block; font-weight: 500; font-size: 0.9rem; margin-bottom: 0.45rem; color: #1a2b4e; }
        input {
            width: 100%; padding: 0.85rem 1.2rem; border: 1.5px solid #dce3f0;
            border-radius: 1.2rem; font-size: 1rem; background: #fafcff;
            transition: border 0.2s, box-shadow 0.2s; outline: none; color: #0b1e4a;
        }
        input:focus {
            border-color: #3a7bd5; box-shadow: 0 0 0 4px rgba(58, 123, 213, 0.15); background: white;
        }
        input::placeholder { color: #9aabca; }
        .btn {
            display: inline-flex; align-items: center; justify-content: center;
            padding: 0.9rem 2rem; border: none; border-radius: 2.5rem;
            font-weight: 600; font-size: 1rem;
            background: linear-gradient(135deg, #1e4bd2, #3a7bd5);
            color: white; cursor: pointer; text-decoration: none; width: 100%;
            box-shadow: 0 8px 16px -6px rgba(30, 75, 210, 0.4);
            transition: transform 0.15s, box-shadow 0.2s;
        }
        .btn:hover { transform: translateY(-2px); box-shadow: 0 12px 24px -8px rgba(30, 75, 210, 0.5); }
        .message {
            padding: 1rem 1.4rem; border-radius: 1.2rem; margin-bottom: 1.8rem;
            font-size: 0.95rem; font-weight: 500; border-left: 5px solid;
        }
        .message.success { background: #e6f7ec; color: #0d6832; border-left-color: #1e8e4b; }
        .message.error { background: #ffeaea; color: #a12323; border-left-color: #d13a3a; }
        @media (max-width: 640px) {
            body { padding: 1rem 0.8rem; }
            .navbar { flex-direction: column; gap: 0.8rem; padding: 1rem 1.2rem; }
            .nav-links { justify-content: center; }
            .nav-links a { padding: 0.5rem 0.9rem; font-size: 0.85rem; }
            .card { padding: 1.8rem 1.3rem; }
            .card h2 { font-size: 1.6rem; }
        }
    </style>
</head>
<body>
    <div class="app-wrapper">
        <nav class="navbar">
            <span class="nav-brand">✦ UserHub</span>
            <ul class="nav-links">
                <li><a href="register.php">Register</a></li>
                <li><a href="login.php" class="active">Login</a></li>
                <li><a href="account.php">My Account</a></li>
                <li><a href="admin.php">Admin Area</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>

        <div class="card">
            <h2>Welcome back</h2>
            <p class="subhead">Log in to your account.</p>

            <!-- PHP message placeholder: echo <div class="message success">...</div> -->
            <!-- PHP message placeholder: echo <div class="message error">...</div> -->

            <form method="POST" action="login.php">
                <div class="form-group">
                    <label for="login-email">Email address</label>
                    <input type="email" id="login-email" name="login_email" placeholder="you@example.com">
                </div>
                <div class="form-group">
                    <label for="login-password">Password</label>
                    <input type="password" id="login-password" name="login_password" placeholder="••••••••">
                </div>
                <button type="submit" class="btn">Log in</button>
            </form>

            <p style="margin-top:1.6rem; text-align:center; color:#5a6a85; font-size:0.95rem;">
                New here? <a href="register.php" style="color:#1e4bd2; font-weight:600; text-decoration:none;">Create an account</a>
            </p>
        </div>
    </div>
</body>
</html>