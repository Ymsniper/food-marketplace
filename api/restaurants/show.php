<?php
// api/restaurants/show.php — GET single restaurant + its plats
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) jsonResponse(['error' => 'ID requis'], 400);

$pdo  = getPDO();
$stmt = $pdo->prepare('SELECT * FROM restaurants WHERE id = ?');
$stmt->execute([$id]);
$restaurant = $stmt->fetch();
if (!$restaurant) jsonResponse(['error' => 'Restaurant non trouvé'], 404);

$plats = $pdo->prepare('SELECT * FROM plats WHERE restaurant_id = ? AND is_available = 1 ORDER BY categorie, nom');
$plats->execute([$id]);
$restaurant['plats'] = $plats->fetchAll();

jsonResponse($restaurant);
