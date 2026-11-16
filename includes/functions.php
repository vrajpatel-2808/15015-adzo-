<?php
/**
 * Adzo - Helper Functions
 */

require_once __DIR__ . '/../config/database.php';

/**
 * Sanitize a string for safe output (HTML escape).
 */
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

/**
 * Get a POST value with optional default.
 */
function post($key, $default = '') {
    return isset($_POST[$key]) ? trim($_POST[$key]) : $default;
}

/**
 * Get a GET value with optional default.
 */
function get($key, $default = '') {
    return isset($_GET[$key]) ? trim($_GET[$key]) : $default;
}

/**
 * Redirect to a URL and exit.
 */
function redirect($path) {
    // If it's a relative path without a leading slash, keep it relative
    if (strpos($path, 'http') !== 0 && strpos($path, '/') !== 0) {
        header('Location: ' . $path);
    } else {
        header('Location: ' . $path);
    }
    exit;
}

/**
 * Flash a message to the session for the next request.
 */
function flash($type, $message) {
    if (!isset($_SESSION['flash'])) {
        $_SESSION['flash'] = [];
    }
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

/**
 * Pull and clear all flash messages.
 */
function get_flash() {
    $flash = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $flash;
}

/**
 * Format Indian Rupee.
 */
function rupee($amount) {
    $amount = (float)$amount;
    return '&#8377;' . number_format($amount, 0, '.', ',');
}

/**
 * Format Indian Rupee with decimals.
 */
function rupee_decimal($amount) {
    $amount = (float)$amount;
    return '&#8377;' . number_format($amount, 2, '.', '');
}

/**
 * Human-readable time ago.
 */
function time_ago($datetime) {
    $timestamp = strtotime($datetime);
    $diff = time() - $timestamp;

    if ($diff < 60)       return $diff . ' sec ago';
    if ($diff < 3600)     return floor($diff / 60) . ' min ago';
    if ($diff < 86400)    return floor($diff / 3600) . ' hour' . (floor($diff / 3600) > 1 ? 's' : '') . ' ago';
    if ($diff < 604800)   return floor($diff / 86400) . ' day' . (floor($diff / 86400) > 1 ? 's' : '') . ' ago';
    if ($diff < 2592000)  return floor($diff / 604800) . ' week' . (floor($diff / 604800) > 1 ? 's' : '') . ' ago';
    return date('j M Y', $timestamp);
}

/**
 * Format a date for display (e.g. "Today", "Tomorrow", "12 Nov 2025").
 */
function format_date_human($date) {
    $ts = strtotime($date);
    $today = strtotime(date('Y-m-d'));
    $tomorrow = strtotime('+1 day', $today);

    if ($ts == $today)    return 'Today';
    if ($ts == $tomorrow) return 'Tomorrow';
    return date('j M Y', $ts);
}

/**
 * Format a time slot code.
 */
function format_time_slot($slot) {
    $slots = [
        'morning'   => '6 AM - 10 AM',
        'afternoon' => '11 AM - 3 PM',
        'evening'   => '4 PM - 7 PM',
        'night'     => '7 PM - 10 PM',
    ];
    return $slots[$slot] ?? ucfirst($slot);
}

/**
 * Get urgency multiplier.
 */
function urgency_multiplier($urgency) {
    $mults = unserialize(URGENCY_MULTIPLIERS);
    return $mults[$urgency] ?? 1.0;
}

/**
 * Calculate job cost breakdown.
 *
 * @param float $avgPrice  Average price per piece of selected workers
 * @param int   $qty       Quantity
 * @param string $urgency  normal|express|sameday
 * @return array  base, urgency_surcharge, platform_fee, total
 */
function calculate_job_cost($avgPrice, $qty, $urgency) {
    $base = round($qty * $avgPrice, 2);
    $mult = urgency_multiplier($urgency);
    $surcharge = round($base * ($mult - 1), 2);
    $fee = round(($base + $surcharge) * PLATFORM_FEE_PERCENT, 2);
    $total = round($base + $surcharge + $fee, 2);

    return [
        'base'               => $base,
        'urgency_surcharge'  => $surcharge,
        'platform_fee'       => $fee,
        'total'              => $total,
    ];
}

/**
 * JSON response and exit.
 */
function json_response($data, $code = 200) {
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

/**
 * Get business profile for a user.
 */
function get_business_profile($userId) {
    $stmt = db()->prepare('SELECT * FROM business_profiles WHERE user_id = ? LIMIT 1');
    $stmt->execute([$userId]);
    return $stmt->fetch();
}

/**
 * Get worker profile for a user.
 */
function get_worker_profile($userId) {
    $stmt = db()->prepare('SELECT * FROM worker_profiles WHERE user_id = ? LIMIT 1');
    $stmt->execute([$userId]);
    return $stmt->fetch();
}

/**
 * Get all workers with their profile info (for dashboard listing).
 */
function get_all_workers() {
    $sql = "SELECT u.id, u.full_name, u.avatar, u.email, u.phone,
                   wp.city, wp.age, wp.is_verified, wp.is_online,
                   wp.rating, wp.jobs_done, wp.price_per_piece,
                   wp.speed, wp.areas_json, wp.categories_json
            FROM users u
            INNER JOIN worker_profiles wp ON wp.user_id = u.id
            WHERE u.role = 'worker' AND u.status = 'active'
            ORDER BY wp.is_online DESC, wp.rating DESC, wp.jobs_done DESC";
    return db()->query($sql)->fetchAll();
}

/**
 * Get jobs for a business user.
 */
function get_business_jobs($businessId, $status = null) {
    $sql = "SELECT j.*,
                   GROUP_CONCAT(DISTINCT wup.full_name SEPARATOR ', ') AS worker_names
            FROM jobs j
            LEFT JOIN job_workers jw ON jw.job_id = j.id
            LEFT JOIN users wup ON wup.id = jw.worker_id
            WHERE j.business_id = ?";
    $params = [$businessId];

    if ($status !== null) {
        $sql .= " AND j.status = ?";
        $params[] = $status;
    }
    $sql .= " GROUP BY j.id ORDER BY j.created_at DESC";

    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/**
 * Get count of unread notifications.
 */
function count_unread_notifications($userId) {
    $stmt = db()->prepare('SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0');
    $stmt->execute([$userId]);
    return (int)$stmt->fetchColumn();
}

/**
 * Get notifications for a user.
 */
function get_notifications($userId, $limit = 10) {
    $stmt = db()->prepare('SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT ' . (int)$limit);
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

/**
 * Insert a notification.
 */
function add_notification($userId, $type, $message) {
    $stmt = db()->prepare('INSERT INTO notifications (user_id, type, message) VALUES (?, ?, ?)');
    return $stmt->execute([$userId, $type, $message]);
}

/**
 * Mark all notifications as read.
 */
function mark_all_notifications_read($userId) {
    $stmt = db()->prepare('UPDATE notifications SET is_read = 1 WHERE user_id = ?');
    return $stmt->execute([$userId]);
}

/**
 * Quick stats for business dashboard.
 */
function get_business_stats($businessId) {
    $stats = ['active' => 0, 'completed' => 0, 'spent' => 0.0, 'workers_used' => 0];

    // Active jobs
    $stmt = db()->prepare("SELECT COUNT(*) FROM jobs WHERE business_id = ? AND status IN ('pending','active')");
    $stmt->execute([$businessId]);
    $stats['active'] = (int)$stmt->fetchColumn();

    // Completed jobs
    $stmt = db()->prepare("SELECT COUNT(*) FROM jobs WHERE business_id = ? AND status = 'completed'");
    $stmt->execute([$businessId]);
    $stats['completed'] = (int)$stmt->fetchColumn();

    // Total spent
    $stmt = db()->prepare("SELECT COALESCE(SUM(total_cost), 0) FROM jobs WHERE business_id = ? AND status IN ('active','completed')");
    $stmt->execute([$businessId]);
    $stats['spent'] = (float)$stmt->fetchColumn();

    // Distinct workers used
    $stmt = db()->prepare("SELECT COUNT(DISTINCT worker_id) FROM job_workers jw
                           INNER JOIN jobs j ON j.id = jw.job_id
                           WHERE j.business_id = ?");
    $stmt->execute([$businessId]);
    $stats['workers_used'] = (int)$stmt->fetchColumn();

    return $stats;
}

/**
 * Decode worker areas JSON.
 */
function worker_areas($worker) {
    if (empty($worker['areas_json'])) return [];
    $areas = json_decode($worker['areas_json'], true);
    return is_array($areas) ? $areas : [];
}

/**
 * Decode worker categories JSON.
 */
function worker_categories($worker) {
    if (empty($worker['categories_json'])) return [];
    $cats = json_decode($worker['categories_json'], true);
    return is_array($cats) ? $cats : [];
}

/**
 * Format INR short (e.g. 24500 -> "24.5K").
 */
function rupee_short($amount) {
    $amount = (float)$amount;
    if ($amount >= 100000) return '&#8377;' . number_format($amount / 100000, 1) . 'L';
    if ($amount >= 1000)   return '&#8377;' . number_format($amount / 1000, 1) . 'K';
    return '&#8377;' . number_format($amount, 0);
}
