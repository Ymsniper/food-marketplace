<?php
// api/users/show.php — GET single user profile + orders (admin)
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/auth.php';
requireAdmin();

$id   = (int)($_GET['id'] ?? 0);
$pdo  = getPDO();
$stmt = $pdo->prepare('SELECT id,nom,email,telephone,adresse,created_at FROM users WHERE id=?');
$stmt->execute([$id]);
$user = $stmt->fetch();
if (!$user) jsonResponse(['error' => 'Utilisateur non trouvé'], 404);

$cmds = $pdo->prepare('SELECT c.id, c.date, c.total, c.statut_livraison, r.nom as restaurant FROM commandes c JOIN restaurants r ON r.id=c.restaurant_id WHERE c.user_id=? ORDER BY c.date DESC LIMIT 20');
$cmds->execute([$id]);
$user['commandes'] = $cmds->fetchAll();

$agg = $pdo->prepare('SELECT COUNT(*) as nb, COALESCE(SUM(total),0) as total FROM commandes WHERE user_id=?');
$agg->execute([$id]);
$user['stats'] = $agg->fetch();
jsonResponse($user);
