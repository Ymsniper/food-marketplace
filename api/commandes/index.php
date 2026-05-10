<?php
// api/commandes/index.php — GET list (admin: all | client: own)
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/auth.php';
requireLogin();

$pdo    = getPDO();
$user   = currentUser();
$page   = max(1, (int)($_GET['page']   ?? 1));
$limit  = 15;
$statut = sanitize($_GET['statut']      ?? '');
$rid    = (int)($_GET['restaurant_id'] ?? 0);

$where = []; $params = [];
if (!isAdmin()) { $where[] = 'c.user_id = ?'; $params[] = $user['id']; }
if ($statut)    { $where[] = 'c.statut_livraison = ?'; $params[] = $statut; }
if ($rid)       { $where[] = 'c.restaurant_id = ?';    $params[] = $rid; }
$sql = $where ? 'WHERE '.implode(' AND ', $where) : '';

$cnt = $pdo->prepare("SELECT COUNT(*) FROM commandes c $sql");
$cnt->execute($params);
$pg  = paginate((int)$cnt->fetchColumn(), $limit, $page);

$params[] = $pg['offset']; $params[] = $limit;
$stmt = $pdo->prepare("
    SELECT c.*, u.nom as client_nom, u.email as client_email,
           r.nom as restaurant_nom
    FROM commandes c
    JOIN users u       ON u.id = c.user_id
    JOIN restaurants r ON r.id = c.restaurant_id
    $sql ORDER BY c.created_at DESC LIMIT ?,?
");
$stmt->execute($params);
jsonResponse(['data' => $stmt->fetchAll(), 'pagination' => $pg]);
