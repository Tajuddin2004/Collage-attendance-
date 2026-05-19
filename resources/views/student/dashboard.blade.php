<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - College Attendance System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="manifest" href="/manifest.json">
    <style>
        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --primary-light: #818cf8;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --info: #3b82f6;
            --bg: #0f0f1a;
            --surface: #1a1a2e;
            --surface2: #16213e;
            --surface3: #0f3460;
            --border: rgba(255,255,255,0.08);
            --text: #e2e8f0;
            --text-muted: #94a3b8;
            --text-dim: #64748b;
            --radius: 16px;
            --radius-sm: 10px;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
        }

        /* ── Sidebar ── */
        .sidebar {
            position: fixed; left: 0; top: 0; bottom: 0;
            width: 260px;
            background: var(--surface);
            border-right: 1px solid var(--border);
            display: flex; flex-direction: column;
            z-index: 100;
            transition: transform 0.3s ease;
        }
        .sidebar-logo {
            padding: 28px 24px 20px;
            border-bottom: 1px solid var(--border);
        }
        .sidebar-logo h2 {
            font-size: 18px; font-weight: 700;
            background: linear-gradient(135deg, var(--primary-light), #a78bfa);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .sidebar-logo p { font-size: 11px; color: var(--text-dim); margin-top: 2px; }
        .sidebar-user {
            padding: 20px 24px;
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center; gap: 12px;
        }
        .user-avatar {
            width: 42px; height: 42px; border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), #a78bfa);
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 16px; color: white; flex-shrink: 0;
        }
        .user-info h4 { font-size: 13px; font-weight: 600; }
        .user-info p { font-size: 11px; color: var(--text-muted); }
        .sidebar-nav { flex: 1; padding: 16px 12px; overflow-y: auto; }
        .nav-label {
            font-size: 10px; font-weight: 600; color: var(--text-dim);
            letter-spacing: 1px; text-transform: uppercase;
            padding: 8px 12px; margin-top: 8px;
        }
        .nav-item {
            display: flex; align-items: center; gap: 12px;
            padding: 11px 14px; border-radius: var(--radius-sm);
            color: var(--text-muted); cursor: pointer;
            transition: all 0.2s; text-decoration: none;
            font-size: 14px; font-weight: 500;
            margin-bottom: 2px;
        }
        .nav-item:hover { background: rgba(99,102,241,0.1); color: var(--text); }
        .nav-item.active { background: linear-gradient(135deg, rgba(99,102,241,0.25), rgba(167,139,250,0.15)); color: var(--primary-light); }
        .nav-item .icon { font-size: 18px; width: 22px; text-align: center; }
        .sidebar-footer {
            padding: 16px 12px;
            border-top: 1px solid var(--border);
        }
        .logout-btn {
            display: flex; align-items: center; gap: 10px;
            padding: 11px 14px; border-radius: var(--radius-sm);
            color: var(--danger); cursor: pointer;
            transition: all 0.2s; font-size: 14px; font-weight: 500;
            border: none; background: none; width: 100%;
        }
        .logout-btn:hover { background: rgba(239,68,68,0.1); }

        /* ── Main ── */
        .main {
            margin-left: 260px;
            min-height: 100vh;
            padding: 32px;
            max-width: calc(100vw - 260px);
        }
        .topbar {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 32px;
        }
        .topbar h1 { font-size: 24px; font-weight: 700; }
        .topbar p { font-size: 14px; color: var(--text-muted); margin-top: 2px; }
        .topbar-right { display: flex; align-items: center; gap: 16px; }
        .notif-btn {
            position: relative; width: 42px; height: 42px;
            background: var(--surface); border: 1px solid var(--border);
            border-radius: 12px; display: flex; align-items: center; justify-content: center;
            cursor: pointer; font-size: 18px; transition: all 0.2s;
        }
        .notif-btn:hover { border-color: var(--primary); }
        .notif-badge {
            position: absolute; top: -4px; right: -4px;
            background: var(--danger); color: white; font-size: 9px; font-weight: 700;
            width: 18px; height: 18px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
        }
        .scan-btn {
            display: flex; align-items: center; gap: 8px;
            padding: 10px 18px; border-radius: 12px;
            background: linear-gradient(135deg, var(--primary), #a78bfa);
            color: white; font-size: 14px; font-weight: 600;
            cursor: pointer; border: none; transition: all 0.2s;
            box-shadow: 0 4px 20px rgba(99,102,241,0.4);
        }
        .scan-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(99,102,241,0.5); }

        /* ── Stats Grid ── */
        .stats-grid {
            display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px;
            margin-bottom: 28px;
        }
        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 22px 24px;
            position: relative; overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .stat-card:hover { transform: translateY(-3px); box-shadow: 0 12px 30px rgba(0,0,0,0.3); }
        .stat-card::before {
            content: ''; position: absolute;
            top: 0; left: 0; right: 0; height: 2px;
            background: linear-gradient(90deg, var(--card-color, var(--primary)), transparent);
        }
        .stat-icon {
            width: 44px; height: 44px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px; margin-bottom: 16px;
            background: rgba(var(--card-rgb, 99,102,241), 0.15);
        }
        .stat-value { font-size: 32px; font-weight: 800; line-height: 1; }
        .stat-label { font-size: 13px; color: var(--text-muted); margin-top: 6px; }
        .stat-change {
            font-size: 12px; margin-top: 8px; font-weight: 500;
            display: flex; align-items: center; gap: 4px;
        }

        /* ── Subject Cards ── */
        .section-header {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 18px;
        }
        .section-title { font-size: 17px; font-weight: 700; }
        .section-link {
            font-size: 13px; color: var(--primary-light); cursor: pointer;
            text-decoration: none; font-weight: 500;
        }
        .subjects-grid {
            display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 18px; margin-bottom: 28px;
        }
        .subject-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 22px;
            transition: all 0.2s;
            cursor: pointer;
        }
        .subject-card:hover {
            border-color: rgba(99,102,241,0.4);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.3);
        }
        .subject-header {
            display: flex; align-items: flex-start; justify-content: space-between;
            margin-bottom: 16px;
        }
        .subject-code {
            font-size: 11px; font-weight: 600; letter-spacing: 1px;
            text-transform: uppercase; color: var(--primary-light);
            background: rgba(99,102,241,0.1); padding: 3px 8px; border-radius: 6px;
        }
        .subject-name { font-size: 15px; font-weight: 600; margin-top: 8px; }
        .subject-faculty { font-size: 12px; color: var(--text-muted); margin-top: 4px; }
        .subject-badge {
            font-size: 11px; font-weight: 600; padding: 4px 10px;
            border-radius: 20px; white-space: nowrap;
        }
        .badge-good { background: rgba(16,185,129,0.15); color: var(--success); }
        .badge-warning { background: rgba(245,158,11,0.15); color: var(--warning); }
        .badge-critical { background: rgba(239,68,68,0.15); color: var(--danger); }

        /* Progress bar */
        .progress-container { margin-bottom: 14px; }
        .progress-header {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 8px;
        }
        .progress-label { font-size: 12px; color: var(--text-muted); }
        .progress-value { font-size: 22px; font-weight: 800; }
        .progress-bar {
            height: 8px; background: rgba(255,255,255,0.06);
            border-radius: 100px; overflow: hidden;
        }
        .progress-fill {
            height: 100%; border-radius: 100px;
            background: linear-gradient(90deg, var(--success), #34d399);
            transition: width 1s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .progress-fill.warning { background: linear-gradient(90deg, var(--warning), #fbbf24); }
        .progress-fill.critical { background: linear-gradient(90deg, var(--danger), #f87171); }
        .subject-stats {
            display: flex; gap: 16px; margin-top: 14px;
            padding-top: 14px; border-top: 1px solid var(--border);
        }
        .subject-stat { flex: 1; text-align: center; }
        .subject-stat span { display: block; font-size: 11px; color: var(--text-dim); margin-top: 2px; }
        .subject-stat strong { font-size: 16px; font-weight: 700; }

        /* ── Recent Activity ── */
        .content-grid {
            display: grid; grid-template-columns: 1fr 380px; gap: 24px;
        }
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            overflow: hidden;
        }
        .card-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
        }
        .card-title { font-size: 15px; font-weight: 700; }
        .card-body { padding: 0; }
        .activity-item {
            display: flex; align-items: center; gap: 16px;
            padding: 16px 24px;
            border-bottom: 1px solid var(--border);
            transition: background 0.15s;
        }
        .activity-item:last-child { border-bottom: none; }
        .activity-item:hover { background: rgba(255,255,255,0.02); }
        .activity-icon {
            width: 38px; height: 38px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; flex-shrink: 0;
        }
        .activity-body { flex: 1; }
        .activity-title { font-size: 13px; font-weight: 600; }
        .activity-sub { font-size: 12px; color: var(--text-muted); margin-top: 2px; }
        .activity-time { font-size: 11px; color: var(--text-dim); white-space: nowrap; }
        .activity-status {
            font-size: 11px; font-weight: 600; padding: 3px 8px;
            border-radius: 20px;
        }
        .status-present { background: rgba(16,185,129,0.15); color: var(--success); }
        .status-absent { background: rgba(239,68,68,0.15); color: var(--danger); }

        /* ── Alert Card ── */
        .alert-card {
            background: linear-gradient(135deg, rgba(245,158,11,0.1), rgba(239,68,68,0.05));
            border: 1px solid rgba(245,158,11,0.25);
            border-radius: var(--radius);
            padding: 18px;
            margin-bottom: 20px;
            display: flex; gap: 14px; align-items: flex-start;
        }
        .alert-icon { font-size: 24px; flex-shrink: 0; }
        .alert-body h4 { font-size: 14px; font-weight: 600; color: #fbbf24; }
        .alert-body p { font-size: 13px; color: var(--text-muted); margin-top: 4px; line-height: 1.5; }

        /* ── Circular Progress ── */
        .circular-progress-wrap {
            display: flex; flex-direction: column; align-items: center;
            padding: 28px 20px;
        }
        .circular-svg { transform: rotate(-90deg); }
        .circular-track { fill: none; stroke: rgba(255,255,255,0.06); }
        .circular-fill {
            fill: none;
            stroke-linecap: round;
            transition: stroke-dashoffset 1.5s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .circular-center-text {
            text-align: center; margin-top: 16px;
        }
        .circular-center-text h2 { font-size: 36px; font-weight: 800; }
        .circular-center-text p { font-size: 13px; color: var(--text-muted); margin-top: 4px; }

        /* ── Loading skeleton ── */
        .skeleton {
            background: linear-gradient(90deg, var(--surface) 25%, rgba(255,255,255,0.04) 50%, var(--surface) 75%);
            background-size: 200% 100%;
            animation: shimmer 1.5s infinite;
            border-radius: 8px;
        }
        @keyframes shimmer { 0% { background-position: -200%; } 100% { background-position: 200%; } }

        /* ── QR Modal ── */
        .modal-overlay {
            position: fixed; inset: 0;
            background: rgba(0,0,0,0.8); backdrop-filter: blur(8px);
            display: flex; align-items: center; justify-content: center;
            z-index: 1000; opacity: 0; pointer-events: none;
            transition: opacity 0.3s;
        }
        .modal-overlay.show { opacity: 1; pointer-events: all; }
        .modal {
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: 24px;
            width: 90%; max-width: 460px;
            transform: scale(0.95);
            transition: transform 0.3s;
            overflow: hidden;
        }
        .modal-overlay.show .modal { transform: scale(1); }
        .modal-header {
            padding: 24px 28px 20px;
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
        }
        .modal-title { font-size: 18px; font-weight: 700; }
        .modal-close {
            width: 36px; height: 36px; border-radius: 10px;
            background: rgba(255,255,255,0.06); border: none;
            color: var(--text-muted); font-size: 20px; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            transition: all 0.2s;
        }
        .modal-close:hover { background: rgba(239,68,68,0.15); color: var(--danger); }
        .modal-body { padding: 28px; }
        .video-wrap {
            position: relative; border-radius: 16px; overflow: hidden;
            background: #000; aspect-ratio: 1;
        }
        #scanVideo {
            width: 100%; height: 100%;
            object-fit: cover; display: block;
        }
        .scan-frame {
            position: absolute; inset: 20%;
            border: 2px solid var(--primary-light);
            border-radius: 16px;
        }
        .scan-frame::before, .scan-frame::after {
            content: '';
            position: absolute; width: 20px; height: 20px;
        }
        .scan-line {
            position: absolute; left: 0; right: 0; top: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--primary-light), transparent);
            animation: scanMove 2s ease-in-out infinite;
        }
        @keyframes scanMove { 0%, 100% { top: 0; } 50% { top: calc(100% - 2px); } }
        .scan-status {
            text-align: center; margin-top: 18px;
            font-size: 14px; color: var(--text-muted);
            min-height: 40px; display: flex; align-items: center; justify-content: center;
        }
        .scan-success {
            background: rgba(16,185,129,0.1);
            border: 1px solid rgba(16,185,129,0.3);
            border-radius: 12px;
            padding: 16px; text-align: center;
            color: var(--success); font-weight: 600; font-size: 15px;
        }

        /* ── Notification Panel ── */
        .notif-panel {
            position: fixed; right: 0; top: 0; bottom: 0;
            width: 360px;
            background: var(--surface2);
            border-left: 1px solid var(--border);
            z-index: 200;
            transform: translateX(100%);
            transition: transform 0.3s ease;
            display: flex; flex-direction: column;
        }
        .notif-panel.open { transform: translateX(0); }
        .notif-panel-header {
            padding: 24px;
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
        }
        .notif-panel-title { font-size: 17px; font-weight: 700; }
        .notif-list { flex: 1; overflow-y: auto; }
        .notif-item {
            padding: 18px 24px;
            border-bottom: 1px solid var(--border);
            cursor: pointer;
            transition: background 0.15s;
        }
        .notif-item:hover { background: rgba(255,255,255,0.02); }
        .notif-item.unread { border-left: 3px solid var(--primary); }
        .notif-item h5 { font-size: 13px; font-weight: 600; }
        .notif-item p { font-size: 12px; color: var(--text-muted); margin-top: 4px; line-height: 1.5; }
        .notif-item time { font-size: 11px; color: var(--text-dim); margin-top: 6px; display: block; }

        /* Mobile */
        .menu-toggle {
            display: none; position: fixed; top: 16px; left: 16px; z-index: 200;
            width: 42px; height: 42px; border-radius: 12px;
            background: var(--surface); border: 1px solid var(--border);
            font-size: 22px; cursor: pointer; align-items: center; justify-content: center;
        }
        @media (max-width: 1024px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .content-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main { margin-left: 0; padding: 80px 16px 24px; max-width: 100vw; }
            .menu-toggle { display: flex; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); gap: 12px; }
            .subjects-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 480px) {
            .stats-grid { grid-template-columns: 1fr 1fr; }
            .stat-value { font-size: 24px; }
        }

        /* Toast */
        .toast {
            position: fixed; bottom: 24px; right: 24px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 16px 20px;
            display: flex; align-items: center; gap: 12px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.4);
            transform: translateY(100px); opacity: 0;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 9999; max-width: 340px;
        }
        .toast.show { transform: translateY(0); opacity: 1; }
        .toast-icon { font-size: 22px; }
        .toast-text h5 { font-size: 14px; font-weight: 600; }
        .toast-text p { font-size: 12px; color: var(--text-muted); margin-top: 2px; }

        .empty-state {
            text-align: center; padding: 40px 20px;
            color: var(--text-dim);
        }
        .empty-state .empty-icon { font-size: 48px; margin-bottom: 12px; }
        .empty-state p { font-size: 14px; }
    </style>
</head>
<body>

<!-- Mobile menu toggle -->
<button class="menu-toggle" onclick="toggleSidebar()" id="menuToggle">☰</button>

<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <h2>🎓 Attendance</h2>
        <p>Student Portal</p>
        <div id="acYearBadge" style="margin-top:6px;display:inline-block;background:rgba(99,102,241,0.15);border:1px solid rgba(99,102,241,0.35);border-radius:20px;padding:2px 10px;font-size:11px;color:#a5b4fc;font-weight:600;">Loading...</div>
    </div>
    <div class="sidebar-user">
        <div class="user-avatar" id="userAvatar">S</div>
        <div class="user-info">
            <h4 id="userName">Loading...</h4>
            <p id="userMeta">Student</p>
        </div>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-label">Main</div>
        <a class="nav-item active" onclick="showTab('dashboard')">
            <span class="icon">📊</span> Dashboard
        </a>
        <a class="nav-item" onclick="showTab('subjects')">
            <span class="icon">📚</span> My Subjects
        </a>
        <a class="nav-item" onclick="openQRScanner()">
            <span class="icon">📷</span> Scan QR Code
        </a>
        <div class="nav-label">Other</div>
        <a class="nav-item" onclick="openNotifications()">
            <span class="icon">🔔</span> Notifications
            <span class="notif-badge" id="sidebarBadge" style="display:none; position:relative; top:auto; right:auto; margin-left:auto;"></span>
        </a>
        <a class="nav-item" href="/student/profile">
            <span class="icon">👤</span> Profile
        </a>
    </nav>
    <div class="sidebar-footer">
        <button class="logout-btn" onclick="logout()">
            <span>🚪</span> Logout
        </button>
    </div>
</aside>

<!-- Notification Panel -->
<div class="notif-panel" id="notifPanel">
    <div class="notif-panel-header">
        <h3 class="notif-panel-title">🔔 Notifications</h3>
        <button class="modal-close" onclick="closeNotifications()">✕</button>
    </div>
    <div class="notif-list" id="notifList">
        <div class="empty-state">
            <div class="empty-icon">📭</div>
            <p>No notifications yet</p>
        </div>
    </div>
</div>

<!-- Main Content -->
<main class="main">
    <div class="topbar">
        <div>
            <h1 id="topbarTitle">My Dashboard</h1>
            <p id="topbarSub">Welcome back! Here's your attendance overview.</p>
        </div>
        <div class="topbar-right">
            <div class="notif-btn" onclick="openNotifications()" id="notifBtn">
                🔔
                <div class="notif-badge" id="notifBadge" style="display:none;">0</div>
            </div>
            <button class="scan-btn" onclick="openQRScanner()">
                📷 Scan Attendance
            </button>
        </div>
    </div>

    <!-- Alert Section -->
    <div id="alertSection"></div>

    <!-- Stats -->
    <div class="stats-grid" id="statsGrid">
        <div class="stat-card skeleton" style="height:120px;"></div>
        <div class="stat-card skeleton" style="height:120px;"></div>
        <div class="stat-card skeleton" style="height:120px;"></div>
        <div class="stat-card skeleton" style="height:120px;"></div>
    </div>

    <!-- Subjects -->
    <div class="section-header">
        <h2 class="section-title">📚 Subject-wise Attendance</h2>
        <a class="section-link" onclick="showTab('subjects')">View All →</a>
    </div>
    <div class="subjects-grid" id="subjectsGrid">
        <div class="subject-card skeleton" style="height:200px;"></div>
        <div class="subject-card skeleton" style="height:200px;"></div>
        <div class="subject-card skeleton" style="height:200px;"></div>
    </div>

    <!-- Bottom Content -->
    <div class="content-grid">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">📅 Recent Sessions</h3>
            </div>
            <div class="card-body" id="recentSessions">
                <div style="padding:24px;"><div class="skeleton" style="height:60px;margin-bottom:12px;"></div><div class="skeleton" style="height:60px;margin-bottom:12px;"></div><div class="skeleton" style="height:60px;"></div></div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">🎯 Overall Attendance</h3>
            </div>
            <div class="circular-progress-wrap">
                <svg width="180" height="180" class="circular-svg">
                    <circle class="circular-track" cx="90" cy="90" r="76" stroke-width="12"/>
                    <circle class="circular-fill" id="circularFill" cx="90" cy="90" r="76"
                        stroke-width="12" stroke="#6366f1"
                        stroke-dasharray="477.5" stroke-dashoffset="477.5"/>
                </svg>
                <div class="circular-center-text" style="margin-top:-8px; position:absolute;">
                </div>
            </div>
            <div class="circular-center-text">
                <h2 id="overallPct">—</h2>
                <p>Overall Attendance Rate</p>
            </div>
            <div style="padding:0 24px 24px; display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-top:16px;">
                <div style="background:rgba(16,185,129,0.1); border:1px solid rgba(16,185,129,0.2); border-radius:12px; padding:14px; text-align:center;">
                    <div style="font-size:22px; font-weight:800; color:var(--success);" id="totalPresent">—</div>
                    <div style="font-size:12px; color:var(--text-muted); margin-top:4px;">Sessions Attended</div>
                </div>
                <div style="background:rgba(239,68,68,0.1); border:1px solid rgba(239,68,68,0.2); border-radius:12px; padding:14px; text-align:center;">
                    <div style="font-size:22px; font-weight:800; color:var(--danger);" id="totalAbsent">—</div>
                    <div style="font-size:12px; color:var(--text-muted); margin-top:4px;">Sessions Absent</div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- QR Scanner Modal -->
<div class="modal-overlay" id="qrModal">
    <div class="modal">
        <div class="modal-header">
            <h3 class="modal-title">📷 Scan QR Code</h3>
            <button class="modal-close" onclick="closeQRScanner()">✕</button>
        </div>
        <div class="modal-body">
            <div class="video-wrap">
                <video id="scanVideo" autoplay playsinline></video>
                <div class="scan-frame">
                    <div class="scan-line"></div>
                </div>
            </div>
            <canvas id="scanCanvas" hidden></canvas>
            <div class="scan-status" id="scanStatus">
                Point your camera at the QR code displayed by your faculty
            </div>
        </div>
    </div>
</div>

<!-- Toast -->
<div class="toast" id="toast">
    <div class="toast-icon" id="toastIcon">✅</div>
    <div class="toast-text">
        <h5 id="toastTitle">Success</h5>
        <p id="toastMsg">Attendance marked!</p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.js"></script>
<script>
const API = '{{ url("/api") }}';
let token = localStorage.getItem('access_token');
let user = JSON.parse(localStorage.getItem('user') || '{}');
let dashData = null;
let scanning = false;
let videoStream = null;

// Check auth
if (!token || user.role !== 'student') {
    window.location.href = '/login';
}

// ── Init ──
async function init() {
    document.getElementById('userName').textContent = user.first_name + ' ' + (user.last_name || '');
    document.getElementById('userAvatar').textContent = (user.first_name || 'S')[0].toUpperCase();

    await Promise.all([loadDashboard(), loadAcademicYear()]);
}

async function loadAcademicYear(){
    try {
        const r = await apiFetch('/settings');
        if(r?.success){
            const badge = document.getElementById('acYearBadge');
            if(badge) badge.textContent = `${r.data.academic_year} ${r.data.semester_type}`;
        }
    } catch(e) {}
}

async function apiFetch(url, options = {}) {
    const res = await fetch(API + url, {
        ...options,
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'Authorization': 'Bearer ' + token,
            ...(options.headers || {}),
        }
    });
    if (res.status === 401) { logout(); return null; }
    return res.json();
}

async function loadDashboard() {
    const data = await apiFetch('/student/dashboard');
    if (!data?.success) return;

    dashData = data.data;
    const { student, subjects, overall_percentage, total_attended, total_sessions, recent_sessions, unread_notifications } = dashData;

    // Update user info
    document.getElementById('userName').textContent = student.name;
    document.getElementById('userMeta').textContent = `${student.class || 'Student'} • Sem ${student.semester || ''}`;
    document.getElementById('topbarSub').textContent = `${student.class || ''} | Enrollment: ${student.enrollment_number || 'N/A'}`;

    // Stats
    const defaulters = subjects.filter(s => s.status !== 'good').length;
    const goodSubjects = subjects.filter(s => s.status === 'good').length;

    document.getElementById('statsGrid').innerHTML = `
        <div class="stat-card" style="--card-color:var(--primary); --card-rgb:99,102,241;">
            <div class="stat-icon">📊</div>
            <div class="stat-value">${overall_percentage}%</div>
            <div class="stat-label">Overall Attendance</div>
            <div class="stat-change" style="color:${overall_percentage>=75?'var(--success)':'var(--danger)'}">
                <span>${overall_percentage>=75?'✓ Good Standing':'⚠ Below Threshold'}</span>
            </div>
        </div>
        <div class="stat-card" style="--card-color:var(--success); --card-rgb:16,185,129;">
            <div class="stat-icon">✅</div>
            <div class="stat-value">${total_attended}</div>
            <div class="stat-label">Sessions Attended</div>
            <div class="stat-change" style="color:var(--text-dim)">of ${total_sessions} total</div>
        </div>
        <div class="stat-card" style="--card-color:var(--warning); --card-rgb:245,158,11;">
            <div class="stat-icon">📚</div>
            <div class="stat-value">${subjects.length}</div>
            <div class="stat-label">Active Subjects</div>
            <div class="stat-change" style="color:var(--success)">${goodSubjects} in good standing</div>
        </div>
        <div class="stat-card" style="--card-color:var(--danger); --card-rgb:239,68,68;">
            <div class="stat-icon">⚠️</div>
            <div class="stat-value">${defaulters}</div>
            <div class="stat-label">Below Threshold</div>
            <div class="stat-change" style="color:${defaulters>0?'var(--danger)':'var(--success)'}">
                ${defaulters>0?'Needs attention':'All good!'}
            </div>
        </div>
    `;

    // Alerts for low attendance
    let alertHTML = '';
    subjects.filter(s => s.status !== 'good').forEach(s => {
        const color = s.status === 'critical' ? 'var(--danger)' : 'var(--warning)';
        const icon = s.status === 'critical' ? '🚨' : '⚠️';
        alertHTML += `
            <div class="alert-card">
                <div class="alert-icon">${icon}</div>
                <div class="alert-body">
                    <h4>${s.subject_name} (${s.subject_code}) — ${s.percentage}%</h4>
                    <p>You need to attend <strong>${s.sessions_needed} more sessions</strong> to reach 75%.
                    Currently ${s.attended} of ${s.total_sessions} sessions attended.</p>
                </div>
            </div>
        `;
    });
    document.getElementById('alertSection').innerHTML = alertHTML;

    // Subjects
    renderSubjects(subjects);

    // Recent sessions
    renderRecentSessions(recent_sessions);

    // Overall circular
    const pct = overall_percentage;
    const circumference = 477.5;
    const offset = circumference - (pct / 100) * circumference;
    const fillEl = document.getElementById('circularFill');
    setTimeout(() => {
        fillEl.style.strokeDashoffset = offset;
        const color = pct >= 75 ? '#10b981' : pct >= 65 ? '#f59e0b' : '#ef4444';
        fillEl.style.stroke = color;
    }, 300);
    document.getElementById('overallPct').textContent = pct + '%';
    document.getElementById('overallPct').style.color = pct >= 75 ? 'var(--success)' : pct >= 65 ? 'var(--warning)' : 'var(--danger)';
    document.getElementById('totalPresent').textContent = total_attended;
    document.getElementById('totalAbsent').textContent = total_sessions - total_attended;

    // Notifications badge
    if (unread_notifications > 0) {
        document.getElementById('notifBadge').style.display = 'flex';
        document.getElementById('notifBadge').textContent = unread_notifications;
        document.getElementById('sidebarBadge').style.display = 'flex';
        document.getElementById('sidebarBadge').textContent = unread_notifications;
    }
}

function renderSubjects(subjects) {
    if (!subjects.length) {
        document.getElementById('subjectsGrid').innerHTML = `<div class="empty-state"><div class="empty-icon">📭</div><p>No subjects found for your class</p></div>`;
        return;
    }
    document.getElementById('subjectsGrid').innerHTML = subjects.map(s => `
        <div class="subject-card" onclick="viewSubject(${s.subject_id}, '${s.subject_name}')">
            <div class="subject-header">
                <div>
                    <div class="subject-code">${s.subject_code}</div>
                    <div class="subject-name">${s.subject_name}</div>
                    <div class="subject-faculty">👤 ${s.faculty_name}</div>
                </div>
                <span class="subject-badge badge-${s.status}">
                    ${s.status === 'good' ? '✓ Good' : s.status === 'warning' ? '⚠ Low' : '🚨 Critical'}
                </span>
            </div>
            <div class="progress-container">
                <div class="progress-header">
                    <span class="progress-label">Attendance Rate</span>
                </div>
                <div style="font-size:28px; font-weight:800; color:${s.percentage>=75?'var(--success)':s.percentage>=65?'var(--warning)':'var(--danger)'}; margin-bottom:10px;">
                    ${s.percentage}%
                </div>
                <div class="progress-bar">
                    <div class="progress-fill ${s.status}" style="width:${Math.min(s.percentage,100)}%"></div>
                </div>
            </div>
            <div class="subject-stats">
                <div class="subject-stat">
                    <strong style="color:var(--success);">${s.attended}</strong>
                    <span>Present</span>
                </div>
                <div class="subject-stat">
                    <strong style="color:var(--danger);">${s.absent}</strong>
                    <span>Absent</span>
                </div>
                <div class="subject-stat">
                    <strong>${s.total_sessions}</strong>
                    <span>Total</span>
                </div>
                ${s.sessions_needed > 0 ? `
                <div class="subject-stat">
                    <strong style="color:var(--warning);">+${s.sessions_needed}</strong>
                    <span>Needed</span>
                </div>` : ''}
            </div>
        </div>
    `).join('');
}

function renderRecentSessions(sessions) {
    if (!sessions.length) {
        document.getElementById('recentSessions').innerHTML = `<div class="empty-state"><div class="empty-icon">📅</div><p>No recent sessions</p></div>`;
        return;
    }
    document.getElementById('recentSessions').innerHTML = sessions.map(s => `
        <div class="activity-item">
            <div class="activity-icon" style="background:rgba(${s.status==='present'?'16,185,129':'239,68,68'},0.1);">
                ${s.status === 'present' ? '✅' : '❌'}
            </div>
            <div class="activity-body">
                <div class="activity-title">${s.subject_name}</div>
                <div class="activity-sub">${s.session_type} • ${s.session_date}</div>
            </div>
            <span class="activity-status status-${s.status}">${s.status.charAt(0).toUpperCase()+s.status.slice(1)}</span>
        </div>
    `).join('');
}

// ── QR Scanner ──
function openQRScanner() {
    document.getElementById('qrModal').classList.add('show');
    startCamera();
}

function closeQRScanner() {
    document.getElementById('qrModal').classList.remove('show');
    stopCamera();
    document.getElementById('scanStatus').innerHTML = 'Point your camera at the QR code displayed by your faculty';
    scanning = false;
}

async function startCamera() {
    try {
        videoStream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } });
        document.getElementById('scanVideo').srcObject = videoStream;
        scanning = true;
        scanLoop();
    } catch (err) {
        document.getElementById('scanStatus').innerHTML = '❌ Camera access denied. Please allow camera permission.';
    }
}

function stopCamera() {
    if (videoStream) {
        videoStream.getTracks().forEach(t => t.stop());
        videoStream = null;
    }
}

function scanLoop() {
    if (!scanning) return;
    const video = document.getElementById('scanVideo');
    const canvas = document.getElementById('scanCanvas');
    const ctx = canvas.getContext('2d');

    if (video.readyState === video.HAVE_ENOUGH_DATA) {
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
        const img = ctx.getImageData(0, 0, canvas.width, canvas.height);
        const code = jsQR(img.data, img.width, img.height, { inversionAttempts: 'dontInvert' });
        if (code && code.data) {
            handleQRCode(code.data);
            return;
        }
    }
    requestAnimationFrame(scanLoop);
}

async function handleQRCode(qrData) {
    scanning = false;
    document.getElementById('scanStatus').innerHTML = '⏳ Verifying attendance...';

    // Try to get router MAC (WebRTC method)
    let routerMac = null;
    try { routerMac = await detectRouterMac(); } catch (e) {}

    try {
        const res = await apiFetch('/student/attendance/mark', {
            method: 'POST',
            body: JSON.stringify({ qr_data: qrData, router_mac: routerMac })
        });

        if (res?.success) {
            document.getElementById('scanStatus').innerHTML = `
                <div class="scan-success">✅ Attendance marked successfully!<br><small>${new Date().toLocaleTimeString()}</small></div>`;
            stopCamera();
            showToast('success', 'Attendance Marked!', 'Your attendance has been recorded.');
            setTimeout(() => { closeQRScanner(); loadDashboard(); }, 3000);
        } else {
            document.getElementById('scanStatus').innerHTML = `❌ ${res?.message || 'Failed to mark attendance'}`;
            scanning = true;
            setTimeout(scanLoop, 2000);
        }
    } catch(e) {
        document.getElementById('scanStatus').innerHTML = '❌ Network error. Please try again.';
        scanning = true;
        setTimeout(scanLoop, 2000);
    }
}

// WebRTC-based IP/MAC detection
async function detectRouterMac() {
    return new Promise((resolve) => {
        const pc = new RTCPeerConnection({ iceServers: [] });
        pc.createDataChannel('');
        pc.createOffer().then(o => pc.setLocalDescription(o));
        setTimeout(() => { pc.close(); resolve(null); }, 2000);
        pc.onicecandidate = (ice) => {
            if (!ice || !ice.candidate) return;
            const match = /([0-9]{1,3}\.){3}[0-9]{1,3}/.exec(ice.candidate.candidate);
            if (match) {
                pc.close();
                // In production, send IP to server for ARP lookup
                resolve(null); // Return null - server handles verification
            }
        };
    });
}

// ── Notifications ──
async function openNotifications() {
    document.getElementById('notifPanel').classList.add('open');
    const data = await apiFetch('/student/notifications');
    if (data?.success) {
        const notifs = data.data;
        document.getElementById('notifBadge').style.display = 'none';
        document.getElementById('sidebarBadge').style.display = 'none';
        if (!notifs.length) return;
        document.getElementById('notifList').innerHTML = notifs.map(n => `
            <div class="notif-item ${n.is_read?'':'unread'}">
                <h5>${n.title}</h5>
                <p>${n.message}</p>
                <time>${new Date(n.created_at).toLocaleDateString()}</time>
            </div>
        `).join('');
    }
}

function closeNotifications() {
    document.getElementById('notifPanel').classList.remove('open');
}

// ── Toast ──
function showToast(type, title, msg) {
    const icons = { success: '✅', error: '❌', warning: '⚠️', info: 'ℹ️' };
    document.getElementById('toastIcon').textContent = icons[type] || '✅';
    document.getElementById('toastTitle').textContent = title;
    document.getElementById('toastMsg').textContent = msg;
    const toast = document.getElementById('toast');
    toast.classList.add('show');
    setTimeout(() => toast.classList.remove('show'), 4000);
}

// ── Navigation ──
function showTab(tab) {
    document.querySelectorAll('.nav-item').forEach(el => el.classList.remove('active'));
    if (tab === 'subjects' && dashData) {
        // Scroll to subjects
        document.getElementById('subjectsGrid').scrollIntoView({ behavior: 'smooth' });
    }
}

function viewSubject(id, name) {
    showToast('info', name, 'Subject detail view coming soon!');
}

function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('open');
}

async function logout() {
    await apiFetch('/auth/logout', { method: 'POST' });
    localStorage.removeItem('access_token');
    localStorage.removeItem('user');
    window.location.href = '/login';
}

// Init on load
init();
</script>
</body>
</html>
