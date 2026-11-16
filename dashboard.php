<?php
/**
 * Adzo - Business Dashboard
 * Shows active jobs, available workers, and lets the business post new jobs.
 */
require_once __DIR__ . '/includes/auth.php';
require_login();  // must be logged in

$user = current_user();
if (!$user) {
    // Edge case: session exists but user was deleted
    logout();
    redirect('login.php');
}

$userId = (int)$user['id'];

// Fetch data for the page
$stats         = get_business_stats($userId);
$jobs          = get_business_jobs($userId);   // all jobs
$activeJobs    = array_filter($jobs, fn($j) => in_array($j['status'], ['pending', 'active'], true));
$workers       = get_all_workers();
$notifications = get_notifications($userId, 8);
$unreadCount   = count_unread_notifications($userId);
$flashMessages = get_flash();

// Format workers for JS (the dashboard JS expects this shape)
$workersJson = array_map(function($w) {
    return [
        'id'       => (int)$w['id'],
        'name'     => $w['full_name'],
        'avatar'   => $w['avatar'],  // full URL
        'rating'   => (float)$w['rating'],
        'jobs'     => (int)$w['jobs_done'],
        'price'    => (float)$w['price_per_piece'],
        'speed'    => $w['speed'] ?? '3-4 hrs',
        'areas'    => worker_areas($w),
        'cats'     => worker_categories($w),
        'online'   => (bool)$w['is_online'],
        'verified' => (bool)$w['is_verified'],
    ];
}, $workers);

// Business location for the topbar
$bizProfile = get_business_profile($userId);
$bizCity    = $bizProfile ? $bizProfile['city'] : 'Jaipur';
$bizName    = $bizProfile ? $bizProfile['business_name'] : ($user['full_name'] ?? 'Business');
$bizArea    = 'Vaishali Nagar';  // Default area; could come from a future profile field
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Adzo Business Dashboard — Post distribution jobs in seconds.">
    <title>Dashboard — Adzo Business</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        *,*::before,*::after{margin:0;padding:0;box-sizing:border-box}
        :root{
            --white:#ffffff;--orange:#f97316;--orange-dark:#ea580c;--orange-darker:#c2410c;
            --orange-light:#fb923c;--amber:#f59e0b;--amber-light:#fbbf24;
            --black:#0a0a0a;--black-light:#1a1a1a;
            --gray-100:#f3f4f6;--gray-200:#e5e7eb;--gray-300:#d1d5db;
            --gray-400:#9ca3af;--gray-500:#6b7280;--gray-600:#4b5563;
            --gray-700:#374151;--gray-800:#1f2937;--gray-900:#111827;
            --green:#22c55e;--red:#ef4444;--yellow:#eab308;
            --surface:rgba(255,255,255,0.025);--surface-hover:rgba(255,255,255,0.05);
            --border:rgba(255,255,255,0.06);--border-hover:rgba(255,255,255,0.12);
            --card-bg:rgba(255,255,255,0.03);
        }
        html{scroll-behavior:smooth}
        body{font-family:'Inter',sans-serif;color:var(--white);background:var(--black);overflow-x:hidden;line-height:1.6}

        .main-bg{position:fixed;top:0;left:0;width:100%;height:100%;z-index:-1;
            background:linear-gradient(135deg,#0a0a0a 0%,#1a0f05 15%,#1f1008 30%,#0d0a05 45%,#0a0a0a 60%,#1a0d03 75%,#0a0a0a 100%);
            background-size:400% 400%;animation:gradientShift 20s ease infinite}
        @keyframes gradientShift{0%{background-position:0% 50%}25%{background-position:100% 0%}50%{background-position:100% 100%}75%{background-position:0% 100%}100%{background-position:0% 50%}}
        .grain{position:fixed;top:0;left:0;width:100%;height:100%;z-index:-1;opacity:0.03;pointer-events:none;
            background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)'/%3E%3C/svg%3E")}

        /* ===== SCROLLBAR ===== */
        ::-webkit-scrollbar{width:6px;height:6px}
        ::-webkit-scrollbar-track{background:transparent}
        ::-webkit-scrollbar-thumb{background:rgba(255,255,255,0.1);border-radius:10px}
        ::-webkit-scrollbar-thumb:hover{background:rgba(255,255,255,0.2)}

        /* ===== TOPBAR ===== */
        .topbar{position:fixed;top:0;left:0;width:100%;z-index:100;background:rgba(10,10,10,0.88);
            backdrop-filter:blur(20px);border-bottom:1px solid var(--border);height:60px;display:flex;align-items:center;padding:0 1.2rem}
        .topbar-inner{max-width:1400px;width:100%;margin:0 auto;display:flex;align-items:center;gap:0.8rem}
        .topbar-logo{display:flex;align-items:center;gap:0.45rem;text-decoration:none;color:var(--white);flex-shrink:0}
        .topbar-logo .li{width:32px;height:32px;background:linear-gradient(135deg,var(--orange),var(--orange-dark));border-radius:8px;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:0.9rem}
        .topbar-logo span{font-family:'Manrope',sans-serif;font-weight:800;font-size:1.15rem;letter-spacing:-0.02em}

        .loc-btn{display:flex;align-items:center;gap:0.4rem;padding:0.4rem 0.7rem 0.4rem 0.5rem;border-radius:10px;background:var(--surface);border:1px solid var(--border);cursor:pointer;transition:all 0.3s ease;flex-shrink:0;position:relative}
        .loc-btn:hover{background:var(--surface-hover);border-color:var(--border-hover)}
        .loc-btn .loc-icon{width:28px;height:28px;border-radius:7px;background:rgba(249,115,22,0.12);display:flex;align-items:center;justify-content:center;color:var(--orange-light);flex-shrink:0}
        .loc-btn .loc-text{text-align:left}
        .loc-btn .loc-name{font-size:0.78rem;font-weight:700;color:var(--white);line-height:1.2}
        .loc-btn .loc-sub{font-size:0.65rem;color:var(--gray-500);line-height:1.2}
        .loc-btn .chev{color:var(--gray-500);transition:transform 0.3s ease;flex-shrink:0}
        .loc-btn:hover .chev{transform:rotate(180deg)}

        .topbar-search{flex:1;max-width:400px;position:relative}
        .topbar-search input{width:100%;padding:0.5rem 1rem 0.5rem 2.2rem;border:1px solid var(--border);border-radius:10px;background:var(--surface);color:var(--white);font-size:0.82rem;font-family:'Inter',sans-serif;outline:none;transition:all 0.3s ease}
        .topbar-search input:focus{border-color:var(--orange);box-shadow:0 0 0 3px rgba(249,115,22,0.08)}
        .topbar-search input::placeholder{color:var(--gray-600)}
        .topbar-search .s-icon{position:absolute;left:0.7rem;top:50%;transform:translateY(-50%);color:var(--gray-500);pointer-events:none}

        .topbar-actions{display:flex;align-items:center;gap:0.5rem;flex-shrink:0;margin-left:auto}
        .tb-btn{width:38px;height:38px;border-radius:10px;border:1px solid var(--border);background:var(--surface);display:flex;align-items:center;justify-content:center;color:var(--gray-400);cursor:pointer;transition:all 0.3s ease;position:relative}
        .tb-btn:hover{background:var(--surface-hover);color:var(--white);border-color:var(--border-hover)}
        .tb-btn .notif-dot{position:absolute;top:6px;right:6px;width:7px;height:7px;border-radius:50%;background:var(--orange);border:2px solid var(--black)}
        .tb-avatar{width:34px;height:34px;border-radius:10px;overflow:hidden;border:2px solid var(--border);cursor:pointer;transition:border-color 0.3s ease}
        .tb-avatar:hover{border-color:var(--orange)}
        .tb-avatar img{width:100%;height:100%;object-fit:cover}

        /* ===== MAIN LAYOUT ===== */
        .main-wrap{padding-top:60px;padding-bottom:90px;min-height:100vh}
        .max-w{max-width:1400px;margin:0 auto;padding:1.2rem}

        /* ===== QUICK STATS ROW ===== */
        .stats-row{display:grid;grid-template-columns:repeat(4,1fr);gap:0.7rem;margin-bottom:1.5rem}
        .stat-card{background:var(--card-bg);border:1px solid var(--border);border-radius:14px;padding:1rem 1.1rem;transition:all 0.3s ease;cursor:default}
        .stat-card:hover{border-color:var(--border-hover);transform:translateY(-2px)}
        .stat-card .sc-top{display:flex;align-items:center;justify-content:space-between;margin-bottom:0.5rem}
        .stat-card .sc-icon{width:36px;height:36px;border-radius:10px;display:flex;align-items:center;justify-content:center}
        .sc-icon.orange{background:rgba(249,115,22,0.1);color:var(--orange-light)}
        .sc-icon.green{background:rgba(34,197,94,0.1);color:var(--green)}
        .sc-icon.amber{background:rgba(245,158,11,0.1);color:var(--amber-light)}
        .sc-icon.blue{background:rgba(59,130,246,0.1);color:#60a5fa}
        .stat-card .sc-badge{font-size:0.65rem;font-weight:600;padding:0.15rem 0.5rem;border-radius:6px}
        .sc-badge.up{background:rgba(34,197,94,0.1);color:var(--green)}
        .sc-badge.down{background:rgba(239,68,68,0.1);color:var(--red)}
        .stat-card .sc-val{font-family:'Manrope',sans-serif;font-size:1.5rem;font-weight:800;letter-spacing:-0.03em;line-height:1}
        .stat-card .sc-label{font-size:0.72rem;color:var(--gray-500);margin-top:0.25rem;font-weight:500}

        /* ===== CATEGORY CHIPS ===== */
        .chips-wrap{margin-bottom:1.5rem;position:relative}
        .chips-scroll{display:flex;gap:0.5rem;overflow-x:auto;padding-bottom:4px;scroll-snap-type:x mandatory;-webkit-overflow-scrolling:touch}
        .chips-scroll::-webkit-scrollbar{height:0}
        .chip{display:flex;align-items:center;gap:0.45rem;padding:0.5rem 1rem;border-radius:100px;border:1px solid var(--border);background:var(--surface);white-space:nowrap;cursor:pointer;transition:all 0.3s ease;scroll-snap-align:start;flex-shrink:0;font-size:0.8rem;font-weight:600;color:var(--gray-400)}
        .chip:hover{background:var(--surface-hover);color:var(--white);border-color:var(--border-hover)}
        .chip.active{background:linear-gradient(135deg,var(--orange),var(--orange-dark));color:var(--white);border-color:transparent;box-shadow:0 4px 15px rgba(249,115,22,0.25)}
        .chip .chip-emoji{font-size:1rem}
        .chip.active .chip-emoji{filter:brightness(1.2)}

        /* ===== SECTION HEADER ===== */
        .sec-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:1rem}
        .sec-head h2{font-family:'Manrope',sans-serif;font-size:1.15rem;font-weight:800;letter-spacing:-0.02em}
        .sec-head .see-all{font-size:0.78rem;color:var(--orange-light);text-decoration:none;font-weight:600;transition:color 0.3s ease}
        .sec-head .see-all:hover{color:var(--amber-light)}

        /* ===== WORKER CARDS GRID ===== */
        .workers-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(270px,1fr));gap:0.8rem;margin-bottom:2rem}

        .w-card{background:var(--card-bg);border:1px solid var(--border);border-radius:16px;padding:1rem;transition:all 0.35s cubic-bezier(0.16,1,0.3,1);position:relative;overflow:hidden;display:flex;flex-direction:column}
        .w-card::after{content:'';position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,transparent,rgba(249,115,22,0.3),transparent);opacity:0;transition:opacity 0.3s ease}
        .w-card:hover{border-color:var(--border-hover);transform:translateY(-3px);box-shadow:0 12px 40px rgba(0,0,0,0.3)}
        .w-card:hover::after{opacity:1}

        .w-card-top{display:flex;gap:0.7rem;margin-bottom:0.7rem}
        .w-avatar{width:48px;height:48px;border-radius:12px;overflow:hidden;flex-shrink:0;position:relative}
        .w-avatar img{width:100%;height:100%;object-fit:cover}
        .w-avatar .online-dot{position:absolute;bottom:1px;right:1px;width:10px;height:10px;border-radius:50%;background:var(--green);border:2px solid rgba(10,10,10,0.9)}
        .w-info{flex:1;min-width:0}
        .w-name{font-weight:700;font-size:0.88rem;display:flex;align-items:center;gap:0.35rem}
        .w-name .verified{color:var(--orange-light);flex-shrink:0}
        .w-meta{font-size:0.7rem;color:var(--gray-500);display:flex;align-items:center;gap:0.4rem;margin-top:0.15rem}
        .w-rating{display:flex;align-items:center;gap:0.2rem;color:var(--amber-light)}
        .w-rating span{font-weight:700;font-size:0.72rem}
        .w-jobs-done{color:var(--gray-500)}

        .w-tags{display:flex;flex-wrap:wrap;gap:0.3rem;margin-bottom:0.7rem}
        .w-tag{font-size:0.65rem;padding:0.2rem 0.5rem;border-radius:6px;background:rgba(255,255,255,0.04);color:var(--gray-400);border:1px solid rgba(255,255,255,0.04)}

        .w-stats{display:grid;grid-template-columns:1fr 1fr 1fr;gap:0.4rem;margin-bottom:0.8rem;padding:0.6rem;background:rgba(255,255,255,0.02);border-radius:10px}
        .w-stat{text-align:center}
        .w-stat-val{font-family:'Manrope',sans-serif;font-weight:800;font-size:0.82rem;color:var(--white)}
        .w-stat-val.price{color:var(--orange-light)}
        .w-stat-label{font-size:0.6rem;color:var(--gray-500);text-transform:uppercase;letter-spacing:0.04em;font-weight:500}

        .w-card-bottom{margin-top:auto;display:flex;align-items:center;gap:0.5rem}
        .w-add-btn{flex:1;padding:0.55rem;border:none;border-radius:10px;font-size:0.8rem;font-weight:700;font-family:'Inter',sans-serif;cursor:pointer;transition:all 0.3s ease;display:flex;align-items:center;justify-content:center;gap:0.35rem}
        .w-add-btn.add{background:linear-gradient(135deg,var(--orange),var(--orange-dark));color:var(--white);position:relative;overflow:hidden}
        .w-add-btn.add::before{content:'';position:absolute;top:0;left:-100%;width:100%;height:100%;background:linear-gradient(90deg,transparent,rgba(255,255,255,0.15),transparent);transition:left 0.5s ease}
        .w-add-btn.add:hover::before{left:100%}
        .w-add-btn.add:hover{box-shadow:0 4px 15px rgba(249,115,22,0.3);transform:translateY(-1px)}
        .w-add-btn.added{background:rgba(34,197,94,0.12);color:var(--green);border:1px solid rgba(34,197,94,0.2)}
        .w-add-btn.added:hover{background:rgba(239,68,68,0.1);color:var(--red);border-color:rgba(239,68,68,0.2)}
        .w-view-btn{width:38px;height:38px;border-radius:10px;border:1px solid var(--border);background:var(--surface);display:flex;align-items:center;justify-content:center;color:var(--gray-400);cursor:pointer;transition:all 0.3s ease;flex-shrink:0}
        .w-view-btn:hover{background:var(--surface-hover);color:var(--white);border-color:var(--border-hover)}

        /* ===== ACTIVE JOBS SECTION ===== */
        .jobs-list{display:flex;flex-direction:column;gap:0.6rem;margin-bottom:2rem}
        .job-card{background:var(--card-bg);border:1px solid var(--border);border-radius:14px;padding:1rem 1.1rem;display:flex;align-items:center;gap:1rem;transition:all 0.3s ease;cursor:pointer}
        .job-card:hover{border-color:var(--border-hover);background:var(--surface-hover)}
        .job-icon{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
        .job-icon.pending{background:rgba(234,179,8,0.1);color:var(--yellow)}
        .job-icon.active{background:rgba(249,115,22,0.1);color:var(--orange-light)}
        .job-icon.completed{background:rgba(34,197,94,0.1);color:var(--green)}
        .job-info{flex:1;min-width:0}
        .job-title{font-weight:700;font-size:0.85rem;margin-bottom:0.15rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .job-sub{font-size:0.7rem;color:var(--gray-500);display:flex;align-items:center;gap:0.6rem;flex-wrap:wrap}
        .job-sub .dot{width:3px;height:3px;border-radius:50%;background:var(--gray-600)}
        .job-right{text-align:right;flex-shrink:0}
        .job-amount{font-family:'Manrope',sans-serif;font-weight:800;font-size:0.95rem;color:var(--orange-light)}
        .job-status{font-size:0.65rem;font-weight:600;padding:0.15rem 0.5rem;border-radius:6px;margin-top:0.2rem;display:inline-block}
        .job-status.pending{background:rgba(234,179,8,0.1);color:var(--yellow)}
        .job-status.active{background:rgba(249,115,22,0.1);color:var(--orange-light)}
        .job-status.completed{background:rgba(34,197,94,0.1);color:var(--green)}
        .job-progress{width:100px;height:4px;background:rgba(255,255,255,0.06);border-radius:4px;margin-top:0.4rem;overflow:hidden}
        .job-progress-fill{height:100%;border-radius:4px;transition:width 0.5s ease}
        .job-progress-fill.pending{background:var(--yellow)}
        .job-progress-fill.active{background:linear-gradient(90deg,var(--orange),var(--amber))}
        .job-progress-fill.completed{background:var(--green)}

        /* ===== STICKY BOTTOM BAR (CART-LIKE) ===== */
        .bottom-bar{position:fixed;bottom:0;left:0;width:100%;z-index:100;background:rgba(10,10,10,0.92);backdrop-filter:blur(20px);border-top:1px solid var(--border);padding:0.8rem 1.2rem;transform:translateY(100%);transition:transform 0.4s cubic-bezier(0.16,1,0.3,1)}
        .bottom-bar.visible{transform:translateY(0)}
        .bottom-inner{max-width:1400px;margin:0 auto;display:flex;align-items:center;gap:1rem}
        .bb-info{flex:1;display:flex;align-items:center;gap:0.8rem;min-width:0}
        .bb-count{width:42px;height:42px;border-radius:12px;background:linear-gradient(135deg,var(--orange),var(--orange-dark));display:flex;align-items:center;justify-content:center;font-family:'Manrope',sans-serif;font-weight:800;font-size:1rem;flex-shrink:0;box-shadow:0 4px 15px rgba(249,115,22,0.3)}
        .bb-text{min-width:0}
        .bb-text-main{font-weight:700;font-size:0.85rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .bb-text-sub{font-size:0.7rem;color:var(--gray-500)}
        .bb-text-sub strong{color:var(--orange-light);font-weight:700}
        .bb-estimate{flex-shrink:0;text-align:right}
        .bb-est-label{font-size:0.65rem;color:var(--gray-500);text-transform:uppercase;letter-spacing:0.06em;font-weight:600}
        .bb-est-val{font-family:'Manrope',sans-serif;font-weight:800;font-size:1.2rem;color:var(--white)}
        .bb-post-btn{padding:0.7rem 1.8rem;border:none;border-radius:12px;background:linear-gradient(135deg,var(--orange),var(--orange-dark));color:var(--white);font-size:0.88rem;font-weight:700;font-family:'Inter',sans-serif;cursor:pointer;transition:all 0.3s ease;position:relative;overflow:hidden;white-space:nowrap;flex-shrink:0}
        .bb-post-btn::before{content:'';position:absolute;top:0;left:-100%;width:100%;height:100%;background:linear-gradient(90deg,transparent,rgba(255,255,255,0.2),transparent);transition:left 0.5s ease}
        .bb-post-btn:hover::before{left:100%}
        .bb-post-btn:hover{box-shadow:0 6px 25px rgba(249,115,22,0.35);transform:translateY(-1px)}

        /* ===== POST JOB MODAL ===== */
        .modal-overlay{position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.75);backdrop-filter:blur(8px);z-index:500;display:none;align-items:flex-end;justify-content:center}
        .modal-overlay.open{display:flex}
        .modal-sheet{width:100%;max-width:560px;max-height:90vh;background:rgba(18,18,18,0.98);border:1px solid var(--border);border-radius:24px 24px 0 0;overflow:hidden;transform:translateY(100%);transition:transform 0.45s cubic-bezier(0.16,1,0.3,1)}
        .modal-overlay.open .modal-sheet{transform:translateY(0)}
        .modal-handle{width:40px;height:4px;border-radius:4px;background:rgba(255,255,255,0.15);margin:0.8rem auto 0}
        .modal-head{padding:1rem 1.5rem 0.8rem;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;background:rgba(18,18,18,0.95);backdrop-filter:blur(10px);z-index:2}
        .modal-head h2{font-family:'Manrope',sans-serif;font-weight:800;font-size:1.15rem;letter-spacing:-0.02em}
        .modal-close{width:34px;height:34px;border-radius:10px;border:1px solid var(--border);background:var(--surface);display:flex;align-items:center;justify-content:center;color:var(--gray-400);cursor:pointer;transition:all 0.3s ease}
        .modal-close:hover{background:var(--surface-hover);color:var(--white)}
        .modal-body{padding:0 1.5rem 1.5rem;overflow-y:auto;max-height:calc(90vh - 70px)}

        .mf-group{margin-bottom:1.2rem}
        .mf-label{display:block;font-size:0.78rem;font-weight:600;color:var(--gray-300);margin-bottom:0.4rem}
        .mf-label .req{color:var(--orange)}
        .mf-input{width:100%;padding:0.7rem 1rem;border:1px solid var(--border);border-radius:10px;background:var(--surface);color:var(--white);font-size:0.85rem;font-family:'Inter',sans-serif;outline:none;transition:all 0.3s ease}
        .mf-input:focus{border-color:var(--orange);box-shadow:0 0 0 3px rgba(249,115,22,0.08)}
        .mf-input::placeholder{color:var(--gray-600)}
        .mf-row{display:grid;grid-template-columns:1fr 1fr;gap:0.8rem}
        .mf-select{cursor:pointer;appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 10px center}
        .mf-textarea{min-height:70px;resize:vertical}

        .mf-file-upload{border:2px dashed var(--border);border-radius:12px;padding:1.5rem;text-align:center;cursor:pointer;transition:all 0.3s ease;position:relative}
        .mf-file-upload:hover{border-color:var(--orange);background:rgba(249,115,22,0.03)}
        .mf-file-upload.has-file{border-color:var(--green);background:rgba(34,197,94,0.03)}
        .mf-file-upload input{position:absolute;inset:0;opacity:0;cursor:pointer}
        .mf-file-upload .fu-icon{width:44px;height:44px;border-radius:12px;background:rgba(249,115,22,0.1);display:flex;align-items:center;justify-content:center;color:var(--orange-light);margin:0 auto 0.6rem}
        .mf-file-upload .fu-text{font-size:0.82rem;font-weight:600;color:var(--gray-300)}
        .mf-file-upload .fu-sub{font-size:0.7rem;color:var(--gray-500);margin-top:0.2rem}
        .mf-file-upload .fu-name{font-size:0.75rem;color:var(--green);font-weight:600;margin-top:0.4rem;display:none}
        .mf-file-upload.has-file .fu-name{display:block}

        .mf-summary{background:rgba(249,115,22,0.05);border:1px solid rgba(249,115,22,0.12);border-radius:14px;padding:1.2rem;margin-bottom:1.2rem}
        .mf-summary-title{font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:var(--orange-light);margin-bottom:0.7rem}
        .mf-summary-row{display:flex;justify-content:space-between;font-size:0.8rem;padding:0.3rem 0;color:var(--gray-400)}
        .mf-summary-row.total{border-top:1px solid rgba(249,115,22,0.12);margin-top:0.5rem;padding-top:0.6rem;color:var(--white);font-weight:700}
        .mf-summary-row.total .val{font-family:'Manrope',sans-serif;font-size:1rem;color:var(--orange-light)}

        .mf-submit{width:100%;padding:0.85rem;border:none;border-radius:12px;background:linear-gradient(135deg,var(--orange),var(--orange-dark));color:var(--white);font-size:0.92rem;font-weight:700;font-family:'Inter',sans-serif;cursor:pointer;transition:all 0.3s ease;position:relative;overflow:hidden;display:flex;align-items:center;justify-content:center;gap:0.4rem}
        .mf-submit::before{content:'';position:absolute;top:0;left:-100%;width:100%;height:100%;background:linear-gradient(90deg,transparent,rgba(255,255,255,0.2),transparent);transition:left 0.5s ease}
        .mf-submit:hover::before{left:100%}
        .mf-submit:hover{box-shadow:0 8px 30px rgba(249,115,22,0.35);transform:translateY(-1px)}

        /* ===== TOAST ===== */
        .toast{position:fixed;bottom:110px;left:50%;transform:translateX(-50%) translateY(30px);padding:0.7rem 1.2rem;background:rgba(34,197,94,0.15);border:1px solid rgba(34,197,94,0.3);backdrop-filter:blur(20px);border-radius:12px;color:var(--white);font-size:0.82rem;font-weight:600;z-index:600;transition:all 0.4s cubic-bezier(0.16,1,0.3,1);display:flex;align-items:center;gap:0.4rem;opacity:0;pointer-events:none;white-space:nowrap}
        .toast.show{opacity:1;transform:translateX(-50%) translateY(0);pointer-events:auto}
        .toast.error{background:rgba(239,68,68,0.15);border-color:rgba(239,68,68,0.3)}

        /* ===== EMPTY STATE ===== */
        .empty-state{text-align:center;padding:2rem;color:var(--gray-500)}
        .empty-state i{margin-bottom:0.5rem;opacity:0.3}

        /* ===== RESPONSIVE ===== */
        @media(max-width:1024px){
            .stats-row{grid-template-columns:repeat(2,1fr)}
            .topbar-search{max-width:280px}
        }
        @media(max-width:768px){
            .topbar-search{display:none}
            .stats-row{grid-template-columns:1fr 1fr}
            .workers-grid{grid-template-columns:1fr 1fr}
            .loc-btn .loc-sub{display:none}
            .bb-estimate{display:none}
            .mf-row{grid-template-columns:1fr}
            .job-card{flex-wrap:wrap}
            .job-right{width:100%;display:flex;align-items:center;justify-content:space-between}
        }
        @media(max-width:480px){
            .workers-grid{grid-template-columns:1fr}
            .stats-row{grid-template-columns:1fr 1fr;gap:0.5rem}
            .stat-card{padding:0.8rem}
            .stat-card .sc-val{font-size:1.2rem}
        }

        /* ===== PAGE LOADER ===== */
        .page-loader{position:fixed;top:0;left:0;width:100%;height:100%;background:var(--black);z-index:9999;display:flex;align-items:center;justify-content:center;transition:opacity 0.6s ease,visibility 0.6s ease}
        .page-loader.hidden{opacity:0;visibility:hidden}
        .loader-spinner{width:36px;height:36px;border:3px solid rgba(255,255,255,0.1);border-top-color:var(--orange);border-radius:50%;animation:spin 0.8s linear infinite}
        @keyframes spin{to{transform:rotate(360deg)}}

        /* ===== NOTIFICATION PANEL ===== */
        .notif-panel{position:fixed;top:60px;right:1rem;width:360px;max-height:420px;background:rgba(16,16,16,0.98);border:1px solid var(--border);border-radius:16px;overflow:hidden;z-index:200;display:none;box-shadow:0 20px 60px rgba(0,0,0,0.5);backdrop-filter:blur(20px)}
        .notif-panel.open{display:block;animation:slideDown 0.3s ease}
        @keyframes slideDown{from{opacity:0;transform:translateY(-10px)}to{opacity:1;transform:translateY(0)}}
        .notif-head{padding:0.9rem 1rem;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between}
        .notif-head h3{font-weight:700;font-size:0.88rem}
        .notif-clear{font-size:0.72rem;color:var(--orange-light);cursor:pointer;font-weight:600;background:none;border:none;font-family:'Inter',sans-serif}
        .notif-list{overflow-y:auto;max-height:340px}
        .notif-item{padding:0.8rem 1rem;border-bottom:1px solid rgba(255,255,255,0.03);display:flex;gap:0.7rem;transition:background 0.2s ease;cursor:pointer}
        .notif-item:hover{background:var(--surface-hover)}
        .notif-item.unread{background:rgba(249,115,22,0.03)}
        .notif-dot{width:8px;height:8px;border-radius:50%;background:var(--orange);flex-shrink:0;margin-top:5px}
        .notif-dot.read{background:transparent}
        .notif-text{font-size:0.78rem;color:var(--gray-300);line-height:1.5}
        .notif-time{font-size:0.65rem;color:var(--gray-600);margin-top:0.15rem}
    </style>
</head>
<body>

<div class="page-loader" id="pageLoader"><div class="loader-spinner"></div></div>
<div class="main-bg"></div>
<div class="grain"></div>
<div class="orb orb-1"></div>
<div class="orb orb-2"></div>

<!-- ===== TOPBAR ===== -->
<header class="topbar">
    <div class="topbar-inner">
        <a href="index.php" class="topbar-logo">
            <div class="li">A</div>
            <span>Adzo</span>
        </a>

        <div class="loc-btn" onclick="showToast('Location picker coming soon!')">
            <div class="loc-icon"><i data-lucide="map-pin" style="width:15px;height:15px"></i></div>
            <div class="loc-text">
                <div class="loc-name"><?php echo e($bizName); ?></div>
                <div class="loc-sub"><?php echo e($bizCity); ?> &middot; Logged in</div>
            </div>
            <i data-lucide="chevron-down" class="chev" style="width:14px;height:14px"></i>
        </div>

        <div class="topbar-search">
            <i data-lucide="search" class="s-icon" style="width:16px;height:16px"></i>
            <input type="text" placeholder="Search workers, areas, services..." id="searchInput" oninput="filterWorkers()">
        </div>

        <div class="topbar-actions">
            <button class="tb-btn" onclick="toggleNotif()" aria-label="Notifications">
                <i data-lucide="bell" style="width:18px;height:18px"></i>
                <?php if ($unreadCount > 0): ?>
                <span class="notif-dot"></span>
                <?php endif; ?>
            </button>
            <button class="tb-btn" onclick="showToast('Settings coming soon!')" aria-label="Settings">
                <i data-lucide="settings" style="width:18px;height:18px"></i>
            </button>
            <a href="logout.php" class="tb-avatar" title="Log Out" style="display:flex;align-items:center;justify-content:center;text-decoration:none;color:var(--gray-400);" onmouseover="this.style.color='var(--orange-light)'" onmouseout="this.style.color='var(--gray-400)'">
                <i data-lucide="log-out" style="width:18px;height:18px"></i>
            </a>
        </div>
    </div>
</header>

<!-- Notification Panel -->
<div class="notif-panel" id="notifPanel">
    <div class="notif-head">
        <h3>Notifications</h3>
        <button class="notif-clear" onclick="clearNotifs()">Mark all read</button>
    </div>
    <div class="notif-list" id="notifList">
        <?php if (empty($notifications)): ?>
            <div class="notif-item">
                <div class="notif-dot read"></div>
                <div>
                    <div class="notif-text">No notifications yet. Post your first job to get started!</div>
                    <div class="notif-time">Just now</div>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($notifications as $n): ?>
            <div class="notif-item <?php echo $n['is_read'] ? '' : 'unread'; ?>">
                <div class="notif-dot <?php echo $n['is_read'] ? 'read' : ''; ?>"></div>
                <div>
                    <div class="notif-text"><?php echo e($n['message']); ?></div>
                    <div class="notif-time"><?php echo e(time_ago($n['created_at'])); ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<!-- ===== MAIN CONTENT ===== -->
<main class="main-wrap">
    <div class="max-w">

        <!-- Flash Messages -->
        <?php foreach ($flashMessages as $fm): ?>
        <div style="background:rgba(34,197,94,0.12);border:1px solid rgba(34,197,94,0.3);border-radius:12px;padding:0.85rem 1.2rem;margin-bottom:1.2rem;display:flex;align-items:center;gap:0.6rem;color:#86efac;font-size:0.85rem;font-weight:500;">
            <i data-lucide="check-circle" style="width:18px;height:18px;flex-shrink:0;"></i>
            <span><?php echo e($fm['message']); ?></span>
        </div>
        <?php endforeach; ?>

        <!-- Quick Stats -->
        <div class="stats-row">
            <div class="stat-card">
                <div class="sc-top">
                    <div class="sc-icon orange"><i data-lucide="clipboard-list" style="width:18px;height:18px"></i></div>
                    <span class="sc-badge up">live</span>
                </div>
                <div class="sc-val"><?php echo (int)$stats['active']; ?></div>
                <div class="sc-label">Active Jobs</div>
            </div>
            <div class="stat-card">
                <div class="sc-top">
                    <div class="sc-icon green"><i data-lucide="check-circle-2" style="width:18px;height:18px"></i></div>
                    <span class="sc-badge up">all time</span>
                </div>
                <div class="sc-val"><?php echo (int)$stats['completed']; ?></div>
                <div class="sc-label">Completed</div>
            </div>
            <div class="stat-card">
                <div class="sc-top">
                    <div class="sc-icon amber"><i data-lucide="indian-rupee" style="width:18px;height:18px"></i></div>
                    <span class="sc-badge up">total</span>
                </div>
                <div class="sc-val"><?php echo rupee_short($stats['spent']); ?></div>
                <div class="sc-label">Total Spent</div>
            </div>
            <div class="stat-card">
                <div class="sc-top">
                    <div class="sc-icon blue"><i data-lucide="users" style="width:18px;height:18px"></i></div>
                    <span class="sc-badge up">unique</span>
                </div>
                <div class="sc-val"><?php echo (int)$stats['workers_used']; ?></div>
                <div class="sc-label">Workers Used</div>
            </div>
        </div>

        <!-- Category Chips -->
        <div class="chips-wrap">
            <div class="chips-scroll" id="chipsScroll">
                <button class="chip active" data-cat="all" onclick="filterCategory('all',this)"><span class="chip-emoji">📋</span> All Services</button>
                <button class="chip" data-cat="pamphlet" onclick="filterCategory('pamphlet',this)"><span class="chip-emoji">📰</span> Pamphlets</button>
                <button class="chip" data-cat="flyer" onclick="filterCategory('flyer',this)"><span class="chip-emoji">📄</span> Flyers</button>
                <button class="chip" data-cat="doorhanger" onclick="filterCategory('doorhanger',this)"><span class="chip-emoji">🚪</span> Door Hangers</button>
                <button class="chip" data-cat="sampler" onclick="filterCategory('sampler',this)"><span class="chip-emoji">🎁</span> Product Samplers</button>
                <button class="chip" data-cat="brochure" onclick="filterCategory('brochure',this)"><span class="chip-emoji">📖</span> Brochures</button>
                <button class="chip" data-cat="newspaper" onclick="filterCategory('newspaper',this)"><span class="chip-emoji">🗞️</span> Newspaper Inserts</button>
                <button class="chip" data-cat="poster" onclick="filterCategory('poster',this)"><span class="chip-emoji">📌</span> Poster Pastings</button>
                <button class="chip" data-cat="standee" onclick="filterCategory('standee',this)"><span class="chip-emoji">🪧</span> Standee Placement</button>
            </div>
        </div>

        <!-- Active Jobs -->
        <div class="sec-head">
            <h2>📍 Active Jobs</h2>
            <a href="#" class="see-all" onclick="showToast('All jobs page coming soon!');return false;">View All →</a>
        </div>
        <div class="jobs-list">
            <?php if (empty($activeJobs)): ?>
                <div class="empty-state" style="padding:2.5rem 1rem;text-align:center;">
                    <i data-lucide="inbox" style="width:42px;height:42px;color:var(--gray-600);opacity:0.5;"></i>
                    <p style="font-size:0.95rem;font-weight:700;color:var(--gray-400);margin-top:0.6rem;">No active jobs yet</p>
                    <p style="font-size:0.82rem;color:var(--gray-500);margin-top:0.25rem;">Select workers below and post your first distribution job to see it here.</p>
                </div>
            <?php else: ?>
                <?php
                $jobIcons = [
                    'pending'   => ['icon' => 'clock',  'label' => 'Pending'],
                    'active'    => ['icon' => 'truck',  'label' => 'In Progress'],
                    'completed' => ['icon' => 'check-circle-2', 'label' => 'Completed'],
                ];
                foreach ($activeJobs as $job):
                    $st = $job['status'];
                    $ic = $jobIcons[$st] ?? $jobIcons['pending'];
                    $workerLabel = !empty($job['worker_names']) ? $job['worker_names'] : 'Waiting for worker';
                ?>
                <div class="job-card" onclick="showToast('Job #<?php echo (int)$job['id']; ?> details coming soon!')">
                    <div class="job-icon <?php echo e($st); ?>"><i data-lucide="<?php echo e($ic['icon']); ?>" style="width:20px;height:20px"></i></div>
                    <div class="job-info">
                        <div class="job-title">#<?php echo (int)$job['id']; ?> — <?php echo e($job['title']); ?></div>
                        <div class="job-sub">
                            <span><?php echo (int)$job['quantity']; ?> pcs</span><span class="dot"></span>
                            <span><?php echo e($workerLabel); ?></span><span class="dot"></span>
                            <span>Due: <?php echo e(format_date_human($job['delivery_date'])); ?>, <?php echo e(format_time_slot($job['time_slot'])); ?></span>
                        </div>
                    </div>
                    <div class="job-right">
                        <div class="job-amount"><?php echo rupee($job['total_cost']); ?></div>
                        <span class="job-status <?php echo e($st); ?>"><?php echo e($ic['label']); ?></span>
                        <div class="job-progress"><div class="job-progress-fill <?php echo e($st); ?>" style="width:<?php echo (int)$job['progress']; ?>%"></div></div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Available Workers -->
        <div class="sec-head">
            <h2>⚡ Available Workers Near You</h2>
            <a href="#" class="see-all" onclick="showToast('Full worker list coming soon!');return false;">See All →</a>
        </div>
        <div class="workers-grid" id="workersGrid">
            <!-- Workers injected by JS -->
        </div>

        <!-- Empty state (hidden by default) -->
        <div class="empty-state" id="emptyState" style="display:none">
            <i data-lucide="search-x" style="width:40px;height:40px"></i>
            <p style="font-size:0.88rem;font-weight:600">No workers found</p>
            <p style="font-size:0.78rem;margin-top:0.2rem">Try a different category or search term</p>
        </div>

    </div>
</main>

<!-- ===== STICKY BOTTOM BAR ===== -->
<div class="bottom-bar" id="bottomBar">
    <div class="bottom-inner">
        <div class="bb-info">
            <div class="bb-count" id="bbCount">0</div>
            <div class="bb-text">
                <div class="bb-text-main" id="bbText">No workers selected</div>
                <div class="bb-text-sub" id="bbSub">Add workers to post a job</div>
            </div>
        </div>
        <div class="bb-estimate">
            <div class="bb-est-label">Est. Total</div>
            <div class="bb-est-val" id="bbTotal">₹0</div>
        </div>
        <button class="bb-post-btn" onclick="openPostModal()">Post Job →</button>
    </div>
</div>

<!-- ===== POST JOB MODAL ===== -->
<div class="modal-overlay" id="postModal">
    <div class="modal-sheet">
        <div class="modal-handle"></div>
        <div class="modal-head">
            <h2>Post Distribution Job</h2>
            <button class="modal-close" onclick="closePostModal()"><i data-lucide="x" style="width:18px;height:18px"></i></button>
        </div>
        <div class="modal-body">
            <form id="postJobForm" method="POST" action="api/post_job.php" enctype="multipart/form-data" onsubmit="return handlePostJob(event)">
                <div class="mf-group">
                    <label class="mf-label">Job Title <span class="req">*</span></label>
                    <input type="text" class="mf-input" id="mjTitle" name="title" placeholder="e.g. Restaurant Menu Distribution" required>
                </div>
                <div class="mf-row">
                    <div class="mf-group">
                        <label class="mf-label">Quantity <span class="req">*</span></label>
                        <input type="number" class="mf-input" id="mjQty" name="quantity" placeholder="e.g. 500" min="10" required oninput="updateModalSummary()">
                    </div>
                    <div class="mf-group">
                        <label class="mf-label">Delivery Date <span class="req">*</span></label>
                        <input type="date" class="mf-input" id="mjDate" name="delivery_date" required>
                    </div>
                </div>
                <div class="mf-row">
                    <div class="mf-group">
                        <label class="mf-label">Time Slot <span class="req">*</span></label>
                        <select class="mf-input mf-select" id="mjTime" name="time_slot" required>
                            <option value="" disabled selected>Select slot</option>
                            <option value="morning">Morning (6 AM – 10 AM)</option>
                            <option value="afternoon">Afternoon (11 AM – 3 PM)</option>
                            <option value="evening">Evening (4 PM – 7 PM)</option>
                            <option value="night">Night (7 PM – 10 PM)</option>
                        </select>
                    </div>
                    <div class="mf-group">
                        <label class="mf-label">Urgency</label>
                        <select class="mf-input mf-select" id="mjUrgency" name="urgency" onchange="updateModalSummary()">
                            <option value="normal">Normal (3–5 days)</option>
                            <option value="express">Express (+30%)</option>
                            <option value="sameday">Same Day (+60%)</option>
                        </select>
                    </div>
                </div>
                <div class="mf-group">
                    <label class="mf-label">Target Areas <span class="req">*</span></label>
                    <input type="text" class="mf-input" id="mjAreas" name="target_areas" placeholder="e.g. Vaishali Nagar, Sector 5, Shyam Nagar" required>
                </div>
                <div class="mf-group">
                    <label class="mf-label">Special Instructions</label>
                    <textarea class="mf-input mf-textarea" id="mjNotes" name="instructions" placeholder="e.g. Focus on houses only, avoid shops and apartments with 'No Advertisement' boards..."></textarea>
                </div>
                <div class="mf-group">
                    <label class="mf-label">Upload Pamphlet Design <span class="req">*</span></label>
                    <div class="mf-file-upload" id="fileUpload">
                        <input type="file" accept=".pdf,.jpg,.jpeg,.png" id="mjFile" name="pamphlet_file" onchange="handleFileUpload(this)">
                        <div class="fu-icon"><i data-lucide="upload-cloud" style="width:22px;height:22px"></i></div>
                        <div class="fu-text">Click to upload or drag & drop</div>
                        <div class="fu-sub">PDF, JPG, PNG — Max 10MB</div>
                        <div class="fu-name" id="fuName"></div>
                    </div>
                </div>

                <!-- Summary -->
                <div class="mf-summary" id="modalSummary">
                    <div class="mf-summary-title">Order Summary</div>
                    <div class="mf-summary-row"><span>Workers Selected</span><span id="msWorkers">0</span></div>
                    <div class="mf-summary-row"><span>Quantity</span><span id="msQty">0</span></div>
                    <div class="mf-summary-row"><span>Base Cost</span><span id="msBase">₹0</span></div>
                    <div class="mf-summary-row"><span>Urgency Surcharge</span><span id="msUrgency">₹0</span></div>
                    <div class="mf-summary-row"><span>Platform Fee (5%)</span><span id="msFee">₹0</span></div>
                    <div class="mf-summary-row total"><span>Total</span><span class="val" id="msTotal">₹0</span></div>
                </div>

                <button type="submit" class="mf-submit" id="mjSubmitBtn">
                    <i data-lucide="send" style="width:18px;height:18px"></i>
                    <span>Confirm & Post Job</span>
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Toast -->
<div class="toast" id="toast"><i data-lucide="check-circle" style="width:16px;height:16px;flex-shrink:0"></i><span id="toastMsg">Done!</span></div>

<script>
// ===== PAGE LOADER =====
window.addEventListener('load',()=>{setTimeout(()=>{document.getElementById('pageLoader').classList.add('hidden')},300)});
lucide.createIcons();

// ===== WORKER DATA (from PHP/MySQL) =====
const workers = <?php echo json_encode($workersJson, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;

let selectedWorkers = new Set();
let activeCategory = 'all';
let searchQuery = '';

// ===== RENDER WORKERS =====
function renderWorkers(){
    const grid = document.getElementById('workersGrid');
    const empty = document.getElementById('emptyState');
    let filtered = workers.filter(w=>{
        const catMatch = activeCategory==='all' || w.cats.includes(activeCategory);
        const searchMatch = !searchQuery || w.name.toLowerCase().includes(searchQuery) || w.areas.some(a=>a.toLowerCase().includes(searchQuery));
        return catMatch && searchMatch;
    });
    if(filtered.length===0){
        grid.innerHTML='';
        empty.style.display='block';
        lucide.createIcons();
        return;
    }
    empty.style.display='none';
    grid.innerHTML = filtered.map(w=>{
        const isSelected = selectedWorkers.has(w.id);
        return `
        <div class="w-card" data-id="${w.id}">
            <div class="w-card-top">
                <div class="w-avatar">
                    <img src="${w.avatar}" alt="${w.name}" onerror="this.src='https://picsum.photos/seed/w${w.id}/96/96.jpg'">
                    ${w.online?'<div class="online-dot"></div>':''}
                </div>
                <div class="w-info">
                    <div class="w-name">${w.name} ${w.verified?'<i data-lucide="badge-check" class="verified" style="width:14px;height:14px"></i>':''}</div>
                    <div class="w-meta">
                        <div class="w-rating"><i data-lucide="star" style="width:11px;height:11px;fill:currentColor"></i><span>${w.rating}</span></div>
                        <span class="w-jobs-done">${w.jobs} jobs</span>
                        <span>•</span>
                        <span>${w.speed}</span>
                    </div>
                </div>
            </div>
            <div class="w-tags">${w.areas.map(a=>`<span class="w-tag">${a}</span>`).join('')}</div>
            <div class="w-stats">
                <div class="w-stat"><div class="w-stat-val price">₹${w.price.toFixed(2)}</div><div class="w-stat-label">Per piece</div></div>
                <div class="w-stat"><div class="w-stat-val">${w.speed}</div><div class="w-stat-label">Speed</div></div>
                <div class="w-stat"><div class="w-stat-val">${w.online?'🟢 Online':'⚪ Offline'}</div><div class="w-stat-label">Status</div></div>
            </div>
            <div class="w-card-bottom">
                <button class="w-add-btn ${isSelected?'added':'add'}" onclick="toggleWorker(${w.id})">
                    ${isSelected
                        ?'<i data-lucide="check" style="width:15px;height:15px"></i> Added'
                        :'<i data-lucide="plus" style="width:15px;height:15px"></i> Add to Job'}
                </button>
                <button class="w-view-btn" onclick="showToast('Worker profile coming soon!')" aria-label="View profile"><i data-lucide="user" style="width:16px;height:16px"></i></button>
            </div>
        </div>`;
    }).join('');
    lucide.createIcons();
}

// ===== TOGGLE WORKER SELECTION =====
function toggleWorker(id){
    if(selectedWorkers.has(id)){
        selectedWorkers.delete(id);
        const w = workers.find(x=>x.id===id);
        showToast(`${w.name} removed`, 'error');
    } else {
        selectedWorkers.add(id);
        const w = workers.find(x=>x.id===id);
        showToast(`${w.name} added to job`);
    }
    renderWorkers();
    updateBottomBar();
}

// ===== UPDATE BOTTOM BAR =====
function updateBottomBar(){
    const bar = document.getElementById('bottomBar');
    const count = selectedWorkers.size;
    const countEl = document.getElementById('bbCount');
    const textEl = document.getElementById('bbText');
    const subEl = document.getElementById('bbSub');
    const totalEl = document.getElementById('bbTotal');

    if(count > 0){
        bar.classList.add('visible');
        countEl.textContent = count;
        const names = [...selectedWorkers].map(id=>workers.find(w=>w.id===id).name.split(' ')[0]);
        textEl.textContent = names.length <= 3 ? names.join(', ') : names.slice(0,3).join(', ') + ` +${names.length-3} more`;
        subEl.innerHTML = `Avg. <strong>₹${getAvgPrice().toFixed(2)}/pc</strong> • ${count} worker${count>1?'s':''} assigned`;
        totalEl.textContent = '₹' + getEstTotal(500).toLocaleString('en-IN');
    } else {
        bar.classList.remove('visible');
    }
}

function getAvgPrice(){
    if(selectedWorkers.size===0) return 0;
    let sum = 0;
    selectedWorkers.forEach(id=>{sum += workers.find(w=>w.id===id).price});
    return sum / selectedWorkers.size;
}

function getEstTotal(qty){
    return Math.round(qty * getAvgPrice() * 1.05);
}

// ===== CATEGORY FILTER =====
function filterCategory(cat, el){
    activeCategory = cat;
    document.querySelectorAll('.chip').forEach(c=>c.classList.remove('active'));
    el.classList.add('active');
    renderWorkers();
}

// ===== SEARCH FILTER =====
function filterWorkers(){
    searchQuery = document.getElementById('searchInput').value.toLowerCase().trim();
    renderWorkers();
}

// ===== NOTIFICATION PANEL =====
function toggleNotif(){
    const panel = document.getElementById('notifPanel');
    panel.classList.toggle('open');
}
function clearNotifs(){
    document.querySelectorAll('.notif-dot').forEach(d=>d.classList.add('read'));
    document.querySelectorAll('.notif-item').forEach(i=>i.classList.remove('unread'));
    const bd = document.querySelector('.tb-btn .notif-dot');
    if (bd) bd.style.display = 'none';
    showToast('All marked as read');
    // Persist to server (fire-and-forget)
    fetch('api/mark_read.php', { method: 'POST' }).catch(()=>{});
}
document.addEventListener('click',(e)=>{
    const panel = document.getElementById('notifPanel');
    const btn = e.target.closest('.tb-btn');
    if(!panel.contains(e.target) && !btn) panel.classList.remove('open');
});

// ===== POST JOB MODAL =====
function openPostModal(){
    if(selectedWorkers.size===0){showToast('Select at least one worker!','error');return}
    document.getElementById('postModal').classList.add('open');
    document.body.style.overflow='hidden';
    // Set min date to today
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('mjDate').min = today;
    updateModalSummary();
    lucide.createIcons();
}
function closePostModal(){
    document.getElementById('postModal').classList.remove('open');
    document.body.style.overflow='';
}
document.getElementById('postModal').addEventListener('click',(e)=>{
    if(e.target===document.getElementById('postModal')) closePostModal();
});

function handleFileUpload(input){
    const wrap = document.getElementById('fileUpload');
    const nameEl = document.getElementById('fuName');
    if(input.files && input.files[0]){
        nameEl.textContent = '✓ ' + input.files[0].name;
        wrap.classList.add('has-file');
    } else {
        nameEl.textContent = '';
        wrap.classList.remove('has-file');
    }
}

function updateModalSummary(){
    const qty = parseInt(document.getElementById('mjQty').value) || 0;
    const urgency = document.getElementById('mjUrgency').value;
    const avgPrice = getAvgPrice();
    const urgencyMult = urgency==='express'?1.3:urgency==='sameday'?1.6:1;
    const base = Math.round(qty * avgPrice);
    const urgencySurcharge = Math.round(base * (urgencyMult - 1));
    const fee = Math.round((base + urgencySurcharge) * 0.05);
    const total = base + urgencySurcharge + fee;

    document.getElementById('msWorkers').textContent = selectedWorkers.size;
    document.getElementById('msQty').textContent = qty.toLocaleString('en-IN');
    document.getElementById('msBase').textContent = '₹' + base.toLocaleString('en-IN');
    document.getElementById('msUrgency').textContent = '₹' + urgencySurcharge.toLocaleString('en-IN');
    document.getElementById('msFee').textContent = '₹' + fee.toLocaleString('en-IN');
    document.getElementById('msTotal').textContent = '₹' + total.toLocaleString('en-IN');
}

function handlePostJob(e){
    e.preventDefault();
    const title = document.getElementById('mjTitle').value.trim();
    const qty = document.getElementById('mjQty').value;
    const date = document.getElementById('mjDate').value;
    const time = document.getElementById('mjTime').value;
    const areas = document.getElementById('mjAreas').value.trim();
    const file = document.getElementById('mjFile').files[0];

    if(!title||!qty||!date||!time||!areas||!file){
        showToast('Please fill all required fields including pamphlet file','error');
        return false;
    }
    if(selectedWorkers.size === 0){
        showToast('Select at least one worker','error');
        return false;
    }

    const btn = document.getElementById('mjSubmitBtn');
    btn.innerHTML = '<div class="loader-spinner" style="width:20px;height:20px;border-width:2.5px"></div> Posting...';
    btn.disabled = true;

    // Build FormData from the form + selected workers
    const formData = new FormData(document.getElementById('postJobForm'));
    // Append selected worker IDs (multiple values with same key)
    selectedWorkers.forEach(id => formData.append('worker_ids[]', id));

    // AJAX submit to api/post_job.php
    fetch('api/post_job.php', {
        method: 'POST',
        body: formData,
    })
    .then(r => r.json())
    .then(data => {
        btn.innerHTML = '<i data-lucide="send" style="width:18px;height:18px"></i><span>Confirm & Post Job</span>';
        btn.disabled = false;
        lucide.createIcons();

        if (data.ok) {
            closePostModal();
            selectedWorkers.clear();
            renderWorkers();
            updateBottomBar();
            document.getElementById('postJobForm').reset();
            document.getElementById('fileUpload').classList.remove('has-file');
            document.getElementById('fuName').textContent = '';
            showToast(data.message || 'Job posted successfully! Workers will be notified.');
            // Reload the page after a short delay so the new job appears in the list
            setTimeout(() => { window.location.reload(); }, 1400);
        } else {
            showToast(data.error || 'Failed to post job. Please try again.', 'error');
        }
    })
    .catch(err => {
        btn.innerHTML = '<i data-lucide="send" style="width:18px;height:18px"></i><span>Confirm & Post Job</span>';
        btn.disabled = false;
        lucide.createIcons();
        showToast('Network error. Please check your connection and try again.', 'error');
    });
    return false;
}

// ===== TOAST =====
let toastTimer;
function showToast(msg, type=''){
    const t = document.getElementById('toast');
    const m = document.getElementById('toastMsg');
    m.textContent = msg;
    t.className = 'toast ' + type;
    clearTimeout(toastTimer);
    requestAnimationFrame(()=>t.classList.add('show'));
    toastTimer = setTimeout(()=>t.classList.remove('show'),2500);
    lucide.createIcons();
}

// ===== INIT =====
renderWorkers();
</script>
<script src="assets/js/script.js"></script>
</body>
</html>