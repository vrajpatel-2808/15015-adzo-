<?php
/**
 * Adzo - Login Page
 * Handles email/phone + password authentication against the DB.
 */
require_once __DIR__ . '/includes/auth.php';

// If already logged in, send them to their area
if (is_logged_in()) {
    redirect('dashboard.php');
}

$error = '';
$prefill = '';

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // The form has two fields (email/phone) toggled by tabs; pick whichever is filled
    $identifier = post('email') ?: post('phone');
    $password   = $_POST['password'] ?? '';
    $remember   = isset($_POST['remember']);

    $result = attempt_login($identifier, $password);

    if ($result['ok']) {
        // Redirect to next page or dashboard
        $next = get('next');
        if ($next && strpos($next, '/') === 0) {
            // Allow absolute-path redirects only
            redirect($next);
        }
        flash('success', 'Welcome back, ' . ($_SESSION['full_name'] ?? 'Adzo user') . '!');
        redirect('dashboard.php');
    } else {
        $error   = $result['error'];
        $prefill = $identifier;
    }
}

// Check for flash from logout
$flashMessages = get_flash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Log in to your Adzo account — manage your ad campaigns or check your worker earnings.">
    <meta name="keywords" content="Adzo, login, sign in, ad distribution account">
    <meta name="author" content="Adzo">
    <meta property="og:title" content="Log In — Adzo">
    <meta property="og:description" content="Access your Adzo account.">
    <meta property="og:type" content="website">
    <title>Log In — Adzo</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --white: #ffffff;
            --orange: #f97316;
            --orange-dark: #ea580c;
            --orange-darker: #c2410c;
            --orange-light: #fb923c;
            --orange-glow: #f97316;
            --amber: #f59e0b;
            --amber-light: #fbbf24;
            --black: #0a0a0a;
            --black-light: #1a1a1a;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-400: #9ca3af;
            --gray-500: #6b7280;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --gray-900: #111827;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Inter', sans-serif;
            color: var(--white);
            background: var(--black);
            overflow-x: hidden;
            line-height: 1.6;
        }

        /* ===== ANIMATED GRADIENT BACKGROUND ===== */
        .main-bg {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            z-index: -1;
            background: linear-gradient(135deg,
                #0a0a0a 0%, #1a0f05 15%, #1f1008 30%,
                #0d0a05 45%, #0a0a0a 60%, #1a0d03 75%, #0a0a0a 100%
            );
            background-size: 400% 400%;
            animation: gradientShift 20s ease infinite;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            25% { background-position: 100% 0%; }
            50% { background-position: 100% 100%; }
            75% { background-position: 0% 100%; }
            100% { background-position: 0% 50%; }
        }

        /* ===== ORBS ===== */
        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.15;
            pointer-events: none;
            animation: orbFloat 15s ease-in-out infinite;
        }
        .orb-1 { width: 500px; height: 500px; background: var(--orange); top: -100px; right: -100px; }
        .orb-2 { width: 400px; height: 400px; background: var(--orange-dark); bottom: 20%; left: -150px; animation-delay: -5s; }
        .orb-3 { width: 300px; height: 300px; background: var(--orange-light); top: 50%; right: 10%; animation-delay: -10s; }

        @keyframes orbFloat {
            0%, 100% { transform: translate(0, 0) scale(1); }
            25% { transform: translate(30px, -40px) scale(1.1); }
            50% { transform: translate(-20px, 20px) scale(0.95); }
            75% { transform: translate(40px, 30px) scale(1.05); }
        }

        /* ===== GRAIN ===== */
        .grain {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            z-index: -1;
            opacity: 0.03;
            pointer-events: none;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)'/%3E%3C/svg%3E");
        }

        #particles {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            z-index: -1;
            pointer-events: none;
        }

        /* ===== NAVIGATION ===== */
        .navbar {
            position: fixed;
            top: 0; left: 0;
            width: 100%;
            z-index: 1000;
            padding: 1.2rem 2rem;
            transition: all 0.4s ease;
            backdrop-filter: blur(0px);
        }
        .navbar.scrolled {
            background: rgba(10, 10, 10, 0.8);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(249, 115, 22, 0.1);
            padding: 0.8rem 2rem;
        }
        .nav-container {
            max-width: 1280px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .logo {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            text-decoration: none;
            color: var(--white);
        }
        .logo-icon {
            width: 40px; height: 40px;
            background: linear-gradient(135deg, var(--orange), var(--orange-dark));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 1.1rem;
            position: relative;
            overflow: hidden;
        }
        .logo-icon::after {
            content: '';
            position: absolute;
            top: -50%; left: -50%;
            width: 200%; height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.15), transparent);
            transform: rotate(45deg);
            animation: logoShine 3s ease-in-out infinite;
        }
        @keyframes logoShine {
            0%, 100% { transform: rotate(45deg) translateX(-100%); }
            50% { transform: rotate(45deg) translateX(100%); }
        }
        .logo-text {
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
            font-size: 1.4rem;
            letter-spacing: -0.02em;
        }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 2rem;
            list-style: none;
        }
        .nav-links a {
            color: var(--gray-400);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: color 0.3s ease;
            position: relative;
        }
        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -4px; left: 0;
            width: 0; height: 2px;
            background: linear-gradient(90deg, var(--orange), var(--amber));
            transition: width 0.3s ease;
            border-radius: 2px;
        }
        .nav-links a:hover { color: var(--white); }
        .nav-links a:hover::after { width: 100%; }
        .nav-buttons {
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }
        .btn-ghost {
            padding: 0.55rem 1.2rem;
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 10px;
            color: var(--white);
            font-size: 0.85rem;
            font-weight: 500;
            cursor: pointer;
            background: transparent;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        .btn-ghost:hover {
            border-color: var(--orange);
            background: rgba(249, 115, 22, 0.1);
            box-shadow: 0 0 20px rgba(249, 115, 22, 0.1);
        }
        .btn-primary {
            padding: 0.55rem 1.4rem;
            border: none;
            border-radius: 10px;
            color: var(--white);
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            background: linear-gradient(135deg, var(--orange), var(--orange-dark));
            transition: all 0.3s ease;
            text-decoration: none;
            position: relative;
            overflow: hidden;
        }
        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s ease;
        }
        .btn-primary:hover::before { left: 100%; }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(249, 115, 22, 0.35);
        }
        .btn-primary:active { transform: translateY(0); }

        .mobile-toggle {
            display: none;
            background: none;
            border: none;
            color: var(--white);
            cursor: pointer;
            padding: 8px;
        }
        .mobile-menu {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(10, 10, 10, 0.95);
            backdrop-filter: blur(20px);
            z-index: 999;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 2rem;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .mobile-menu.open { display: flex; opacity: 1; }
        .mobile-menu a {
            color: var(--white);
            text-decoration: none;
            font-size: 1.5rem;
            font-weight: 600;
            transition: color 0.3s ease;
        }
        .mobile-menu a:hover { color: var(--orange-light); }
        .mobile-close {
            position: absolute;
            top: 1.5rem; right: 1.5rem;
            background: none;
            border: none;
            color: var(--white);
            cursor: pointer;
        }

        /* ===== LOGIN SECTION ===== */
        .login-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 8rem 2rem 4rem;
            position: relative;
        }
        .login-wrapper {
            width: 100%;
            max-width: 460px;
            position: relative;
            z-index: 2;
        }
        .login-header {
            text-align: center;
            margin-bottom: 2.5rem;
            animation: fadeInUp 0.8s ease forwards;
            opacity: 0;
        }
        .login-header .logo-inline {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
            color: var(--white);
            margin-bottom: 1.5rem;
        }
        .login-header .logo-inline .logo-icon {
            width: 36px; height: 36px;
            font-size: 1rem;
            border-radius: 10px;
        }
        .login-header .logo-inline .logo-text {
            font-size: 1.2rem;
        }
        .login-header h1 {
            font-family: 'Manrope', sans-serif;
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: -0.03em;
            margin-bottom: 0.5rem;
        }
        .login-header p {
            font-size: 0.95rem;
            color: var(--gray-400);
        }
        .login-header p a {
            color: var(--orange-light);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }
        .login-header p a:hover { color: var(--amber-light); }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ===== FORM CARD ===== */
        .form-card {
            background: rgba(255,255,255,0.02);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 24px;
            padding: 2.5rem;
            position: relative;
            overflow: hidden;
            animation: fadeInUp 0.8s ease 0.15s forwards;
            opacity: 0;
        }
        .form-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--orange), var(--amber), var(--orange));
            background-size: 200% auto;
            animation: borderGlow 3s linear infinite;
        }
        @keyframes borderGlow {
            0% { background-position: 0% center; }
            100% { background-position: 200% center; }
        }
        .form-card-glow {
            position: absolute;
            width: 250px; height: 250px;
            border-radius: 50%;
            background: var(--orange);
            filter: blur(120px);
            opacity: 0.06;
            top: -80px; right: -80px;
            pointer-events: none;
        }

        /* ===== LOGIN TAB TOGGLE ===== */
        .login-tabs {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.4rem;
            padding: 4px;
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 14px;
            margin-bottom: 2rem;
            position: relative;
            z-index: 1;
        }
        .login-tab {
            padding: 0.65rem 1rem;
            border: none;
            border-radius: 11px;
            background: transparent;
            color: var(--gray-500);
            font-size: 0.85rem;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
        }
        .login-tab:hover {
            color: var(--gray-300);
        }
        .login-tab.active {
            background: linear-gradient(135deg, var(--orange), var(--orange-dark));
            color: var(--white);
            box-shadow: 0 4px 15px rgba(249, 115, 22, 0.3);
        }

        /* ===== FORM FIELDS ===== */
        .form-group {
            margin-bottom: 1.2rem;
            position: relative;
            z-index: 1;
        }
        .form-label {
            display: block;
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--gray-300);
            margin-bottom: 0.45rem;
        }
        .form-label .required { color: var(--orange); margin-left: 2px; }
        .input-wrapper { position: relative; }
        .input-wrapper .input-icon {
            position: absolute;
            left: 14px; top: 50%;
            transform: translateY(-50%);
            color: var(--gray-500);
            pointer-events: none;
            transition: color 0.3s ease;
        }
        .input-wrapper:focus-within .input-icon { color: var(--orange-light); }
        .form-input {
            width: 100%;
            padding: 0.8rem 1rem 0.8rem 2.7rem;
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 12px;
            background: rgba(255,255,255,0.03);
            color: var(--white);
            font-size: 0.9rem;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s ease;
            outline: none;
        }
        .form-input:focus {
            border-color: var(--orange);
            box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.1);
            background: rgba(255,255,255,0.04);
        }
        .form-input::placeholder { color: var(--gray-600); }
        .form-input.no-icon { padding-left: 1rem; }
        .form-input.has-toggle { padding-right: 2.8rem; }

        /* Password toggle */
        .password-toggle {
            position: absolute;
            right: 12px; top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--gray-500);
            cursor: pointer;
            padding: 4px;
            transition: color 0.3s ease;
        }
        .password-toggle:hover { color: var(--orange-light); }

        /* Error states */
        .form-input.error {
            border-color: #ef4444;
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
        }
        .field-error {
            font-size: 0.72rem;
            color: #ef4444;
            margin-top: 0.35rem;
            display: none;
            align-items: center;
            gap: 0.3rem;
        }
        .field-error.visible { display: flex; }

        /* ===== REMEMBER / FORGOT ROW ===== */
        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
            position: relative;
            z-index: 1;
        }
        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }
        .custom-checkbox {
            position: relative;
            width: 18px; height: 18px;
            flex-shrink: 0;
        }
        .custom-checkbox input {
            position: absolute;
            opacity: 0;
            width: 100%; height: 100%;
            cursor: pointer;
            z-index: 2;
        }
        .custom-checkbox .checkmark {
            width: 18px; height: 18px;
            border: 1.5px solid rgba(255,255,255,0.15);
            border-radius: 5px;
            background: rgba(255,255,255,0.03);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }
        .custom-checkbox input:checked ~ .checkmark {
            background: var(--orange);
            border-color: var(--orange);
        }
        .custom-checkbox input:checked ~ .checkmark svg {
            opacity: 1;
            transform: scale(1);
        }
        .custom-checkbox .checkmark svg {
            width: 11px; height: 11px;
            color: white;
            opacity: 0;
            transform: scale(0.5);
            transition: all 0.2s ease;
        }
        .custom-checkbox input:focus-visible ~ .checkmark {
            outline: 2px solid var(--orange);
            outline-offset: 2px;
        }
        .checkbox-text {
            font-size: 0.82rem;
            color: var(--gray-400);
        }
        .forgot-link {
            font-size: 0.82rem;
            color: var(--orange-light);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }
        .forgot-link:hover { color: var(--amber-light); }

        /* ===== SUBMIT ===== */
        .btn-submit {
            width: 100%;
            padding: 0.95rem 2rem;
            border: none;
            border-radius: 14px;
            color: var(--white);
            font-size: 0.95rem;
            font-weight: 700;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            background: linear-gradient(135deg, var(--orange), var(--orange-dark));
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            z-index: 1;
        }
        .btn-submit::before {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s ease;
        }
        .btn-submit:hover::before { left: 100%; }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 40px rgba(249, 115, 22, 0.35);
        }
        .btn-submit:active { transform: translateY(0); }
        .btn-submit:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none !important;
            box-shadow: none !important;
        }
        .btn-submit .spinner {
            display: none;
            width: 20px; height: 20px;
            border: 2.5px solid rgba(255,255,255,0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
        }
        .btn-submit.loading .spinner { display: block; }
        .btn-submit.loading .btn-text { display: none; }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* ===== DIVIDER ===== */
        .or-divider {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin: 1.5rem 0;
            position: relative;
            z-index: 1;
        }
        .or-divider::before,
        .or-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: rgba(255,255,255,0.06);
        }
        .or-divider span {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--gray-500);
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        /* ===== SOCIAL BUTTONS ===== */
        .social-buttons {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.8rem;
            position: relative;
            z-index: 1;
        }
        .btn-social {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
            padding: 0.75rem 1rem;
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 12px;
            background: rgba(255,255,255,0.02);
            color: var(--gray-300);
            font-size: 0.85rem;
            font-weight: 500;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .btn-social:hover {
            border-color: rgba(255,255,255,0.15);
            background: rgba(255,255,255,0.05);
            transform: translateY(-1px);
        }

        /* ===== TOAST ===== */
        .toast {
            position: fixed;
            bottom: 2rem;
            left: 50%;
            transform: translateX(-50%) translateY(100px);
            padding: 1rem 1.5rem;
            background: rgba(249, 115, 22, 0.15);
            border: 1px solid rgba(249, 115, 22, 0.3);
            backdrop-filter: blur(20px);
            border-radius: 14px;
            color: var(--white);
            font-size: 0.9rem;
            font-weight: 500;
            z-index: 2000;
            transition: transform 0.5s cubic-bezier(0.16, 1, 0.3, 1);
            display: flex;
            align-items: center;
            gap: 0.6rem;
            white-space: nowrap;
        }
        .toast.show { transform: translateX(-50%) translateY(0); }
        .toast.success { background: rgba(34, 197, 94, 0.15); border-color: rgba(34, 197, 94, 0.3); }
        .toast.error { background: rgba(239, 68, 68, 0.15); border-color: rgba(239, 68, 68, 0.3); }

        /* ===== PAGE LOADER ===== */
        .page-loader {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: var(--black);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: opacity 0.6s ease, visibility 0.6s ease;
        }
        .page-loader.hidden { opacity: 0; visibility: hidden; }
        .loader-spinner {
            width: 40px; height: 40px;
            border: 3px solid rgba(255,255,255,0.1);
            border-top-color: var(--orange);
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        /* ===== FORGOT PASSWORD MODAL ===== */
        .modal-overlay {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(8px);
            z-index: 2000;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .modal-overlay.open {
            display: flex;
            opacity: 1;
        }
        .modal-card {
            width: 100%;
            max-width: 420px;
            background: rgba(20, 20, 20, 0.98);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 24px;
            padding: 2.5rem;
            position: relative;
            overflow: hidden;
            transform: scale(0.95) translateY(20px);
            transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .modal-overlay.open .modal-card {
            transform: scale(1) translateY(0);
        }
        .modal-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--orange), var(--amber), var(--orange));
            background-size: 200% auto;
            animation: borderGlow 3s linear infinite;
        }
        .modal-close {
            position: absolute;
            top: 1rem; right: 1rem;
            background: none;
            border: none;
            color: var(--gray-500);
            cursor: pointer;
            padding: 4px;
            transition: color 0.3s ease;
        }
        .modal-close:hover { color: var(--white); }
        .modal-icon {
            width: 56px; height: 56px;
            border-radius: 16px;
            background: linear-gradient(135deg, rgba(249,115,22,0.15), rgba(245,158,11,0.1));
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--orange-light);
            margin-bottom: 1.5rem;
        }
        .modal-title {
            font-family: 'Manrope', sans-serif;
            font-size: 1.3rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            letter-spacing: -0.02em;
        }
        .modal-desc {
            font-size: 0.88rem;
            color: var(--gray-400);
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }
        .modal-success {
            display: none;
            text-align: center;
            padding: 1rem 0;
        }
        .modal-success.visible { display: block; }
        .modal-success-icon {
            width: 56px; height: 56px;
            border-radius: 50%;
            background: rgba(34, 197, 94, 0.12);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #22c55e;
            margin: 0 auto 1rem;
        }
        .modal-success h3 {
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
            font-size: 1.1rem;
            margin-bottom: 0.4rem;
        }
        .modal-success p {
            font-size: 0.85rem;
            color: var(--gray-400);
            line-height: 1.6;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .nav-links, .nav-buttons { display: none; }
            .mobile-toggle { display: block; }
            .login-section { padding: 7rem 1.2rem 3rem; }
            .form-card { padding: 1.8rem; border-radius: 20px; }
            .social-buttons { grid-template-columns: 1fr; }
            .login-header h1 { font-size: 1.7rem; }
            .form-options { flex-direction: column; gap: 0.8rem; align-items: flex-start; }
        }
        @media (max-width: 400px) {
            .form-card { padding: 1.4rem; }
        }
    </style>
</head>
<body>

    <!-- Page Loader -->
    <div class="page-loader" id="pageLoader">
        <div class="loader-spinner"></div>
    </div>

    <!-- Animated Background -->
    <div class="main-bg"></div>
    <div class="grain"></div>
    <canvas id="particles"></canvas>

    <!-- Floating Orbs -->
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>

    <!-- Navigation -->
    <nav class="navbar" id="navbar">
        <div class="nav-container">
            <a href="index.php" class="logo">
                <div class="logo-icon">A</div>
                <span class="logo-text">Adzo</span>
            </a>
            <ul class="nav-links">
                <li><a href="index.php#how-it-works">How It Works</a></li>
                <li><a href="index.php#features">Features</a></li>
                <li><a href="index.php#calculator">Calculator</a></li>
                <li><a href="index.php#faq">FAQ</a></li>
            </ul>
            <div class="nav-buttons">
                <a href="login.php" class="btn-ghost">Log In</a>
                <a href="register.php" class="btn-primary">Get Started</a>
            </div>
            <button class="mobile-toggle" onclick="toggleMobileMenu()" aria-label="Open menu">
                <i data-lucide="menu" style="width:24px;height:24px;"></i>
            </button>
        </div>
    </nav>

    <!-- Mobile Menu -->
    <div class="mobile-menu" id="mobileMenu">
        <button class="mobile-close" onclick="toggleMobileMenu()" aria-label="Close menu">
            <i data-lucide="x" style="width:28px;height:28px;"></i>
        </button>
        <a href="index.php#how-it-works" onclick="toggleMobileMenu()">How It Works</a>
        <a href="index.php#features" onclick="toggleMobileMenu()">Features</a>
        <a href="index.php#calculator" onclick="toggleMobileMenu()">Calculator</a>
        <a href="index.php#faq" onclick="toggleMobileMenu()">FAQ</a>
        <a href="register.php" onclick="toggleMobileMenu()" style="color:var(--orange-light);">Sign Up</a>
    </div>

    <!-- Login Section -->
    <section class="login-section">
        <div class="login-wrapper">
            <!-- Header -->
            <div class="login-header">
                <a href="index.php" class="logo-inline">
                    <div class="logo-icon">A</div>
                    <span class="logo-text">Adzo</span>
                </a>
                <h1>Welcome back</h1>
                <p>Don't have an account? <a href="register.php">Create one</a></p>
            </div>

            <!-- Form Card -->
            <div class="form-card">
                <div class="form-card-glow"></div>

                <!-- Tab Toggle: Email / Phone -->
                <div class="login-tabs">
                    <button type="button" class="login-tab active" data-tab="email" onclick="switchTab('email')">
                        <i data-lucide="mail" style="width:16px;height:16px;"></i>
                        Email
                    </button>
                    <button type="button" class="login-tab" data-tab="phone" onclick="switchTab('phone')">
                        <i data-lucide="phone" style="width:16px;height:16px;"></i>
                        Phone
                    </button>
                </div>

                <form id="loginForm" method="POST" action="login.php" novalidate>
                    <?php if (!empty($error)): ?>
                        <div style="background:rgba(239,68,68,0.12);border:1px solid rgba(239,68,68,0.3);border-radius:12px;padding:0.85rem 1rem;margin-bottom:1.2rem;display:flex;align-items:center;gap:0.6rem;color:#fca5a5;font-size:0.85rem;font-weight:500;">
                            <i data-lucide="alert-triangle" style="width:18px;height:18px;flex-shrink:0;"></i>
                            <span><?php echo e($error); ?></span>
                        </div>
                    <?php endif; ?>
                    <?php foreach ($flashMessages as $fm): ?>
                        <div style="background:rgba(34,197,94,0.12);border:1px solid rgba(34,197,94,0.3);border-radius:12px;padding:0.85rem 1rem;margin-bottom:1.2rem;display:flex;align-items:center;gap:0.6rem;color:#86efac;font-size:0.85rem;font-weight:500;">
                            <i data-lucide="check-circle" style="width:18px;height:18px;flex-shrink:0;"></i>
                            <span><?php echo e($fm['message']); ?></span>
                        </div>
                    <?php endforeach; ?>
                    <!-- Email Tab Fields -->
                    <div id="emailFields">
                        <div class="form-group">
                            <label class="form-label">Email Address <span class="required">*</span></label>
                            <div class="input-wrapper">
                                <i data-lucide="mail" class="input-icon" style="width:18px;height:18px;"></i>
                                <input type="email" class="form-input" id="loginEmail" name="email" placeholder="you@example.com" autocomplete="email" value="<?php echo e($prefill); ?>">
                            </div>
                            <div class="field-error" id="loginEmailError">
                                <i data-lucide="alert-circle" style="width:13px;height:13px;"></i>
                                <span>Enter a valid email address</span>
                            </div>
                        </div>
                    </div>

                    <!-- Phone Tab Fields -->
                    <div id="phoneFields" style="display:none;">
                        <div class="form-group">
                            <label class="form-label">Phone Number <span class="required">*</span></label>
                            <div class="input-wrapper">
                                <i data-lucide="phone" class="input-icon" style="width:18px;height:18px;"></i>
                                <input type="tel" class="form-input" id="loginPhone" name="phone" placeholder="9876543210" maxlength="10" autocomplete="tel" value="<?php echo e($prefill); ?>">
                            </div>
                            <div class="field-error" id="loginPhoneError">
                                <i data-lucide="alert-circle" style="width:13px;height:13px;"></i>
                                <span>Enter a valid 10-digit number</span>
                            </div>
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <label class="form-label">Password <span class="required">*</span></label>
                        <div class="input-wrapper">
                            <i data-lucide="lock" class="input-icon" style="width:18px;height:18px;"></i>
                            <input type="password" class="form-input has-toggle" id="loginPassword" name="password" placeholder="Enter your password" autocomplete="current-password">
                            <button type="button" class="password-toggle" onclick="togglePassword('loginPassword', this)" aria-label="Toggle password visibility">
                                <i data-lucide="eye" style="width:18px;height:18px;"></i>
                            </button>
                        </div>
                        <div class="field-error" id="loginPasswordError">
                            <i data-lucide="alert-circle" style="width:13px;height:13px;"></i>
                            <span>Password is required</span>
                        </div>
                    </div>

                    <!-- Remember Me / Forgot Password -->
                    <div class="form-options">
                        <div class="checkbox-group">
                            <div class="custom-checkbox">
                                <input type="checkbox" id="rememberMe" name="remember" value="1">
                                <div class="checkmark">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                </div>
                            </div>
                            <span class="checkbox-text">Remember me</span>
                        </div>
                        <a href="#" class="forgot-link" onclick="openForgotModal(); return false;">Forgot password?</a>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="btn-submit" id="submitBtn">
                        <span class="btn-text">Log In</span>
                        <div class="spinner"></div>
                    </button>
                </form>

                <!-- Social Divider -->
                <div class="or-divider">
                    <span>or continue with</span>
                </div>

                <!-- Social Buttons -->
                <div class="social-buttons">
                    <button type="button" class="btn-social" onclick="showToast('Google login coming soon!')">
                        <svg width="18" height="18" viewBox="0 0 24 24"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 0 1-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z" fill="#4285F4"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/></svg>
                        Google
                    </button>
                    <button type="button" class="btn-social" onclick="showToast('Phone OTP login coming soon!')">
                        <i data-lucide="smartphone" style="width:18px;height:18px;"></i>
                        Phone OTP
                    </button>
                </div>

                <!-- Demo Credentials Hint -->
                <div style="margin-top:1.5rem;padding:1rem 1.2rem;background:rgba(249,115,22,0.06);border:1px dashed rgba(249,115,22,0.25);border-radius:12px;font-size:0.78rem;color:var(--gray-400);line-height:1.7;">
                    <div style="display:flex;align-items:center;gap:0.4rem;color:var(--orange-light);font-weight:700;margin-bottom:0.4rem;font-size:0.72rem;text-transform:uppercase;letter-spacing:0.06em;">
                        <i data-lucide="info" style="width:14px;height:14px;"></i>
                        <span>Demo Credentials</span>
                    </div>
                    <div><strong style="color:var(--gray-300);">Business:</strong> business@adzo.com / password123</div>
                    <div><strong style="color:var(--gray-300);">Worker:</strong> ramesh@adzo.com / worker123</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Forgot Password Modal -->
    <div class="modal-overlay" id="forgotModal">
        <div class="modal-card">
            <button class="modal-close" onclick="closeForgotModal()" aria-label="Close">
                <i data-lucide="x" style="width:22px;height:22px;"></i>
            </button>

            <!-- Form state -->
            <div id="forgotFormState">
                <div class="modal-icon">
                    <i data-lucide="key-round" style="width:26px;height:26px;"></i>
                </div>
                <div class="modal-title">Reset your password</div>
                <div class="modal-desc">Enter your email address and we'll send you a link to reset your password.</div>
                <div class="form-group">
                    <label class="form-label">Email Address <span class="required">*</span></label>
                    <div class="input-wrapper">
                        <i data-lucide="mail" class="input-icon" style="width:18px;height:18px;"></i>
                        <input type="email" class="form-input" id="forgotEmail" placeholder="you@example.com">
                    </div>
                    <div class="field-error" id="forgotEmailError">
                        <i data-lucide="alert-circle" style="width:13px;height:13px;"></i>
                        <span>Enter a valid email address</span>
                    </div>
                </div>
                <button type="button" class="btn-submit" id="forgotSubmitBtn" onclick="handleForgotSubmit()">
                    <span class="btn-text">Send Reset Link</span>
                    <div class="spinner"></div>
                </button>
            </div>

            <!-- Success state -->
            <div class="modal-success" id="forgotSuccessState">
                <div class="modal-success-icon">
                    <i data-lucide="check" style="width:26px;height:26px;"></i>
                </div>
                <h3>Check your email</h3>
                <p>We've sent a password reset link to your email address. It may take a minute to arrive.</p>
                <button type="button" class="btn-submit" style="margin-top:1.5rem;" onclick="closeForgotModal()">
                    <span class="btn-text">Back to Login</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Toast -->
    <div class="toast" id="toast">
        <i data-lucide="info" style="width:18px;height:18px;flex-shrink:0;"></i>
        <span id="toastMessage">Message</span>
    </div>

    <script>
        // ===== PAGE LOADER =====
        window.addEventListener('load', () => {
            setTimeout(() => {
                document.getElementById('pageLoader').classList.add('hidden');
            }, 400);
        });

        // ===== INITIALIZE LUCIDE =====
        lucide.createIcons();

        // ===== NAVBAR SCROLL =====
        window.addEventListener('scroll', () => {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // ===== MOBILE MENU =====
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('open');
            document.body.style.overflow = menu.classList.contains('open') ? 'hidden' : '';
        }

        // ===== TOAST =====
        let toastTimeout;
        function showToast(message, type = 'info') {
            const toast = document.getElementById('toast');
            const toastMsg = document.getElementById('toastMessage');
            toastMsg.textContent = message;
            toast.className = 'toast ' + type;
            clearTimeout(toastTimeout);
            requestAnimationFrame(() => {
                toast.classList.add('show');
            });
            toastTimeout = setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
            lucide.createIcons();
        }

        // ===== TAB SWITCHING =====
        let activeTab = 'email';

        function switchTab(tab) {
            activeTab = tab;
            clearAllErrors();

            document.querySelectorAll('.login-tab').forEach(t => t.classList.remove('active'));
            document.querySelector(`.login-tab[data-tab="${tab}"]`).classList.add('active');

            if (tab === 'email') {
                document.getElementById('emailFields').style.display = 'block';
                document.getElementById('phoneFields').style.display = 'none';
            } else {
                document.getElementById('emailFields').style.display = 'none';
                document.getElementById('phoneFields').style.display = 'block';
            }
        }
    </script>
    <script src="assets/js/script.js"></script>
</body>
</html>