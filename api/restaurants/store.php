<?php
// api/restaurants/store.php — POST create (admin)
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/auth.php';
requireAdmin();

$nom       = sanitize($_POST['nom']        ?? '');
$desc      = sanitize($_POST['description']?? '');
$adresse   = sanitize($_POST['adresse']    ?? '');
$horaires  = sanitize($_POST['horaires']   ?? '');
$cuisine   = sanitize($_POST['type_cuisine']?? '');
$livraison = (int)($_POST['temps_livraison_estime'] ?? 30);
$image     = null;

if (!$nom || !$adresse || !$cuisine) jsonResponse(['error' => 'Champs obligatoires manquants'], 422);

if (!empty($_FILES['image']['name'])) {
    $image = uploadImage($_FILES['image'], 'restaurants');
    if (!$image) jsonResponse(['error' => 'Image invalide (JPEG/PNG/WEBP, max 5 Mo)'], 422);
}

$pdo  = getPDO();
$stmt = $pdo->prepare('INSERT INTO restaurants (nom,description,image,adresse,horaires,type_cuisine,temps_livraison_estime) VALUES (?,?,?,?,?,?,?)');
$stmt->execute([$nom,$desc,$image,$adresse,$horaires,$cuisine,$livraison]);
jsonResponse(['message' => 'Restaurant créé', 'id' => $pdo->lastInsertId()], 201);
