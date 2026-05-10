<?php
// api/auth/register.php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') jsonResponse(['error' => 'Method not allowed'], 405);

$body      = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$nom       = sanitize($body['nom']       ?? '');
$email     = trim($body['email']         ?? '');
$telephone = sanitize($body['telephone'] ?? '');
$password  = $body['password']           ?? '';
$adresse   = sanitize($body['adresse']   ?? '');

if (!$nom || !$email || !$telephone || !$password) {
    jsonResponse(['error' => 'Tous les champs obligatoires doivent être remplis'], 422);
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    jsonResponse(['error' => 'Email invalide'], 422);
}
if (strlen($password) < 6) {
    jsonResponse(['error' => 'Le mot de passe doit contenir au moins 6 caractères'], 422);
}

$pdo  = getPDO();
$chk  = $pdo->prepare('SELECT id FROM users WHERE email = ?');
$chk->execute([$email]);
if ($chk->fetch()) jsonResponse(['error' => 'Cet email est déjà utilisé'], 409);

$hash = password_hash($password, PASSWORD_BCRYPT);
$stmt = $pdo->prepare(
    'INSERT INTO users (nom, email, telephone, password, adresse) VALUES (?,?,?,?,?)'
);
$stmt->execute([$nom, $email, $telephone, $hash, $adresse]);
$id = (int)$pdo->lastInsertId();

$user = ['id' => $id, 'nom' => $nom, 'email' => $email, 'role' => 'client'];
loginUser($user);
jsonResponse(['message' => 'Compte créé avec succès', 'user' => $user], 201);
