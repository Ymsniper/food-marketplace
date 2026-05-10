<?php
// includes/helpers.php

/**
 * Sanitizes a string for HTML output.
 */
function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/**
 * Handles image upload for restaurant or plat.
 * Returns the relative path or null on failure.
 */
function handleImageUpload(string $inputName, string $subfolder): ?string {
    if (!isset($_FILES[$inputName]) || $_FILES[$inputName]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp', 'image/gif'];
    $file = $_FILES[$inputName];

    if (!in_array($file['type'], $allowedTypes)) return null;
    if ($file['size'] > 5 * 1024 * 1024) return null; // 5MB max

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid('img_', true) . '.' . strtolower($ext);
    $uploadDir = UPLOAD_DIR . $subfolder . '/';

    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

    if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
        return $subfolder . '/' . $filename;
    }
    return null;
}

/**
 * Returns a full image URL from a relative path, or a placeholder.
 */
function imageUrl(?string $path, string $placeholder = 'restaurant'): string {
    if ($path && file_exists(UPLOAD_DIR . $path)) {
        return UPLOAD_URL . $path;
    }
    // Return Unsplash placeholder based on type
    $seeds = [
        'restaurant' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=600&q=80',
        'food'       => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=400&q=80',
    ];
    return $seeds[$placeholder] ?? $seeds['restaurant'];
}

/**
 * Formats a number as Tunisian Dinar price.
 */
function formatPrice(float $price): string {
    return number_format($price, 3, '.', ' ') . ' TND';
}

/**
 * Maps a delivery status enum value to a display label and CSS class.
 */
function statusInfo(string $status): array {
    $map = [
        'en_attente'     => ['label' => 'En attente',      'class' => 'status-pending'],
        'confirmee'      => ['label' => 'Confirmée',        'class' => 'status-confirmed'],
        'en_preparation' => ['label' => 'En préparation',  'class' => 'status-preparing'],
        'en_livraison'   => ['label' => 'En livraison',    'class' => 'status-delivering'],
        'livree'         => ['label' => 'Livrée',           'class' => 'status-delivered'],
        'annulee'        => ['label' => 'Annulée',          'class' => 'status-cancelled'],
    ];
    return $map[$status] ?? ['label' => $status, 'class' => ''];
}

/**
 * Paginates an array and returns the slice + metadata.
 */
function paginate(array $items, int $page, int $perPage): array {
    $total = count($items);
    $totalPages = (int)ceil($total / $perPage);
    $offset = ($page - 1) * $perPage;
    return [
        'items'       => array_slice($items, $offset, $perPage),
        'total'       => $total,
        'page'        => $page,
        'per_page'    => $perPage,
        'total_pages' => $totalPages,
    ];
}
