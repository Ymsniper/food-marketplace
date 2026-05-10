<?php
// api/commandes/show.php — GET single commande with items
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/auth.php';
requireLogin();

$id = (int)($_GET['id'] ?? 0);
if (!$id) jsonResponse(['error' => 'ID requis'], 400);

$pdo  = getPDO();
$stmt = $pdo->prepare("
    SELECT c.*, u.nom as client_nom, u.email as client_email,
           u.telephone as client_telephone, r.nom as restaurant_nom
    FROM commandes c
    JOIN users u       ON u.id = c.user_id
    JOIN restaurants r ON r.id = c.restaurant_id
    WHERE c.id = ?
");
$stmt->execute([$id]);
$cmd = $stmt->fetch();
if (!$cmd) jsonResponse(['error' => 'Commande non trouvée'], 404);

// Access control: clients can only see their own orders
if (!isAdmin() && $cmd['user_id'] != (currentUser()['id'] ?? 0)) {
    jsonResponse(['error' => 'Accès refusé'], 403);
}

$items = $pdo->prepare("
    SELECT ci.*, p.nom as plat_nom, p.image as plat_image
    FROM commande_items ci JOIN plats p ON p.id = ci.plat_id
    WHERE ci.commande_id = ?
");
$items->execute([$id]);
$cmd['items'] = $items->fetchAll();
jsonResponse($cmd);
