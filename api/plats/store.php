<?php
// api/plats/store.php — POST create plat (admin)
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/auth.php';
requireAdmin();

$rid   = (int)($_POST['restaurant_id'] ?? 0);
$nom   = sanitize($_POST['nom']         ?? '');
$desc  = sanitize($_POST['description'] ?? '');
$prix  = (float)($_POST['prix']         ?? 0);
$cat   = sanitize($_POST['categorie']   ?? '');
$image = null;

if (!$rid || !$nom || !$prix || !$cat) jsonResponse(['error' => 'Champs obligatoires manquants'], 422);

if (!empty($_FILES['image']['name'])) {
    $image = uploadImage($_FILES['image'], 'plats');
}

$pdo  = getPDO();
$stmt = $pdo->prepare('INSERT INTO plats (restaurant_id,nom,description,prix,image,categorie) VALUES (?,?,?,?,?,?)');
$stmt->execute([$rid,$nom,$desc,$prix,$image,$cat]);
jsonResponse(['message' => 'Plat créé', 'id' => $pdo->lastInsertId()], 201);
