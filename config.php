<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

const DB_HOST = 'localhost';
const DB_USER = 'root';
const DB_PASS = '';
const DB_NAME = 'CRUD_DB';

const ADMIN_USERNAME = 'Fahad';
const ADMIN_PASSWORD = 'fahad123';

function db(): mysqli
{
    static $conn = null;

    if ($conn instanceof mysqli) {
        return $conn;
    }

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    try {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        $conn->set_charset('utf8mb4');
    } catch (Throwable $e) {
        http_response_code(500);
        exit(
            '<div style="font-family:system-ui;padding:2rem;color:#991b1b;background:#fef2f2;">'
            . 'Database connection failed. Please start MySQL in the XAMPP Control Panel and make sure the '
            . '<strong>' . DB_NAME . '</strong> database exists.'
            . '</div>'
        );
    }

    return $conn;
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function admin_logged_in(): bool
{
    return !empty($_SESSION['admin']);
}

function require_admin(): void
{
    if (!admin_logged_in()) {
        header('Location: index.php?login=required');
        exit;
    }
}

function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}
