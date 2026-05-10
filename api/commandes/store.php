<?php
// api/commandes/store.php — POST create commande
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/auth.php';
requireLogin();

$body   = json_decode(file_get_contents('php://input'), true) ?? [];
$rid    = (int)($body['restaurant_id']    ?? 0);
$adresse= sanitize($body['adresse_livraison'] ?? '');
$mode   = sanitize($body['mode_paiement'] ?? '');
$items  = $body['items'] ?? [];     // [{plat_id, quantite}]

if (!$rid || !$adresse || !$mode || empty($items)) {
    jsonResponse(['error' => 'Données incomplètes'], 422);
}
$validModes = ['carte','livraison','mobile_money'];
if (!in_array($mode, $validModes)) jsonResponse(['error' => 'Mode de paiement invalide'], 422);

$pdo  = getPDO();
$user = currentUser();
$total = 0;
$resolved = [];

foreach ($items as $item) {
    $pid = (int)($item['plat_id'] ?? 0);
    $qty = (int)($item['quantite'] ?? 1);
    if (!$pid || $qty < 1) continue;

    $p = $pdo->prepare('SELECT id,prix FROM plats WHERE id=? AND restaurant_id=? AND is_available=1');
    $p->execute([$pid, $rid]);
    $plat = $p->fetch();
    if (!$plat) jsonResponse(['error' => "Plat $pid introuvable ou indisponible"], 422);

    $sub    = round($plat['prix'] * $qty, 3);
    $total += $sub;
    $resolved[] = ['plat_id' => $pid, 'quantite' => $qty, 'prix_unitaire' => $plat['prix'], 'sous_total' => $sub];
}

$pdo->beginTransaction();
try {
    $cmd = $pdo->prepare('INSERT INTO commandes (user_id,restaurant_id,total,adresse_livraison,mode_paiement) VALUES (?,?,?,?,?)');
    $cmd->execute([$user['id'], $rid, round($total, 3), $adresse, $mode]);
    $cmdId = $pdo->lastInsertId();

    $ins = $pdo->prepare('INSERT INTO commande_items (commande_id,plat_id,quantite,prix_unitaire,sous_total) VALUES (?,?,?,?,?)');
    foreach ($resolved as $r) {
        $ins->execute([$cmdId, $r['plat_id'], $r['quantite'], $r['prix_unitaire'], $r['sous_total']]);
    }
    $pdo->commit();
    jsonResponse(['message' => 'Commande passée avec succès', 'commande_id' => $cmdId, 'total' => round($total, 3)], 201);
} catch (Exception $e) {
    $pdo->rollBack();
    jsonResponse(['error' => 'Erreur lors de la création de la commande'], 500);
}
