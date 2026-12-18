<?php

declare(strict_types=1);

require __DIR__ . '/config.php';
require_admin();

$conn = db();
$result = $conn->query(
    'SELECT `id`, `name`, `email`, `phone`, `country`, `role`, `terms`, `created_at`
     FROM `users`
     ORDER BY `id` DESC'
);
$accounts = $result->fetch_all(MYSQLI_ASSOC);

$admin = $_SESSION['admin'];
$initial = strtoupper(substr($admin['username'], 0, 1));
$total = count($accounts);
$adminCount = count(array_filter($accounts, static fn(array $row): bool => $row['role'] === 'admin'));
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Area · UserHub</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>
    <div class="app-wrapper">
        <nav class="navbar">
            <a href="admin.php" class="brand">
                <span class="brand-mark" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2l2.4 6.9L21 11l-6.6 2.1L12 20l-2.4-6.9L3 11l6.6-2.1z" />
                    </svg>
                </span>
                <span class="brand-text">UserHub</span>
            </a>
            <ul class="nav-links">
                <li><a href="admin.php" class="active">Dashboard</a></li>
                <li><a href="register.php">Register User</a></li>
                <li><a href="logout.php" class="logout">Log Out</a></li>
            </ul>
        </nav>

        <div class="card">
            <div class="admin-top">
                <div class="admin-id">
                    <div class="avatar" aria-hidden="true"><?= e($initial) ?></div>
                    <div>
                        <h2>Welcome back, <?= e($admin['username']) ?></h2>
                        <p>Administrator · Signed in <?= e($admin['login_time']) ?></p>
                    </div>
                </div>
                <div class="section-actions">
                    <span class="badge admin">Admin access</span>
                    <a href="logout.php" class="btn btn-outline btn-sm">Log Out</a>
                </div>
            </div>

            <h3 style="font-size:1.05rem; margin-bottom:0.9rem;">Your account info</h3>

            <div class="account-panel">
                <div class="info-tile">
                    <div class="label">Username</div>
                    <div class="value"><?= e($admin['username']) ?></div>
                </div>
                <div class="info-tile">
                    <div class="label">Role</div>
                    <div class="value"><span class="badge admin"><?= e($admin['role']) ?></span></div>
                </div>
                <div class="info-tile">
                    <div class="label">Signed in at</div>
                    <div class="value small"><?= e($admin['login_time']) ?></div>
                </div>
                <div class="info-tile">
                    <div class="label">Session</div>
                    <div class="value"><span class="badge yes">Active</span></div>
                </div>
                <div class="info-tile">
                    <div class="label">Registered accounts</div>
                    <div class="value"><?= e((string) $total) ?></div>
                </div>
                <div class="info-tile">
                    <div class="label">Admin accounts</div>
                    <div class="value"><?= e((string) $adminCount) ?></div>
                </div>
            </div>

            <div class="section-title">
                <h3>Registered accounts</h3>
                <div class="section-actions">
                    <a href="admin.php" class="btn btn-outline btn-sm">Refresh</a>
                    <a href="export.php" class="btn btn-outline btn-sm">Export CSV</a>
                </div>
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
                            <th>Role</th>
                            <th>Member Since</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($accounts): ?>
                            <?php foreach ($accounts as $row): ?>
                                <tr>
                                    <td><?= e((string) $row['id']) ?></td>
                                    <td><?= e($row['name']) ?></td>
                                    <td class="table-email"><?= e($row['email']) ?></td>
                                    <td><?= e($row['phone']) ?></td>
                                    <td><?= e($row['country']) ?></td>
                                    <td>
                                        <?php if ((int) $row['terms'] === 1): ?>
                                            <span class="badge yes">Accepted</span>
                                        <?php else: ?>
                                            <span class="badge no">Not accepted</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge <?= $row['role'] === 'admin' ? 'admin' : '' ?>"><?= e(ucfirst($row['role'])) ?></span>
                                    </td>
                                    <td class="table-date"><?= e($row['created_at']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="empty-state">
                                    No accounts found. <strong>Register the first user!</strong>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="table-footer">
                <span>Total accounts: <?= e((string) $total) ?></span>
                <span>Signed in as <?= e($admin['username']) ?></span>
            </div>
        </div>
    </div>
</body>

</html>
