<?php
// api/restaurants/index.php — GET list (with search & filter)
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';

$pdo    = getPDO();
$search = sanitize($_GET['search'] ?? '');
$type   = sanitize($_GET['type']   ?? '');
$page   = max(1, (int)($_GET['page'] ?? 1));
$limit  = 12;

$where = ['r.is_active = 1'];
$params = [];
if ($search) { $where[] = 'r.nom LIKE ?';          $params[] = "%$search%"; }
if ($type)   { $where[] = 'r.type_cuisine LIKE ?'; $params[] = "%$type%"; }
$sql = 'WHERE ' . implode(' AND ', $where);

$total = $pdo->prepare("SELECT COUNT(*) FROM restaurants r $sql");
$total->execute($params);
$count = (int)$total->fetchColumn();
$pg    = paginate($count, $limit, $page);

$params[] = $pg['offset'];
$params[] = $limit;
$stmt = $pdo->prepare("SELECT * FROM restaurants r $sql ORDER BY note_moyenne DESC LIMIT ?, ?");
$stmt->execute($params);
$restaurants = $stmt->fetchAll();

jsonResponse(['data' => $restaurants, 'pagination' => $pg]);
