<?php
// api/plats/index.php — GET plats (optionally filtered by restaurant)
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';

$pdo  = getPDO();
$rid  = (int)($_GET['restaurant_id'] ?? 0);
$cat  = sanitize($_GET['categorie']  ?? '');

$where = []; $params = [];
if ($rid) { $where[] = 'restaurant_id = ?'; $params[] = $rid; }
if ($cat) { $where[] = 'categorie = ?';     $params[] = $cat; }
$sql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$stmt = $pdo->prepare("SELECT p.*, r.nom as restaurant_nom FROM plats p JOIN restaurants r ON r.id=p.restaurant_id $sql ORDER BY categorie, nom");
$stmt->execute($params);
jsonResponse(['data' => $stmt->fetchAll()]);
