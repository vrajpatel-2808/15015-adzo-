<?php
/**
 * Adzo API - Mark all notifications as read for the current user
 *
 * Returns: JSON { ok: bool }
 */

require_once __DIR__ . '/../includes/auth.php';

if (!is_logged_in()) {
    json_response(['ok' => false, 'error' => 'Unauthorized'], 401);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['ok' => false, 'error' => 'Method not allowed'], 405);
}

mark_all_notifications_read((int)$_SESSION['user_id']);
json_response(['ok' => true], 200);
