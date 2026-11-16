<?php
/**
 * Adzo API - Get all available workers as JSON
 *
 * Optional query params:
 *   category = pamphlet|flyer|brochure|... (filters by category)
 *   q        = search query (matches name or areas)
 *
 * Returns: JSON { ok: bool, workers: [...] }
 */

require_once __DIR__ . '/../includes/auth.php';

// Must be logged in
if (!is_logged_in()) {
    json_response(['ok' => false, 'error' => 'Unauthorized'], 401);
}

$category = trim($_GET['category'] ?? '');
$search   = strtolower(trim($_GET['q'] ?? ''));

$workers = get_all_workers();

// Format & filter
$result = [];
foreach ($workers as $w) {
    $cats = worker_categories($w);
    $areas = worker_areas($w);

    // Category filter
    if ($category && $category !== 'all' && !in_array($category, $cats, true)) continue;

    // Search filter
    if ($search) {
        $haystack = strtolower($w['full_name'] . ' ' . implode(' ', $areas));
        if (strpos($haystack, $search) === false) continue;
    }

    $result[] = [
        'id'       => (int)$w['id'],
        'name'     => $w['full_name'],
        'avatar'   => $w['avatar'],
        'rating'   => (float)$w['rating'],
        'jobs'     => (int)$w['jobs_done'],
        'price'    => (float)$w['price_per_piece'],
        'speed'    => $w['speed'] ?? '3-4 hrs',
        'areas'    => $areas,
        'cats'     => $cats,
        'online'   => (bool)$w['is_online'],
        'verified' => (bool)$w['is_verified'],
    ];
}

json_response(['ok' => true, 'count' => count($result), 'workers' => $result], 200);
