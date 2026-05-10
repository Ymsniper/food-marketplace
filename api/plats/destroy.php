<?php
// api/plats/destroy.php — DELETE plat (admin)
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/auth.php';
requireAdmin();

$body = json_decode(file_get_contents('php://input'), true) ?? [];
$id   = (int)($body['id'] ?? $_GET['id'] ?? 0);
if (!$id) jsonResponse(['error' => 'ID requis'], 400);
getPDO()->prepare('DELETE FROM plats WHERE id=?')->execute([$id]);
jsonResponse(['message' => 'Plat supprimé']);
