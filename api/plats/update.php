<?php
// api/plats/update.php — POST update plat (admin)
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/auth.php';
requireAdmin();

$id = (int)($_POST['id'] ?? 0);
if (!$id) jsonResponse(['error' => 'ID requis'], 400);

$map = ['nom','description','categorie'];
$set = []; $params = [];
foreach ($map as $f) { if (isset($_POST[$f])) { $set[] = "$f=?"; $params[] = sanitize($_POST[$f]); } }
if (isset($_POST['prix']))         { $set[] = 'prix=?';         $params[] = (float)$_POST['prix']; }
if (isset($_POST['is_available'])) { $set[] = 'is_available=?'; $params[] = (int)$_POST['is_available']; }
if (!empty($_FILES['image']['name'])) {
    $img = uploadImage($_FILES['image'], 'plats');
    if ($img) { $set[] = 'image=?'; $params[] = $img; }
}
if (!$set) jsonResponse(['error' => 'Rien à modifier'], 422);
$params[] = $id;
getPDO()->prepare('UPDATE plats SET '.implode(',', $set).' WHERE id=?')->execute($params);
jsonResponse(['message' => 'Plat mis à jour']);
