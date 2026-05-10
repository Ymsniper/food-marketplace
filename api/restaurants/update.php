<?php
// api/restaurants/update.php — POST update (admin)
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/auth.php';
requireAdmin();

$id       = (int)($_POST['id'] ?? 0);
if (!$id) jsonResponse(['error' => 'ID requis'], 400);

$fields = ['nom','description','adresse','horaires','type_cuisine'];
$set = []; $params = [];
foreach ($fields as $f) {
    if (isset($_POST[$f])) { $set[] = "$f = ?"; $params[] = sanitize($_POST[$f]); }
}
if (isset($_POST['temps_livraison_estime'])) { $set[] = 'temps_livraison_estime = ?'; $params[] = (int)$_POST['temps_livraison_estime']; }
if (isset($_POST['is_active']))              { $set[] = 'is_active = ?';              $params[] = (int)$_POST['is_active']; }

if (!empty($_FILES['image']['name'])) {
    $img = uploadImage($_FILES['image'], 'restaurants');
    if ($img) { $set[] = 'image = ?'; $params[] = $img; }
}

if (!$set) jsonResponse(['error' => 'Aucune donnée à modifier'], 422);
$params[] = $id;
$pdo = getPDO();
$pdo->prepare('UPDATE restaurants SET ' . implode(',', $set) . ' WHERE id = ?')->execute($params);
jsonResponse(['message' => 'Restaurant mis à jour']);
