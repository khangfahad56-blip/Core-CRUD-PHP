<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Area · UserHub</title>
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
            width: 100%; max-width: 1000px; margin: 0 auto;
        }
        .card h2 { font-size: 1.9rem; font-weight: 600; margin-bottom: 0.4rem; color: #0b1e4a; }
        .card .subhead {
            color: #5a6a85; margin-bottom: 2rem; font-size: 0.95rem;
            border-left: 4px solid #3a7bd5; padding-left: 1rem;
        }
        .admin-actions { display: flex; gap: 0.8rem; margin-bottom: 1.5rem; flex-wrap: wrap; align-items: center; }
        .btn {
            display: inline-flex; align-items: center; justify-content: center;
            padding: 0.7rem 1.6rem; border: none; border-radius: 2.5rem;
            font-weight: 600; font-size: 0.95rem;
            background: linear-gradient(135deg, #1e4bd2, #3a7bd5);
            color: white; cursor: pointer; text-decoration: none;
            box-shadow: 0 8px 16px -6px rgba(30, 75, 210, 0.4);
            transition: transform 0.15s, box-shadow 0.2s;
        }
        .btn:hover { transform: translateY(-2px); box-shadow: 0 12px 24px -8px rgba(30, 75, 210, 0.5); }
        .btn-outline {
            background: white; color: #1e4bd2; border: 1.5px solid #cbd8f0; box-shadow: none;
        }
        .btn-outline:hover { background: #f5f8ff; border-color: #3a7bd5; }
        .btn-small { padding: 0.45rem 1rem; font-size: 0.8rem; }
        .badge {
            display: inline-flex; align-items: center; padding: 0.3rem 0.9rem;
            border-radius: 2rem; font-size: 0.75rem; font-weight: 600;
            background: #e3f0ff; color: #1e4bd2; border: 1px solid #b8d0ff;
        }
        .badge.no { background: #ffeaea; color: #a12323; border-color: #f5c6c6; }
        .badge.role { background: #f0e6ff; color: #6b1ed2; border-color: #d0b8ff; }
        .message {
            padding: 1rem 1.4rem; border-radius: 1.2rem; margin-bottom: 1.8rem;
            font-size: 0.95rem; font-weight: 500; border-left: 5px solid;
        }
        .message.success { background: #e6f7ec; color: #0d6832; border-left-color: #1e8e4b; }
        .message.error { background: #ffeaea; color: #a12323; border-left-color: #d13a3a; }
        .table-wrap { overflow-x: auto; border-radius: 1.2rem; border: 1px solid #e0e8f5; }
        table { width: 100%; border-collapse: collapse; font-size: 0.88rem; min-width: 850px; }
        thead { background: #f5f8ff; }
        th {
            text-align: left; padding: 1rem 1.2rem; font-weight: 600; color: #1a2b4e;
            font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.04em;
            border-bottom: 2px solid #dce3f0; white-space: nowrap;
        }
        td {
            padding: 0.9rem 1.2rem; color: #2c3e66;
            border-bottom: 1px solid #eef2f9; vertical-align: middle;
        }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover { background: #fafcff; }
        .table-email { color: #1e4bd2; font-weight: 500; }
        .table-date { white-space: nowrap; font-size: 0.83rem; color: #5a6a85; }
        .empty-state { text-align: center; padding: 3rem 1rem; color: #8b9ac0; }
        .empty-state strong { color: #4a5f82; }
        .table-footer { margin-top: 1.5rem; text-align: right; color: #8b9ac0; font-size: 0.85rem; }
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
<?php 
    // Conneting to DB
    $conn =  mysqli_connect("localhost","root","","CRUD_DB");
    if(!$conn){
        echo "Error";
    }    
    // Writing SQL Qurrey
    $qurrey = "SELECT `name`, `email`, `phone`, `country`, `terms`, `created_at`, `updated_at` FROM `users` WHERE 1";
    // Running Qurry in the DB
    $run = mysqli_query($conn,$qurrey);
?>
<body>
    <div class="app-wrapper">
        <nav class="navbar">
            <span class="nav-brand">✦ UserHub</span>
            <ul class="nav-links">
                <li><a href="register.php">Register</a></li>
                <li><a href="#">Login</a></li>
                <li><a href="#">My Account</a></li>
                <li><a href="#" class="active">Admin Area</a></li>
                <li><a href="#">Logout</a></li>
            </ul>
        </nav>

        <div class="card">
            <h2>Admin Area</h2>
            <p class="subhead">All registered accounts on the site.</p>

            <!-- PHP message placeholder: echo <div class="message success">...</div> -->
            <!-- PHP message placeholder: echo <div class="message error">...</div> -->

            <div class="admin-actions">
                <span class="badge role">Admin access</span>
                <a href="admin_export.php" class="btn btn-outline btn-small">Export CSV</a>
                <!-- PHP: echo '<a href="admin.php?action=refresh" class="btn btn-small">Refresh</a>'; -->
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Country</th>
                            <th>Terms</th>
                            <th>Member Since</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- PHP: if (!empty($accounts)) { foreach ($accounts as $index => $row) { -->
                        <?php
                            if(mysqli_num_rows($run)>0){
                                while($row = mysqli_fetch_assoc($run)){
                                    echo "<tr>";
                                    echo "<td>" . htmlspecialchars($row['name']) . "</td>";               
                                    echo "<td>" . htmlspecialchars($row['email']) . "</td>";               
                                    echo "<td>" . htmlspecialchars($row['phone']) . "</td>";               
                                    echo "<td>" . htmlspecialchars($row['country']) . "</td>";               
                                    echo "<td>" . htmlspecialchars($row['terms']) . "</td>";               
                                    echo "<td>" . htmlspecialchars($row['created_at']) . "</td>";               
                                    echo "<td>" . htmlspecialchars($row['updated_at']) . "</td>";               
                                    echo "</tr>";                    }
                            } else {
                                echo "No Account has been Created";
                            }                     
                        ?>
                        <!-- PHP: } } else { -->
                        <!-- PHP: echo '<tr><td colspan="9" class="empty-state">No accounts found. <strong>Register the first user!</strong></td></tr>'; -->
                        <!-- PHP: } -->
                    </tbody>
                </table>
            </div>

            <p class="table-footer">
                <!-- PHP: echo 'Total accounts: ' . count($accounts); -->
                Total accounts: 2
            </p>
        </div>
    </div>
</body>
</html>