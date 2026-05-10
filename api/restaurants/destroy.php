<?php
// api/restaurants/destroy.php — DELETE (admin)
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/auth.php';
requireAdmin();

$body = json_decode(file_get_contents('php://input'), true) ?? [];
$id   = (int)($body['id'] ?? $_GET['id'] ?? 0);
if (!$id) jsonResponse(['error' => 'ID requis'], 400);

$pdo = getPDO();
$pdo->prepare('DELETE FROM restaurants WHERE id = ?')->execute([$id]);
jsonResponse(['message' => 'Restaurant supprimé']);
