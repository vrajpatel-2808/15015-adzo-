<?php
/**
 * Adzo API - Post a new distribution job
 *
 * Accepts: multipart/form-data
 *   title, quantity, delivery_date, time_slot, urgency, target_areas,
 *   instructions, pamphlet_file (file), worker_ids[] (array)
 *
 * Returns: JSON { ok: bool, message?: string, error?: string, job_id?: int }
 */

require_once __DIR__ . '/../includes/auth.php';

// Must be logged in as a business
if (!is_logged_in() || ($_SESSION['role'] ?? '') !== 'business') {
    json_response(['ok' => false, 'error' => 'You must be logged in as a business to post a job.'], 401);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['ok' => false, 'error' => 'Method not allowed.'], 405);
}

$userId = (int)$_SESSION['user_id'];

// ===== Collect & validate input =====
$title       = trim($_POST['title'] ?? '');
$quantity    = (int)($_POST['quantity'] ?? 0);
$deliveryDate = trim($_POST['delivery_date'] ?? '');
$timeSlot    = trim($_POST['time_slot'] ?? '');
$urgency     = trim($_POST['urgency'] ?? 'normal');
$targetAreas = trim($_POST['target_areas'] ?? '');
$instructions = trim($_POST['instructions'] ?? '');
$workerIds   = $_POST['worker_ids'] ?? [];

if (!is_array($workerIds)) $workerIds = [$workerIds];
$workerIds = array_map('intval', array_filter($workerIds, fn($id) => is_numeric($id) && (int)$id > 0));

// ===== Validate =====
$errors = [];
if (mb_strlen($title) < 3)         $errors[] = 'Job title must be at least 3 characters';
if ($quantity < 10)                $errors[] = 'Quantity must be at least 10';
if (empty($deliveryDate))          $errors[] = 'Delivery date is required';
elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $deliveryDate)) $errors[] = 'Invalid delivery date format';
elseif (strtotime($deliveryDate) < strtotime(date('Y-m-d'))) $errors[] = 'Delivery date cannot be in the past';

$validSlots = ['morning', 'afternoon', 'evening', 'night'];
if (!in_array($timeSlot, $validSlots, true)) $errors[] = 'Invalid time slot';

$validUrgency = ['normal', 'express', 'sameday'];
if (!in_array($urgency, $validUrgency, true)) $urgency = 'normal';

if (mb_strlen($targetAreas) < 2)   $errors[] = 'Target areas are required';
if (empty($workerIds))             $errors[] = 'Select at least one worker';

// ===== Validate file upload =====
if (empty($_FILES['pamphlet_file']) || $_FILES['pamphlet_file']['error'] === UPLOAD_ERR_NO_FILE) {
    $errors[] = 'Pamphlet design file is required';
} else {
    $file = $_FILES['pamphlet_file'];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'File upload failed (error code ' . $file['error'] . ')';
    } elseif ($file['size'] > MAX_UPLOAD_SIZE) {
        $errors[] = 'File is too large. Max 10MB allowed.';
    } else {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($mime, ALLOWED_UPLOAD_TYPES, true) || !in_array($ext, ALLOWED_UPLOAD_EXTS, true)) {
            $errors[] = 'Invalid file type. Only PDF, JPG, PNG allowed.';
        }
    }
}

if (!empty($errors)) {
    json_response(['ok' => false, 'error' => implode('. ', $errors)], 422);
}

// ===== Calculate cost =====
// Fetch selected workers' prices to compute average
$placeholders = implode(',', array_fill(0, count($workerIds), '?'));
$stmt = db()->prepare(
    "SELECT u.id, wp.price_per_piece
     FROM users u
     INNER JOIN worker_profiles wp ON wp.user_id = u.id
     WHERE u.id IN ($placeholders) AND u.role = 'worker' AND u.status = 'active'"
);
$stmt->execute($workerIds);
$rows = $stmt->fetchAll();

if (empty($rows)) {
    json_response(['ok' => false, 'error' => 'Selected workers are no longer available.'], 422);
}

$prices = array_map(fn($r) => (float)$r['price_per_piece'], $rows);
$avgPrice = array_sum($prices) / count($prices);
$cost = calculate_job_cost($avgPrice, $quantity, $urgency);

// ===== Save file =====
$fileExt = strtolower(pathinfo($_FILES['pamphlet_file']['name'], PATHINFO_EXTENSION));
$fileName = 'job_' . $userId . '_' . date('Ymd_His') . '_' . substr(md5(uniqid('', true)), 0, 8) . '.' . $fileExt;
$filePath = UPLOAD_DIR . $fileName;

if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0775, true);
}

if (!move_uploaded_file($_FILES['pamphlet_file']['tmp_name'], $filePath)) {
    json_response(['ok' => false, 'error' => 'Failed to save uploaded file. Check folder permissions.'], 500);
}

// ===== Insert job =====
try {
    db()->beginTransaction();

    $stmt = db()->prepare(
        'INSERT INTO jobs
            (business_id, title, quantity, delivery_date, time_slot, urgency,
             target_areas, instructions, file_path,
             base_cost, urgency_surcharge, platform_fee, total_cost,
             status, progress)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, "pending", 0)'
    );
    $stmt->execute([
        $userId,
        $title,
        $quantity,
        $deliveryDate,
        $timeSlot,
        $urgency,
        $targetAreas,
        $instructions ?: null,
        $fileName,
        $cost['base'],
        $cost['urgency_surcharge'],
        $cost['platform_fee'],
        $cost['total'],
    ]);
    $jobId = (int)db()->lastInsertId();

    // Assign workers
    $stmt = db()->prepare('INSERT INTO job_workers (job_id, worker_id, status) VALUES (?, ?, "assigned")');
    foreach ($workerIds as $wid) {
        $stmt->execute([$jobId, $wid]);
    }

    // Add a notification for the business
    add_notification($userId, 'job_posted', "Your job #{$jobId} has been posted. {$quantity} pieces, total " . rupee($cost['total']) . ".");

    db()->commit();

    json_response([
        'ok'      => true,
        'message' => "Job #{$jobId} posted successfully! " . count($workerIds) . " worker(s) assigned.",
        'job_id'  => $jobId,
        'total'   => $cost['total'],
    ], 200);

} catch (Exception $e) {
    db()->rollBack();
    // Clean up the uploaded file since the job insert failed
    if (file_exists($filePath)) {
        @unlink($filePath);
    }
    json_response(['ok' => false, 'error' => 'Database error: ' . $e->getMessage()], 500);
}
