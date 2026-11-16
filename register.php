<?php
/**
 * Adzo - Register Page
 * Creates business or worker accounts in the DB.
 */
require_once __DIR__ . '/includes/auth.php';

// If already logged in, send them away
if (is_logged_in()) {
    redirect('dashboard.php');
}

// Pre-select role from query string (?role=business|worker)
$preRole = ($_GET['role'] ?? '') === 'worker' ? 'worker' : 'business';

$error = '';
$old   = [
    'role'           => $preRole,
    'business_name'  => '',
    'business_type'  => '',
    'business_city'  => '',
    'worker_city'    => '',
    'worker_age'     => '',
    'worker_areas'   => '',
    'id_proof'       => '',
    'full_name'      => '',
    'phone'          => '',
    'email'          => '',
];

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Capture old input for re-population
    foreach ($old as $k => $v) {
        if ($k !== 'role') $old[$k] = post($k);
    }
    $old['role'] = post('role', 'business');

    $data = [
        'role'           => post('role', 'business'),
        'full_name'      => post('full_name'),
        'phone'          => preg_replace('/[^0-9]/', '', post('phone')),
        'email'          => post('email'),
        'password'       => $_POST['password'] ?? '',
        'business_name'  => post('business_name'),
        'business_type'  => post('business_type'),
        'business_city'  => post('business_city'),
        'worker_city'    => post('worker_city'),
        'worker_age'     => post('worker_age'),
        'worker_areas'   => post('worker_areas'),
        'id_proof'       => post('id_proof'),
    ];

    $result = register_user($data);

    if ($result['ok']) {
        flash('success', 'Account created successfully! Welcome to Adzo.');
        redirect('dashboard.php');
    } else {
        $error = $result['error'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Create your Adzo account — join as a business to distribute ads or as a worker to earn by delivering pamphlets.">
    <meta name="keywords" content="Adzo, register, sign up, business account, worker account, pamphlet distribution">
    <meta name="author" content="Adzo">
    <meta property="og:title" content="Register — Adzo">
    <meta property="og:description" content="Join Adzo today. Sign up as a business or worker.">
    <meta property="og:type" content="website">
    <title>Register — Adzo</title>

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

        html {
            scroll-behavior: smooth;
        }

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
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background: linear-gradient(135deg,
                #0a0a0a 0%,
                #1a0f05 15%,
                #1f1008 30%,
                #0d0a05 45%,
                #0a0a0a 60%,
                #1a0d03 75%,
                #0a0a0a 100%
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

        /* ===== FLOATING ORB DECORATIONS ===== */
        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.15;
            pointer-events: none;
            animation: orbFloat 15s ease-in-out infinite;
        }

        .orb-1 {
            width: 500px;
            height: 500px;
            background: var(--orange);
            top: -100px;
            right: -100px;
            animation-delay: 0s;
        }

        .orb-2 {
            width: 400px;
            height: 400px;
            background: var(--orange-dark);
            bottom: 20%;
            left: -150px;
            animation-delay: -5s;
        }

        .orb-3 {
            width: 300px;
            height: 300px;
            background: var(--orange-light);
            top: 50%;
            right: 10%;
            animation-delay: -10s;
        }

        @keyframes orbFloat {
            0%, 100% { transform: translate(0, 0) scale(1); }
            25% { transform: translate(30px, -40px) scale(1.1); }
            50% { transform: translate(-20px, 20px) scale(0.95); }
            75% { transform: translate(40px, 30px) scale(1.05); }
        }

        /* ===== GRAIN OVERLAY ===== */
        .grain {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            opacity: 0.03;
            pointer-events: none;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)'/%3E%3C/svg%3E");
        }

        /* ===== PARTICLES CANVAS ===== */
        #particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            pointer-events: none;
        }

        /* ===== NAVIGATION ===== */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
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
            width: 40px;
            height: 40px;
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
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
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
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--orange), var(--amber));
            transition: width 0.3s ease;
            border-radius: 2px;
        }

        .nav-links a:hover {
            color: var(--white);
        }

        .nav-links a:hover::after {
            width: 100%;
        }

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
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s ease;
        }

        .btn-primary:hover::before {
            left: 100%;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(249, 115, 22, 0.35);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        /* Mobile menu */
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
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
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

        .mobile-menu.open {
            display: flex;
            opacity: 1;
        }

        .mobile-menu a {
            color: var(--white);
            text-decoration: none;
            font-size: 1.5rem;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .mobile-menu a:hover {
            color: var(--orange-light);
        }

        .mobile-close {
            position: absolute;
            top: 1.5rem;
            right: 1.5rem;
            background: none;
            border: none;
            color: var(--white);
            cursor: pointer;
        }

        /* ===== REGISTER SECTION ===== */
        .register-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 8rem 2rem 4rem;
            position: relative;
        }

        .register-wrapper {
            width: 100%;
            max-width: 560px;
            position: relative;
            z-index: 2;
        }

        .register-header {
            text-align: center;
            margin-bottom: 2.5rem;
            animation: fadeInUp 0.8s ease forwards;
            opacity: 0;
        }

        .register-header .logo-inline {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
            color: var(--white);
            margin-bottom: 1.5rem;
        }

        .register-header .logo-inline .logo-icon {
            width: 36px;
            height: 36px;
            font-size: 1rem;
            border-radius: 10px;
        }

        .register-header .logo-inline .logo-text {
            font-size: 1.2rem;
        }

        .register-header h1 {
            font-family: 'Manrope', sans-serif;
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: -0.03em;
            margin-bottom: 0.5rem;
        }

        .register-header p {
            font-size: 0.95rem;
            color: var(--gray-400);
        }

        .register-header p a {
            color: var(--orange-light);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .register-header p a:hover {
            color: var(--amber-light);
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-20px); }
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
            top: 0;
            left: 0;
            right: 0;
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
            width: 250px;
            height: 250px;
            border-radius: 50%;
            background: var(--orange);
            filter: blur(120px);
            opacity: 0.06;
            top: -80px;
            right: -80px;
            pointer-events: none;
        }

        /* ===== ROLE SELECTOR ===== */
        .role-selector {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.8rem;
            margin-bottom: 2rem;
            position: relative;
            z-index: 1;
        }

        .role-option {
            position: relative;
            cursor: pointer;
        }

        .role-option input[type="radio"] {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }

        .role-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.6rem;
            padding: 1.4rem 1rem;
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 16px;
            background: rgba(255,255,255,0.02);
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            text-align: center;
        }

        .role-label:hover {
            border-color: rgba(249, 115, 22, 0.2);
            background: rgba(249, 115, 22, 0.04);
        }

        .role-option input:checked + .role-label {
            border-color: var(--orange);
            background: linear-gradient(135deg, rgba(249,115,22,0.1), rgba(245,158,11,0.05));
            box-shadow: 0 0 30px rgba(249, 115, 22, 0.1), inset 0 0 30px rgba(249, 115, 22, 0.03);
        }

        .role-option input:focus-visible + .role-label {
            outline: 2px solid var(--orange);
            outline-offset: 2px;
        }

        .role-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .role-option input:checked + .role-label .role-icon {
            transform: scale(1.1);
        }

        .role-icon.business {
            background: rgba(249, 115, 22, 0.1);
            color: var(--orange-light);
        }

        .role-option input:checked + .role-label .role-icon.business {
            background: rgba(249, 115, 22, 0.2);
        }

        .role-icon.worker {
            background: rgba(245, 158, 11, 0.1);
            color: var(--amber-light);
        }

        .role-option input:checked + .role-label .role-icon.worker {
            background: rgba(245, 158, 11, 0.2);
        }

        .role-name {
            font-weight: 700;
            font-size: 0.95rem;
        }

        .role-desc {
            font-size: 0.72rem;
            color: var(--gray-500);
            line-height: 1.4;
        }

        .role-check {
            position: absolute;
            top: 10px;
            right: 10px;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            border: 2px solid rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            opacity: 0;
            transform: scale(0.5);
        }

        .role-option input:checked ~ .role-check {
            opacity: 1;
            transform: scale(1);
            border-color: var(--orange);
            background: var(--orange);
        }

        /* ===== FORM FIELDS ===== */
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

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
            letter-spacing: 0.01em;
        }

        .form-label .required {
            color: var(--orange);
            margin-left: 2px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray-500);
            pointer-events: none;
            transition: color 0.3s ease;
        }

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

        .form-input:focus ~ .input-icon,
        .form-input:focus + .input-icon {
            color: var(--orange-light);
        }

        .input-wrapper:focus-within .input-icon {
            color: var(--orange-light);
        }

        .form-input::placeholder {
            color: var(--gray-600);
        }

        .form-input.no-icon {
            padding-left: 1rem;
        }

        select.form-input {
            cursor: pointer;
            appearance: none;
            padding-right: 2.5rem;
        }

        .select-wrapper {
            position: relative;
        }

        .select-wrapper::after {
            content: '';
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            width: 0;
            height: 0;
            border-left: 5px solid transparent;
            border-right: 5px solid transparent;
            border-top: 5px solid var(--gray-500);
            pointer-events: none;
            transition: border-color 0.3s ease;
        }

        .select-wrapper:focus-within::after {
            border-top-color: var(--orange-light);
        }

        textarea.form-input {
            min-height: 80px;
            resize: vertical;
            padding-left: 1rem;
        }

        /* Password toggle */
        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--gray-500);
            cursor: pointer;
            padding: 4px;
            transition: color 0.3s ease;
        }

        .password-toggle:hover {
            color: var(--orange-light);
        }

        .form-input.has-toggle {
            padding-right: 2.8rem;
        }

        /* Password strength */
        .password-strength {
            display: flex;
            gap: 4px;
            margin-top: 0.5rem;
        }

        .strength-bar {
            flex: 1;
            height: 3px;
            border-radius: 3px;
            background: rgba(255,255,255,0.06);
            transition: background 0.3s ease;
        }

        .strength-bar.active.weak { background: #ef4444; }
        .strength-bar.active.medium { background: var(--amber); }
        .strength-bar.active.strong { background: #22c55e; }

        .strength-text {
            font-size: 0.7rem;
            margin-top: 0.3rem;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .strength-text.weak { color: #ef4444; }
        .strength-text.medium { color: var(--amber); }
        .strength-text.strong { color: #22c55e; }

        /* ===== DYNAMIC FIELDS ===== */
        .dynamic-fields {
            overflow: hidden;
            transition: max-height 0.5s cubic-bezier(0.16, 1, 0.3, 1),
                        opacity 0.4s ease;
            max-height: 0;
            opacity: 0;
        }

        .dynamic-fields.visible {
            max-height: 600px;
            opacity: 1;
        }

        .field-divider {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            margin: 0.5rem 0 1.2rem;
            position: relative;
            z-index: 1;
        }

        .field-divider::before,
        .field-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: rgba(255,255,255,0.06);
        }

        .field-divider span {
            font-size: 0.72rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--gray-500);
            white-space: nowrap;
        }

        /* ===== CHECKBOX ===== */
        .checkbox-group {
            display: flex;
            align-items: flex-start;
            gap: 0.7rem;
            margin: 1.5rem 0 1.8rem;
            position: relative;
            z-index: 1;
        }

        .custom-checkbox {
            position: relative;
            width: 20px;
            height: 20px;
            flex-shrink: 0;
            margin-top: 1px;
        }

        .custom-checkbox input {
            position: absolute;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
            z-index: 2;
        }

        .custom-checkbox .checkmark {
            width: 20px;
            height: 20px;
            border: 1.5px solid rgba(255,255,255,0.15);
            border-radius: 6px;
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
            width: 12px;
            height: 12px;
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
            line-height: 1.5;
        }

        .checkbox-text a {
            color: var(--orange-light);
            text-decoration: none;
            font-weight: 600;
        }

        .checkbox-text a:hover {
            color: var(--amber-light);
            text-decoration: underline;
        }

        /* ===== SUBMIT BUTTON ===== */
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
            position: relative;
            z-index: 1;
        }

        .btn-submit::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s ease;
        }

        .btn-submit:hover::before {
            left: 100%;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 40px rgba(249, 115, 22, 0.35);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .btn-submit:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none !important;
            box-shadow: none !important;
        }

        .btn-submit .spinner {
            display: none;
            width: 20px;
            height: 20px;
            border: 2.5px solid rgba(255,255,255,0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
        }

        .btn-submit.loading .spinner {
            display: block;
        }

        .btn-submit.loading .btn-text {
            display: none;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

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

        .toast.show {
            transform: translateX(-50%) translateY(0);
        }

        .toast.success {
            background: rgba(34, 197, 94, 0.15);
            border-color: rgba(34, 197, 94, 0.3);
        }

        .toast.error {
            background: rgba(239, 68, 68, 0.15);
            border-color: rgba(239, 68, 68, 0.3);
        }

        /* ===== PAGE LOADER ===== */
        .page-loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--black);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: opacity 0.6s ease, visibility 0.6s ease;
        }

        .page-loader.hidden {
            opacity: 0;
            visibility: hidden;
        }

        .loader-spinner {
            width: 40px;
            height: 40px;
            border: 3px solid rgba(255,255,255,0.1);
            border-top-color: var(--orange);
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        /* ===== ERROR STATES ===== */
        .form-input.error {
            border-color: #ef4444;
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
        }

        .form-input.success {
            border-color: #22c55e;
        }

        .field-error {
            font-size: 0.72rem;
            color: #ef4444;
            margin-top: 0.35rem;
            display: none;
            align-items: center;
            gap: 0.3rem;
        }

        .field-error.visible {
            display: flex;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .nav-links, .nav-buttons {
                display: none;
            }

            .mobile-toggle {
                display: block;
            }

            .register-section {
                padding: 7rem 1.2rem 3rem;
            }

            .form-card {
                padding: 1.8rem;
                border-radius: 20px;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .role-label {
                padding: 1.1rem 0.8rem;
            }

            .role-icon {
                width: 42px;
                height: 42px;
            }

            .social-buttons {
                grid-template-columns: 1fr;
            }

            .register-header h1 {
                font-size: 1.7rem;
            }
        }

        @media (max-width: 400px) {
            .form-card {
                padding: 1.4rem;
            }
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
        <a href="login.php" onclick="toggleMobileMenu()">Log In</a>
        <a href="register.php" class="btn-primary btn-large" onclick="toggleMobileMenu()" style="text-align:center;padding:1rem 2.5rem;font-size:1rem;border-radius:14px;">Get Started</a>
    </div>

    <!-- Register Section -->
    <section class="register-section">
        <div class="register-wrapper">
            <!-- Header -->
            <div class="register-header">
                <a href="index.php" class="logo-inline">
                    <div class="logo-icon">A</div>
                    <span class="logo-text">Adzo</span>
                </a>
                <h1>Create your account</h1>
                <p>Already have an account? <a href="login.php">Log in</a></p>
            </div>

            <!-- Form Card -->
            <div class="form-card">
                <div class="form-card-glow"></div>

                <form id="registerForm" method="POST" action="register.php" novalidate>
                    <?php if (!empty($error)): ?>
                        <div style="background:rgba(239,68,68,0.12);border:1px solid rgba(239,68,68,0.3);border-radius:12px;padding:0.85rem 1rem;margin-bottom:1.2rem;display:flex;align-items:center;gap:0.6rem;color:#fca5a5;font-size:0.85rem;font-weight:500;position:relative;z-index:1;">
                            <i data-lucide="alert-triangle" style="width:18px;height:18px;flex-shrink:0;"></i>
                            <span><?php echo e($error); ?></span>
                        </div>
                    <?php endif; ?>
                    <!-- Role Selector -->
                    <div class="role-selector">
                        <label class="role-option">
                            <input type="radio" name="role" value="business" <?php echo $preRole === 'business' ? 'checked' : ''; ?>>
                            <div class="role-label">
                                <div class="role-icon business">
                                    <i data-lucide="briefcase" style="width:22px;height:22px;"></i>
                                </div>
                                <div class="role-name">Business</div>
                                <div class="role-desc">I want to distribute ads</div>
                            </div>
                            <div class="role-check">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </div>
                        </label>
                        <label class="role-option">
                            <input type="radio" name="role" value="worker" <?php echo $preRole === 'worker' ? 'checked' : ''; ?>>
                            <div class="role-label">
                                <div class="role-icon worker">
                                    <i data-lucide="hard-hat" style="width:22px;height:22px;"></i>
                                </div>
                                <div class="role-name">Worker</div>
                                <div class="role-desc">I want to earn by delivering</div>
                            </div>
                            <div class="role-check">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </div>
                        </label>
                    </div>

                    <!-- Business Fields -->
                    <div class="dynamic-fields <?php echo $preRole === 'business' ? 'visible' : ''; ?>" id="businessFields">
                        <div class="field-divider">
                            <span>Business Details</span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Business Name <span class="required">*</span></label>
                            <div class="input-wrapper">
                                <i data-lucide="building-2" class="input-icon" style="width:18px;height:18px;"></i>
                                <input type="text" class="form-input" id="businessName" name="business_name" placeholder="e.g. Sharma Electronics" autocomplete="organization" value="<?php echo e($old['business_name']); ?>">
                            </div>
                            <div class="field-error" id="businessNameError">
                                <i data-lucide="alert-circle" style="width:13px;height:13px;"></i>
                                <span>Business name is required</span>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Business Type <span class="required">*</span></label>
                                <div class="input-wrapper select-wrapper">
                                    <i data-lucide="tag" class="input-icon" style="width:18px;height:18px;"></i>
                                    <select class="form-input" id="businessType" name="business_type">
                                        <option value="" disabled selected>Select type</option>
                                        <option value="retail" <?php echo $old['business_type']==='retail'?'selected':''; ?>>Retail Shop</option>
                                        <option value="restaurant" <?php echo $old['business_type']==='restaurant'?'selected':''; ?>>Restaurant / Cafe</option>
                                        <option value="healthcare" <?php echo $old['business_type']==='healthcare'?'selected':''; ?>>Healthcare / Clinic</option>
                                        <option value="education" <?php echo $old['business_type']==='education'?'selected':''; ?>>Education / Coaching</option>
                                        <option value="realestate" <?php echo $old['business_type']==='realestate'?'selected':''; ?>>Real Estate</option>
                                        <option value="services" <?php echo $old['business_type']==='services'?'selected':''; ?>>Professional Services</option>
                                        <option value="event" <?php echo $old['business_type']==='event'?'selected':''; ?>>Event / Wedding</option>
                                        <option value="other" <?php echo $old['business_type']==='other'?'selected':''; ?>>Other</option>
                                    </select>
                                </div>
                                <div class="field-error" id="businessTypeError">
                                    <i data-lucide="alert-circle" style="width:13px;height:13px;"></i>
                                    <span>Please select a type</span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">City <span class="required">*</span></label>
                                <div class="input-wrapper">
                                    <i data-lucide="map-pin" class="input-icon" style="width:18px;height:18px;"></i>
                                    <input type="text" class="form-input" id="businessCity" name="business_city" placeholder="e.g. Jaipur" autocomplete="address-level2" value="<?php echo e($old['business_city']); ?>">
                                </div>
                                <div class="field-error" id="businessCityError">
                                    <i data-lucide="alert-circle" style="width:13px;height:13px;"></i>
                                    <span>City is required</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Worker Fields -->
                    <div class="dynamic-fields <?php echo $preRole === 'worker' ? 'visible' : ''; ?>" id="workerFields">
                        <div class="field-divider">
                            <span>Worker Details</span>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Your City <span class="required">*</span></label>
                                <div class="input-wrapper">
                                    <i data-lucide="map-pin" class="input-icon" style="width:18px;height:18px;"></i>
                                    <input type="text" class="form-input" id="workerCity" name="worker_city" placeholder="e.g. Jaipur" autocomplete="address-level2" value="<?php echo e($old['worker_city']); ?>">
                                </div>
                                <div class="field-error" id="workerCityError">
                                    <i data-lucide="alert-circle" style="width:13px;height:13px;"></i>
                                    <span>City is required</span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Age <span class="required">*</span></label>
                                <div class="input-wrapper">
                                    <i data-lucide="calendar" class="input-icon" style="width:18px;height:18px;"></i>
                                    <input type="number" class="form-input" id="workerAge" name="worker_age" placeholder="e.g. 22" min="16" max="70" value="<?php echo e($old['worker_age']); ?>">
                                </div>
                                <div class="field-error" id="workerAgeError">
                                    <i data-lucide="alert-circle" style="width:13px;height:13px;"></i>
                                    <span>Must be 16–70 years</span>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Preferred Areas to Work</label>
                            <div class="input-wrapper">
                                <i data-lucide="route" class="input-icon" style="width:18px;height:18px;"></i>
                                <input type="text" class="form-input" id="workerAreas" name="worker_areas" placeholder="e.g. Vaishali Nagar, Malviya Nagar, Mansarovar" value="<?php echo e($old['worker_areas']); ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">ID Proof Type <span class="required">*</span></label>
                            <div class="input-wrapper select-wrapper">
                                <i data-lucide="id-card" class="input-icon" style="width:18px;height:18px;"></i>
                                <select class="form-input" id="idProof" name="id_proof">
                                    <option value="" disabled selected>Select ID type</option>
                                    <option value="aadhaar" <?php echo $old['id_proof']==='aadhaar'?'selected':''; ?>>Aadhaar Card</option>
                                    <option value="pan" <?php echo $old['id_proof']==='pan'?'selected':''; ?>>PAN Card</option>
                                    <option value="voter" <?php echo $old['id_proof']==='voter'?'selected':''; ?>>Voter ID</option>
                                    <option value="driving" <?php echo $old['id_proof']==='driving'?'selected':''; ?>>Driving License</option>
                                    <option value="passport" <?php echo $old['id_proof']==='passport'?'selected':''; ?>>Passport</option>
                                </select>
                            </div>
                            <div class="field-error" id="idProofError">
                                <i data-lucide="alert-circle" style="width:13px;height:13px;"></i>
                                <span>Please select ID type</span>
                            </div>
                        </div>
                    </div>

                    <!-- Common Fields Divider -->
                    <div class="field-divider">
                        <span>Account Details</span>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Full Name <span class="required">*</span></label>
                            <div class="input-wrapper">
                                <i data-lucide="user" class="input-icon" style="width:18px;height:18px;"></i>
                                <input type="text" class="form-input" id="fullName" name="full_name" placeholder="e.g. Rahul Sharma" autocomplete="name" value="<?php echo e($old['full_name']); ?>">
                            </div>
                            <div class="field-error" id="fullNameError">
                                <i data-lucide="alert-circle" style="width:13px;height:13px;"></i>
                                <span>Full name is required</span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Phone Number <span class="required">*</span></label>
                            <div class="input-wrapper">
                                <i data-lucide="phone" class="input-icon" style="width:18px;height:18px;"></i>
                                <input type="tel" class="form-input" id="phone" name="phone" placeholder="e.g. 9876543210" maxlength="10" autocomplete="tel" value="<?php echo e($old['phone']); ?>">
                            </div>
                            <div class="field-error" id="phoneError">
                                <i data-lucide="alert-circle" style="width:13px;height:13px;"></i>
                                <span>Enter a valid 10-digit number</span>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email Address <span class="required">*</span></label>
                        <div class="input-wrapper">
                            <i data-lucide="mail" class="input-icon" style="width:18px;height:18px;"></i>
                            <input type="email" class="form-input" id="email" name="email" placeholder="you@example.com" autocomplete="email" value="<?php echo e($old['email']); ?>">
                        </div>
                        <div class="field-error" id="emailError">
                            <i data-lucide="alert-circle" style="width:13px;height:13px;"></i>
                            <span>Enter a valid email address</span>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Password <span class="required">*</span></label>
                            <div class="input-wrapper">
                                <i data-lucide="lock" class="input-icon" style="width:18px;height:18px;"></i>
                                <input type="password" class="form-input has-toggle" id="password" name="password" placeholder="Min 8 characters" autocomplete="new-password">
                                <button type="button" class="password-toggle" onclick="togglePassword('password', this)" aria-label="Toggle password visibility">
                                    <i data-lucide="eye" style="width:18px;height:18px;"></i>
                                </button>
                            </div>
                            <div class="password-strength" id="passwordStrength">
                                <div class="strength-bar" id="str1"></div>
                                <div class="strength-bar" id="str2"></div>
                                <div class="strength-bar" id="str3"></div>
                                <div class="strength-bar" id="str4"></div>
                            </div>
                            <div class="strength-text" id="strengthText"></div>
                            <div class="field-error" id="passwordError">
                                <i data-lucide="alert-circle" style="width:13px;height:13px;"></i>
                                <span>Password must be at least 8 characters</span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Confirm Password <span class="required">*</span></label>
                            <div class="input-wrapper">
                                <i data-lucide="lock" class="input-icon" style="width:18px;height:18px;"></i>
                                <input type="password" class="form-input has-toggle" id="confirmPassword" name="confirm_password" placeholder="Re-enter password" autocomplete="new-password">
                                <button type="button" class="password-toggle" onclick="togglePassword('confirmPassword', this)" aria-label="Toggle password visibility">
                                    <i data-lucide="eye" style="width:18px;height:18px;"></i>
                                </button>
                            </div>
                            <div class="field-error" id="confirmPasswordError">
                                <i data-lucide="alert-circle" style="width:13px;height:13px;"></i>
                                <span>Passwords do not match</span>
                            </div>
                        </div>
                    </div>

                    <!-- Referral Code (optional) -->
                    <div class="form-group">
                        <label class="form-label">Referral Code <span style="color:var(--gray-600);font-weight:400;">(optional)</span></label>
                        <div class="input-wrapper">
                            <i data-lucide="gift" class="input-icon" style="width:18px;height:18px;"></i>
                            <input type="text" class="form-input" id="referralCode" name="referral_code" placeholder="Enter referral code">
                        </div>
                    </div>

                    <!-- Terms Checkbox -->
                    <div class="checkbox-group">
                        <div class="custom-checkbox">
                            <input type="checkbox" id="terms" name="terms" value="1">
                            <div class="checkmark">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </div>
                        </div>
                        <div class="checkbox-text">
                            I agree to the <a href="#" onclick="showToast('Terms page coming soon!'); return false;">Terms of Service</a> and <a href="#" onclick="showToast('Privacy policy coming soon!'); return false;">Privacy Policy</a>
                        </div>
                    </div>
                    <div class="field-error" id="termsError" style="margin-top:-1.2rem;margin-bottom:1rem;">
                        <i data-lucide="alert-circle" style="width:13px;height:13px;"></i>
                        <span>You must agree to the terms</span>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="btn-submit" id="submitBtn">
                        <span class="btn-text">Create Account</span>
                        <div class="spinner"></div>
                    </button>
                </form>

                <!-- Social Divider -->
                <div class="or-divider">
                    <span>or sign up with</span>
                </div>

                <!-- Social Buttons -->
                <div class="social-buttons">
                    <button type="button" class="btn-social" onclick="showToast('Google sign-up coming soon!')">
                        <svg width="18" height="18" viewBox="0 0 24 24"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 0 1-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z" fill="#4285F4"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/></svg>
                        Google
                    </button>
                    <button type="button" class="btn-social" onclick="showToast('Phone sign-up coming soon!')">
                        <i data-lucide="smartphone" style="width:18px;height:18px;"></i>
                        Phone
                    </button>
                </div>
            </div>
        </div>
    </section>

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
            // Re-init icons inside toast
            lucide.createIcons();
        }

        // ===== ROLE TOGGLE =====
        const roleRadios = document.querySelectorAll('input[name="role"]');
        const businessFields = document.getElementById('businessFields');
        const workerFields = document.getElementById('workerFields');

        roleRadios.forEach(radio => {
            radio.addEventListener('change', () => {
                clearAllErrors();
                if (radio.value === 'business') {
                    businessFields.classList.add('visible');
                    workerFields.classList.remove('visible');
                } else {
                    businessFields.classList.remove('visible');
                    workerFields.classList.add('visible');
                }
            });
        });

        // ===== PASSWORD TOGGLE =====
        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            const icon = btn.querySelector('i, svg');
            if (input.type === 'password') {
                input.type = 'text';
                btn.innerHTML = '<i data-lucide="eye-off" style="width:18px;height:18px;"></i>';
            } else {
                input.type = 'password';
                btn.innerHTML = '<i data-lucide="eye" style="width:18px;height:18px;"></i>';
            }
            lucide.createIcons();
        }

        // ===== PASSWORD STRENGTH =====
        const passwordInput = document.getElementById('password');
        passwordInput.addEventListener('input', () => {
            const val = passwordInput.value;
            let score = 0;
            if (val.length >= 8) score++;
            if (/[a-z]/.test(val) && /[A-Z]/.test(val)) score++;
            if (/\d/.test(val)) score++;
            if (/[^a-zA-Z0-9]/.test(val)) score++;

            const bars = [document.getElementById('str1'), document.getElementById('str2'), document.getElementById('str3'), document.getElementById('str4')];
            const strengthText = document.getElementById('strengthText');
            const levels = ['', 'weak', 'medium', 'medium', 'strong'];
            const labels = ['', 'Weak', 'Fair', 'Good', 'Strong'];

            bars.forEach((bar, i) => {
                bar.className = 'strength-bar';
                if (i < score) {
                    bar.classList.add('active', levels[score]);
                }
            });

            strengthText.className = 'strength-text';
            if (val.length > 0) {
                strengthText.classList.add(levels[score]);
                strengthText.textContent = labels[score];
            } else {
                strengthText.textContent = '';
            }
        });

        // ===== PHONE NUMBER FORMATTING =====
        document.getElementById('phone').addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);
        });

        // ===== VALIDATION HELPERS =====
        function showError(id) {
            const el = document.getElementById(id);
            if (el) el.classList.add('visible');
            // Also mark input
            const input = el?.previousElementSibling?.querySelector('.form-input') || el?.parentElement?.querySelector('.form-input');
            if (input) input.classList.add('error');
        }

        function hideError(id) {
            const el = document.getElementById(id);
            if (el) el.classList.remove('visible');
            const input = el?.previousElementSibling?.querySelector('.form-input') || el?.parentElement?.querySelector('.form-input');
            if (input) input.classList.remove('error');
        }

        function clearAllErrors() {
            document.querySelectorAll('.field-error').forEach(el => el.classList.remove('visible'));
            document.querySelectorAll('.form-input').forEach(el => el.classList.remove('error'));
        }

        // Live validation on input
        document.getElementById('fullName').addEventListener('input', function() {
            if (this.value.trim().length >= 2) hideError('fullNameError');
        });
        document.getElementById('phone').addEventListener('input', function() {
            if (/^\d{10}$/.test(this.value)) hideError('phoneError');
        });
        document.getElementById('email').addEventListener('input', function() {
            if (/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.value)) hideError('emailError');
        });
        passwordInput.addEventListener('input', function() {
            if (this.value.length >= 8) hideError('passwordError');
        });
        document.getElementById('confirmPassword').addEventListener('input', function() {
            if (this.value === passwordInput.value && this.value.length > 0) hideError('confirmPasswordError');
        });
        document.getElementById('businessName')?.addEventListener('input', function() {
            if (this.value.trim().length >= 2) hideError('businessNameError');
        });
        document.getElementById('businessCity')?.addEventListener('input', function() {
            if (this.value.trim().length >= 2) hideError('businessCityError');
        });
        document.getElementById('workerCity')?.addEventListener('input', function() {
            if (this.value.trim().length >= 2) hideError('workerCityError');
        });
        document.getElementById('workerAge')?.addEventListener('input', function() {
            const age = parseInt(this.value);
            if (age >= 16 && age <= 70) hideError('workerAgeError');
        });
        document.getElementById('terms').addEventListener('change', function() {
            if (this.checked) hideError('termsError');
        });

        // ===== FORM SUBMIT (client-side validation only; real save happens in PHP) =====
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            clearAllErrors();

            const role = document.querySelector('input[name="role"]:checked').value;
            let valid = true;

            // Common validations
            const fullName = document.getElementById('fullName').value.trim();
            const phone = document.getElementById('phone').value.trim();
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            const terms = document.getElementById('terms').checked;

            if (fullName.length < 2) { showError('fullNameError'); valid = false; }
            if (!/^\d{10}$/.test(phone)) { showError('phoneError'); valid = false; }
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) { showError('emailError'); valid = false; }
            if (password.length < 8) { showError('passwordError'); valid = false; }
            if (password !== confirmPassword || confirmPassword.length === 0) { showError('confirmPasswordError'); valid = false; }
            if (!terms) { showError('termsError'); valid = false; }

            // Role-specific validations
            if (role === 'business') {
                const businessName = document.getElementById('businessName').value.trim();
                const businessType = document.getElementById('businessType').value;
                const businessCity = document.getElementById('businessCity').value.trim();

                if (businessName.length < 2) { showError('businessNameError'); valid = false; }
                if (!businessType) { showError('businessTypeError'); valid = false; }
                if (businessCity.length < 2) { showError('businessCityError'); valid = false; }
            } else {
                const workerCity = document.getElementById('workerCity').value.trim();
                const workerAge = parseInt(document.getElementById('workerAge').value);
                const idProof = document.getElementById('idProof').value;

                if (workerCity.length < 2) { showError('workerCityError'); valid = false; }
                if (isNaN(workerAge) || workerAge < 16 || workerAge > 70) { showError('workerAgeError'); valid = false; }
                if (!idProof) { showError('idProofError'); valid = false; }
            }

            if (!valid) {
                e.preventDefault();  // Stop submission if client-side validation fails
                const firstError = document.querySelector('.field-error.visible');
                if (firstError) {
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
                return;
            }

            // If valid, let the form submit naturally to PHP. Show loading state.
            const btn = document.getElementById('submitBtn');
            btn.classList.add('loading');
            btn.disabled = true;
            // Form will POST and PHP will handle the rest
        });

        // ===== PARTICLES =====
        (function() {
            const canvas = document.getElementById('particles');
            const ctx = canvas.getContext('2d');
            let particles = [];
            let w, h;

            function resize() {
                w = canvas.width = window.innerWidth;
                h = canvas.height = window.innerHeight;
            }
            resize();
            window.addEventListener('resize', resize);

            class Particle {
                constructor() {
                    this.reset();
                }
                reset() {
                    this.x = Math.random() * w;
                    this.y = Math.random() * h;
                    this.size = Math.random() * 1.5 + 0.5;
                    this.speedX = (Math.random() - 0.5) * 0.3;
                    this.speedY = (Math.random() - 0.5) * 0.3;
                    this.opacity = Math.random() * 0.4 + 0.1;
                }
                update() {
                    this.x += this.speedX;
                    this.y += this.speedY;
                    if (this.x < 0 || this.x > w || this.y < 0 || this.y > h) {
                        this.reset();
                    }
                }
                draw() {
                    ctx.beginPath();
                    ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                    ctx.fillStyle = `rgba(249, 115, 22, ${this.opacity})`;
                    ctx.fill();
                }
            }

            const count = Math.min(60, Math.floor((w * h) / 20000));
            for (let i = 0; i < count; i++) {
                particles.push(new Particle());
            }

            function animate() {
                ctx.clearRect(0, 0, w, h);
                particles.forEach(p => {
                    p.update();
                    p.draw();
                });
                requestAnimationFrame(animate);
            }
            animate();
        })();
    </script>
    <script src="assets/js/script.js"></script>
</body>
</html>