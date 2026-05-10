<?php
// ============================================================
// includes/functions.php — Shared utility functions
// ============================================================

require_once __DIR__ . '/../config/database.php';

// ── JSON response helper ──────────────────────────────────
function jsonResponse(mixed $data, int $status = 200): void {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

// ── Input sanitizer ───────────────────────────────────────
function sanitize(string $value): string {
    return htmlspecialchars(strip_tags(trim($value)), ENT_QUOTES, 'UTF-8');
}

// ── Pagination helper ─────────────────────────────────────
function paginate(int $total, int $perPage, int $page): array {
    $totalPages = (int) ceil($total / $perPage);
    return [
        'total'       => $total,
        'per_page'    => $perPage,
        'current_page'=> $page,
        'total_pages' => $totalPages,
        'offset'      => ($page - 1) * $perPage,
    ];
}

// ── Image upload helper ───────────────────────────────────
function uploadImage(array $file, string $folder): string|false {
    $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
    if (!in_array($file['type'], $allowedTypes)) return false;
    if ($file['size'] > 5 * 1024 * 1024) return false;          // 5 MB max

    $ext      = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid('img_', true) . '.' . strtolower($ext);
    $destDir  = __DIR__ . '/../uploads/' . $folder . '/';
    $dest     = $destDir . $filename;

    if (!is_dir($destDir)) mkdir($destDir, 0755, true);
    if (move_uploaded_file($file['tmp_name'], $dest)) {
        return 'uploads/' . $folder . '/' . $filename;
    }
    return false;
}

// ── Status label helper ───────────────────────────────────
function statutLabel(string $statut): string {
    $labels = [
        'en_attente'     => 'En attente',
        'confirmee'      => 'Confirmée',
        'en_preparation' => 'En préparation',
        'en_livraison'   => 'En livraison',
        'livree'         => 'Livrée',
        'annulee'        => 'Annulée',
    ];
    return $labels[$statut] ?? $statut;
}

// ── Status CSS class ──────────────────────────────────────
function statutClass(string $statut): string {
    $classes = [
        'en_attente'     => 'badge-warning',
        'confirmee'      => 'badge-info',
        'en_preparation' => 'badge-primary',
        'en_livraison'   => 'badge-secondary',
        'livree'         => 'badge-success',
        'annulee'        => 'badge-danger',
    ];
    return $classes[$statut] ?? 'badge-secondary';
}
