<?php
// ============================================================
// includes/auth.php — Session & authentication helpers
// ============================================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn(): bool {
    return isset($_SESSION['user_id']);
}

function isAdmin(): bool {
    return isLoggedIn() && ($_SESSION['role'] ?? '') === 'admin';
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        header('Location: /front-office/login.php');
        exit;
    }
}

function requireAdmin(): void {
    if (!isAdmin()) {
        header('Location: /front-office/login.php?error=access_denied');
        exit;
    }
}

function currentUser(): array {
    return [
        'id'    => $_SESSION['user_id']  ?? null,
        'nom'   => $_SESSION['nom']      ?? '',
        'email' => $_SESSION['email']    ?? '',
        'role'  => $_SESSION['role']     ?? 'client',
    ];
}

function loginUser(array $user): void {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['nom']     = $user['nom'];
    $_SESSION['email']   = $user['email'];
    $_SESSION['role']    = $user['role'];
}

function logoutUser(): void {
    $_SESSION = [];
    session_destroy();
}
