<?php

if (!isset($conn)) {
    require_once __DIR__ . '/../config/db.php';
}

function is_logged_in(): bool
{
    return isset($_SESSION['user_id']);
}

function current_user(): array
{
    return [
        'id' => $_SESSION['user_id'] ?? null,
        'name' => $_SESSION['user_name'] ?? null,
        'username' => $_SESSION['username'] ?? null,
        'role' => $_SESSION['user_role'] ?? null,
    ];
}

function require_login(): void
{
    if (!is_logged_in()) {
        header('Location: /seatstack/login.php');
        exit;
    }
}

function require_admin(): void
{
    require_login();

    if (($_SESSION['user_role'] ?? '') !== 'admin') {
        header('Location: /seatstack/dashboard.php');
        exit;
    }
}

function login_user(array $row): void
{
    $_SESSION['user_id'] = (int) $row['id'];
    $_SESSION['user_name'] = $row['name'];
    $_SESSION['username'] = $row['username'];
    $_SESSION['user_role'] = $row['role'];
}

function logout_user(): void
{
    session_unset();
    session_destroy();
}
