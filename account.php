<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Account · UserHub</title>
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
        .account-details { display: flex; flex-direction: column; gap: 1.1rem; margin: 1.8rem 0 2rem; }
        .detail-row {
            display: flex; flex-wrap: wrap; align-items: baseline; gap: 0.5rem 1.2rem;
            border-bottom: 1px dashed #e0e8f5; padding-bottom: 0.9rem;
        }
        .detail-row .label { font-weight: 500; color: #4a5f82; font-size: 0.9rem; min-width: 140px; }
        .detail-row .value { font-weight: 500; color: #0b1e4a; font-size: 1.05rem; word-break: break-word; }
        .badge {
            display: inline-flex; align-items: center; padding: 0.35rem 1rem;
            border-radius: 2rem; font-size: 0.8rem; font-weight: 600;
            background: #e3f0ff; color: #1e4bd2; border: 1px solid #b8d0ff;
        }
        .badge.no { background: #ffeaea; color: #a12323; border-color: #f5c6c6; }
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
        .btn-outline {
            background: white; color: #1e4bd2; border: 1.5px solid #cbd8f0; box-shadow: none;
        }
        .btn-outline:hover { background: #f5f8ff; border-color: #3a7bd5; }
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
            .detail-row .label { min-width: 110px; font-size: 0.85rem; }
            .detail-row .value { font-size: 1rem; }
        }
    </style>
</head>
<body>
    <div class="app-wrapper">
        <nav class="navbar">
            <span class="nav-brand">✦ UserHub</span>
            <ul class="nav-links">
                <li><a href="register.php">Register</a></li>
                <li><a href="login.php">Login</a></li>
                <li><a href="account.php" class="active">My Account</a></li>
                <li><a href="admin.php">Admin Area</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>

        <div class="card">
            <h2>My Account</h2>
            <p class="subhead">Your profile at a glance.</p>

            <!-- PHP message placeholder: echo <div class="message success">...</div> -->
            <!-- PHP message placeholder: echo <div class="message error">...</div> -->

            <div class="account-details">
                <div class="detail-row">
                    <span class="label">Full Name</span>
                    <span class="value"><!-- PHP: echo htmlspecialchars($user['name']); --></span>
                </div>
                <div class="detail-row">
                    <span class="label">Email</span>
                    <span class="value"><!-- PHP: echo htmlspecialchars($user['email']); --></span>
                </div>
                <div class="detail-row">
                    <span class="label">Phone</span>
                    <span class="value"><!-- PHP: echo htmlspecialchars($user['phone']); --></span>
                </div>
                <div class="detail-row">
                    <span class="label">Country</span>
                    <span class="value"><!-- PHP: echo htmlspecialchars($user['country']); --></span>
                </div>
                <div class="detail-row">
                    <span class="label">Terms Accepted</span>
                    <span class="value">
                        <!-- PHP: if ($user['terms'] == 1) { echo '<span class="badge">Accepted</span>'; } else { echo '<span class="badge no">Not accepted</span>'; } -->
                        <span class="badge">Accepted</span>
                    </span>
                </div>
                <div class="detail-row">
                    <span class="label">Member Since</span>
                    <span class="value"><!-- PHP: echo date('F j, Y', strtotime($user['created_at'])); --></span>
                </div>
            </div>

            <!-- Logout: POST is safer than a GET link for state changes -->
            <form method="POST" action="logout.php">
                <button type="submit" class="btn btn-outline">Logout</button>
            </form>
        </div>
    </div>
</body>
</html>