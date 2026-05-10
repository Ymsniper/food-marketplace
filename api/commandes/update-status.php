<?php
// api/commandes/update-status.php — PATCH statut (admin)
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/auth.php';
requireAdmin();

$body   = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$id     = (int)($body['id']     ?? 0);
$statut = sanitize($body['statut'] ?? '');

$valid = ['en_attente','confirmee','en_preparation','en_livraison','livree','annulee'];
if (!$id || !in_array($statut, $valid)) jsonResponse(['error' => 'Données invalides'], 422);

getPDO()->prepare('UPDATE commandes SET statut_livraison=? WHERE id=?')->execute([$statut, $id]);
jsonResponse(['message' => 'Statut mis à jour']);
