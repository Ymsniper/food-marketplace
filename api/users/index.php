<?php
// api/users/index.php — GET users list (admin only)
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/auth.php';
requireAdmin();

$pdo    = getPDO();
$page   = max(1, (int)($_GET['page']   ?? 1));
$limit  = 15;
$search = sanitize($_GET['search'] ?? '');

$where  = ['role = "client"']; $params = [];
if ($search) { $where[] = '(nom LIKE ? OR email LIKE ?)'; $params[] = "%$search%"; $params[] = "%$search%"; }
$sql = 'WHERE '.implode(' AND ', $where);

$cnt = $pdo->prepare("SELECT COUNT(*) FROM users $sql");
$cnt->execute($params);
$pg  = paginate((int)$cnt->fetchColumn(), $limit, $page);

$params[] = $pg['offset']; $params[] = $limit;
$stmt = $pdo->prepare("
    SELECT u.id, u.nom, u.email, u.telephone, u.adresse, u.created_at,
           COUNT(c.id) as nb_commandes, COALESCE(SUM(c.total),0) as total_depense
    FROM users u LEFT JOIN commandes c ON c.user_id = u.id
    $sql GROUP BY u.id ORDER BY u.created_at DESC LIMIT ?,?
");
$stmt->execute($params);
jsonResponse(['data' => $stmt->fetchAll(), 'pagination' => $pg]);
