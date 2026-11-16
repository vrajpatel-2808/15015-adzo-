<?php
/**
 * Adzo - Authentication & Session Management
 */

require_once __DIR__ . '/functions.php';

// ===== START SESSION (only once) =====
if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_set_cookie_params([
        'lifetime' => SESSION_LIFETIME,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

/**
 * Attempt login with email or phone + password.
 *
 * @param string $identifier  Email or phone
 * @param string $password
 * @return array  ['ok' => bool, 'error' => string, 'user' => array|null]
 */
function attempt_login($identifier, $password) {
    $identifier = trim($identifier);

    // Detect email vs phone
    if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
        $sql = "SELECT * FROM users WHERE email = ? LIMIT 1";
    } elseif (preg_match('/^\d{10}$/', $identifier)) {
        $sql = "SELECT * FROM users WHERE phone = ? LIMIT 1";
    } else {
        return ['ok' => false, 'error' => 'Enter a valid email or 10-digit phone number'];
    }

    $stmt = db()->prepare($sql);
    $stmt->execute([$identifier]);
    $user = $stmt->fetch();

    if (!$user) {
        return ['ok' => false, 'error' => 'No account found with those details'];
    }

    if ($user['status'] !== 'active') {
        return ['ok' => false, 'error' => 'Your account has been suspended. Contact support.'];
    }

    if (!password_verify($password, $user['password'])) {
        return ['ok' => false, 'error' => 'Incorrect password. Please try again.'];
    }

    // Migrate to newer hash if needed
    if (password_needs_rehash($user['password'], PASSWORD_DEFAULT)) {
        $newHash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = db()->prepare('UPDATE users SET password = ? WHERE id = ?');
        $stmt->execute([$newHash, $user['id']]);
    }

    // Set session
    session_regenerate_id(true);
    $_SESSION['user_id']   = $user['id'];
    $_SESSION['role']      = $user['role'];
    $_SESSION['full_name'] = $user['full_name'];
    $_SESSION['avatar']    = $user['avatar'];

    return ['ok' => true, 'user' => $user];
}

/**
 * Register a new user.
 *
 * @param array $data  Form data
 * @return array  ['ok' => bool, 'error' => string, 'user_id' => int|null]
 */
function register_user($data) {
    $role      = $data['role'] === 'worker' ? 'worker' : 'business';
    $fullName  = trim($data['full_name'] ?? '');
    $phone     = trim($data['phone'] ?? '');
    $email     = strtolower(trim($data['email'] ?? ''));
    $password  = $data['password'] ?? '';

    // === VALIDATION ===
    if (!in_array($role, ['business', 'worker'], true)) {
        return ['ok' => false, 'error' => 'Invalid role'];
    }
    if (mb_strlen($fullName) < 2) {
        return ['ok' => false, 'error' => 'Please enter your full name'];
    }
    if (!preg_match('/^\d{10}$/', $phone)) {
        return ['ok' => false, 'error' => 'Phone number must be exactly 10 digits'];
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['ok' => false, 'error' => 'Please enter a valid email address'];
    }
    if (strlen($password) < 8) {
        return ['ok' => false, 'error' => 'Password must be at least 8 characters'];
    }

    // === UNIQUE CHECKS ===
    $stmt = db()->prepare('SELECT id FROM users WHERE email = ? OR phone = ? LIMIT 1');
    $stmt->execute([$email, $phone]);
    if ($stmt->fetch()) {
        return ['ok' => false, 'error' => 'An account with this email or phone already exists'];
    }

    // === ROLE-SPECIFIC VALIDATION ===
    if ($role === 'business') {
        $bizName = trim($data['business_name'] ?? '');
        $bizType = $data['business_type'] ?? '';
        $bizCity = trim($data['business_city'] ?? '');
        if (mb_strlen($bizName) < 2) return ['ok' => false, 'error' => 'Business name is required'];
        if (empty($bizType))         return ['ok' => false, 'error' => 'Please select a business type'];
        if (mb_strlen($bizCity) < 2) return ['ok' => false, 'error' => 'City is required'];
    } else {
        $wCity = trim($data['worker_city'] ?? '');
        $wAge  = (int)($data['worker_age'] ?? 0);
        $idProof = $data['id_proof'] ?? '';
        if (mb_strlen($wCity) < 2)      return ['ok' => false, 'error' => 'City is required'];
        if ($wAge < 16 || $wAge > 70)   return ['ok' => false, 'error' => 'Age must be between 16 and 70'];
        if (empty($idProof))            return ['ok' => false, 'error' => 'Please select an ID proof type'];
    }

    // === INSERT USER ===
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $avatar = 'https://picsum.photos/seed/' . substr(md5($email), 0, 8) . '/96/96.jpg';

    $stmt = db()->prepare(
        'INSERT INTO users (role, full_name, email, phone, password, avatar, status)
         VALUES (?, ?, ?, ?, ?, ?, "active")'
    );
    $stmt->execute([$role, $fullName, $email, $phone, $hash, $avatar]);
    $userId = (int)db()->lastInsertId();

    // === INSERT PROFILE ===
    if ($role === 'business') {
        $stmt = db()->prepare(
            'INSERT INTO business_profiles (user_id, business_name, business_type, city)
             VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([
            $userId,
            trim($data['business_name']),
            $data['business_type'],
            trim($data['business_city']),
        ]);
    } else {
        // Workers get default public profile fields
        $stmt = db()->prepare(
            'INSERT INTO worker_profiles
                (user_id, city, age, preferred_areas, id_proof_type, is_verified, is_online,
                 rating, jobs_done, price_per_piece, speed, areas_json, categories_json)
             VALUES (?, ?, ?, ?, ?, 0, 0, 0.0, 0, 0.00, NULL, "[]", "[]")'
        );
        $stmt->execute([
            $userId,
            trim($data['worker_city']),
            (int)$data['worker_age'],
            trim($data['worker_areas'] ?? ''),
            $data['id_proof'],
        ]);
    }

    // === AUTO-LOGIN ===
    session_regenerate_id(true);
    $_SESSION['user_id']   = $userId;
    $_SESSION['role']      = $role;
    $_SESSION['full_name'] = $fullName;
    $_SESSION['avatar']    = $avatar;

    return ['ok' => true, 'user_id' => $userId];
}

/**
 * Logout the current user.
 */
function logout() {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

/**
 * Is a user logged in?
 */
function is_logged_in() {
    return !empty($_SESSION['user_id']);
}

/**
 * Require login (redirect to login.php if not).
 */
function require_login() {
    if (!is_logged_in()) {
        flash('info', 'Please log in to continue.');
        $next = urlencode($_SERVER['REQUEST_URI'] ?? '');
        redirect('login.php' . ($next ? '?next=' . $next : ''));
    }
}

/**
 * Require a specific role.
 */
function require_role($role) {
    require_login();
    if (($_SESSION['role'] ?? '') !== $role) {
        // Send them to their correct area
        if ($_SESSION['role'] === 'business') redirect('dashboard.php');
        if ($_SESSION['role'] === 'worker')   redirect('dashboard.php');
        redirect('index.php');
    }
}

/**
 * Get the current logged-in user's row from DB (or null).
 */
function current_user() {
    if (!is_logged_in()) return null;
    $stmt = db()->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}
