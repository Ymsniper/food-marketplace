<?php
// api/auth/login.php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') jsonResponse(['error' => 'Method not allowed'], 405);

$body  = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$email = trim($body['email'] ?? '');
$pass  = $body['password'] ?? '';

if (!$email || !$pass) jsonResponse(['error' => 'Email et mot de passe requis'], 422);

$pdo  = getPDO();
$stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user || !password_verify($pass, $user['password'])) {
    jsonResponse(['error' => 'Identifiants invalides'], 401);
}

loginUser($user);
jsonResponse([
    'message' => 'Connexion réussie',
    'user'    => [
        'id'    => $user['id'],
        'nom'   => $user['nom'],
        'email' => $user['email'],
        'role'  => $user['role'],
    ],
]);
