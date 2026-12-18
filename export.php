<?php

declare(strict_types=1);

require __DIR__ . '/config.php';
require_admin();

$conn = db();
$result = $conn->query(
    'SELECT `id`, `name`, `email`, `phone`, `country`, `role`, `terms`, `created_at`
     FROM `users`
     ORDER BY `id` ASC'
);

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="users-' . date('Y-m-d') . '.csv"');

$out = fopen('php://output', 'w');
fputcsv($out, ['ID', 'Full Name', 'Email', 'Phone', 'Country', 'Role', 'Terms', 'Member Since']);

while ($row = $result->fetch_assoc()) {
    fputcsv($out, [
        $row['id'],
        $row['name'],
        $row['email'],
        $row['phone'],
        $row['country'],
        $row['role'],
        $row['terms'] ? 'Accepted' : 'Not accepted',
        $row['created_at'],
    ]);
}

fclose($out);
