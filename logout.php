<?php
/**
 * Adzo - Logout
 * Destroys the session and redirects to login.
 */
require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    flash('info', 'You have been logged out. See you soon!');
    logout();
}

redirect('login.php');
