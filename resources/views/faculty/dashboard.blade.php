<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Dashboard - College Attendance System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #6366f1; --primary-dark: #4f46e5; --primary-light: #818cf8;
            --success: #10b981; --warning: #f59e0b; --danger: #ef4444; --info: #3b82f6;
            --bg: #0f0f1a; --surface: #1a1a2e; --surface2: #16213e; --surface3: #1e1e35;
            --border: rgba(255,255,255,0.08); --text: #e2e8f0;
            --text-muted: #94a3b8; --text-dim: #64748b;
            --radius: 16px; --radius-sm: 10px;
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Inter',sans-serif; background:var(--bg); color:var(--text); min-height:100vh; }

        /* Sidebar */
        .sidebar {
            position:fixed; left:0; top:0; bottom:0; width:260px;
            background:var(--surface); border-right:1px solid var(--border);
            display:flex; flex-direction:column; z-index:100;
        }
        .sidebar-logo { padding:28px 24px 20px; border-bottom:1px solid var(--border); }
        .sidebar-logo h2 {
            font-size:18px; font-weight:700;
            background:linear-gradient(135deg, #f59e0b, #ef4444);
            -webkit-background-clip:text; -webkit-text-fill-color:transparent;
        }
        .sidebar-logo p { font-size:11px; color:var(--text-dim); margin-top:2px; }
        .sidebar-user {
            padding:20px 24px; border-bottom:1px solid var(--border);
            display:flex; align-items:center; gap:12px;
        }
        .user-avatar {
            width:42px; height:42px; border-radius:50%;
            background:linear-gradient(135deg, #f59e0b, #ef4444);
            display:flex; align-items:center; justify-content:center;
            font-weight:700; font-size:16px; color:white; flex-shrink:0;
        }
        .user-info h4 { font-size:13px; font-weight:600; }
        .user-info p { font-size:11px; color:var(--text-muted); }
        .sidebar-nav { flex:1; padding:16px 12px; overflow-y:auto; }
        .nav-label { font-size:10px; font-weight:600; color:var(--text-dim); letter-spacing:1px; text-transform:uppercase; padding:8px 12px; margin-top:8px; }
        .nav-item {
            display:flex; align-items:center; gap:12px;
            padding:11px 14px; border-radius:var(--radius-sm);
            color:var(--text-muted); cursor:pointer;
            transition:all 0.2s; text-decoration:none;
            font-size:14px; font-weight:500; margin-bottom:2px;
        }
        .nav-item:hover { background:rgba(245,158,11,0.1); color:var(--text); }
        .nav-item.active { background:linear-gradient(135deg,rgba(245,158,11,0.2),rgba(239,68,68,0.1)); color:#fbbf24; }
        .nav-item .icon { font-size:18px; width:22px; text-align:center; }
        .sidebar-footer { padding:16px 12px; border-top:1px solid var(--border); }
        .logout-btn {
            display:flex; align-items:center; gap:10px;
            padding:11px 14px; border-radius:var(--radius-sm);
            color:var(--danger); cursor:pointer; transition:all 0.2s;
            font-size:14px; font-weight:500; border:none; background:none; width:100%;
        }
        .logout-btn:hover { background:rgba(239,68,68,0.1); }

        /* Main */
        .main { margin-left:260px; min-height:100vh; padding:32px; }
        .topbar { display:flex; align-items:center; justify-content:space-between; margin-bottom:32px; }
        .topbar h1 { font-size:24px; font-weight:700; }
        .topbar p { font-size:14px; color:var(--text-muted); margin-top:2px; }
        .btn {
            display:inline-flex; align-items:center; gap:8px;
            padding:10px 20px; border-radius:12px;
            font-size:14px; font-weight:600; cursor:pointer;
            border:none; transition:all 0.2s;
        }
        .btn-primary {
            background:linear-gradient(135deg, var(--primary), #a78bfa);
            color:white; box-shadow:0 4px 20px rgba(99,102,241,0.4);
        }
        .btn-primary:hover { transform:translateY(-2px); box-shadow:0 8px 25px rgba(99,102,241,0.5); }
        .btn-warning {
            background:linear-gradient(135deg, #f59e0b, #ef4444);
            color:white; box-shadow:0 4px 20px rgba(245,158,11,0.3);
        }
        .btn-warning:hover { transform:translateY(-2px); }
        .btn-success { background:linear-gradient(135deg,var(--success),#34d399); color:white; }
        .btn-danger { background:rgba(239,68,68,0.1); color:var(--danger); border:1px solid rgba(239,68,68,0.2); }
        .btn-ghost { background:rgba(255,255,255,0.05); color:var(--text-muted); border:1px solid var(--border); }

        /* Stats */
        .stats-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:20px; margin-bottom:28px; }
        .stat-card {
            background:var(--surface); border:1px solid var(--border);
            border-radius:var(--radius); padding:22px 24px; position:relative; overflow:hidden;
            transition:transform 0.2s;
        }
        .stat-card:hover { transform:translateY(-3px); }
        .stat-card::before {
            content:''; position:absolute; top:0; left:0; right:0; height:2px;
            background:linear-gradient(90deg, var(--card-color, var(--primary)), transparent);
        }
        .stat-icon { width:44px; height:44px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:22px; margin-bottom:16px; }
        .stat-value { font-size:32px; font-weight:800; }
        .stat-label { font-size:13px; color:var(--text-muted); margin-top:6px; }

        /* Section */
        .section-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:18px; }
        .section-title { font-size:17px; font-weight:700; }

        /* Cards */
        .card { background:var(--surface); border:1px solid var(--border); border-radius:var(--radius); overflow:hidden; margin-bottom:24px; }
        .card-header { padding:20px 24px; border-bottom:1px solid var(--border); display:flex; align-items:center; justify-content:space-between; }
        .card-title { font-size:15px; font-weight:700; }
        .card-body { padding:24px; }

        /* Sessions Table */
        .sessions-table { width:100%; border-collapse:collapse; }
        .sessions-table th { padding:12px 16px; text-align:left; font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:1px; color:var(--text-dim); border-bottom:1px solid var(--border); }
        .sessions-table td { padding:14px 16px; font-size:13px; border-bottom:1px solid var(--border); }
        .sessions-table tr:last-child td { border-bottom:none; }
        .sessions-table tr:hover td { background:rgba(255,255,255,0.02); }
        .badge { font-size:11px; font-weight:600; padding:3px 10px; border-radius:20px; }
        .badge-active { background:rgba(16,185,129,0.15); color:var(--success); }
        .badge-closed { background:rgba(100,116,139,0.15); color:var(--text-dim); }
        .badge-lecture { background:rgba(99,102,241,0.15); color:var(--primary-light); }
        .badge-practical { background:rgba(245,158,11,0.15); color:var(--warning); }
        .badge-tutorial { background:rgba(59,130,246,0.15); color:var(--info); }
        .action-btns { display:flex; gap:8px; }
        .icon-btn {
            width:32px; height:32px; border-radius:8px; border:none;
            display:flex; align-items:center; justify-content:center;
            cursor:pointer; transition:all 0.2s; font-size:15px;
        }
        .icon-btn-view { background:rgba(99,102,241,0.1); color:var(--primary-light); }
        .icon-btn-view:hover { background:rgba(99,102,241,0.2); }
        .icon-btn-del { background:rgba(239,68,68,0.1); color:var(--danger); }
        .icon-btn-del:hover { background:rgba(239,68,68,0.2); }

        /* Grid layouts */
        .content-grid { display:grid; grid-template-columns:1fr 380px; gap:24px; }

        /* Real-time attendance */
        .realtime-header {
            display:flex; align-items:center; justify-content:space-between;
            padding:20px 24px; border-bottom:1px solid var(--border);
        }
        .live-indicator {
            display:flex; align-items:center; gap:8px;
            font-size:12px; font-weight:600; color:var(--success);
        }
        .live-dot { width:8px; height:8px; border-radius:50%; background:var(--success); animation:pulse 1.5s infinite; }
        @keyframes pulse { 0%,100%{opacity:1;} 50%{opacity:0.3;} }
        .attendance-counter {
            display:grid; grid-template-columns:1fr 1fr; gap:16px;
            padding:20px 24px; border-bottom:1px solid var(--border);
        }
        .counter-box {
            border-radius:12px; padding:16px; text-align:center;
        }
        .counter-box.present { background:rgba(16,185,129,0.1); border:1px solid rgba(16,185,129,0.2); }
        .counter-box.absent { background:rgba(239,68,68,0.1); border:1px solid rgba(239,68,68,0.2); }
        .counter-num { font-size:36px; font-weight:800; }
        .counter-label { font-size:12px; color:var(--text-muted); margin-top:4px; }
        .student-list { max-height:400px; overflow-y:auto; }
        .student-row {
            display:flex; align-items:center; gap:14px;
            padding:12px 20px; border-bottom:1px solid var(--border);
            transition:background 0.15s;
        }
        .student-row:hover { background:rgba(255,255,255,0.02); }
        .student-row:last-child { border-bottom:none; }
        .student-avatar {
            width:36px; height:36px; border-radius:50%;
            display:flex; align-items:center; justify-content:center;
            font-weight:700; font-size:13px; flex-shrink:0;
        }
        .student-info h5 { font-size:13px; font-weight:600; }
        .student-info p { font-size:11px; color:var(--text-muted); }
        .student-time { font-size:11px; color:var(--text-dim); margin-left:auto; white-space:nowrap; }

        /* QR Display */
        .qr-display {
            background:white; border-radius:20px;
            padding:24px; text-align:center;
            box-shadow:0 0 60px rgba(99,102,241,0.2);
        }
        .qr-display img { width:100%; max-width:280px; }
        .qr-session-info { margin-top:16px; padding:16px; background:var(--surface3); border-radius:12px; text-align:left; }
        .qr-session-info .info-row { display:flex; align-items:center; gap:10px; margin-bottom:10px; font-size:13px; }
        .qr-session-info .info-row:last-child { margin-bottom:0; }
        .qr-session-info .info-label { color:var(--text-muted); width:80px; flex-shrink:0; }
        .qr-session-info .info-val { font-weight:600; }

        /* Create Session Modal */
        .modal-overlay {
            position:fixed; inset:0; background:rgba(0,0,0,0.8); backdrop-filter:blur(8px);
            display:flex; align-items:center; justify-content:center;
            z-index:1000; opacity:0; pointer-events:none; transition:opacity 0.3s;
        }
        .modal-overlay.show { opacity:1; pointer-events:all; }
        .modal {
            background:var(--surface2); border:1px solid var(--border);
            border-radius:24px; width:90%; max-width:520px;
            transform:scale(0.95); transition:transform 0.3s;
            max-height:90vh; overflow-y:auto;
        }
        .modal-overlay.show .modal { transform:scale(1); }
        .modal-header { padding:24px 28px 20px; border-bottom:1px solid var(--border); display:flex; align-items:center; justify-content:space-between; position:sticky; top:0; background:var(--surface2); z-index:1; }
        .modal-title { font-size:18px; font-weight:700; }
        .modal-close { width:36px; height:36px; border-radius:10px; background:rgba(255,255,255,0.06); border:none; color:var(--text-muted); font-size:20px; cursor:pointer; display:flex; align-items:center; justify-content:center; }
        .modal-close:hover { background:rgba(239,68,68,0.15); color:var(--danger); }
        .modal-body { padding:28px; }
        .form-group { margin-bottom:20px; }
        .form-label { display:block; font-size:13px; font-weight:600; color:var(--text-muted); margin-bottom:8px; }
        .form-control {
            width:100%; padding:12px 16px;
            background:rgba(255,255,255,0.05); border:1px solid var(--border);
            border-radius:10px; color:var(--text); font-size:14px;
            font-family:'Inter',sans-serif; transition:border-color 0.2s;
        }
        .form-control:focus { outline:none; border-color:var(--primary); background:rgba(99,102,241,0.05); }
        select.form-control option { background:#1a1a2e; }
        .form-row { display:grid; grid-template-columns:1fr 1fr; gap:16px; }

        /* Tabs */
        .tab-bar {
            display:flex; gap:4px;
            background:rgba(255,255,255,0.03);
            border-radius:12px; padding:4px;
            margin-bottom:24px;
        }
        .tab-item {
            flex:1; padding:10px 16px; border-radius:10px;
            font-size:14px; font-weight:500; color:var(--text-muted);
            cursor:pointer; transition:all 0.2s; text-align:center; border:none; background:none;
        }
        .tab-item.active { background:var(--surface); color:var(--text); box-shadow:0 2px 10px rgba(0,0,0,0.2); }

        /* Pct bar */
        .mini-progress { height:6px; background:rgba(255,255,255,0.06); border-radius:100px; overflow:hidden; margin-top:6px; }
        .mini-fill { height:100%; border-radius:100px; background:linear-gradient(90deg,var(--success),#34d399); }

        /* Toast */
        .toast { position:fixed; bottom:24px; right:24px; background:var(--surface); border:1px solid var(--border); border-radius:14px; padding:16px 20px; display:flex; align-items:center; gap:12px; box-shadow:0 20px 60px rgba(0,0,0,0.4); transform:translateY(100px); opacity:0; transition:all 0.4s cubic-bezier(0.4,0,0.2,1); z-index:9999; max-width:340px; }
        .toast.show { transform:translateY(0); opacity:1; }
        .toast-icon { font-size:22px; }
        .toast-text h5 { font-size:14px; font-weight:600; }
        .toast-text p { font-size:12px; color:var(--text-muted); margin-top:2px; }

        .skeleton { background:linear-gradient(90deg,var(--surface) 25%,rgba(255,255,255,0.04) 50%,var(--surface) 75%); background-size:200% 100%; animation:shimmer 1.5s infinite; border-radius:8px; }
        @keyframes shimmer { 0%{background-position:-200%;} 100%{background-position:200%;} }
        .empty-state { text-align:center; padding:40px 20px; color:var(--text-dim); }
        .empty-state .empty-icon { font-size:48px; margin-bottom:12px; }
        .empty-state p { font-size:14px; }

        @media(max-width:1024px) { .stats-grid{grid-template-columns:repeat(2,1fr);} .content-grid{grid-template-columns:1fr;} }
        @media(max-width:768px) { .main{margin-left:0; padding:24px 16px;} }
    </style>
</head>
<body>

<!-- Sidebar -->
<aside class="sidebar">
    <div class="sidebar-logo">
        <h2>🏫 Attendance</h2>
        <p>Faculty Portal</p>
        <div id="acYearBadge" style="margin-top:6px;display:inline-block;background:rgba(245,158,11,0.15);border:1px solid rgba(245,158,11,0.35);border-radius:20px;padding:2px 10px;font-size:11px;color:#fbbf24;font-weight:600;">Loading...</div>
    </div>
    <div class="sidebar-user">
        <div class="user-avatar" id="userAvatar">F</div>
        <div class="user-info">
            <h4 id="userName">Loading...</h4>
            <p>Faculty</p>
        </div>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-label">Main</div>
        <a class="nav-item active" onclick="showView('dashboard')">
            <span class="icon">📊</span> Dashboard
        </a>
        <a class="nav-item" onclick="showView('sessions')">
            <span class="icon">📋</span> My Sessions
        </a>
        <a class="nav-item" onclick="openCreateModal()">
            <span class="icon">➕</span> New Session
        </a>
        <div class="nav-label">Tools</div>
        <a class="nav-item" onclick="showView('reports')">
            <span class="icon">📊</span> Reports
        </a>
        <a class="nav-item" onclick="showView('classes')">
            <span class="icon">🎓</span> My Classes
        </a>
    </nav>
    <div class="sidebar-footer">
        <button class="logout-btn" onclick="logout()"><span>🚪</span> Logout</button>
    </div>
</aside>

<!-- Main Content -->
<main class="main">
    <!-- Dashboard View -->
    <div id="view-dashboard">
        <div class="topbar">
            <div>
                <h1>Faculty Dashboard</h1>
                <p id="topbarSub">Good morning! Ready for today's classes?</p>
            </div>
            <button class="btn btn-warning" onclick="openCreateModal()">➕ New Session</button>
        </div>

        <div class="stats-grid" id="statsGrid">
            <div class="stat-card skeleton" style="height:110px;"></div>
            <div class="stat-card skeleton" style="height:110px;"></div>
            <div class="stat-card skeleton" style="height:110px;"></div>
            <div class="stat-card skeleton" style="height:110px;"></div>
        </div>

        <div class="content-grid">
            <!-- Today's Sessions -->
            <div>
                <div class="section-header">
                    <h2 class="section-title">📅 Today's Sessions</h2>
                    <button class="btn btn-ghost" style="padding:6px 14px;font-size:13px;" onclick="showView('sessions')">View All</button>
                </div>
                <div class="card">
                    <div class="card-body" id="todaySessions" style="padding:0;">
                        <div style="padding:24px;"><div class="skeleton" style="height:60px;margin-bottom:12px;"></div></div>
                    </div>
                </div>

                <div class="section-header">
                    <h2 class="section-title">🕐 Recent Sessions</h2>
                </div>
                <div class="card">
                    <div style="overflow-x:auto;">
                        <table class="sessions-table" id="recentTable">
                            <thead>
                                <tr>
                                    <th>Date</th><th>Class</th><th>Subject</th>
                                    <th>Type</th><th>Attendance</th><th>Status</th><th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="recentSessionsBody">
                                <tr><td colspan="7" style="padding:32px; text-align:center; color:var(--text-dim);">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Quick stats side panel -->
            <div>
                <div class="section-header" style="margin-bottom:14px;">
                    <h2 class="section-title">🎯 My Classes</h2>
                </div>
                <div id="classesPanel">
                    <div class="skeleton" style="height:80px; border-radius:16px; margin-bottom:12px;"></div>
                    <div class="skeleton" style="height:80px; border-radius:16px; margin-bottom:12px;"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Session Detail / QR View -->
    <div id="view-session" style="display:none;">
        <div class="topbar">
            <div>
                <button class="btn btn-ghost" style="margin-bottom:12px;" onclick="showView('dashboard')">← Back</button>
                <h1 id="sessionTitle">Session Details</h1>
                <p id="sessionSubtitle">Loading...</p>
            </div>
            <div style="display:flex; gap:12px;" id="sessionActions"></div>
        </div>
        <div class="content-grid">
            <!-- QR Code + Info -->
            <div>
                <div class="card" style="margin-bottom:0;">
                    <div class="card-header">
                        <h3 class="card-title">📷 QR Code</h3>
                        <div id="sessionStatusBadge"></div>
                    </div>
                    <div class="card-body" style="text-align:center;">
                        <div class="qr-display" id="qrDisplay">
                            <img id="qrImage" src="" alt="QR Code" style="width:260px; height:260px; display:none;">
                            <div id="qrPlaceholder" style="width:260px; height:260px; margin:0 auto; display:flex; align-items:center; justify-content:center; background:rgba(255,255,255,0.05); border-radius:16px;">
                                <span style="font-size:60px;">📷</span>
                            </div>
                        </div>
                        <div class="qr-session-info" id="qrSessionInfo" style="margin-top:20px;"></div>
                        <div style="display:flex; gap:12px; margin-top:20px; justify-content:center;" id="qrButtons"></div>
                    </div>
                </div>
            </div>
            <!-- Real-time Attendance -->
            <div>
                <div class="card" style="margin-bottom:0;">
                    <div class="realtime-header">
                        <h3 class="card-title">👥 Live Attendance</h3>
                        <div class="live-indicator" id="liveIndicator">
                            <div class="live-dot"></div> LIVE
                        </div>
                    </div>
                    <div class="attendance-counter">
                        <div class="counter-box present">
                            <div class="counter-num" id="presentCount" style="color:var(--success);">0</div>
                            <div class="counter-label">Present</div>
                        </div>
                        <div class="counter-box absent">
                            <div class="counter-num" id="absentCount" style="color:var(--danger);">0</div>
                            <div class="counter-label">Absent</div>
                        </div>
                    </div>
                    <!-- Tabs: Present / Absent -->
                    <div style="padding:16px 20px 0;">
                        <div class="tab-bar">
                            <button class="tab-item active" onclick="switchAttTab('present', this)" id="tab-present">✅ Present</button>
                            <button class="tab-item" onclick="switchAttTab('absent', this)" id="tab-absent">❌ Absent</button>
                        </div>
                    </div>
                    <div class="student-list" id="presentList"></div>
                    <div class="student-list" id="absentList" style="display:none;"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Reports View -->
    <div id="view-reports" style="display:none;">
        <div class="topbar">
            <h1>📊 Reports</h1>
        </div>
        <div class="card">
            <div class="card-header"><h3 class="card-title">Subject Attendance Summary</h3></div>
            <div class="card-body">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Class</label>
                        <select class="form-control" id="reportClass" onchange="loadReportSubjects()"></select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Subject</label>
                        <select class="form-control" id="reportSubject"></select>
                    </div>
                </div>
                <button class="btn btn-primary" onclick="loadSubjectSummary()">📊 Generate Report</button>
                <button class="btn btn-ghost" style="margin-left:12px;" onclick="downloadPDF()">📄 Download PDF</button>
            </div>
        </div>
        <div id="reportResult"></div>
    </div>

    <!-- Classes View -->
    <div id="view-classes" style="display:none;">
        <div class="topbar"><h1>🎓 My Classes</h1></div>
        <div id="classesListFull"></div>
    </div>
</main>

<!-- Create Session Modal -->
<div class="modal-overlay" id="createModal">
    <div class="modal">
        <div class="modal-header">
            <h3 class="modal-title">➕ Create Attendance Session</h3>
            <button class="modal-close" onclick="closeCreateModal()">✕</button>
        </div>
        <div class="modal-body">
            <div class="form-group">
                <label class="form-label">Session Date</label>
                <input type="date" class="form-control" id="sessionDate" value="">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Class</label>
                    <select class="form-control" id="sessionClass" onchange="updateSubjects()">
                        <option value="">Select Class...</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Subject</label>
                    <select class="form-control" id="sessionSubject">
                        <option value="">Select Subject...</option>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Session Type</label>
                    <select class="form-control" id="sessionType">
                        <option value="lecture">📖 Lecture</option>
                        <option value="practical">🔬 Practical</option>
                        <option value="tutorial">📝 Tutorial</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label" style="display:flex;align-items:center;gap:8px;">
                        Classroom
                        <span style="font-size:10px;font-weight:600;background:rgba(16,185,129,0.15);color:var(--success);padding:2px 7px;border-radius:20px;letter-spacing:0.5px;">OPTIONAL</span>
                    </label>
                    <select class="form-control" id="sessionClassroom">
                        <option value="">🏫 No Specific Classroom</option>
                    </select>
                    <div style="font-size:11px;color:var(--text-dim);margin-top:5px;">Leave blank if router-based verification is not required</div>
                </div>
            </div>
            <button class="btn btn-warning" style="width:100%;" onclick="createSession()">🚀 Create Session & Generate QR</button>
        </div>
    </div>
</div>

<!-- Toast -->
<div class="toast" id="toast">
    <div class="toast-icon" id="toastIcon">✅</div>
    <div class="toast-text">
        <h5 id="toastTitle">Success</h5>
        <p id="toastMsg">Done!</p>
    </div>
</div>

<script>
const API = '{{ url("/api") }}';
let token = localStorage.getItem('access_token');
let user = JSON.parse(localStorage.getItem('user') || '{}');
let myClasses = [];
let currentSessionId = null;
let realtimeInterval = null;

if (!token || user.role !== 'faculty') { window.location.href = '/login'; }

async function apiFetch(url, opts = {}) {
    const res = await fetch(API + url, {
        ...opts,
        headers: { 'Content-Type':'application/json', 'Accept':'application/json', 'Authorization':'Bearer '+token, ...(opts.headers||{}) }
    });
    if (res.status === 401) { logout(); return null; }
    return res.json();
}

async function init() {
    document.getElementById('userName').textContent = (user.first_name||'') + ' ' + (user.last_name||'');
    document.getElementById('userAvatar').textContent = (user.first_name||'F')[0].toUpperCase();
    document.getElementById('sessionDate').value = new Date().toISOString().split('T')[0];

    await Promise.all([loadDashboard(), loadClassrooms(), loadAcademicYear()]);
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

async function loadDashboard() {
    const [dashRes, classesRes] = await Promise.all([
        apiFetch('/faculty/dashboard'),
        apiFetch('/faculty/classes'),
    ]);

    if (dashRes?.success) {
        const d = dashRes.data;
        document.getElementById('topbarSub').textContent = `You have ${d.today_sessions?.length||0} session(s) today.`;

        document.getElementById('statsGrid').innerHTML = `
            <div class="stat-card" style="--card-color:#f59e0b;">
                <div class="stat-icon">📋</div>
                <div class="stat-value">${d.stats.total_sessions}</div>
                <div class="stat-label">Total Sessions</div>
            </div>
            <div class="stat-card" style="--card-color:var(--success);">
                <div class="stat-icon">🟢</div>
                <div class="stat-value">${d.stats.active_sessions}</div>
                <div class="stat-label">Active Now</div>
            </div>
            <div class="stat-card" style="--card-color:var(--primary);">
                <div class="stat-icon">📚</div>
                <div class="stat-value">${d.stats.total_assignments}</div>
                <div class="stat-label">Assigned Classes</div>
            </div>
            <div class="stat-card" style="--card-color:var(--info);">
                <div class="stat-icon">📅</div>
                <div class="stat-value">${(d.today_sessions||[]).length}</div>
                <div class="stat-label">Sessions Today</div>
            </div>
        `;

        // Today's sessions
        const todayHtml = (d.today_sessions||[]).length ? (d.today_sessions||[]).map(s => `
            <div style="display:flex; align-items:center; gap:16px; padding:16px 20px; border-bottom:1px solid var(--border); cursor:pointer;" onclick="viewSession(${s.id})">
                <div style="font-size:32px;">${s.session_type==='lecture'?'📖':s.session_type==='practical'?'🔬':'📝'}</div>
                <div style="flex:1;">
                    <div style="font-size:14px; font-weight:600;">${s.subject?.subject_name||'Unknown'} - ${s.classModel?.class_name||''}</div>
                    <div style="font-size:12px; color:var(--text-muted); margin-top:3px;">${s.classroom?.room_number||'Room TBD'} • ${s.session_type}</div>
                </div>
                <span class="badge ${s.is_active?'badge-active':'badge-closed'}">${s.is_active?'🟢 Active':'⬜ Closed'}</span>
            </div>
        `).join('') : '<div class="empty-state"><div class="empty-icon">📅</div><p>No sessions today</p></div>';
        document.getElementById('todaySessions').innerHTML = todayHtml;

        // Recent sessions table
        const rows = (d.recent_sessions||[]).map(s => `
            <tr>
                <td>${s.date}</td>
                <td><strong>${s.class}</strong></td>
                <td>${s.subject}</td>
                <td><span class="badge badge-${s.type}">${s.type}</span></td>
                <td>
                    <div>${s.present_count}/${s.total_students} (${s.percentage}%)</div>
                    <div class="mini-progress"><div class="mini-fill" style="width:${s.percentage}%;${s.percentage<75?'background:linear-gradient(90deg,var(--warning),#fbbf24);':''}"></div></div>
                </td>
                <td><span class="badge ${s.is_active?'badge-active':'badge-closed'}">${s.is_active?'Active':'Closed'}</span></td>
                <td>
                    <div class="action-btns">
                        <button class="icon-btn icon-btn-view" onclick="viewSession(${s.id})" title="View">👁️</button>
                    </div>
                </td>
            </tr>
        `).join('') || '<tr><td colspan="7" class="empty-state" style="padding:32px;"><div class="empty-icon">📋</div><p>No recent sessions</p></td></tr>';
        document.getElementById('recentSessionsBody').innerHTML = rows;
    }

    if (classesRes?.success) {
        myClasses = classesRes.data;
        renderClassesPanel(myClasses);
        populateClassDropdown();
    }
}

function renderClassesPanel(classes) {
    const html = classes.length ? classes.map(c => `
        <div style="background:var(--surface); border:1px solid var(--border); border-radius:var(--radius); padding:18px; margin-bottom:12px; cursor:pointer;" onclick="showView('classes')">
            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:10px;">
                <div style="font-size:15px; font-weight:700;">${c.class_name}</div>
                <span class="badge badge-lecture">${c.department}</span>
            </div>
            <div style="display:flex; gap:6px; flex-wrap:wrap;">
                ${c.subjects.map(s => `<span style="font-size:11px; background:rgba(255,255,255,0.05); padding:3px 8px; border-radius:6px; color:var(--text-muted);">${s.subject_code}</span>`).join('')}
            </div>
        </div>
    `).join('') : '<div class="empty-state"><div class="empty-icon">📚</div><p>No classes assigned yet</p></div>';
    document.getElementById('classesPanel').innerHTML = html;
    if (document.getElementById('classesListFull')) {
        document.getElementById('classesListFull').innerHTML = html;
    }
}

function populateClassDropdown() {
    const opts = myClasses.map(c => `<option value="${c.class_id}">${c.class_name} (${c.department})</option>`).join('');
    document.getElementById('sessionClass').innerHTML = '<option value="">Select Class...</option>' + opts;
    document.getElementById('reportClass')?.innerHTML ? null : (document.getElementById('reportClass') && (document.getElementById('reportClass').innerHTML = '<option value="">Select Class...</option>' + opts));
}

function updateSubjects() {
    const classId = document.getElementById('sessionClass').value;
    const cls = myClasses.find(c => c.class_id == classId);
    const opts = cls ? cls.subjects.map(s => `<option value="${s.subject_id}">${s.subject_name} (${s.subject_code})</option>`).join('') : '';
    document.getElementById('sessionSubject').innerHTML = '<option value="">Select Subject...</option>' + opts;
}

async function loadClassrooms() {
    const select = document.getElementById('sessionClassroom');
    // Always keep "No Specific Classroom" as the first (default) option
    select.innerHTML = '<option value="">🏫 No Specific Classroom</option>';
    try {
        const res = await apiFetch('/admin/classrooms');
        if (res?.success && res.data?.length) {
            res.data.forEach(room => {
                const opt = document.createElement('option');
                opt.value = room.id;
                const routers = (room.routers || []).length;
                opt.textContent = `${room.room_number} — ${room.building}, Floor ${room.floor}`
                    + (routers ? ` (${routers} router${routers>1?'s':''})` : '');
                select.appendChild(opt);
            });
        }
    } catch (e) {
        // Silently fail — classroom is optional, app still works without it
    }
}

// ── Create Session ──
function openCreateModal() { document.getElementById('createModal').classList.add('show'); }
function closeCreateModal() { document.getElementById('createModal').classList.remove('show'); }

async function createSession() {
    const classId = document.getElementById('sessionClass').value;
    const subjectId = document.getElementById('sessionSubject').value;
    const sessionType = document.getElementById('sessionType').value;
    const sessionDate = document.getElementById('sessionDate').value;
    const classroomId = document.getElementById('sessionClassroom').value;

    if (!classId || !subjectId || !sessionDate) {
        showToast('error', 'Missing Fields', 'Please fill all required fields');
        return;
    }

    const res = await apiFetch('/faculty/sessions', {
        method: 'POST',
        body: JSON.stringify({
            class_id: classId,
            subject_id: subjectId,
            session_type: sessionType,
            session_date: sessionDate,
            classroom_id: classroomId || null,
        })
    });

    if (res?.success) {
        closeCreateModal();
        showToast('success', 'Session Created!', 'QR code is ready. Open attendance window to start.');
        currentSessionId = res.data.session_id;
        await viewSession(currentSessionId);
        showView('session');
    } else {
        showToast('error', 'Failed', res?.message || 'Could not create session');
    }
}

// ── View Session ──
async function viewSession(sessionId) {
    currentSessionId = sessionId;
    showView('session');

    const res = await apiFetch(`/faculty/sessions/${sessionId}`);
    if (!res?.success) return;

    const { session, present_students } = res.data;

    document.getElementById('sessionTitle').textContent = `${session.subject} - ${session.class}`;
    document.getElementById('sessionSubtitle').textContent = `${session.date} • ${session.type} • ${session.classroom}`;
    document.getElementById('sessionStatusBadge').innerHTML = `<span class="badge ${session.is_active?'badge-active':'badge-closed'}">${session.is_active?'🟢 Active':'⬜ Closed'}</span>`;

    // QR Code generation using API endpoint or data URI
    if (session.qr_data) {
        const qrURL = `https://api.qrserver.com/v1/create-qr-code/?size=260x260&data=${encodeURIComponent(session.qr_data)}&bgcolor=ffffff&color=000000&margin=10`;
        document.getElementById('qrImage').src = qrURL;
        document.getElementById('qrImage').style.display = 'block';
        document.getElementById('qrPlaceholder').style.display = 'none';
    }

    document.getElementById('qrSessionInfo').innerHTML = `
        <div class="info-row"><span class="info-label">Class</span><span class="info-val">${session.class}</span></div>
        <div class="info-row"><span class="info-label">Subject</span><span class="info-val">${session.subject} (${session.subject_code})</span></div>
        <div class="info-row"><span class="info-label">Type</span><span class="info-val">${session.type}</span></div>
        <div class="info-row"><span class="info-label">Room</span><span class="info-val">${session.classroom}</span></div>
        <div class="info-row"><span class="info-label">Students</span><span class="info-val">${session.total_students}</span></div>
    `;

    // Actions
    const actionsHtml = session.is_active ? `
        <button class="btn btn-danger" onclick="closeSession(${session.id})">🔒 Close Session</button>
    ` : `
        <button class="btn btn-success" onclick="openSession(${session.id})">🔑 Open Session</button>
        <button class="btn btn-ghost" onclick="deleteSession(${session.id})">🗑 Delete</button>
    `;
    document.getElementById('sessionActions').innerHTML = actionsHtml;
    document.getElementById('qrButtons').innerHTML = `
        <button class="btn btn-ghost" onclick="printQR()">🖨 Print QR</button>
    `;

    // Update counts
    updateAttendanceCounts(session);
    renderPresentList(present_students);
    renderAbsentList(res.data.absent_students);

    // Start real-time polling
    startRealTimePolling();
}

function updateAttendanceCounts(session) {
    document.getElementById('presentCount').textContent = session.present_count;
    document.getElementById('absentCount').textContent = session.absent_count;
}

function renderPresentList(students) {
    const colors = ['#6366f1','#10b981','#f59e0b','#3b82f6','#a78bfa','#ef4444'];
    if (!students.length) {
        document.getElementById('presentList').innerHTML = '<div class="empty-state"><div class="empty-icon">⏳</div><p>Waiting for students...</p></div>';
        return;
    }
    document.getElementById('presentList').innerHTML = students.map((s, i) => `
        <div class="student-row">
            <div class="student-avatar" style="background:${colors[i%colors.length]}20; color:${colors[i%colors.length]};">
                ${(s.name||'?')[0]}
            </div>
            <div class="student-info">
                <h5>${s.name}</h5>
                <p>${s.roll_number}</p>
            </div>
            <div class="student-time">${s.marked_at ? new Date(s.marked_at).toLocaleTimeString() : ''}</div>
        </div>
    `).join('');
}

function renderAbsentList(students) {
    if (!students.length) {
        document.getElementById('absentList').innerHTML = '<div class="empty-state"><div class="empty-icon">✅</div><p>All present!</p></div>';
        return;
    }
    document.getElementById('absentList').innerHTML = students.map(s => `
        <div class="student-row">
            <div class="student-avatar" style="background:rgba(239,68,68,0.1); color:var(--danger);">${(s.name||'?')[0]}</div>
            <div class="student-info">
                <h5>${s.name}</h5>
                <p>${s.roll_number}</p>
            </div>
            <button class="btn btn-success" style="padding:5px 12px; font-size:12px; margin-left:auto;" onclick="manualMark(${currentSessionId}, ${s.student_id}, 'present')">Mark Present</button>
        </div>
    `).join('');
}

function startRealTimePolling() {
    if (realtimeInterval) clearInterval(realtimeInterval);
    realtimeInterval = setInterval(async () => {
        if (!currentSessionId) return;
        const res = await apiFetch(`/faculty/sessions/${currentSessionId}/realtime`);
        if (res?.success) {
            document.getElementById('presentCount').textContent = res.data.present_count;
            document.getElementById('absentCount').textContent = res.data.total_students - res.data.present_count;
        }
    }, 5000);
}

function switchAttTab(tab, btn) {
    document.querySelectorAll('.tab-item').forEach(el => el.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById('presentList').style.display = tab === 'present' ? 'block' : 'none';
    document.getElementById('absentList').style.display = tab === 'absent' ? 'block' : 'none';
}

async function openSession(id) {
    const res = await apiFetch(`/faculty/sessions/${id}/open`, { method: 'PUT' });
    if (res?.success) {
        showToast('success', 'Session Opened!', 'Students can now scan the QR code.');
        viewSession(id);
    }
}

async function closeSession(id) {
    if (!confirm('Close this attendance session?')) return;
    const res = await apiFetch(`/faculty/sessions/${id}/close`, { method: 'PUT' });
    if (res?.success) {
        showToast('success', 'Session Closed', `Present: ${res.data.present_count}, Absent: ${res.data.absent_count}`);
        clearInterval(realtimeInterval);
        viewSession(id);
    }
}

async function deleteSession(id) {
    if (!confirm('Delete this session? This cannot be undone.')) return;
    const res = await apiFetch(`/faculty/sessions/${id}`, { method: 'DELETE' });
    if (res?.success) {
        showToast('success', 'Deleted', 'Session removed.');
        showView('dashboard');
        loadDashboard();
    }
}

async function manualMark(sessionId, studentId, status) {
    const res = await apiFetch('/faculty/attendance/manual-mark', {
        method: 'POST',
        body: JSON.stringify({ session_id: sessionId, student_id: studentId, status })
    });
    if (res?.success) {
        showToast('success', 'Updated', `Student marked as ${status}`);
        viewSession(sessionId);
    }
}

function printQR() {
    const img = document.getElementById('qrImage').src;
    const win = window.open('');
    win.document.write(`<img src="${img}" style="width:400px;"><br><p>Scan to mark attendance</p>`);
    win.print();
}

// ── Reports ──
function loadReportSubjects() {
    const classId = document.getElementById('reportClass').value;
    const cls = myClasses.find(c => c.class_id == classId);
    const opts = cls ? cls.subjects.map(s => `<option value="${s.subject_id}">${s.subject_name}</option>`).join('') : '';
    document.getElementById('reportSubject').innerHTML = '<option value="">Select Subject...</option>' + opts;
}

async function loadSubjectSummary() {
    const classId = document.getElementById('reportClass').value;
    const subjectId = document.getElementById('reportSubject').value;
    if (!classId || !subjectId) { showToast('error', 'Select class and subject', ''); return; }

    const res = await apiFetch(`/faculty/reports/subject-summary?class_id=${classId}&subject_id=${subjectId}`);
    if (!res?.success) return;

    const { total_sessions, students, defaulters } = res.data;
    document.getElementById('reportResult').innerHTML = `
        <div class="card" style="margin-top:20px;">
            <div class="card-header">
                <h3 class="card-title">📊 Attendance Summary (${total_sessions} sessions)</h3>
                <span style="font-size:13px; color:var(--danger);">⚠ ${defaulters} defaulters</span>
            </div>
            <div style="overflow-x:auto;">
                <table class="sessions-table">
                    <thead><tr><th>Roll No.</th><th>Student</th><th>Present</th><th>Absent</th><th>%</th><th>Status</th><th>Needed</th></tr></thead>
                    <tbody>
                        ${students.map(s => `
                            <tr>
                                <td><strong>${s.roll_number}</strong></td>
                                <td>${s.name}</td>
                                <td style="color:var(--success);">${s.attended}</td>
                                <td style="color:var(--danger);">${s.absent}</td>
                                <td>
                                    <strong style="color:${s.percentage>=75?'var(--success)':s.percentage>=65?'var(--warning)':'var(--danger)'};">${s.percentage}%</strong>
                                    <div class="mini-progress" style="width:80px;"><div class="mini-fill" style="width:${s.percentage}%;${s.percentage<75?'background:linear-gradient(90deg,var(--warning),#fbbf24);':''}"></div></div>
                                </td>
                                <td><span class="badge badge-${s.status==='good'?'active':'closed'}">${s.status}</span></td>
                                <td style="color:var(--warning);">${s.sessions_needed>0?'+'+s.sessions_needed:'✓'}</td>
                            </tr>
                        `).join('')}
                    </tbody>
                </table>
            </div>
        </div>
    `;
}

async function downloadPDF() { showToast('info', 'PDF', 'PDF generation coming soon'); }

// ── View management ──
function showView(view) {
    ['dashboard','session','reports','classes'].forEach(v => {
        const el = document.getElementById('view-'+v);
        if (el) el.style.display = v===view ? 'block' : 'none';
    });
    document.querySelectorAll('.nav-item').forEach(el => el.classList.remove('active'));
    if (view !== 'session') { if (realtimeInterval) clearInterval(realtimeInterval); }
}

// ── Toast ──
function showToast(type, title, msg) {
    const icons = {success:'✅',error:'❌',warning:'⚠️',info:'ℹ️'};
    document.getElementById('toastIcon').textContent = icons[type]||'✅';
    document.getElementById('toastTitle').textContent = title;
    document.getElementById('toastMsg').textContent = msg;
    const t = document.getElementById('toast');
    t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), 4000);
}

async function logout() {
    await apiFetch('/auth/logout', {method:'POST'});
    localStorage.removeItem('access_token');
    localStorage.removeItem('user');
    window.location.href = '/login';
}

init();
</script>
</body>
</html>
