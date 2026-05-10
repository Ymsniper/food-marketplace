<?php
// api/auth/logout.php
require_once __DIR__ . '/../../includes/auth.php';
logoutUser();
if (isset($_SERVER['HTTP_ACCEPT']) && str_contains($_SERVER['HTTP_ACCEPT'], 'application/json')) {
    require_once __DIR__ . '/../../includes/functions.php';
    jsonResponse(['message' => 'Déconnexion réussie']);
}
header('Location: /front-office/index.php');
exit;
