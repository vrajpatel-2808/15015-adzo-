<?php
/**
 * Adzo - Landing Page
 */
require_once __DIR__ . '/includes/auth.php';
$loggedIn = is_logged_in();
$role     = $_SESSION['role'] ?? '';
$userName = $_SESSION['full_name'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Adzo - Connect with local workers for on-demand advertisement distribution. Get your pamphlets delivered door-to-door across residential areas.">
    <meta name="keywords" content="Adzo, local advertising, pamphlet distribution, door-to-door marketing, hire workers, offline advertising">
    <meta name="author" content="Adzo">
    <meta property="og:title" content="Adzo - On-Demand Local Advertisement Distribution">
    <meta property="og:description" content="Connect with local workers for offline ad distribution. Simple, fast, affordable.">
    <meta property="og:type" content="website">
    <title>Adzo — On-Demand Local Advertisement Distribution</title>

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

        .orb-4 {
            width: 350px;
            height: 350px;
            background: var(--amber);
            top: 30%;
            left: 20%;
            animation-delay: -7s;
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

        /* ===== SCROLL REVEAL ===== */
        .reveal {
            opacity: 0;
            transform: translateY(40px);
            transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1),
                        transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        .reveal-left {
            opacity: 0;
            transform: translateX(-60px);
            transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1),
                        transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .reveal-left.active {
            opacity: 1;
            transform: translateX(0);
        }

        .reveal-right {
            opacity: 0;
            transform: translateX(60px);
            transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1),
                        transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .reveal-right.active {
            opacity: 1;
            transform: translateX(0);
        }

        .reveal-scale {
            opacity: 0;
            transform: scale(0.9);
            transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1),
                        transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .reveal-scale.active {
            opacity: 1;
            transform: scale(1);
        }

        .delay-1 { transition-delay: 0.1s !important; }
        .delay-2 { transition-delay: 0.2s !important; }
        .delay-3 { transition-delay: 0.3s !important; }
        .delay-4 { transition-delay: 0.4s !important; }
        .delay-5 { transition-delay: 0.5s !important; }
        .delay-6 { transition-delay: 0.6s !important; }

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

        .btn-large {
            padding: 1rem 2.5rem;
            font-size: 1rem;
            border-radius: 14px;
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

        /* ===== HERO SECTION ===== */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 8rem 2rem 4rem;
            position: relative;
            overflow: hidden;
        }

        .hero-content {
            max-width: 900px;
            text-align: center;
            position: relative;
            z-index: 2;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.45rem 1rem;
            border-radius: 100px;
            border: 1px solid rgba(249, 115, 22, 0.3);
            background: rgba(249, 115, 22, 0.08);
            font-size: 0.8rem;
            font-weight: 500;
            color: var(--orange-light);
            margin-bottom: 2rem;
            animation: fadeInDown 0.8s ease forwards;
            opacity: 0;
        }

        .badge-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--orange);
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.5); }
        }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .hero h1 {
            font-family: 'Manrope', sans-serif;
            font-size: clamp(2.8rem, 7vw, 5.5rem);
            font-weight: 800;
            line-height: 1.05;
            letter-spacing: -0.04em;
            margin-bottom: 1.5rem;
            animation: fadeInUp 1s ease 0.2s forwards;
            opacity: 0;
        }

        .hero h1 .gradient-text {
            background: linear-gradient(135deg, var(--orange-light), var(--amber-light), var(--orange));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            background-size: 200% auto;
            animation: textGradient 4s ease infinite;
        }

        @keyframes textGradient {
            0%, 100% { background-position: 0% center; }
            50% { background-position: 100% center; }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .hero p {
            font-size: 1.15rem;
            color: var(--gray-400);
            max-width: 620px;
            margin: 0 auto 2.5rem;
            line-height: 1.7;
            font-weight: 400;
            animation: fadeInUp 1s ease 0.4s forwards;
            opacity: 0;
        }

        .hero-buttons {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            flex-wrap: wrap;
            animation: fadeInUp 1s ease 0.6s forwards;
            opacity: 0;
        }

        .hero-stats {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 3rem;
            margin-top: 4rem;
            padding-top: 3rem;
            border-top: 1px solid rgba(255,255,255,0.06);
            animation: fadeInUp 1s ease 0.8s forwards;
            opacity: 0;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-family: 'Manrope', sans-serif;
            font-size: 2rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--white), var(--gray-300));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stat-label {
            font-size: 0.8rem;
            color: var(--gray-500);
            font-weight: 500;
            margin-top: 0.3rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        /* Hero floating elements */
        .hero-float {
            position: absolute;
            pointer-events: none;
        }

        .float-card {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.08);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 1rem 1.2rem;
            display: flex;
            align-items: center;
            gap: 0.8rem;
            animation: float 6s ease-in-out infinite;
            opacity: 0;
        }

        .float-card.visible {
            opacity: 1;
        }

        .float-card-1 {
            top: 20%;
            left: 5%;
            animation-delay: 0s;
        }

        .float-card-2 {
            top: 25%;
            right: 5%;
            animation-delay: -2s;
        }

        .float-card-3 {
            bottom: 20%;
            left: 8%;
            animation-delay: -4s;
        }

        .float-card-4 {
            bottom: 25%;
            right: 8%;
            animation-delay: -1s;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            33% { transform: translateY(-15px) rotate(1deg); }
            66% { transform: translateY(10px) rotate(-1deg); }
        }

        .float-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .float-icon.orange {
            background: rgba(249, 115, 22, 0.15);
            color: var(--orange-light);
        }

        .float-icon.amber {
            background: rgba(245, 158, 11, 0.15);
            color: var(--amber-light);
        }

        .float-text {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--gray-300);
        }

        .float-subtext {
            font-size: 0.65rem;
            color: var(--gray-500);
            font-weight: 400;
        }

        /* ===== SECTION COMMON ===== */
        section {
            padding: 6rem 2rem;
            position: relative;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-label {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--orange-light);
            margin-bottom: 1rem;
        }

        .section-label::before {
            content: '';
            width: 20px;
            height: 2px;
            background: linear-gradient(90deg, var(--orange), transparent);
            border-radius: 2px;
        }

        .section-title {
            font-family: 'Manrope', sans-serif;
            font-size: clamp(2rem, 4vw, 3.2rem);
            font-weight: 800;
            letter-spacing: -0.03em;
            line-height: 1.1;
            margin-bottom: 1rem;
        }

        .section-desc {
            font-size: 1.05rem;
            color: var(--gray-400);
            max-width: 550px;
            line-height: 1.7;
        }

        .gradient-text-inline {
            background: linear-gradient(135deg, var(--orange-light), var(--amber-light));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* ===== HOW IT WORKS ===== */
        .how-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
            margin-top: 4rem;
        }

        .step-card {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 20px;
            padding: 2rem 1.5rem;
            text-align: center;
            transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            overflow: hidden;
        }

        .step-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(249,115,22,0.05), rgba(245,158,11,0.05));
            opacity: 0;
            transition: opacity 0.5s ease;
        }

        .step-card:hover::before {
            opacity: 1;
        }

        .step-card:hover {
            transform: translateY(-8px);
            border-color: rgba(249, 115, 22, 0.2);
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }

        .step-number {
            font-family: 'Manrope', sans-serif;
            font-size: 3rem;
            font-weight: 800;
            background: linear-gradient(135deg, rgba(249,115,22,0.3), rgba(245,158,11,0.3));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1;
            margin-bottom: 1rem;
            position: relative;
            z-index: 1;
        }

        .step-icon {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            background: linear-gradient(135deg, rgba(249,115,22,0.1), rgba(245,158,11,0.1));
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.2rem;
            color: var(--orange-light);
            position: relative;
            z-index: 1;
            transition: all 0.3s ease;
        }

        .step-card:hover .step-icon {
            background: linear-gradient(135deg, rgba(249,115,22,0.2), rgba(245,158,11,0.2));
            transform: scale(1.1);
        }

        .step-title {
            font-weight: 700;
            font-size: 1.05rem;
            margin-bottom: 0.6rem;
            position: relative;
            z-index: 1;
        }

        .step-desc {
            font-size: 0.85rem;
            color: var(--gray-500);
            line-height: 1.6;
            position: relative;
            z-index: 1;
        }

        /* ===== FEATURES ===== */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
            margin-top: 4rem;
        }

        .feature-card {
            background: rgba(255,255,255,0.02);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 20px;
            padding: 2rem;
            transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            overflow: hidden;
        }

        .feature-card::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(249,115,22,0.06), transparent);
            opacity: 0;
            transition: opacity 0.5s ease;
        }

        .feature-card:hover::after {
            opacity: 1;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            border-color: rgba(249, 115, 22, 0.15);
        }

        .feature-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.2rem;
            transition: transform 0.3s ease;
        }

        .feature-card:hover .feature-icon {
            transform: scale(1.1) rotate(-5deg);
        }

        .feature-icon.orange-bg {
            background: rgba(249, 115, 22, 0.1);
            color: var(--orange-light);
        }

        .feature-icon.amber-bg {
            background: rgba(245, 158, 11, 0.1);
            color: var(--amber-light);
        }

        .feature-icon.mixed-bg {
            background: linear-gradient(135deg, rgba(249,115,22,0.1), rgba(245,158,11,0.1));
            color: var(--orange-light);
        }

        .feature-title {
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 0.6rem;
        }

        .feature-desc {
            font-size: 0.88rem;
            color: var(--gray-500);
            line-height: 1.65;
        }

        /* ===== DUAL SECTION (Business / Worker) ===== */
        .dual-section {
            padding: 8rem 2rem;
        }

        .dual-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
            margin-top: 4rem;
        }

        .dual-card {
            background: rgba(255,255,255,0.02);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 24px;
            padding: 3rem;
            position: relative;
            overflow: hidden;
            transition: all 0.5s ease;
        }

        .dual-card:hover {
            border-color: rgba(249, 115, 22, 0.15);
        }

        .dual-card-glow {
            position: absolute;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.1;
        }

        .dual-card:nth-child(1) .dual-card-glow {
            background: var(--orange);
            top: -50px;
            right: -50px;
        }

        .dual-card:nth-child(2) .dual-card-glow {
            background: var(--amber);
            bottom: -50px;
            left: -50px;
        }

        .dual-icon-wrap {
            width: 64px;
            height: 64px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
        }

        .dual-icon-wrap.orange {
            background: linear-gradient(135deg, rgba(249,115,22,0.15), rgba(249,115,22,0.05));
            color: var(--orange-light);
        }

        .dual-icon-wrap.amber {
            background: linear-gradient(135deg, rgba(245,158,11,0.15), rgba(245,158,11,0.05));
            color: var(--amber-light);
        }

        .dual-title {
            font-family: 'Manrope', sans-serif;
            font-size: 1.6rem;
            font-weight: 800;
            margin-bottom: 1rem;
            letter-spacing: -0.02em;
        }

        .dual-desc {
            font-size: 0.95rem;
            color: var(--gray-400);
            line-height: 1.7;
            margin-bottom: 2rem;
        }

        .dual-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 0.8rem;
            margin-bottom: 2rem;
        }

        .dual-list li {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            font-size: 0.9rem;
            color: var(--gray-300);
        }

        .dual-list li .check {
            width: 22px;
            height: 22px;
            border-radius: 7px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .dual-list li .check.orange-check {
            background: rgba(249, 115, 22, 0.12);
            color: var(--orange-light);
        }

        .dual-list li .check.amber-check {
            background: rgba(245, 158, 11, 0.12);
            color: var(--amber-light);
        }

        /* ===== COST CALCULATOR ===== */
        .calc-section {
            padding: 8rem 2rem;
        }

        .calc-wrapper {
            max-width: 700px;
            margin: 3rem auto 0;
            background: rgba(255,255,255,0.02);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 24px;
            padding: 3rem;
            position: relative;
            overflow: hidden;
        }

        .calc-wrapper::before {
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

        .calc-field {
            margin-bottom: 1.5rem;
        }

        .calc-label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--gray-300);
            margin-bottom: 0.5rem;
        }

        .calc-input {
            width: 100%;
            padding: 0.9rem 1.2rem;
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            background: rgba(255,255,255,0.03);
            color: var(--white);
            font-size: 1rem;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s ease;
            outline: none;
        }

        .calc-input:focus {
            border-color: var(--orange);
            box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.1);
        }

        .calc-input::placeholder {
            color: var(--gray-600);
        }

        select.calc-input {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='20' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
        }

        .calc-result {
            margin-top: 2rem;
            padding: 1.5rem;
            background: linear-gradient(135deg, rgba(249,115,22,0.08), rgba(245,158,11,0.08));
            border: 1px solid rgba(249, 115, 22, 0.15);
            border-radius: 16px;
            text-align: center;
            transition: all 0.5s ease;
        }

        .calc-result-label {
            font-size: 0.8rem;
            color: var(--gray-400);
            text-transform: uppercase;
            letter-spacing: 0.08em;
            font-weight: 600;
        }

        .calc-result-price {
            font-family: 'Manrope', sans-serif;
            font-size: 2.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--orange-light), var(--amber-light));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin: 0.3rem 0;
            transition: all 0.3s ease;
        }

        .calc-result-note {
            font-size: 0.78rem;
            color: var(--gray-500);
        }

        /* ===== TESTIMONIALS ===== */
        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
            margin-top: 4rem;
        }

        .testimonial-card {
            background: rgba(255,255,255,0.02);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 20px;
            padding: 2rem;
            transition: all 0.5s ease;
        }

        .testimonial-card:hover {
            transform: translateY(-5px);
            border-color: rgba(249, 115, 22, 0.15);
        }

        .testimonial-stars {
            display: flex;
            gap: 2px;
            margin-bottom: 1rem;
            color: var(--orange);
        }

        .testimonial-text {
            font-size: 0.92rem;
            color: var(--gray-300);
            line-height: 1.7;
            margin-bottom: 1.5rem;
            font-style: italic;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }

        .testimonial-avatar {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            object-fit: cover;
            filter: grayscale(50%);
        }

        .testimonial-name {
            font-weight: 700;
            font-size: 0.9rem;
        }

        .testimonial-role {
            font-size: 0.75rem;
            color: var(--gray-500);
        }

        /* ===== FAQ ===== */
        .faq-list {
            max-width: 750px;
            margin: 3rem auto 0;
            display: flex;
            flex-direction: column;
            gap: 0.8rem;
        }

        .faq-item {
            background: rgba(255,255,255,0.02);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .faq-item:hover {
            border-color: rgba(249, 115, 22, 0.15);
        }

        .faq-question {
            width: 100%;
            padding: 1.3rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: none;
            border: none;
            color: var(--white);
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            text-align: left;
            font-family: 'Inter', sans-serif;
            transition: color 0.3s ease;
        }

        .faq-question:hover {
            color: var(--orange-light);
        }

        .faq-icon {
            transition: transform 0.3s ease;
            color: var(--gray-500);
            flex-shrink: 0;
        }

        .faq-item.open .faq-icon {
            transform: rotate(45deg);
            color: var(--orange-light);
        }

        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s cubic-bezier(0.16, 1, 0.3, 1),
                        padding 0.4s ease;
        }

        .faq-item.open .faq-answer {
            max-height: 300px;
        }

        .faq-answer-inner {
            padding: 0 1.5rem 1.3rem;
            font-size: 0.88rem;
            color: var(--gray-400);
            line-height: 1.7;
        }

        /* ===== CTA SECTION ===== */
        .cta-section {
            padding: 8rem 2rem;
            text-align: center;
        }

        .cta-box {
            max-width: 800px;
            margin: 0 auto;
            padding: 5rem 3rem;
            background: rgba(255,255,255,0.02);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 32px;
            position: relative;
            overflow: hidden;
        }

        .cta-glow-1 {
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: var(--orange);
            filter: blur(100px);
            opacity: 0.08;
            top: -100px;
            left: -100px;
        }

        .cta-glow-2 {
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: var(--amber);
            filter: blur(100px);
            opacity: 0.08;
            bottom: -100px;
            right: -100px;
        }

        .cta-box .section-title {
            position: relative;
            z-index: 1;
        }

        .cta-box .section-desc {
            position: relative;
            z-index: 1;
            margin: 0 auto 2.5rem;
        }

        .cta-buttons {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            flex-wrap: wrap;
            position: relative;
            z-index: 1;
        }

        /* ===== FOOTER ===== */
        footer {
            padding: 4rem 2rem 2rem;
            border-top: 1px solid rgba(255,255,255,0.05);
        }

        .footer-grid {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 3rem;
            margin-bottom: 3rem;
        }

        .footer-brand p {
            font-size: 0.88rem;
            color: var(--gray-500);
            line-height: 1.7;
            margin-top: 1rem;
            max-width: 300px;
        }

        .footer-col-title {
            font-weight: 700;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--gray-300);
            margin-bottom: 1.2rem;
        }

        .footer-links {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 0.6rem;
        }

        .footer-links a {
            color: var(--gray-500);
            text-decoration: none;
            font-size: 0.88rem;
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: var(--orange-light);
        }

        .footer-bottom {
            max-width: 1200px;
            margin: 0 auto;
            padding-top: 2rem;
            border-top: 1px solid rgba(255,255,255,0.05);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .footer-bottom p {
            font-size: 0.8rem;
            color: var(--gray-600);
        }

        .footer-socials {
            display: flex;
            gap: 0.8rem;
        }

        .footer-socials a {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            border: 1px solid rgba(255,255,255,0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gray-500);
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .footer-socials a:hover {
            border-color: var(--orange);
            color: var(--orange-light);
            background: rgba(249, 115, 22, 0.08);
        }

        /* ===== SCROLL TO TOP ===== */
        .scroll-top {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--orange), var(--orange-dark));
            border: none;
            color: var(--white);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 100;
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.3s ease;
            box-shadow: 0 4px 20px rgba(249, 115, 22, 0.3);
        }

        .scroll-top.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .scroll-top:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(249, 115, 22, 0.4);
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
        }

        .toast.show {
            transform: translateX(-50%) translateY(0);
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

        /* ===== RESPONSIVE ===== */
        @media (max-width: 1024px) {
            .how-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .features-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .dual-grid {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .testimonials-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .footer-grid {
                grid-template-columns: 1fr 1fr;
                gap: 2rem;
            }

            .float-card {
                display: none;
            }
        }

        @media (max-width: 768px) {
            .nav-links, .nav-buttons {
                display: none;
            }

            .mobile-toggle {
                display: block;
            }

            section {
                padding: 4rem 1.5rem;
            }

            .hero {
                padding: 7rem 1.5rem 3rem;
            }

            .hero-stats {
                gap: 1.5rem;
                flex-wrap: wrap;
            }

            .how-grid {
                grid-template-columns: 1fr;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .testimonials-grid {
                grid-template-columns: 1fr;
            }

            .dual-card {
                padding: 2rem;
            }

            .calc-wrapper {
                padding: 2rem;
            }

            .cta-box {
                padding: 3rem 1.5rem;
            }

            .footer-grid {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .footer-bottom {
                flex-direction: column;
                text-align: center;
            }
        }

        /* ===== SMOOTH PAGE LOAD ===== */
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

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Typewriter cursor */
        .typewriter-cursor {
            display: inline-block;
            width: 3px;
            height: 1em;
            background: var(--orange-light);
            margin-left: 2px;
            animation: blink 1s step-end infinite;
            vertical-align: text-bottom;
        }

        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0; }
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
    <div class="orb orb-4"></div>

    <!-- Navigation -->
    <nav class="navbar" id="navbar">
        <div class="nav-container">
            <a href="index.php" class="logo">
                <div class="logo-icon">A</div>
                <span class="logo-text">Adzo</span>
            </a>

            <ul class="nav-links">
                <li><a href="#how-it-works">How It Works</a></li>
                <li><a href="#features">Features</a></li>
                <li><a href="#for-whom">For Whom</a></li>
                <li><a href="#calculator">Calculator</a></li>
                <li><a href="#testimonials">Reviews</a></li>
                <li><a href="#faq">FAQ</a></li>
            </ul>

            <div class="nav-buttons">
                <?php if ($loggedIn): ?>
                    <a href="dashboard.php" class="btn-ghost">Dashboard</a>
                    <a href="logout.php" class="btn-primary">Log Out</a>
                <?php else: ?>
                    <a href="login.php" class="btn-ghost">Log In</a>
                    <a href="register.php" class="btn-primary">Get Started</a>
                <?php endif; ?>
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
        <a href="#how-it-works" onclick="toggleMobileMenu()">How It Works</a>
        <a href="#features" onclick="toggleMobileMenu()">Features</a>
        <a href="#for-whom" onclick="toggleMobileMenu()">For Whom</a>
        <a href="#calculator" onclick="toggleMobileMenu()">Calculator</a>
        <a href="#testimonials" onclick="toggleMobileMenu()">Reviews</a>
        <a href="#faq" onclick="toggleMobileMenu()">FAQ</a>
        <?php if ($loggedIn): ?>
            <a href="dashboard.php" onclick="toggleMobileMenu()">Dashboard</a>
            <a href="logout.php" onclick="toggleMobileMenu()" class="btn-primary btn-large" style="text-align:center;padding:1rem 2.5rem;font-size:1rem;border-radius:14px;">Log Out</a>
        <?php else: ?>
            <a href="register.php" class="btn-primary btn-large" onclick="toggleMobileMenu()" style="text-align:center;padding:1rem 2.5rem;font-size:1rem;border-radius:14px;">Get Started</a>
        <?php endif; ?>
    </div>

    <!-- Hero Section -->
    <section class="hero">
        <!-- Floating Cards -->
        <div class="hero-float float-card-1">
            <div class="float-card" id="fc1">
                <div class="float-icon orange"><i data-lucide="map-pin" style="width:18px;height:18px;"></i></div>
                <div>
                    <div class="float-text">500+ Areas</div>
                    <div class="float-subtext">Covered locally</div>
                </div>
            </div>
        </div>
        <div class="hero-float float-card-2">
            <div class="float-card" id="fc2">
                <div class="float-icon amber"><i data-lucide="zap" style="width:18px;height:18px;"></i></div>
                <div>
                    <div class="float-text">2hr Delivery</div>
                    <div class="float-subtext">Average completion</div>
                </div>
            </div>
        </div>
        <div class="hero-float float-card-3">
            <div class="float-card" id="fc3">
                <div class="float-icon amber"><i data-lucide="users" style="width:18px;height:18px;"></i></div>
                <div>
                    <div class="float-text">1,200+ Workers</div>
                    <div class="float-subtext">Active & verified</div>
                </div>
            </div>
        </div>
        <div class="hero-float float-card-4">
            <div class="float-card" id="fc4">
                <div class="float-icon orange"><i data-lucide="shield-check" style="width:18px;height:18px;"></i></div>
                <div>
                    <div class="float-text">100% Tracked</div>
                    <div class="float-subtext">GPS-verified drops</div>
                </div>
            </div>
        </div>

        <div class="hero-content">
            <div class="hero-badge">
                <span class="badge-dot"></span>
                Now live in 15+ cities
            </div>
            <h1>
                Distribute Your Ads<br>
                <span class="gradient-text">Door-to-Door, Fast</span>
            </h1>
            <p>Connect with local workers who deliver your pamphlets, flyers, and promotional materials directly to homes in your target areas. Simple, fast, affordable.</p>
            <div class="hero-buttons">
                <?php if ($loggedIn): ?>
                    <a href="dashboard.php" class="btn-primary btn-large">Go to Dashboard</a>
                <?php else: ?>
                    <a href="register.php" class="btn-primary btn-large">Get Started Free</a>
                <?php endif; ?>
                <a href="#how-it-works" class="btn-ghost btn-large">See How It Works</a>
            </div>
            <div class="hero-stats">
                <div class="stat-item">
                    <div class="stat-number">50K+</div>
                    <div class="stat-label">Pamphlets Delivered</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">1,200+</div>
                    <div class="stat-label">Active Workers</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">500+</div>
                    <div class="stat-label">Areas Covered</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">4.9★</div>
                    <div class="stat-label">Business Rating</div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section id="how-it-works">
        <div class="container">
            <div class="reveal">
                <div class="section-label">How It Works</div>
                <div class="section-title">Four simple steps to<br><span class="gradient-text-inline">get your ads delivered</span></div>
                <p class="section-desc">No contracts, no middlemen. Just post your distribution job and let verified workers handle the rest.</p>
            </div>
            <div class="how-grid">
                <div class="step-card reveal delay-1">
                    <div class="step-number">01</div>
                    <div class="step-icon"><i data-lucide="user-plus" style="width:24px;height:24px;"></i></div>
                    <div class="step-title">Sign Up</div>
                    <div class="step-desc">Create your business account in under a minute. No paperwork needed.</div>
                </div>
                <div class="step-card reveal delay-2">
                    <div class="step-number">02</div>
                    <div class="step-icon"><i data-lucide="file-text" style="width:24px;height:24px;"></i></div>
                    <div class="step-title">Post a Job</div>
                    <div class="step-desc">Define your area, quantity, and schedule. Upload your pamphlet design.</div>
                </div>
                <div class="step-card reveal delay-3">
                    <div class="step-number">03</div>
                    <div class="step-icon"><i data-lucide="users" style="width:24px;height:24px;"></i></div>
                    <div class="step-title">Workers Accept</div>
                    <div class="step-desc">Verified local workers pick up your job and head to the target areas.</div>
                </div>
                <div class="step-card reveal delay-4">
                    <div class="step-number">04</div>
                    <div class="step-icon"><i data-lucide="check-circle" style="width:24px;height:24px;"></i></div>
                    <div class="step-title">Track & Confirm</div>
                    <div class="step-desc">GPS-verified proof of delivery. Pay only after the job is done.</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section id="features">
        <div class="container">
            <div class="reveal">
                <div class="section-label">Features</div>
                <div class="section-title">Everything you need for<br><span class="gradient-text-inline">offline ad distribution</span></div>
                <p class="section-desc">Built for local businesses who want real-world reach without the complexity.</p>
            </div>
            <div class="features-grid">
                <div class="feature-card reveal delay-1">
                    <div class="feature-icon orange-bg"><i data-lucide="map-pin" style="width:22px;height:22px;"></i></div>
                    <div class="feature-title">Area Targeting</div>
                    <div class="feature-desc">Select exact residential areas, societies, or pin codes for precise distribution.</div>
                </div>
                <div class="feature-card reveal delay-2">
                    <div class="feature-icon amber-bg"><i data-lucide="navigation" style="width:22px;height:22px;"></i></div>
                    <div class="feature-title">GPS Tracking</div>
                    <div class="feature-desc">Real-time location tracking of workers with proof-of-delivery photos and GPS pins.</div>
                </div>
                <div class="feature-card reveal delay-3">
                    <div class="feature-icon mixed-bg"><i data-lucide="clock" style="width:22px;height:22px;"></i></div>
                    <div class="feature-title">Flexible Scheduling</div>
                    <div class="feature-desc">Choose morning, evening, or weekend slots that work for your campaign timeline.</div>
                </div>
                <div class="feature-card reveal delay-4">
                    <div class="feature-icon amber-bg"><i data-lucide="shield-check" style="width:22px;height:22px;"></i></div>
                    <div class="feature-title">Verified Workers</div>
                    <div class="feature-desc">Every worker is ID-verified, rated by businesses, and background-checked.</div>
                </div>
                <div class="feature-card reveal delay-5">
                    <div class="feature-icon orange-bg"><i data-lucide="indian-rupee" style="width:22px;height:22px;"></i></div>
                    <div class="feature-title">Pay Per Delivery</div>
                    <div class="feature-desc">No flat fees. Pay only for the number of pamphlets actually delivered.</div>
                </div>
                <div class="feature-card reveal delay-6">
                    <div class="feature-icon mixed-bg"><i data-lucide="bar-chart-3" style="width:22px;height:22px;"></i></div>
                    <div class="feature-title">Delivery Reports</div>
                    <div class="feature-desc">Get detailed reports with area-wise stats, photos, and completion rates.</div>
                </div>
            </div>
        </div>
    </section>

    <!-- For Whom (Dual Section) -->
    <section id="for-whom" class="dual-section">
        <div class="container">
            <div class="reveal" style="text-align:center;">
                <div class="section-label" style="justify-content:center;">For Whom</div>
                <div class="section-title">Built for two sides of<br><span class="gradient-text-inline">the same problem</span></div>
                <p class="section-desc" style="margin:0 auto;">Whether you need ads delivered or want to earn by delivering — Adzo works for you.</p>
            </div>
            <div class="dual-grid">
                <div class="dual-card reveal-left delay-1">
                    <div class="dual-card-glow"></div>
                    <div class="dual-icon-wrap orange"><i data-lucide="briefcase" style="width:28px;height:28px;"></i></div>
                    <div class="dual-title">For Businesses</div>
                    <div class="dual-desc">Local shops, restaurants, clinics, real estate agents, and event organizers who need offline marketing at scale.</div>
                    <ul class="dual-list">
                        <li><span class="check orange-check"><i data-lucide="check" style="width:14px;height:14px;"></i></span> Reach 500+ residential areas</li>
                        <li><span class="check orange-check"><i data-lucide="check" style="width:14px;height:14px;"></i></span> Set your own budget & schedule</li>
                        <li><span class="check orange-check"><i data-lucide="check" style="width:14px;height:14px;"></i></span> GPS-verified delivery proof</li>
                        <li><span class="check orange-check"><i data-lucide="check" style="width:14px;height:14px;"></i></span> No minimum order required</li>
                    </ul>
                    <a href="register.php?role=business" class="btn-primary btn-large" style="display:inline-flex;align-items:center;gap:0.5rem;">Register as Business</a>
                </div>
                <div class="dual-card reveal-right delay-2">
                    <div class="dual-card-glow"></div>
                    <div class="dual-icon-wrap amber"><i data-lucide="hard-hat" style="width:28px;height:28px;"></i></div>
                    <div class="dual-title">For Workers</div>
                    <div class="dual-desc">Anyone looking for flexible part-time work — students, freelancers, and people wanting to earn extra income.</div>
                    <ul class="dual-list">
                        <li><span class="check amber-check"><i data-lucide="check" style="width:14px;height:14px;"></i></span> Pick jobs near your location</li>
                        <li><span class="check amber-check"><i data-lucide="check" style="width:14px;height:14px;"></i></span> Flexible hours — work when you want</li>
                        <li><span class="check amber-check"><i data-lucide="check" style="width:14px;height:14px;"></i></span> Weekly direct bank transfers</li>
                        <li><span class="check amber-check"><i data-lucide="check" style="width:14px;height:14px;"></i></span> No experience needed</li>
                    </ul>
                    <a href="register.php?role=worker" class="btn-ghost btn-large" style="display:inline-flex;align-items:center;gap:0.5rem;">Register as Worker</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Cost Calculator -->
    <section id="calculator" class="calc-section">
        <div class="container">
            <div class="reveal" style="text-align:center;">
                <div class="section-label" style="justify-content:center;">Calculator</div>
                <div class="section-title">Estimate your<br><span class="gradient-text-inline">distribution cost</span></div>
                <p class="section-desc" style="margin:0 auto;">Get an instant estimate. No hidden charges — what you see is what you pay.</p>
            </div>
            <div class="calc-wrapper reveal-scale">
                <div class="calc-field">
                    <label class="calc-label">Number of Pamphlets</label>
                    <input type="number" class="calc-input" id="calcQty" placeholder="e.g. 500" min="50" value="500">
                </div>
                <div class="calc-field">
                    <label class="calc-label">City</label>
                    <select class="calc-input" id="calcCity">
                        <option value="1.5">Jaipur</option>
                        <option value="2">Delhi NCR</option>
                        <option value="1.8">Mumbai</option>
                        <option value="1.5">Lucknow</option>
                        <option value="1.2">Ahmedabad</option>
                        <option value="1.3">Pune</option>
                        <option value="1.4">Other</option>
                    </select>
                </div>
                <div class="calc-field">
                    <label class="calc-label">Urgency</label>
                    <select class="calc-input" id="calcUrgency">
                        <option value="1">Normal (3-5 days)</option>
                        <option value="1.3">Express (1-2 days)</option>
                        <option value="1.6">Same Day</option>
                    </select>
                </div>
                <div class="calc-result" id="calcResult">
                    <div class="calc-result-label">Estimated Total Cost</div>
                    <div class="calc-result-price" id="calcPrice">₹750</div>
                    <div class="calc-result-note">Including platform fee. Final cost may vary based on area.</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section id="testimonials">
        <div class="container">
            <div class="reveal" style="text-align:center;">
                <div class="section-label" style="justify-content:center;">Reviews</div>
                <div class="section-title">Trusted by local<br><span class="gradient-text-inline">businesses everywhere</span></div>
                <p class="section-desc" style="margin:0 auto;">See what business owners and workers are saying about Adzo.</p>
            </div>
            <div class="testimonials-grid">
                <div class="testimonial-card reveal delay-1">
                    <div class="testimonial-stars">
                        <i data-lucide="star" style="width:16px;height:16px;fill:currentColor;"></i>
                        <i data-lucide="star" style="width:16px;height:16px;fill:currentColor;"></i>
                        <i data-lucide="star" style="width:16px;height:16px;fill:currentColor;"></i>
                        <i data-lucide="star" style="width:16px;height:16px;fill:currentColor;"></i>
                        <i data-lucide="star" style="width:16px;height:16px;fill:currentColor;"></i>
                    </div>
                    <div class="testimonial-text">"We distributed 2000 pamphlets for our restaurant opening in Vaishali Nagar. Got 40+ walk-in customers on day one. Adzo made it effortless."</div>
                    <div class="testimonial-author">
                        <img src="https://picsum.photos/seed/adzo-test1/80/80.jpg" alt="Rajesh Gupta" class="testimonial-avatar">
                        <div>
                            <div class="testimonial-name">Rajesh Gupta</div>
                            <div class="testimonial-role">Restaurant Owner, Jaipur</div>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card reveal delay-2">
                    <div class="testimonial-stars">
                        <i data-lucide="star" style="width:16px;height:16px;fill:currentColor;"></i>
                        <i data-lucide="star" style="width:16px;height:16px;fill:currentColor;"></i>
                        <i data-lucide="star" style="width:16px;height:16px;fill:currentColor;"></i>
                        <i data-lucide="star" style="width:16px;height:16px;fill:currentColor;"></i>
                        <i data-lucide="star" style="width:16px;height:16px;fill:currentColor;"></i>
                    </div>
                    <div class="testimonial-text">"I work as a delivery boy in the mornings and do Adzo pamphlet drops in the evening. Extra ₹4,000-5,000 per month, zero stress."</div>
                    <div class="testimonial-author">
                        <img src="https://picsum.photos/seed/adzo-test2/80/80.jpg" alt="Amit Kumar" class="testimonial-avatar">
                        <div>
                            <div class="testimonial-name">Amit Kumar</div>
                            <div class="testimonial-role">Worker, Delhi</div>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card reveal delay-3">
                    <div class="testimonial-stars">
                        <i data-lucide="star" style="width:16px;height:16px;fill:currentColor;"></i>
                        <i data-lucide="star" style="width:16px;height:16px;fill:currentColor;"></i>
                        <i data-lucide="star" style="width:16px;height:16px;fill:currentColor;"></i>
                        <i data-lucide="star" style="width:16px;height:16px;fill:currentColor;"></i>
                        <i data-lucide="star" style="width:16px;height:16px;fill:currentColor;"></i>
                    </div>
                    <div class="testimonial-text">"As a real estate agent, I need regular pamphlet distribution across multiple societies. Adzo handles it all — I just post and track."</div>
                    <div class="testimonial-author">
                        <img src="https://picsum.photos/seed/adzo-test3/80/80.jpg" alt="Priya Sharma" class="testimonial-avatar">
                        <div>
                            <div class="testimonial-name">Priya Sharma</div>
                            <div class="testimonial-role">Real Estate Agent, Pune</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section id="faq">
        <div class="container">
            <div class="reveal" style="text-align:center;">
                <div class="section-label" style="justify-content:center;">FAQ</div>
                <div class="section-title">Frequently asked<br><span class="gradient-text-inline">questions</span></div>
                <p class="section-desc" style="margin:0 auto;">Everything you need to know about using Adzo for ad distribution.</p>
            </div>
            <div class="faq-list">
                <div class="faq-item reveal delay-1">
                    <button class="faq-question">
                        How does Adzo work for businesses?
                        <i data-lucide="plus" class="faq-icon" style="width:20px;height:20px;"></i>
                    </button>
                    <div class="faq-answer">
                        <div class="faq-answer-inner">Sign up as a business, post a distribution job with your target areas and quantity, and verified workers will accept and deliver your pamphlets door-to-door. You get GPS-verified proof of every delivery.</div>
                    </div>
                </div>
                <div class="faq-item reveal delay-2">
                    <button class="faq-question">
                        How much does it cost per pamphlet?
                        <i data-lucide="plus" class="faq-icon" style="width:20px;height:20px;"></i>
                    </button>
                    <div class="faq-answer">
                        <div class="faq-answer-inner">Costs vary by city and urgency, typically between ₹1.00 to ₹2.00 per pamphlet including platform fees. Use our cost calculator above to get an instant estimate for your specific requirements.</div>
                    </div>
                </div>
                <div class="faq-item reveal delay-3">
                    <button class="faq-question">
                        How do workers get paid?
                        <i data-lucide="plus" class="faq-icon" style="width:20px;height:20px;"></i>
                    </button>
                    <div class="faq-answer">
                        <div class="faq-answer-inner">Workers receive weekly direct bank transfers for all completed and verified deliveries. There's no minimum payout — you earn for every pamphlet you deliver.</div>
                    </div>
                </div>
                <div class="faq-item reveal delay-4">
                    <button class="faq-question">
                        How do you verify deliveries?
                        <i data-lucide="plus" class="faq-icon" style="width:20px;height:20px;"></i>
                    </button>
                    <div class="faq-answer">
                        <div class="faq-answer-inner">Workers upload photos of distributed pamphlets with GPS coordinates at each delivery point. Our system cross-checks the location data to ensure authenticity before marking a job as complete.</div>
                    </div>
                </div>
                <div class="faq-item reveal delay-5">
                    <button class="faq-question">
                        What cities is Adzo available in?
                        <i data-lucide="plus" class="faq-icon" style="width:20px;height:20px;"></i>
                    </button>
                    <div class="faq-answer">
                        <div class="faq-answer-inner">Adzo is currently live in Jaipur, Delhi NCR, Mumbai, Lucknow, Ahmedabad, and Pune. We're expanding rapidly — check the app or sign up to get notified when we launch in your city.</div>
                    </div>
                </div>
                <div class="faq-item reveal delay-6">
                    <button class="faq-question">
                        Can I choose specific societies or areas?
                        <i data-lucide="plus" class="faq-icon" style="width:20px;height:20px;"></i>
                    </button>
                    <div class="faq-answer">
                        <div class="faq-answer-inner">Absolutely. When posting a job, you can select specific residential areas, societies, or even pin codes. Workers near those areas will be notified and can accept your job.</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="cta-box reveal-scale">
            <div class="cta-glow-1"></div>
            <div class="cta-glow-2"></div>
            <div class="section-label" style="justify-content:center;">Get Started</div>
            <div class="section-title">Ready to distribute<br><span class="gradient-text-inline">your first campaign?</span></div>
            <p class="section-desc">Join hundreds of businesses already using Adzo to reach local customers offline. Sign up free — no credit card needed.</p>
            <div class="cta-buttons">
                <?php if ($loggedIn): ?>
                    <a href="dashboard.php" class="btn-primary btn-large">Go to Dashboard</a>
                <?php else: ?>
                    <a href="register.php" class="btn-primary btn-large">Create Free Account</a>
                <?php endif; ?>
                <a href="#calculator" class="btn-ghost btn-large">Estimate Cost</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-grid">
            <div class="footer-brand">
                <a href="index.php" class="logo">
                    <div class="logo-icon">A</div>
                    <span class="logo-text">Adzo</span>
                </a>
                <p>On-demand local advertisement distribution. Connect with verified workers to get your pamphlets delivered door-to-door.</p>
            </div>
            <div>
                <div class="footer-col-title">Product</div>
                <ul class="footer-links">
                    <li><a href="#how-it-works">How It Works</a></li>
                    <li><a href="#features">Features</a></li>
                    <li><a href="#calculator">Cost Calculator</a></li>
                    <li><a href="#for-whom">For Businesses</a></li>
                    <li><a href="#for-whom">For Workers</a></li>
                </ul>
            </div>
            <div>
                <div class="footer-col-title">Company</div>
                <ul class="footer-links">
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Careers</a></li>
                    <li><a href="#">Blog</a></li>
                    <li><a href="#">Contact</a></li>
                </ul>
            </div>
            <div>
                <div class="footer-col-title">Legal</div>
                <ul class="footer-links">
                    <li><a href="#">Terms of Service</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Refund Policy</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 Adzo. All rights reserved.</p>
            <div class="footer-socials">
                <a href="#" aria-label="Twitter"><i data-lucide="twitter" style="width:16px;height:16px;"></i></a>
                <a href="#" aria-label="Instagram"><i data-lucide="instagram" style="width:16px;height:16px;"></i></a>
                <a href="#" aria-label="LinkedIn"><i data-lucide="linkedin" style="width:16px;height:16px;"></i></a>
                <a href="#" aria-label="YouTube"><i data-lucide="youtube" style="width:16px;height:16px;"></i></a>
            </div>
        </div>
    </footer>

    <!-- Scroll to Top -->
    <button class="scroll-top" id="scrollTop" aria-label="Scroll to top">
        <i data-lucide="arrow-up" style="width:20px;height:20px;"></i>
    </button>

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

            // Scroll to top button
            const scrollTopBtn = document.getElementById('scrollTop');
            if (window.scrollY > 600) {
                scrollTopBtn.classList.add('visible');
            } else {
                scrollTopBtn.classList.remove('visible');
            }
        });

        // ===== SCROLL TO TOP =====
        document.getElementById('scrollTop').addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });

        // ===== MOBILE MENU =====
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('open');
            document.body.style.overflow = menu.classList.contains('open') ? 'hidden' : '';
        }

        // ===== TOAST =====
        let toastTimeout;
        function showToast(message) {
            const toast = document.getElementById('toast');
            const toastMsg = document.getElementById('toastMessage');
            toastMsg.textContent = message;
            clearTimeout(toastTimeout);
            requestAnimationFrame(() => {
                toast.classList.add('show');
            });
            toastTimeout = setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
            lucide.createIcons();
        }

        // ===== SCROLL REVEAL =====
        const revealElements = document.querySelectorAll('.reveal, .reveal-left, .reveal-right, .reveal-scale');
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

        revealElements.forEach(el => revealObserver.observe(el));

        // ===== FLOATING CARDS VISIBILITY =====
        setTimeout(() => {
            document.querySelectorAll('.float-card').forEach(card => {
                card.classList.add('visible');
            });
        }, 1200);

        // ===== FAQ ACCORDION =====
        document.querySelectorAll('.faq-question').forEach(btn => {
            btn.addEventListener('click', () => {
                const item = btn.parentElement;
                const isOpen = item.classList.contains('open');

                // Close all
                document.querySelectorAll('.faq-item').forEach(i => i.classList.remove('open'));

                // Toggle current
                if (!isOpen) {
                    item.classList.add('open');
                }
            });
        });

        // ===== COST CALCULATOR =====
        const calcQty = document.getElementById('calcQty');
        const calcCity = document.getElementById('calcCity');
        const calcUrgency = document.getElementById('calcUrgency');
        const calcPrice = document.getElementById('calcPrice');

        function updateCalc() {
            const qty = Math.max(0, parseInt(calcQty.value) || 0);
            const cityRate = parseFloat(calcCity.value) || 1.5;
            const urgencyMult = parseFloat(calcUrgency.value) || 1;
            const total = Math.round(qty * cityRate * urgencyMult);
            calcPrice.textContent = '₹' + total.toLocaleString('en-IN');
        }

        calcQty.addEventListener('input', updateCalc);
        calcCity.addEventListener('change', updateCalc);
        calcUrgency.addEventListener('change', updateCalc);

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