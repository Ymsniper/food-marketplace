<?php
// api/auth/me.php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/response.php';

handleCors();
$user = currentUser();
if ($user) {
    success($user, 'Utilisateur connecté.');
} else {
    error('Non authentifié.', 401);
}
