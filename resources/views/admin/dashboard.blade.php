<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - College Attendance System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
    /* ─── DARK (default) ─── */
    :root {
        --bg:        #1a1b2e;
        --s1:        #1e2038;
        --s2:        #242640;
        --dk:        #0f1020;
        --lt:        #252844;
        --primary:   #6366f1;
        --p-glow:    rgba(99,102,241,.3);
        --p-dim:     rgba(99,102,241,.12);
        --success:   #10b981;
        --warning:   #f59e0b;
        --danger:    #ef4444;
        --info:      #3b82f6;
        --tx:        #dde1f0;
        --tx2:       #6b7592;
        --tx3:       #3d4265;
        --bd:        rgba(255,255,255,.06);
        --r:         16px;
        --rs:        11px;
        --rx:        8px;
        /* Neumorphic shadows */
        --up:  8px 8px 18px #0f1020, -5px -5px 14px #252844;
        --in:  inset 5px 5px 12px #0f1020, inset -4px -4px 10px #252844;
        --btn: 4px 4px 10px #0f1020, -3px -3px 8px #252844;
        --prs: inset 3px 3px 8px #0f1020, inset -2px -2px 6px #252844;
        --big: 12px 12px 26px #0f1020, -7px -7px 18px #252844;
    }
    /* ─── LIGHT ─── */
    [data-theme="light"] {
        --bg: #e2e5f0; --s1: #e2e5f0; --s2: #d8dcea;
        --dk: #b0b5cc; --lt: #ffffff;
        --tx: #1a1d35; --tx2: #5a6080; --tx3: #9aa0be;
        --bd: rgba(0,0,0,.055);
        --p-dim: rgba(99,102,241,.1);
        --up:  8px 8px 18px #b0b5cc, -5px -5px 14px #ffffff;
        --in:  inset 5px 5px 12px #b0b5cc, inset -4px -4px 10px #ffffff;
        --btn: 4px 4px 10px #b0b5cc, -3px -3px 8px #ffffff;
        --prs: inset 3px 3px 8px #b0b5cc, inset -2px -2px 6px #ffffff;
        --big: 12px 12px 26px #b0b5cc, -7px -7px 18px #ffffff;
    }

    *,*::before,*::after{margin:0;padding:0;box-sizing:border-box;}
    html{scroll-behavior:smooth;}
    body{font-family:'Inter',system-ui,sans-serif;background:var(--bg);color:var(--tx);min-height:100vh;transition:background .4s,color .4s;-webkit-font-smoothing:antialiased;}

    /* Light accent corners */
    [data-theme="light"] body::before,
    [data-theme="light"] body::after{content:'';position:fixed;border-radius:50%;pointer-events:none;z-index:0;filter:blur(100px);}
    [data-theme="light"] body::before{width:500px;height:500px;background:rgba(129,140,248,.18);top:-160px;left:-160px;}
    [data-theme="light"] body::after{width:400px;height:400px;background:rgba(96,165,250,.15);bottom:-140px;right:-140px;}

    /* ─── SIDEBAR ─── */
    .sidebar{
        position:fixed;left:0;top:0;bottom:0;width:238px;
        background:var(--bg);z-index:200;
        display:flex;flex-direction:column;
        box-shadow:var(--big);
        border-right:1px solid var(--bd);
    }
    .sidebar-logo{padding:24px 20px 16px;border-bottom:1px solid var(--bd);}
    .sidebar-logo h2{
        font-size:10.5px;font-weight:800;letter-spacing:3px;
        text-transform:uppercase;color:var(--primary);margin-bottom:2px;
    }
    .sidebar-logo p{font-size:10px;color:var(--tx3);font-weight:400;}
    #acYearBadge{
        display:inline-block;margin-top:9px;padding:3px 10px;
        border-radius:5px;font-size:9.5px;font-weight:700;
        letter-spacing:.6px;text-transform:uppercase;
        background:var(--p-dim);color:var(--primary);
        border:1px solid rgba(99,102,241,.2);
    }
    .sidebar-user{
        padding:14px 18px;display:flex;align-items:center;gap:11px;
        border-bottom:1px solid var(--bd);
    }
    .user-avatar{
        width:36px;height:36px;border-radius:10px;
        background:linear-gradient(135deg,#5b5ef0,#818cf8);
        display:flex;align-items:center;justify-content:center;
        font-size:14px;font-weight:800;color:#fff;
        box-shadow:var(--btn);flex-shrink:0;
    }
    .user-info h4{font-size:12.5px;font-weight:700;line-height:1.2;}
    .user-info p{font-size:10px;color:var(--tx2);margin-top:1px;}
    .sidebar-nav{flex:1;padding:10px 10px;overflow-y:auto;}
    .sidebar-nav::-webkit-scrollbar{width:3px;}
    .sidebar-nav::-webkit-scrollbar-thumb{background:var(--bd);border-radius:3px;}
    .nav-label{
        font-size:9px;font-weight:700;color:var(--tx3);
        letter-spacing:2px;text-transform:uppercase;
        padding:13px 10px 5px;
    }
    .nav-item{
        display:flex;align-items:center;gap:9px;
        width:100%;padding:8px 10px;border-radius:var(--rs);
        font-size:12.5px;font-weight:500;color:var(--tx2);
        background:none;border:none;cursor:pointer;text-align:left;
        margin-bottom:2px;transition:all .18s;
        position:relative;
    }
    .nav-item:hover{color:var(--tx);background:var(--p-dim);}
    .nav-item.active{
        color:var(--primary);font-weight:600;
        background:var(--bg);
        box-shadow:var(--prs);
    }
    .nav-item.active::before{
        content:'';position:absolute;left:0;top:20%;bottom:20%;
        width:2.5px;border-radius:2px;
        background:var(--primary);
        box-shadow:0 0 8px var(--p-glow);
    }
    .nav-ico{
        width:26px;height:26px;flex-shrink:0;
        display:flex;align-items:center;justify-content:center;
        border-radius:7px;background:var(--bg);
        box-shadow:var(--btn);
        color:var(--tx2);transition:box-shadow .18s,color .18s;
    }
    .nav-item.active .nav-ico{box-shadow:var(--prs);color:var(--primary);}
    .nav-item:hover .nav-ico{box-shadow:var(--prs);color:var(--tx);}
    .sidebar-footer{padding:8px 10px 20px;border-top:1px solid var(--bd);}
    .logout-btn{
        display:flex;align-items:center;gap:9px;width:100%;
        padding:8px 10px;border-radius:var(--rs);
        font-size:12.5px;font-weight:500;color:var(--tx2);
        background:none;border:none;cursor:pointer;
        transition:all .18s;
    }
    .logout-btn:hover{color:var(--danger);background:rgba(239,68,68,.07);}
    .logout-btn svg{color:var(--tx2);transition:color .18s;}
    .logout-btn:hover svg{color:var(--danger);}

    /* ─── MAIN ─── */
    .main{margin-left:238px;min-height:100vh;padding:28px 32px;position:relative;z-index:1;}
    .topbar{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:28px;gap:16px;}
    .topbar h1{font-size:20px;font-weight:700;letter-spacing:-.5px;line-height:1.2;}
    .topbar p{font-size:12px;color:var(--tx2);margin-top:4px;}

    /* ─── CARD ─── */
    .card{
        background:var(--bg);border-radius:var(--r);
        box-shadow:var(--big);border:1px solid var(--bd);
        margin-bottom:24px;overflow:hidden;
    }
    .card-header{
        padding:16px 20px;border-bottom:1px solid var(--bd);
        display:flex;align-items:center;justify-content:space-between;
    }
    .card-title{font-size:13px;font-weight:700;letter-spacing:-.2px;}

    /* ─── STAT CARDS ─── */
    .stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:18px;margin-bottom:26px;}
    .stat-card{
        background:var(--bg);border-radius:var(--r);
        padding:22px 20px;box-shadow:var(--big);border:1px solid var(--bd);
        position:relative;transition:box-shadow .25s;overflow:hidden;
    }
    .stat-card:hover{box-shadow:16px 16px 32px var(--dk),-9px -9px 22px var(--lt);}
    .stat-card::before{
        content:'';position:absolute;left:0;top:0;bottom:0;width:3px;
        background:var(--card-color,var(--primary));
        border-radius:var(--r) 0 0 var(--r);
        opacity:.85;
    }
    .stat-ico{
        width:34px;height:34px;border-radius:8px;
        display:flex;align-items:center;justify-content:center;
        background:var(--bg);box-shadow:var(--btn);
        margin-bottom:14px;
        color:var(--card-color,var(--primary));
    }
    .stat-value{font-size:30px;font-weight:800;letter-spacing:-1.5px;line-height:1;margin-bottom:4px;}
    .stat-label{font-size:10px;font-weight:600;color:var(--tx2);text-transform:uppercase;letter-spacing:.9px;}

    /* ─── BUTTONS ─── */
    .btn{
        display:inline-flex;align-items:center;gap:7px;
        padding:9px 18px;border-radius:var(--rs);
        font-size:12.5px;font-weight:600;cursor:pointer;
        border:none;font-family:'Inter',sans-serif;
        box-shadow:var(--btn);background:var(--bg);color:var(--tx);
        transition:box-shadow .18s,transform .12s;letter-spacing:.1px;
    }
    .btn:hover{box-shadow:var(--big);}
    .btn:active{box-shadow:var(--prs);transform:scale(.98);}
    .btn-primary{
        background:linear-gradient(135deg,#5254cc,#6366f1);color:#fff;
        box-shadow:5px 5px 14px rgba(82,84,204,.5),-3px -3px 10px var(--lt);
    }
    .btn-primary:hover{box-shadow:7px 7px 20px rgba(82,84,204,.6),-4px -4px 12px var(--lt);}
    .btn-danger{color:var(--danger);}
    .btn-success{color:var(--success);}
    .btn-ghost{color:var(--tx2);}

    /* Toggle */
    .toggle-wrap{display:flex;align-items:center;gap:10px;cursor:pointer;user-select:none;}
    .toggle{
        position:relative;width:44px;height:24px;border-radius:12px;
        background:var(--bg);box-shadow:var(--in);flex-shrink:0;
    }
    .toggle::after{
        content:'';position:absolute;top:4px;left:4px;
        width:16px;height:16px;border-radius:50%;
        background:var(--tx3);box-shadow:var(--btn);
        transition:transform .28s cubic-bezier(.34,1.56,.64,1),background .25s;
    }
    .toggle.on::after{transform:translateX(20px);background:var(--primary);box-shadow:0 0 8px var(--p-glow),var(--btn);}
    .toggle-label{font-size:12px;font-weight:500;color:var(--tx2);}

    /* Icon btn */
    .icon-btn{
        width:30px;height:30px;border-radius:8px;border:none;
        display:flex;align-items:center;justify-content:center;
        cursor:pointer;background:var(--bg);
        box-shadow:var(--btn);color:var(--tx2);
        transition:box-shadow .18s;
    }
    .icon-btn:hover{box-shadow:var(--big);}
    .icon-btn:active{box-shadow:var(--prs);}
    .btn-view{color:var(--primary);}
    .btn-edit{color:var(--warning);}
    .btn-del{color:var(--danger);}

    /* ─── FORMS ─── */
    .form-group{margin-bottom:18px;}
    .form-label{
        display:block;font-size:10px;font-weight:700;
        color:var(--tx2);text-transform:uppercase;
        letter-spacing:1px;margin-bottom:8px;
    }
    .form-control{
        width:100%;padding:10px 14px;
        background:var(--bg);border:1px solid var(--bd);
        border-radius:var(--rx);color:var(--tx);
        font-size:13px;font-family:'Inter',sans-serif;
        box-shadow:var(--in);-webkit-appearance:none;appearance:none;
        transition:box-shadow .2s,border-color .2s;
    }
    .form-control::placeholder{color:var(--tx3);}
    .form-control:focus{
        outline:none;border-color:rgba(99,102,241,.45);
        box-shadow:var(--in),0 0 0 2px rgba(99,102,241,.1);
    }
    select.form-control{
        background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%236b7592' stroke-width='2.5'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
        background-repeat:no-repeat;background-position:right 12px center;
        padding-right:32px;cursor:pointer;
    }
    select.form-control option{background:var(--s1);color:var(--tx);}
    [data-theme="light"] select.form-control option{background:#d8dcea;color:#1a1d35;}
    [data-theme="light"] select.form-control{
        background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%235a6080' stroke-width='2.5'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
    }
    .form-row{display:grid;grid-template-columns:1fr 1fr;gap:15px;}

    /* ─── TABLE ─── */
    table{width:100%;border-collapse:collapse;}
    th{
        padding:11px 16px;text-align:left;
        font-size:9.5px;font-weight:700;
        text-transform:uppercase;letter-spacing:1.3px;
        color:var(--tx3);border-bottom:1px solid var(--bd);white-space:nowrap;
    }
    td{padding:12px 16px;font-size:12.5px;border-bottom:1px solid var(--bd);}
    tr:last-child td{border-bottom:none;}
    tbody tr{transition:background .12s;}
    tbody tr:hover td{background:var(--p-dim);}

    /* ─── BADGES ─── */
    .badge{display:inline-block;font-size:9.5px;font-weight:700;padding:2px 8px;border-radius:4px;letter-spacing:.3px;text-transform:uppercase;}
    .badge-green{background:rgba(16,185,129,.1);color:var(--success);}
    .badge-red{background:rgba(239,68,68,.1);color:var(--danger);}
    .badge-blue{background:var(--p-dim);color:var(--primary);}
    .badge-amber{background:rgba(245,158,11,.1);color:var(--warning);}

    /* ─── MODAL ─── */
    .modal-overlay{
        position:fixed;inset:0;background:rgba(0,0,0,.5);
        backdrop-filter:blur(16px);-webkit-backdrop-filter:blur(16px);
        display:flex;align-items:center;justify-content:center;z-index:1000;
        opacity:0;pointer-events:none;transition:opacity .25s;
    }
    .modal-overlay.show{opacity:1;pointer-events:all;}
    .modal{
        background:var(--bg);border-radius:20px;width:90%;max-width:500px;
        box-shadow:22px 22px 44px var(--dk),-12px -12px 32px var(--lt);
        border:1px solid var(--bd);
        transform:scale(.93) translateY(20px);
        transition:transform .32s cubic-bezier(.34,1.36,.64,1);
        max-height:92vh;overflow-y:auto;
    }
    .modal::-webkit-scrollbar{width:3px;}
    .modal::-webkit-scrollbar-thumb{background:var(--bd);border-radius:3px;}
    .modal-overlay.show .modal{transform:scale(1) translateY(0);}
    .modal-header{
        padding:20px 22px 14px;border-bottom:1px solid var(--bd);
        display:flex;align-items:center;justify-content:space-between;
        position:sticky;top:0;background:var(--bg);
        border-radius:20px 20px 0 0;z-index:2;
    }
    .modal-title{font-size:14.5px;font-weight:700;letter-spacing:-.3px;}
    .modal-close{
        width:28px;height:28px;border-radius:7px;background:var(--bg);
        box-shadow:var(--btn);border:none;color:var(--tx2);
        font-size:14px;cursor:pointer;display:flex;align-items:center;justify-content:center;
        transition:box-shadow .18s,color .18s;
    }
    .modal-close:hover{box-shadow:var(--prs);color:var(--danger);}
    .modal-body{padding:20px 22px 26px;}

    /* ─── MISC ─── */
    .grid-2{display:grid;grid-template-columns:1fr 1fr;gap:22px;}
    .search-bar{
        display:flex;align-items:center;gap:10px;padding:10px 14px;
        background:var(--bg);border:1px solid var(--bd);
        border-radius:var(--rs);box-shadow:var(--in);margin-bottom:18px;
        color:var(--tx2);
    }
    .search-bar input{background:none;border:none;color:var(--tx);font-size:13px;flex:1;font-family:'Inter',sans-serif;}
    .search-bar input::placeholder{color:var(--tx3);}
    .search-bar input:focus{outline:none;}
    .filter-bar{display:flex;gap:7px;margin-bottom:18px;flex-wrap:wrap;}
    .filter-chip{
        padding:5px 14px;border-radius:6px;font-size:11.5px;font-weight:600;
        cursor:pointer;border:1px solid var(--bd);background:var(--bg);
        color:var(--tx2);box-shadow:var(--btn);
        transition:box-shadow .18s,color .18s;
    }
    .filter-chip:hover{box-shadow:var(--big);color:var(--tx);}
    .filter-chip.active{box-shadow:var(--prs);color:var(--primary);border-color:rgba(99,102,241,.25);}
    .toast{
        position:fixed;bottom:26px;right:26px;background:var(--bg);
        border:1px solid var(--bd);border-radius:var(--rs);
        padding:13px 17px;display:flex;align-items:center;gap:12px;
        box-shadow:var(--big);transform:translateY(100px);opacity:0;
        transition:all .4s cubic-bezier(.4,0,.2,1);z-index:9999;
        max-width:310px;min-width:220px;
    }
    .toast.show{transform:translateY(0);opacity:1;}
    .dept-card{
        background:var(--bg);border:1px solid var(--bd);
        border-radius:var(--r);padding:16px 18px;margin-bottom:10px;
        box-shadow:var(--up);transition:box-shadow .2s;
    }
    .dept-card:hover{box-shadow:var(--big);}
    .dept-card-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;}
    .dept-name{font-size:13.5px;font-weight:700;letter-spacing:-.2px;}
    .dept-code{
        font-size:9.5px;font-weight:700;background:var(--p-dim);
        color:var(--primary);padding:3px 9px;border-radius:4px;
        letter-spacing:.5px;text-transform:uppercase;
    }
    .dept-stats{display:flex;gap:22px;}
    .dept-stat strong{font-size:18px;font-weight:800;display:block;letter-spacing:-.5px;}
    .dept-stat span{font-size:9.5px;color:var(--tx2);text-transform:uppercase;letter-spacing:.6px;font-weight:500;}
    .bar-chart{display:flex;flex-direction:column;gap:13px;padding:18px 20px;}
    .bar-row{display:flex;align-items:center;gap:12px;}
    .bar-label{font-size:12px;color:var(--tx2);width:90px;flex-shrink:0;font-weight:500;}
    .bar-track{flex:1;height:22px;background:var(--bg);border-radius:6px;overflow:hidden;box-shadow:var(--in);}
    .bar-fill{height:100%;border-radius:6px;display:flex;align-items:center;padding-left:10px;font-size:11px;font-weight:700;color:#fff;transition:width 1s ease;}
    .bar-pct{font-size:11px;font-weight:600;color:var(--tx2);width:38px;text-align:right;}
    .skeleton{
        background:linear-gradient(90deg,var(--dk) 0%,var(--s2) 50%,var(--dk) 100%);
        background-size:200% 100%;animation:shimmer 1.8s ease infinite;
        border-radius:var(--rs);opacity:.5;
    }
    @keyframes shimmer{0%{background-position:200%;}100%{background-position:-200%;}}
    .spinner{display:inline-block;width:13px;height:13px;border:2px solid rgba(255,255,255,.2);border-top-color:#fff;border-radius:50%;animation:spin .6s linear infinite;}
    @keyframes spin{to{transform:rotate(360deg);}}
    .empty-state{text-align:center;padding:52px 24px;color:var(--tx3);font-size:13px;}

    /* ─── FLOATING THEME TOGGLE ─── */
    #themeToggle{
        position:fixed;bottom:26px;left:26px;
        width:40px;height:40px;border-radius:11px;
        background:var(--bg);border:1px solid var(--bd);cursor:pointer;
        display:flex;align-items:center;justify-content:center;
        box-shadow:var(--up);transition:box-shadow .2s,transform .2s;z-index:300;
        color:var(--tx2);
    }
    #themeToggle:hover{box-shadow:var(--big);transform:translateY(-1px);}
    #themeToggle:active{box-shadow:var(--prs);transform:scale(.95);}

    @media(max-width:1100px){.stats-grid{grid-template-columns:repeat(2,1fr);}.grid-2{grid-template-columns:1fr;}}
    @media(max-width:768px){.main{margin-left:0;padding:16px;}.sidebar{transform:translateX(-100%);}}
    </style>

    <!-- Apply saved theme before render to prevent flash -->
    <script>document.documentElement.setAttribute('data-theme', localStorage.getItem('adminTheme') || 'dark');</script>
</head>
<body>
<aside class="sidebar">
    <div class="sidebar-logo">
        <h2>Admin Panel</h2>
        <p>College Attendance System</p>
        <div id="acYearBadge">—</div>
    </div>
    <div class="sidebar-user">
        <div class="user-avatar" id="userAvatar">A</div>
        <div class="user-info">
            <h4 id="userName">Admin</h4>
            <p>System Administrator</p>
        </div>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-label">Overview</div>
        <button class="nav-item active" onclick="showView('dashboard',this)"><i class="nav-icon">DB</i> Dashboard</button>
        <button class="nav-item" onclick="showView('analytics',this)"><i class="nav-icon">AN</i> Analytics</button>
        <div class="nav-label">Management</div>
        <button class="nav-item" onclick="showView('users',this)"><i class="nav-icon">US</i> Users</button>
        <button class="nav-item" onclick="showView('departments',this)"><i class="nav-icon">DP</i> Departments</button>
        <button class="nav-item" onclick="showView('classes',this)"><i class="nav-icon">CL</i> Classes</button>
        <button class="nav-item" onclick="showView('students',this)"><i class="nav-icon">ST</i> Students</button>
        <button class="nav-item" onclick="showView('subjects',this)"><i class="nav-icon">SJ</i> Subjects</button>
        <button class="nav-item" onclick="showView('assignments',this)"><i class="nav-icon">FA</i> Faculty Assignment</button>
        <div class="nav-label">Infrastructure</div>
        <button class="nav-item" onclick="showView('classrooms',this)"><i class="nav-icon">CR</i> Classrooms</button>
        <button class="nav-item" onclick="showView('routers',this)"><i class="nav-icon">RT</i> Routers</button>
        <div class="nav-label">System</div>
        <button class="nav-item" onclick="showView('logs',this)"><i class="nav-icon">LG</i> Audit Logs</button>
        <button class="nav-item" onclick="showView('academic',this)"><i class="nav-icon">AY</i> Academic Year</button>
    </nav>
    <div class="sidebar-footer">
        <button class="logout-btn" onclick="logout()"><i class="nav-icon">&#8617;</i> Logout</button>
    </div>
</aside>

<main class="main">
    <!-- DASHBOARD -->
    <div id="view-dashboard">
        <div class="topbar"><div><h1>System Dashboard</h1><p id="dashSubtitle">Loading college-wide statistics...</p></div></div>
        <div class="stats-grid" id="statsGrid">
            <div class="stat-card skeleton" style="height:110px;"></div>
            <div class="stat-card skeleton" style="height:110px;"></div>
            <div class="stat-card skeleton" style="height:110px;"></div>
            <div class="stat-card skeleton" style="height:110px;"></div>
        </div>
        <div class="grid-2">
            <div>
                <div class="card">
                    <div class="card-header"><h3 class="card-title"> Department Breakdown</h3></div>
                    <div id="deptBreakdown" style="padding:12px;"><div class="skeleton" style="height:60px; margin-bottom:10px;"></div></div>
                </div>
            </div>
            <div>
                <div class="card">
                    <div class="card-header"><h3 class="card-title"> Recent Activity</h3></div>
                    <div id="recentLogs" style="max-height:340px; overflow-y:auto;"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- ANALYTICS -->
    <div id="view-analytics" style="display:none;">
        <div class="topbar"><h1> College Analytics</h1></div>
        <div class="card">
            <div class="card-header"><h3 class="card-title">Department-wise Attendance</h3></div>
            <div class="bar-chart" id="analyticsChart"></div>
        </div>
        <div class="card">
            <div class="card-header"><h3 class="card-title">Monthly Trend</h3></div>
            <div class="bar-chart" id="monthlyChart"></div>
        </div>
    </div>

    <!-- USERS -->
    <div id="view-users" style="display:none;">
        <div class="topbar">
            <div><h1> User Management</h1></div>
            <button class="btn btn-primary" onclick="openModal('createUserModal')">âž• Add User</button>
        </div>
        <div class="search-bar">
            <span></span>
            <input type="text" placeholder="Search users by name or email..." id="userSearch" oninput="filterUsers()">
        </div>
        <div class="filter-bar">
            <span class="filter-chip active" onclick="filterRole('',this)">All</span>
            <span class="filter-chip" onclick="filterRole('student',this)"> Students</span>
            <span class="filter-chip" onclick="filterRole('faculty',this)"> Faculty</span>
            <span class="filter-chip" onclick="filterRole('admin',this)"> Admins</span>
        </div>
        <div class="card">
            <div style="overflow-x:auto;">
                <table>
                    <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Department</th><th>Status</th><th>Actions</th></tr></thead>
                    <tbody id="usersBody"><tr><td colspan="6" style="text-align:center;padding:32px;color:var(--text-dim);">Loading...</td></tr></tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- DEPARTMENTS -->
    <div id="view-departments" style="display:none;">
        <div class="topbar">
            <h1> Departments</h1>
            <button class="btn btn-primary" onclick="openModal('createDeptModal')">âž• Add Department</button>
        </div>
        <div id="deptList"></div>
    </div>

    <!-- CLASSES (3-step drill-down) -->
    <div id="view-classes" style="display:none;">
        <!-- Step breadcrumb -->
        <div class="topbar" style="margin-bottom:8px;">
            <div>
                <h1> Classes</h1>
                <div id="classBreadcrumb" style="font-size:13px;color:var(--text-muted);margin-top:4px;">Choose a semester to begin</div>
            </div>
            <div style="display:flex;gap:8px;align-items:center;">
                <span id="classesAyBadge" style="background:rgba(99,102,241,0.15);border:1px solid rgba(99,102,241,0.3);border-radius:20px;padding:4px 12px;font-size:11px;color:#a5b4fc;font-weight:600;"></span>
                <button class="btn btn-primary" id="addClassBtn" style="display:none;"
                        onclick="openGenerateClassModal()">âš¡ Generate Classes</button>
            </div>
        </div>

        <!-- Odd / Even FILTER (affects which semesters are shown in the grid) -->
        <div style="display:flex;gap:8px;align-items:center;margin-bottom:14px;">
            <span style="font-size:11px;color:var(--text-dim);font-weight:600;text-transform:uppercase;letter-spacing:1px;">Filter:</span>
            <button class="filter-chip active" id="semFilter-all"  onclick="setSemFilter('all',this)">All Sems</button>
            <button class="filter-chip" id="semFilter-odd"  onclick="setSemFilter('odd',this)"> Odd (1,3,5,7)</button>
            <button class="filter-chip" id="semFilter-even" onclick="setSemFilter('even',this)">â˜€ï¸ Even (2,4,6,8)</button>
        </div>

        <!-- STEP 1: Semester pills -->
        <div id="semStep">
            <div style="font-size:11px;font-weight:600;color:var(--text-dim);letter-spacing:1px;text-transform:uppercase;margin-bottom:12px;">Select Semester</div>
            <div style="display:grid;grid-template-columns:repeat(8,1fr);gap:12px;" id="semGrid"></div>
        </div>

        <!-- STEP 2: Department cards -->
        <div id="deptStep" style="display:none;margin-top:24px;">
            <div style="font-size:11px;font-weight:600;color:var(--text-dim);letter-spacing:1px;text-transform:uppercase;margin-bottom:12px;">Select Department</div>
            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:12px;" id="deptGrid"></div>
        </div>

        <!-- STEP 3: Class cards for selected sem+dept -->
        <div id="classStep" style="display:none;margin-top:24px;">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
                <div style="font-size:11px;font-weight:600;color:var(--text-dim);letter-spacing:1px;text-transform:uppercase;">Classes</div>
                <span id="classCountLabel" style="font-size:12px;color:var(--text-muted);"></span>
            </div>
            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:14px;" id="classGrid"></div>
        </div>
    </div>

    <!-- SUBJECTS -->
    <div id="view-subjects" style="display:none;">
        <div class="topbar">
            <h1> Subjects</h1>
            <button class="btn btn-primary" onclick="openModal('createSubjectModal')">âž• Add Subject</button>
        </div>
        <div class="card">
            <div style="overflow-x:auto;">
                <table>
                    <thead><tr><th>Subject</th><th>Code</th><th>Department</th><th>Semester</th><th>Credits</th></tr></thead>
                    <tbody id="subjectsBody"></tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- FACULTY ASSIGNMENT -->
    <div id="view-assignments" style="display:none;">
        <div class="topbar">
            <h1> Faculty Assignment</h1>
            <button class="btn btn-primary" onclick="openModal('assignFacultyModal')">âž• Assign Faculty</button>
        </div>
        <div class="filter-bar">
            <span class="filter-chip active" onclick="filterAssignments('',this)">All</span>
            <span class="filter-chip" onclick="filterAssignments('lecture',this)"> Lectures</span>
            <span class="filter-chip" onclick="filterAssignments('lab',this)"> Labs</span>
        </div>
        <div class="card">
            <div style="overflow-x:auto;">
                <table>
                    <thead><tr><th>Type</th><th>Class</th><th>Batch</th><th>Subject</th><th>Faculty</th><th>Acad. Year</th></tr></thead>
                    <tbody id="assignmentsBody"></tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- CLASSROOMS -->
    <div id="view-classrooms" style="display:none;">
        <div class="topbar">
            <h1> Classrooms</h1>
            <button class="btn btn-primary" onclick="openModal('createClassroomModal')">âž• Add Classroom</button>
        </div>
        <div class="card">
            <div style="overflow-x:auto;">
                <table>
                    <thead><tr><th>Room No.</th><th>Building</th><th>Floor</th><th>Capacity</th><th>Routers</th></tr></thead>
                    <tbody id="classroomsBody"></tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ROUTERS -->
    <div id="view-routers" style="display:none;">
        <div class="topbar">
            <h1> Router Management</h1>
            <button class="btn btn-primary" onclick="openModal('createRouterModal')">âž• Add Router</button>
        </div>
        <div class="card">
            <div style="overflow-x:auto;">
                <table>
                    <thead><tr><th>Router Name</th><th>MAC Address</th><th>Location</th><th>Status</th><th>Actions</th></tr></thead>
                    <tbody id="routersBody"></tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- AUDIT LOGS -->
    <div id="view-logs" style="display:none;">
        <div class="topbar"><h1> Audit Logs</h1></div>
        <div class="card">
            <div style="overflow-x:auto;">
                <table>
                    <thead><tr><th>Time</th><th>User</th><th>Action</th><th>Table</th><th>IP</th></tr></thead>
                    <tbody id="logsBody"></tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ACADEMIC YEAR -->
    <div id="view-academic" style="display:none;">
        <div class="topbar">
            <div>
                <h1> Academic Year Settings</h1>
                <p style="font-size:13px;color:var(--text-muted);margin-top:4px;">Manage the current academic term  visible to all students and faculty</p>
            </div>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">

            <!-- Manual Year Update -->
            <div class="card" style="padding:32px;">
                <div style="display:flex;align-items:center;gap:14px;margin-bottom:28px;">
                    <div style="width:50px;height:50px;border-radius:14px;background:rgba(99,102,241,0.2);display:flex;align-items:center;justify-content:center;font-size:26px;"></div>
                    <div>
                        <div style="font-size:17px;font-weight:700;">Current Academic Year</div>
                        <div style="font-size:12px;color:var(--text-muted);margin-top:2px;">Shown in sidebar for all users</div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Academic Year <span style="font-size:11px;color:var(--text-dim);">(e.g. 2025-26)</span></label>
                    <input class="form-control" id="acYearInput" placeholder="2025-26"
                           oninput="updateAcYearPreview()"
                           style="font-size:26px;font-weight:800;text-align:center;letter-spacing:2px;padding:16px;">
                </div>

                <div class="form-group">
                    <label class="form-label">Semester</label>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                        <button id="acYearOddBtn" onclick="setAcYearType('Odd')"
                                style="padding:14px;border-radius:10px;border:1px solid rgba(99,102,241,0.5);background:rgba(99,102,241,0.2);color:#a5b4fc;font-weight:700;font-size:13px;cursor:pointer;transition:all 0.2s;text-align:center;">
                             Odd Semester<br><span style="font-size:11px;font-weight:400;opacity:0.7;">July  December</span>
                        </button>
                        <button id="acYearEvenBtn" onclick="setAcYearType('Even')"
                                style="padding:14px;border-radius:10px;border:1px solid var(--border);background:rgba(255,255,255,0.04);color:var(--text);font-size:13px;cursor:pointer;transition:all 0.2s;text-align:center;">
                            â˜€ï¸ Even Semester<br><span style="font-size:11px;font-weight:400;opacity:0.7;">January  June</span>
                        </button>
                    </div>
                    <input type="hidden" id="acYearTypeVal" value="Odd">
                </div>

                <div style="background:rgba(99,102,241,0.08);border:1px solid rgba(99,102,241,0.2);border-radius:10px;padding:16px;margin-bottom:20px;text-align:center;">
                    <div style="font-size:11px;color:var(--text-muted);margin-bottom:6px;">Will be saved as</div>
                    <div id="acYearPreview" style="font-size:22px;font-weight:800;color:#a5b4fc;"></div>
                </div>

                <button class="btn btn-primary" style="width:100%;padding:14px;font-size:15px;" onclick="saveAcademicYearFull()">
                     Save Academic Year
                </button>
            </div>

            <!-- Student Profiles Import -->
            <div class="card" style="padding:32px;">
                <div style="display:flex;align-items:center;gap:14px;margin-bottom:24px;">
                    <div style="width:50px;height:50px;border-radius:14px;background:rgba(16,185,129,0.2);display:flex;align-items:center;justify-content:center;font-size:26px;"></div>
                    <div>
                        <div style="font-size:17px;font-weight:700;">Student Profiles</div>
                        <div style="font-size:12px;color:var(--text-muted);margin-top:2px;">Import student data via Excel at semester start</div>
                    </div>
                </div>

                <!-- Semester filter pills -->
                <div class="form-group">
                    <label class="form-label">Semester</label>
                    <div style="display:grid;grid-template-columns:repeat(8,1fr);gap:6px;" id="spSemGrid">
                        @foreach([1,2,3,4,5,6,7,8] as $s)
                        <div class="sp-sem-pill" data-sem="{{ $s }}" onclick="selectSpSem({{ $s }}, this)"
                             style="padding:8px 4px;border-radius:8px;border:1px solid var(--border);background:rgba(255,255,255,0.04);color:var(--text-muted);font-size:12px;font-weight:600;text-align:center;cursor:pointer;transition:all 0.18s;">
                            {{ $s }}<br><span style="font-size:9px;font-weight:400;opacity:0.7;">Sem</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Class & Year selector -->
                <div class="form-group">
                    <label class="form-label">Target Class</label>
                    <select class="form-control" id="spClassId" onchange="onSpClassChange()">
                        <option value=""> Select sem first </option>
                    </select>
                </div>

                <!-- Batch dropdown (loads dynamically after class selection) -->
                <div class="form-group" id="spBatchGroup" style="display:none;">
                    <label class="form-label">
                        Lab Batch
                        <span style="font-size:11px;color:var(--text-dim);font-weight:400;">(optional  leave blank to assign class only)</span>
                    </label>
                    <select class="form-control" id="spBatchId">
                        <option value=""> No batch / Class only </option>
                    </select>
                    <div id="spBatchHint" style="font-size:11px;color:var(--text-dim);margin-top:5px;display:none;">
                        âš ï¸ No batches found for this class. <a href="javascript:void(0)" onclick="showView('classes',null)" style="color:#a5b4fc;">Create batches in Classes page</a>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Academic Year</label>
                    <input class="form-control" id="spAcYear" placeholder="2025-26" oninput="loadSpProfiles()">
                </div>

                <!-- Upload area -->
                <div id="spDropZone" style="border:2px dashed rgba(99,102,241,0.4);border-radius:12px;padding:24px;text-align:center;cursor:pointer;transition:all 0.2s;margin-bottom:16px;position:relative;"
                     onclick="document.getElementById('spFileInput').click()"
                     ondragover="event.preventDefault();this.style.borderColor='var(--primary)';this.style.background='rgba(99,102,241,0.08)'"
                     ondragleave="this.style.borderColor='rgba(99,102,241,0.4)';this.style.background=''"
                     ondrop="handleSpDrop(event)">
                    <div style="font-size:32px;margin-bottom:8px;"></div>
                    <div style="font-weight:600;color:var(--text-muted);">Drop Excel/CSV here or click to browse</div>
                    <div style="font-size:11px;color:var(--text-dim);margin-top:4px;">.xlsx, .xls, .csv  Max 5 MB</div>
                    <input type="file" id="spFileInput" accept=".xlsx,.xls,.csv" style="display:none;" onchange="handleSpFile(event)">
                </div>
                <div id="spFileName" style="font-size:12px;color:var(--success);margin-bottom:12px;display:none;text-align:center;"></div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:8px;">
                    <button class="btn btn-primary" id="spImportBtn" onclick="importStudentProfiles()" disabled style="padding:12px;font-size:13px;">
                        â¬†ï¸ Import Students
                    </button>
                    <button class="btn" style="padding:12px;font-size:13px;background:rgba(255,255,255,0.05);border:1px solid var(--border);color:var(--text-muted);" onclick="downloadSpTemplate()">
                         Download Template
                    </button>
                </div>
                <div id="spImportResult" style="display:none;font-size:12px;padding:10px 14px;border-radius:8px;margin-top:8px;line-height:1.8;"></div>
            </div>
        </div>

        <!-- Student Profiles Table (full width below) -->
        <div id="spTableSection" style="margin-top:24px;display:none;">
            <div class="card" style="padding:24px;">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;gap:12px;flex-wrap:wrap;">
                    <div>
                        <div style="font-size:15px;font-weight:700;" id="spTableTitle">Student Profiles</div>
                        <div style="font-size:12px;color:var(--text-muted);" id="spTableSub"></div>
                    </div>
                    <div style="display:flex;gap:10px;align-items:center;">
                        <input class="form-control" id="spSearch" placeholder=" Search name / enrollment..." style="width:240px;padding:9px 14px;font-size:13px;" oninput="filterSpTable()">
                        <button class="btn" style="padding:9px 14px;font-size:12px;background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.3);color:#f87171;white-space:nowrap;" onclick="clearSpClass()">
                             Clear Unlinked
                        </button>
                    </div>
                </div>
                <div style="overflow-x:auto;">
                    <table style="width:100%;border-collapse:collapse;font-size:13px;">
                        <thead>
                            <tr style="border-bottom:1px solid var(--border);">
                                <th style="padding:10px 12px;text-align:left;color:var(--text-muted);font-weight:600;font-size:11px;text-transform:uppercase;letter-spacing:0.5px;">#</th>
                                <th style="padding:10px 12px;text-align:left;color:var(--text-muted);font-weight:600;font-size:11px;text-transform:uppercase;letter-spacing:0.5px;">Enrollment / Roll No</th>
                                <th style="padding:10px 12px;text-align:left;color:var(--text-muted);font-weight:600;font-size:11px;text-transform:uppercase;letter-spacing:0.5px;">Name</th>
                                <th style="padding:10px 12px;text-align:left;color:var(--text-muted);font-weight:600;font-size:11px;text-transform:uppercase;letter-spacing:0.5px;">Account</th>
                                <th style="padding:10px 12px;text-align:left;color:var(--text-muted);font-weight:600;font-size:11px;text-transform:uppercase;letter-spacing:0.5px;">Email</th>
                                <th style="padding:10px 12px;text-align:center;color:var(--text-muted);font-weight:600;font-size:11px;text-transform:uppercase;letter-spacing:0.5px;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="spTableBody"></tbody>
                    </table>
                </div>
                <div id="spTableEmpty" style="text-align:center;padding:32px;color:var(--text-dim);display:none;">No profiles found for this class.</div>
            </div>
        </div>
    </div>

    <!-- STUDENTS MODULE -->
    <div id="view-students" style="display:none;">
        <div class="topbar">
            <div>
                <h1> Students</h1>
                <p style="font-size:13px;color:var(--text-muted);margin-top:4px;">View and manage student class &amp; batch assignments</p>
            </div>
        </div>

        <!-- Filters row -->
        <div class="card" style="padding:20px 24px;margin-bottom:20px;">
            <div style="display:grid;grid-template-columns:auto 1fr 1fr 1fr;gap:16px;align-items:end;flex-wrap:wrap;">
                <!-- Sem pills -->
                <div>
                    <div style="font-size:11px;color:var(--text-muted);font-weight:600;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:8px;">Semester</div>
                    <div style="display:flex;gap:5px;">
                        <button onclick="setStuSem(0,this)" id="stuSemAll"
                            style="padding:6px 12px;border-radius:8px;border:1px solid rgba(99,102,241,0.5);background:rgba(99,102,241,0.2);color:#a5b4fc;font-size:12px;font-weight:700;cursor:pointer;">All</button>
                        @foreach([1,2,3,4,5,6,7,8] as $s)
                        <button onclick="setStuSem({{$s}},this)"
                            style="padding:6px 10px;border-radius:8px;border:1px solid var(--border);background:rgba(255,255,255,0.04);color:var(--text-muted);font-size:12px;font-weight:700;cursor:pointer;transition:all 0.15s;">{{$s}}</button>
                        @endforeach
                    </div>
                </div>
                <!-- Class filter -->
                <div>
                    <div style="font-size:11px;color:var(--text-muted);font-weight:600;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:8px;">Class</div>
                    <select class="form-control" id="stuClassFilter" onchange="loadStudentsView()" style="padding:9px 12px;font-size:13px;">
                        <option value="">All Classes</option>
                    </select>
                </div>
                <!-- Dept filter -->
                <div>
                    <div style="font-size:11px;color:var(--text-muted);font-weight:600;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:8px;">Department</div>
                    <select class="form-control" id="stuDeptFilter" onchange="loadStudentsView()" style="padding:9px 12px;font-size:13px;">
                        <option value="">All Departments</option>
                    </select>
                </div>
                <!-- Search -->
                <div>
                    <div style="font-size:11px;color:var(--text-muted);font-weight:600;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:8px;">Search</div>
                    <input class="form-control" id="stuSearch" placeholder=" Name or enrollment..." oninput="loadStudentsView()" style="padding:9px 12px;font-size:13px;">
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="card" style="padding:0;overflow:hidden;">
            <div style="padding:16px 24px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;">
                <div style="font-size:14px;font-weight:700;" id="stuTableTitle">All Students</div>
                <div style="font-size:12px;color:var(--text-dim);" id="stuTableSub"></div>
            </div>
            <div style="overflow-x:auto;">
                <table style="width:100%;border-collapse:collapse;font-size:13px;">
                    <thead>
                        <tr style="border-bottom:1px solid var(--border);">
                            <th style="padding:11px 16px;text-align:left;color:var(--text-muted);font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;">#</th>
                            <th style="padding:11px 16px;text-align:left;color:var(--text-muted);font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;">Enrollment</th>
                            <th style="padding:11px 16px;text-align:left;color:var(--text-muted);font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;">Name</th>
                            <th style="padding:11px 16px;text-align:left;color:var(--text-muted);font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;">Sem</th>
                            <th style="padding:11px 16px;text-align:left;color:var(--text-muted);font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;">Class</th>
                            <th style="padding:11px 16px;text-align:left;color:var(--text-muted);font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;">Batch</th>
                            <th style="padding:11px 16px;text-align:left;color:var(--text-muted);font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;">Account</th>
                            <th style="padding:11px 16px;text-align:center;color:var(--text-muted);font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;">Edit</th>
                        </tr>
                    </thead>
                    <tbody id="stuTableBody"></tbody>
                </table>
            </div>
            <div id="stuTableEmpty" style="text-align:center;padding:48px;color:var(--text-dim);display:none;">No students found.</div>
            <div id="stuTableLoading" style="text-align:center;padding:32px;color:var(--text-dim);">Loading</div>
            <!-- Pagination -->
            <div id="stuPagination" style="padding:14px 20px;border-top:1px solid var(--border);display:flex;gap:8px;justify-content:center;flex-wrap:wrap;"></div>
        </div>
    </div>

</main>

<!-- EDIT STUDENT PROFILE MODAL -->
<div class="modal-overlay" id="editStudentModal">
    <div class="modal" style="max-width:480px;">
        <div class="modal-header">
            <h3 class="modal-title">âœï¸ Edit Student Assignment</h3>
            <button class="modal-close" onclick="closeModal('editStudentModal')">âœ•</button>
        </div>
        <div class="modal-body">
            <input type="hidden" id="eSpId">
            <div style="background:rgba(99,102,241,0.08);border:1px solid rgba(99,102,241,0.2);border-radius:10px;padding:14px 16px;margin-bottom:20px;">
                <div style="font-weight:700;" id="eSpName"></div>
                <div style="font-size:12px;color:var(--text-muted);margin-top:3px;" id="eSpEnroll"></div>
            </div>

            <div class="form-group">
                <label class="form-label">Semester</label>
                <div style="display:grid;grid-template-columns:repeat(8,1fr);gap:5px;" id="eSpSemGrid">
                    @foreach([1,2,3,4,5,6,7,8] as $s)
                    <div class="esp-sem" data-sem="{{$s}}" onclick="selectEspSem({{$s}},this)"
                         style="padding:7px 3px;border-radius:7px;border:1px solid var(--border);background:rgba(255,255,255,0.04);color:var(--text-muted);font-size:12px;font-weight:600;text-align:center;cursor:pointer;transition:all 0.15s;">{{$s}}</div>
                    @endforeach
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Class</label>
                <select class="form-control" id="eSpClass" onchange="loadEspBatches()">
                    <option value=""> Select sem first </option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Lab Batch <span style="font-size:11px;color:var(--text-dim);font-weight:400;">(optional)</span></label>
                <select class="form-control" id="eSpBatch">
                    <option value=""> No batch </option>
                </select>
            </div>

            <button class="btn btn-primary" style="width:100%;" onclick="saveStudentProfile()"> Save Changes</button>
        </div>
    </div>
</div>

<!-- MODALS -->
<!-- Create User -->
<div class="modal-overlay" id="createUserModal">
    <div class="modal">
        <div class="modal-header"><h3 class="modal-title">âž• Create User</h3><button class="modal-close" onclick="closeModal('createUserModal')">âœ•</button></div>
        <div class="modal-body">
            <div class="form-row">
                <div class="form-group"><label class="form-label">First Name</label><input class="form-control" id="uFirstName" placeholder="John"></div>
                <div class="form-group"><label class="form-label">Last Name</label><input class="form-control" id="uLastName" placeholder="Doe"></div>
            </div>
            <div class="form-group"><label class="form-label">Email</label><input class="form-control" id="uEmail" type="email" placeholder="user@college.edu"></div>
            <div class="form-row">
                <div class="form-group"><label class="form-label">Password</label><input class="form-control" id="uPass" type="password" placeholder="Min 6 chars"></div>
                <div class="form-group"><label class="form-label">Role</label>
                    <select class="form-control" id="uRole"><option value="student">Student</option><option value="faculty">Faculty</option><option value="admin">Admin</option></select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group"><label class="form-label">Phone</label><input class="form-control" id="uPhone" placeholder="+91..."></div>
                <div class="form-group"><label class="form-label">Department</label>
                    <select class="form-control" id="uDept"><option value="">None</option></select>
                </div>
            </div>
            <button class="btn btn-primary" style="width:100%;" onclick="createUser()">Create User</button>
        </div>
    </div>
</div>

<!-- Create Department -->
<div class="modal-overlay" id="createDeptModal">
    <div class="modal">
        <div class="modal-header"><h3 class="modal-title"> Add Department</h3><button class="modal-close" onclick="closeModal('createDeptModal')">âœ•</button></div>
        <div class="modal-body">
            <div class="form-row">
                <div class="form-group"><label class="form-label">Name</label><input class="form-control" id="dName" placeholder="Computer Engineering"></div>
                <div class="form-group"><label class="form-label">Code</label><input class="form-control" id="dCode" placeholder="COMP"></div>
            </div>
            <div class="form-group"><label class="form-label">HOD (Faculty)</label><select class="form-control" id="dHod"><option value="">None</option></select></div>
            <button class="btn btn-primary" style="width:100%;" onclick="createDept()">Add Department</button>
        </div>
    </div>
</div>

<!-- Edit Department Modal -->
<div class="modal-overlay" id="editDeptModal">
    <div class="modal">
        <div class="modal-header">
            <h3 class="modal-title">âœï¸ Edit Department</h3>
            <button class="modal-close" onclick="closeModal('editDeptModal')">âœ•</button>
        </div>
        <div class="modal-body">
            <input type="hidden" id="eDeptId">
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Department Name</label>
                    <input class="form-control" id="eDeptName" placeholder="Computer Engineering">
                </div>
                <div class="form-group">
                    <label class="form-label">Code</label>
                    <input class="form-control" id="eDeptCode" placeholder="COMP" style="text-transform:uppercase;">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">HOD (Faculty)</label>
                <select class="form-control" id="eDeptHod">
                    <option value="">None</option>
                </select>
            </div>
            <button class="btn btn-primary" style="width:100%;" onclick="updateDept()"> Save Changes</button>
        </div>
    </div>
</div>

<!-- Generate Classes Modal -->
<div class="modal-overlay" id="createClassModal">
    <div class="modal" style="max-width:500px;">
        <div class="modal-header">
            <h3 class="modal-title" id="genClassModalTitle">âš¡ Generate Classes</h3>
            <button class="modal-close" onclick="closeModal('createClassModal')">âœ•</button>
        </div>
        <div class="modal-body">
            <!-- Context info -->
            <div style="background:rgba(99,102,241,0.08);border:1px solid rgba(99,102,241,0.2);border-radius:10px;padding:12px 16px;margin-bottom:18px;font-size:13px;">
                <div style="color:var(--text-muted);font-size:11px;margin-bottom:4px;">Creating for</div>
                <strong id="genClassContext" style="color:#a5b4fc;"> Select Sem &amp; Dept first </strong>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Number of Divisions</label>
                    <input class="form-control" id="classCount" type="number" value="4" min="1" max="26"
                           oninput="updateClassPreview()"
                           style="font-size:22px;font-weight:700;text-align:center;">
                </div>
                <div class="form-group">
                    <label class="form-label">Academic Year</label>
                    <div style="background:rgba(99,102,241,0.08);border:1px solid rgba(99,102,241,0.2);border-radius:8px;padding:10px;text-align:center;">
                        <div id="cAcYearDisplay" style="font-size:14px;font-weight:700;color:#a5b4fc;"></div>
                        <div style="font-size:11px;color:var(--text-dim);margin-top:2px;">Change in  Academic Year page</div>
                    </div>
                    <input type="hidden" id="cAcYear" value="">
                </div>
            </div>

            <!-- Live preview -->
            <div style="margin-bottom:18px;padding:12px;background:rgba(99,102,241,0.08);border:1px solid rgba(99,102,241,0.2);border-radius:8px;">
                <div style="font-size:11px;color:var(--text-muted);margin-bottom:8px;">Will create:</div>
                <div id="classPreviewTags" style="display:flex;flex-wrap:wrap;gap:6px;"></div>
            </div>

            <button class="btn btn-success" style="width:100%;font-size:14px;" onclick="generateClasses()">
                âš¡ Generate All Classes
            </button>
        </div>
    </div>
</div>

<!-- Reset Semester Modal (password-protected) -->
<div class="modal-overlay" id="resetSemModal">
    <div class="modal" style="max-width:440px;">
        <div class="modal-header" style="background:rgba(239,68,68,0.1);border-bottom:1px solid rgba(239,68,68,0.3);">
            <h3 class="modal-title" style="color:#f87171;">âš ï¸ Reset Semester <span id="resetSemLabel"></span></h3>
            <button class="modal-close" onclick="closeModal('resetSemModal')">âœ•</button>
        </div>
        <div class="modal-body">
            <div style="background:rgba(239,68,68,0.08);border:1px solid rgba(239,68,68,0.3);border-radius:10px;padding:14px;margin-bottom:18px;">
                <div style="font-size:13px;color:#fca5a5;font-weight:600;margin-bottom:6px;">âš ï¸ This will permanently delete:</div>
                <ul style="font-size:12px;color:var(--text-muted);margin:0;padding-left:18px;line-height:1.8;">
                    <li>All <strong>classes</strong> in this semester</li>
                    <li>All <strong>lab batches</strong> under those classes</li>
                    <li>All <strong>student enrollments</strong> for this semester</li>
                    <li>All <strong>attendance sessions &amp; records</strong></li>
                    <li>All <strong>faculty assignments</strong></li>
                </ul>
                <div style="font-size:12px;color:#f87171;margin-top:10px;font-weight:700;">The semester slot will be freed for a new academic term.</div>
            </div>
            <div class="form-group">
                <label class="form-label">Admin Password <span style="color:#f87171;">*</span></label>
                <input class="form-control" id="resetSemPassword" type="password"
                       placeholder="Enter your admin password"
                       style="border-color:rgba(239,68,68,0.4);">
            </div>
            <div class="form-group">
                <label class="form-label">Type <strong style="color:#f87171;font-family:monospace;" id="resetSemConfirmWord"></strong> to confirm</label>
                <input class="form-control" id="resetSemConfirmInput" type="text"
                       placeholder="Type the confirmation word above"
                       style="border-color:rgba(239,68,68,0.4);" oninput="checkResetConfirm()">
            </div>
            <button id="resetSemBtn" class="btn" onclick="confirmSemReset()"
                    disabled
                    style="width:100%;background:linear-gradient(135deg,#dc2626,#b91c1c);color:white;font-weight:700;padding:14px;border:none;border-radius:10px;cursor:pointer;font-size:14px;opacity:0.45;transition:opacity 0.2s;">
                 Permanently Reset Semester
            </button>
        </div>
    </div>
</div>

<div class="modal-overlay" id="createSubjectModal">
    <div class="modal">
        <div class="modal-header"><h3 class="modal-title"> Add Subject</h3><button class="modal-close" onclick="closeModal('createSubjectModal')">âœ•</button></div>
        <div class="modal-body">
            <div class="form-row">
                <div class="form-group"><label class="form-label">Subject Name</label><input class="form-control" id="sName" placeholder="Machine Learning"></div>
                <div class="form-group"><label class="form-label">Subject Code</label><input class="form-control" id="sCode" placeholder="CS801"></div>
            </div>
            <div class="form-row">
                <div class="form-group"><label class="form-label">Department</label><select class="form-control" id="sDept"><option value="">Select...</option></select></div>
                <div class="form-group"><label class="form-label">Semester</label><select class="form-control" id="sSem"><?php for($i=1;$i<=8;$i++) echo "<option>$i</option>"; ?></select></div>
            </div>
            <div class="form-group"><label class="form-label">Credits</label><input class="form-control" id="sCredits" type="number" value="4"></div>
            <button class="btn btn-primary" style="width:100%;" onclick="createSubject()">Add Subject</button>
        </div>
    </div>
</div>

<!-- Assign Faculty (type-aware) -->
<div class="modal-overlay" id="assignFacultyModal">
    <div class="modal" style="max-width:540px;">
        <div class="modal-header">
            <h3 class="modal-title"> Assign Faculty</h3>
            <button class="modal-close" onclick="closeModal('assignFacultyModal')">âœ•</button>
        </div>
        <div class="modal-body">

            <!-- Session Type -->
            <div class="form-group">
                <label class="form-label">Session Type</label>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                    <button id="typeBtn-lecture" class="btn btn-primary" style="justify-content:center;padding:12px;"
                            onclick="setSessionType('lecture')"> Lecture</button>
                    <button id="typeBtn-lab" class="btn btn-ghost" style="justify-content:center;padding:12px;"
                            onclick="setSessionType('lab')"> Lab</button>
                </div>
            </div>
            <input type="hidden" id="afSessionType" value="lecture">

            <!-- Semester pills -->
            <div class="form-group">
                <label class="form-label">Semester</label>
                <div style="display:grid;grid-template-columns:repeat(8,1fr);gap:6px;" id="afSemGrid">
                    <?php for($i=1;$i<=8;$i++): ?>
                    <button type="button" class="af-sem-btn"
                            data-sem="<?= $i ?>"
                            onclick="pickAfSem(<?= $i ?>)"
                            style="padding:10px 4px;border-radius:8px;border:1px solid var(--border);
                                   background:rgba(255,255,255,0.04);color:var(--text);
                                   font-size:14px;font-weight:700;cursor:pointer;transition:all 0.2s;">
                        <?= $i ?>
                    </button>
                    <?php endfor; ?>
                </div>
            </div>
            <input type="hidden" id="afSem" value="">

            <!-- Department -->
            <div class="form-group" id="afDeptGroup" style="display:none;">
                <label class="form-label">Department</label>
                <select class="form-control" id="afDept" onchange="filterClassesForAssign()">
                    <option value=""> Select Department </option>
                </select>
            </div>

            <!-- Class (filtered by sem + dept) -->
            <div class="form-group" id="afClassGroup" style="display:none;">
                <label class="form-label">Class</label>
                <select class="form-control" id="afClass" onchange="onClassChangeForAssign()">
                    <option value=""> Select Class </option>
                </select>
            </div>

            <!-- Batch (Lab only) -->
            <div class="form-group" id="afBatchGroup" style="display:none;">
                <label class="form-label">Lab Batch</label>
                <select class="form-control" id="afBatch">
                    <option value=""> Select Batch </option>
                </select>
            </div>

            <!-- Subject (filtered by dept) -->
            <div class="form-group">
                <label class="form-label">Subject</label>
                <select class="form-control" id="afSubject">
                    <option value=""> Select Subject </option>
                </select>
            </div>

            <!-- Faculty -->
            <div class="form-group">
                <label class="form-label">Faculty</label>
                <select class="form-control" id="afFaculty">
                    <option value=""> Select Faculty </option>
                </select>
            </div>

            <!-- Academic Year -->
            <div class="form-group">
                <label class="form-label">Academic Year</label>
                <input class="form-control" id="afYear" value="2025-26">
            </div>

            <button class="btn btn-primary" style="width:100%;" onclick="assignFaculty()">âœ… Assign</button>
        </div>
    </div>
</div>

<!-- Create Classroom -->
<div class="modal-overlay" id="createClassroomModal">
    <div class="modal">
        <div class="modal-header"><h3 class="modal-title"> Add Classroom</h3><button class="modal-close" onclick="closeModal('createClassroomModal')">âœ•</button></div>
        <div class="modal-body">
            <div class="form-row">
                <div class="form-group"><label class="form-label">Room Number</label><input class="form-control" id="rmNum" placeholder="301"></div>
                <div class="form-group"><label class="form-label">Building</label><input class="form-control" id="rmBldg" placeholder="Main Block"></div>
            </div>
            <div class="form-row">
                <div class="form-group"><label class="form-label">Floor</label><input class="form-control" id="rmFloor" type="number" value="1"></div>
                <div class="form-group"><label class="form-label">Capacity</label><input class="form-control" id="rmCap" type="number" value="60"></div>
            </div>
            <button class="btn btn-primary" style="width:100%;" onclick="createClassroom()">Add Classroom</button>
        </div>
    </div>
</div>

<!-- Manage Batches Modal -->
<div class="modal-overlay" id="manageBatchesModal">
    <div class="modal" style="max-width:560px;">
        <div class="modal-header">
            <h3 class="modal-title"> Lab Batches  <span id="batchClassName"></span></h3>
            <button class="modal-close" onclick="closeModal('manageBatchesModal')">âœ•</button>
        </div>
        <div class="modal-body">
            <!-- Auto-generate batch form -->
            <div style="background:rgba(255,255,255,0.03);border:1px solid var(--border);border-radius:10px;padding:16px;margin-bottom:20px;">
                <div style="font-size:12px;font-weight:600;color:var(--text-muted);margin-bottom:14px;">âž• Generate Batches Automatically</div>
                <div class="form-row">
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Number of Batches</label>
                        <input class="form-control" id="batchCountInput" type="number" value="3" min="1" max="20"
                               oninput="updateBatchPreview()" style="font-size:20px;font-weight:700;text-align:center;">
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Max Students per Batch</label>
                        <input class="form-control" id="newBatchMax" type="number" value="20" min="1" max="100">
                    </div>
                </div>
                <!-- Live preview -->
                <div id="batchPreview" style="margin-top:14px;padding:12px;background:rgba(99,102,241,0.08);border:1px solid rgba(99,102,241,0.2);border-radius:8px;min-height:40px;">
                    <div style="font-size:11px;color:var(--text-muted);margin-bottom:6px;">Will create:</div>
                    <div id="batchPreviewTags" style="display:flex;flex-wrap:wrap;gap:6px;"></div>
                </div>
                <button class="btn btn-success" style="margin-top:14px;width:100%;font-size:14px;" onclick="generateBatches()">
                    âš¡ Generate All Batches
                </button>
            </div>
            <!-- Existing batches -->
            <div style="font-size:12px;font-weight:600;color:var(--text-muted);margin-bottom:10px;">Existing Batches</div>
            <div id="batchList"><div style="text-align:center;color:var(--text-dim);padding:20px;">Loading...</div></div>
        </div>
    </div>
</div>

<!-- Create Router -->
<div class="modal-overlay" id="createRouterModal">
    <div class="modal">
        <div class="modal-header"><h3 class="modal-title"> Add Router</h3><button class="modal-close" onclick="closeModal('createRouterModal')">âœ•</button></div>
        <div class="modal-body">
            <div class="form-group"><label class="form-label">Router Name</label><input class="form-control" id="rtName" placeholder="Lab-1 Router"></div>
            <div class="form-group"><label class="form-label">MAC Address</label><input class="form-control" id="rtMac" placeholder="AA:BB:CC:DD:EE:01"></div>
            <div class="form-group"><label class="form-label">Location Description</label><input class="form-control" id="rtLoc" placeholder="Near entrance, Room 301"></div>
            <button class="btn btn-primary" style="width:100%;" onclick="createRouter()">Add Router</button>
        </div>
    </div>
</div>

<!-- Floating theme toggle -->
<button id="themeToggle" onclick="toggleTheme()" title="Toggle theme"></button>

<div class="toast" id="toast">
    <span id="toastIcon">âœ…</span>
    <div><strong id="toastTitle" style="font-size:13px;display:block;"></strong><span id="toastMsg" style="font-size:12px;color:var(--text-muted);"></span></div>
</div>

<script>
const API='{{ url("/api") }}';
let token=localStorage.getItem('access_token');
let user=JSON.parse(localStorage.getItem('user')||'{}');
let allUsers=[], allDepts=[], allClasses=[], allSubjects=[], filterRoleVal='';

if(!token||user.role!=='admin'){window.location.href='/login';}

async function api(url, opts={}){
    const r = await fetch(API+url, {...opts, headers:{
        'Content-Type':'application/json',
        'Accept':'application/json',
        'Authorization':'Bearer '+token,
        ...(opts.headers||{})
    }});
    if(r.status===401){ logout(); return null; }
    return r.json();
}

// â”€â”€ In-memory cache (cleared on writes) â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
const _cache = {};
async function cachedApi(url){
    if(_cache[url]) return _cache[url];
    const r = await api(url);
    if(r?.success) _cache[url] = r;
    return r;
}
function clearCache(...urls){ urls.forEach(u => delete _cache[u]); }

async function init(){
    document.getElementById('userName').textContent=(user.first_name||'Admin');
    document.getElementById('userAvatar').textContent=(user.first_name||'A')[0].toUpperCase();
    // Load dashboard, departments AND classes  all needed on first render
    await Promise.allSettled([loadDashboard(), loadDepartmentDropdowns(), loadClasses()]);
    // Load settings in background  non-blocking sidebar badge
    loadSettings();
}

// Load departments into ALL dropdowns that need them
async function loadDepartmentDropdowns(){
    const r = await cachedApi('/admin/departments');  // cached  no duplicate requests
    if(!r?.success) return;
    allDepts = r.data;
    const deptOpts = allDepts.map(d=>`<option value="${d.id}">${d.name} (${d.code})</option>`).join('');
    document.getElementById('cDept').innerHTML = '<option value=""> Select Department </option>' + deptOpts;
    document.getElementById('sDept').innerHTML = '<option value=""> Select Department </option>' + deptOpts;
    document.getElementById('uDept').innerHTML = '<option value="">None</option>' + deptOpts;
}

async function loadDashboard(){
    const r=await api('/admin/dashboard');
    if(!r?.success)return;
    const {stats,department_breakdown,recent_logs}=r.data;
    document.getElementById('dashSubtitle').textContent=`${stats.active_sessions} active sessions right now. ${stats.today_sessions} sessions today.`;
    document.getElementById('statsGrid').innerHTML=`
        <div class="stat-card" style="--card-color:var(--primary);"><div class="stat-icon">ST</div><div class="stat-value">${stats.total_students}</div><div class="stat-label">Total Students</div></div>
        <div class="stat-card" style="--card-color:var(--warning);"><div class="stat-icon">FC</div><div class="stat-value">${stats.total_faculty}</div><div class="stat-label">Faculty Members</div></div>
        <div class="stat-card" style="--card-color:var(--success);"><div class="stat-icon">SN</div><div class="stat-value">${stats.active_sessions}</div><div class="stat-label">Active Sessions</div></div>
        <div class="stat-card" style="--card-color:var(--info);"><div class="stat-icon">AT</div><div class="stat-value">${stats.today_present}</div><div class="stat-label">Present Today</div></div>
    `;
    document.getElementById('deptBreakdown').innerHTML=department_breakdown.map(d=>`
        <div class="dept-card">
            <div class="dept-card-header"><span class="dept-name">${d.name}</span><span class="dept-code">${d.code}</span></div>
            <div class="dept-stats">
                <div class="dept-stat"><strong style="color:var(--primary);">${d.student_count}</strong><span>Students</span></div>
                <div class="dept-stat"><strong style="color:var(--warning);">${d.faculty_count}</strong><span>Faculty</span></div>
            </div>
        </div>`).join('');
    document.getElementById('recentLogs').innerHTML=recent_logs.map(l=>`
        <div style="display:flex;align-items:center;gap:12px;padding:12px 18px;border-bottom:1px solid var(--border);">
            <div style="flex:1;"><div style="font-size:12px;font-weight:600;">${l.action.replace(/_/g,' ')}</div><div style="font-size:11px;color:var(--text-muted);">${l.user}  ${l.ip}</div></div>
            <div style="font-size:11px;color:var(--text-dim);">${new Date(l.at).toLocaleTimeString()}</div>
        </div>`).join('');
}

async function loadView(view){
    if(view==='dashboard'){ await loadDashboard(); }
    else if(view==='users'){ await loadUsers(); }
    else if(view==='departments'){ await loadDepts(); }
    else if(view==='classes'){ await loadClasses(); }
    else if(view==='subjects'){ await loadSubjects(); }
    else if(view==='assignments'){ await loadAssignments(); }
    else if(view==='classrooms'){ await loadClassrooms(); }
    else if(view==='routers'){ await loadRouters(); }
    else if(view==='logs'){ await loadLogs(); }
    else if(view==='analytics'){ await loadAnalytics(); }
    else if(view==='academic'){
        // Pre-populate AY form from cached settings
        const r = await cachedApi('/settings');
        if(r?.success){
            const inp = document.getElementById('acYearInput');
            const typ = document.getElementById('acYearTypeVal');
            if(inp) inp.value = r.data.academic_year;
            if(typ){ typ.value = r.data.semester_type; setAcYearType(r.data.semester_type); }
        }
    }
}

async function loadUsers(){
    const r = await cachedApi('/admin/users?per_page=100');  // cached
    if(!r?.success) return;
    allUsers = r.data.data || [];
    renderUsers(allUsers);
    // Populate faculty dropdowns (use already-loaded allDepts from cache)
    const facOpts = allUsers.filter(u=>u.role==='faculty')
        .map(u=>`<option value="${u.id}">${u.first_name} ${u.last_name}</option>`).join('');
    document.getElementById('dHod').innerHTML     = '<option value="">None</option>' + facOpts;
    document.getElementById('afFaculty').innerHTML = '<option value="">Select Faculty...</option>' + facOpts;
}

function renderUsers(users){
    const roleColor={student:'badge-blue',faculty:'badge-amber',admin:'badge-red'};
    document.getElementById('usersBody').innerHTML=users.filter(u=>{
        const s=document.getElementById('userSearch')?.value?.toLowerCase()||'';
        const matchRole=!filterRoleVal||u.role===filterRoleVal;
        const matchSearch=!s||(u.first_name+' '+u.last_name).toLowerCase().includes(s)||u.email.toLowerCase().includes(s);
        return matchRole&&matchSearch;
    }).map(u=>`
        <tr>
            <td><strong>${u.first_name} ${u.last_name}</strong></td>
            <td style="color:var(--text-muted);">${u.email}</td>
            <td><span class="badge ${roleColor[u.role]||'badge-blue'}">${u.role}</span></td>
            <td>${u.department?.name||''}</td>
            <td><span class="badge ${u.is_active?'badge-green':'badge-red'}">${u.is_active?'Active':'Inactive'}</span></td>
            <td><div style="display:flex;gap:6px;"><button class="icon-btn btn-del" onclick="deactivateUser(${u.id})" title="Deactivate"></button></div></td>
        </tr>`).join('')||'<tr><td colspan="6" class="empty-state">No users found</td></tr>';
}

function filterRole(role,el){filterRoleVal=role;document.querySelectorAll('.filter-chip').forEach(c=>c.classList.remove('active'));el.classList.add('active');renderUsers(allUsers);}
function filterUsers(){renderUsers(allUsers);}

async function loadDepts(){
    const r = await api('/admin/departments');
    if(!r?.success) return;
    allDepts = r.data;
    clearCache('/admin/departments');  // force refresh next cachedApi call
    document.getElementById('deptList').innerHTML = allDepts.map(d=>`
        <div class="dept-card" style="margin-bottom:12px;position:relative;">
            <div class="dept-card-header">
                <div><span class="dept-name">${d.name}</span> <span class="dept-code" style="margin-left:8px;">${d.code}</span></div>
                <div style="display:flex;align-items:center;gap:10px;">
                    <div style="font-size:12px;color:var(--text-muted);">HOD: ${d.hod ? d.hod.first_name+' '+d.hod.last_name : 'Not assigned'}</div>
                    <button onclick="openEditDept(${d.id})" title="Edit Department"
                        style="background:rgba(99,102,241,0.15);border:1px solid rgba(99,102,241,0.3);color:#a5b4fc;
                               border-radius:8px;padding:5px 12px;cursor:pointer;font-size:12px;font-weight:600;
                               transition:all 0.2s;" onmouseover="this.style.background='rgba(99,102,241,0.3)'" onmouseout="this.style.background='rgba(99,102,241,0.15)'">
                        âœï¸ Edit
                    </button>
                </div>
            </div>
            <div class="dept-stats">
                <div class="dept-stat"><strong>${d.users_count||0}</strong><span>Members</span></div>
            </div>
        </div>`).join('');
    loadDepartmentDropdowns();  // refresh all dept dropdowns with new data
}

// â”€â”€ Classes drill-down state â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
let selectedSem = null, selectedDeptId = null, selectedDeptCode = '';

function buildSemGrid(classCounts){
    // Cache for filter rebuild
    window._latestSemStats = classCounts;
    const semGrid = document.getElementById('semGrid');
    semGrid.innerHTML = '';
    // Determine which sems to show based on filter
    const ODD  = [1,3,5,7];
    const EVEN = [2,4,6,8];
    const sems = _semFilter==='odd' ? ODD : _semFilter==='even' ? EVEN : [1,2,3,4,5,6,7,8];
    const cols = sems.length === 4 ? 4 : 8;
    semGrid.style.gridTemplateColumns = `repeat(${cols},1fr)`;
    sems.forEach(s => {
        const count  = classCounts?.[s] ?? '';
        const active = selectedSem == s;
        const card   = document.createElement('div');
        card.style.cssText = [
            'cursor:pointer',
            'position:relative',
            `background:${active ? 'rgba(99,102,241,0.25)' : 'rgba(255,255,255,0.04)'}`,
            `border:1px solid ${active ? 'rgba(99,102,241,0.6)' : 'var(--border)'}`,
            'border-radius:14px',
            'padding:20px 10px',
            'text-align:center',
            'transition:all 0.2s',
        ].join(';');
        card.innerHTML = `
            <div style="font-size:28px;font-weight:800;color:${active ? '#a5b4fc' : 'var(--text)'}">${ s}</div>
            <div style="font-size:10px;color:var(--text-dim);margin-top:4px;">Sem ${s}</div>
            <div style="font-size:11px;color:var(--text-muted);margin-top:4px;">${count} class${count!=1&&count!==''?'es':count===''?'':''}</div>
            <button title="Reset Semester ${s}"
                onclick="event.stopPropagation();openSemReset(${s})"
                style="position:absolute;top:6px;right:6px;background:rgba(239,68,68,0.15);
                       border:1px solid rgba(239,68,68,0.3);color:#f87171;border-radius:6px;
                       font-size:10px;padding:2px 6px;cursor:pointer;opacity:0;
                       transition:opacity 0.2s;" class="sem-reset-btn"></button>
        `;
        card.onmouseenter = () => {
            if(selectedSem != s) card.style.background = 'rgba(255,255,255,0.08)';
            card.querySelector('.sem-reset-btn').style.opacity = '1';
        };
        card.onmouseleave = () => {
            if(selectedSem != s) card.style.background = 'rgba(255,255,255,0.04)';
            card.querySelector('.sem-reset-btn').style.opacity = '0';
        };
        card.onclick = () => pickSem(s);
        semGrid.appendChild(card);
    });
}

async function loadClasses(){
    buildSemGrid(null);  // instant skeleton

    const [rC, rD] = await Promise.all([api('/admin/classes'), api('/admin/departments')]);
    if(rC?.success) allClasses = rC.data;
    if(rD?.success) allDepts   = rD.data;

    // Rebuild sem grid with real counts
    const counts = {};
    allClasses.forEach(c => { counts[c.semester] = (counts[c.semester]||0) + 1; });
    buildSemGrid(counts);

    // Keep assignment class dropdown fresh
    // (don't replace afClass if user is mid-selection  only update allClasses global)

    // Re-apply department dropdowns with fresh dept data
    loadDepartmentDropdowns();

    // If user had already drilled into sem â†’ dept â†’ class, re-render those steps
    if(selectedSem)    renderDeptStep();
    if(selectedDeptId) renderClassStep();
}

function pickSem(s){
    selectedSem = s;
    selectedDeptId = null;
    document.getElementById('classBreadcrumb').textContent = `Semester ${s} â†’ Choose a department`;
    document.getElementById('addClassBtn').style.display = 'none';
    document.getElementById('classStep').style.display = 'none';
    // Rebuild sem grid with new highlight (no re-fetch needed)
    const counts = {};
    allClasses.forEach(c => { counts[c.semester] = (counts[c.semester]||0)+1; });
    buildSemGrid(counts);
    renderDeptStep();
}

function renderDeptStep(){
    document.getElementById('deptStep').style.display = 'block';
    const deptGrid = document.getElementById('deptGrid');
    deptGrid.innerHTML = '';

    if(!allDepts.length){
        deptGrid.innerHTML = '<div style="color:var(--text-dim);font-size:13px;">No departments found.</div>';
        return;
    }

    allDepts.forEach(d => {
        const count = allClasses.filter(c => c.semester==selectedSem && c.department_id==d.id).length;
        const isSelected = selectedDeptId == d.id;
        const card = document.createElement('div');
        card.style.cssText = [
            'cursor:pointer',
            `background:${isSelected ? 'rgba(16,185,129,0.15)' : 'rgba(255,255,255,0.04)'}`,
            `border:1px solid ${isSelected ? 'rgba(16,185,129,0.5)' : 'var(--border)'}`,
            'border-radius:12px',
            'padding:16px',
            'transition:all 0.2s',
        ].join(';');
        card.innerHTML = `
            <div style="font-size:18px;font-weight:800;color:${isSelected ? '#34d399' : 'var(--text)'};">${d.code}</div>
            <div style="font-size:12px;color:var(--text-muted);margin-top:2px;">${d.name}</div>
            <div style="font-size:11px;color:var(--text-dim);margin-top:8px;">
                <span class="badge ${count>0?'badge-blue':'badge-red'}">${count} class${count!=1?'es':''}</span>
            </div>
        `;
        card.onmouseenter = () => { if(selectedDeptId != d.id) card.style.background = 'rgba(255,255,255,0.07)'; };
        card.onmouseleave = () => { if(selectedDeptId != d.id) card.style.background = 'rgba(255,255,255,0.04)'; };
        card.onclick = () => pickDept(d.id, d.code, d.name);
        deptGrid.appendChild(card);
    });
}

function pickDept(deptId, deptCode, deptName){
    selectedDeptId   = deptId;
    selectedDeptCode = deptCode;
    document.getElementById('classBreadcrumb').textContent =
        `Semester ${selectedSem} â†’ ${deptName} (${deptCode})`;
    document.getElementById('addClassBtn').style.display = 'flex';
    renderDeptStep();
    renderClassStep();
}

function renderClassStep(){
    const filtered  = allClasses.filter(c => c.semester==selectedSem && c.department_id==selectedDeptId);
    const classStep = document.getElementById('classStep');
    const classGrid = document.getElementById('classGrid');
    classStep.style.display  = 'block';
    document.getElementById('classCountLabel').textContent = `${filtered.length} class${filtered.length!=1?'es':''}`;

    if(!filtered.length){
        classGrid.innerHTML = `
            <div style="grid-column:1/-1;text-align:center;padding:40px;color:var(--text-dim);
                        border:1px dashed var(--border);border-radius:12px;">
                <div style="font-size:32px;margin-bottom:12px;"></div>
                <div>No classes for Sem ${selectedSem}  ${selectedDeptCode}</div>
                <div style="font-size:12px;margin-top:6px;">Click <strong>âš¡ Generate Classes</strong> to create them.</div>
            </div>`;
        return;
    }

    classGrid.innerHTML = filtered.map(c => `
        <div style="background:var(--surface);border:1px solid var(--border);border-radius:14px;
                    padding:18px;transition:transform 0.2s;cursor:default;"
             onmouseenter="this.style.transform='translateY(-3px)'"
             onmouseleave="this.style.transform=''">
            <div style="font-size:24px;font-weight:800;color:#a5b4fc;font-family:monospace;letter-spacing:1px;">${c.class_name}</div>
            <div style="font-size:11px;color:var(--text-dim);margin-top:4px;">Div ${c.division}  ${c.academic_year}</div>
            <div style="display:flex;gap:8px;margin-top:12px;flex-wrap:wrap;">
                <span class="badge badge-green">${c.active_students||0} students</span>
                <span class="badge badge-amber">${c.batch_count||0} batches</span>
            </div>
            <div style="display:flex;gap:6px;margin-top:14px;">
                <button class="btn btn-ghost" style="flex:1;font-size:11px;padding:7px;"
                        onclick="manageBatches(${c.id},'${c.class_name}')"> Batches</button>
                <button class="icon-btn btn-del" onclick="deleteClass(${c.id})" title="Delete"></button>
            </div>
        </div>`).join('');
}

// â”€â”€ Academic Year Settings (from DB) â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
async function loadSettings(){
    try {
        const r = await cachedApi('/settings');
        if(!r?.success) return;
        const { academic_year, semester_type } = r.data;
        const label = `${academic_year} ${semester_type}`;
        // Sidebar badge
        const badge = document.getElementById('acYearBadge');
        if(badge) badge.textContent = label;
        // Classes page badge
        const cb = document.getElementById('classesAyBadge');
        if(cb) cb.textContent = label;
        // Generate modal AY display
        const cd = document.getElementById('cAcYearDisplay'); if(cd) cd.textContent = label;
        const ch = document.getElementById('cAcYear'); if(ch) ch.value = label;
    } catch(e) {
        console.warn('Settings load failed:', e);
    }
}

async function saveAcademicYear(){
    const acYear  = document.getElementById('globalAcYear').value.trim();
    const semType = document.getElementById('globalSemType').value;
    if(!acYear){ showToast('error','Required','Enter an academic year like 2025-26.'); return; }
    const r = await api('/admin/settings', {
        method: 'PUT',
        body: JSON.stringify({ academic_year: acYear, semester_type: semType }),
    });
    if(r?.success){
        clearCache('/settings');
        showToast('success','Saved',`Academic year set to ${acYear} ${semType}`);
        const badge = document.getElementById('acYearBadge');
        if(badge) badge.textContent = `${acYear} ${semType}`;
    } else {
        showToast('error','Error', r?.message || 'Failed to save.');
    }
}

function setModalSemType(type){
    // Read the current global values from the UI inputs
    const acYear  = document.getElementById('globalAcYear').value || '2025-26';
    const semType = type.charAt(0).toUpperCase() + type.slice(1); // 'odd'â†’'Odd'
    const val = `${acYear} ${semType}`;
    document.getElementById('cAcYear').value = val;
    document.getElementById('cAcYearDisplay').textContent = val;
    const isOdd = type === 'odd';
    document.getElementById('modalSemOdd').style.background  = isOdd ? 'rgba(99,102,241,0.25)' : 'rgba(255,255,255,0.04)';
    document.getElementById('modalSemOdd').style.borderColor = isOdd ? 'rgba(99,102,241,0.6)' : 'var(--border)';
    document.getElementById('modalSemOdd').style.color       = isOdd ? '#a5b4fc' : 'var(--text)';
    document.getElementById('modalSemEven').style.background = isOdd ? 'rgba(255,255,255,0.04)' : 'rgba(16,185,129,0.15)';
    document.getElementById('modalSemEven').style.borderColor= isOdd ? 'var(--border)' : 'rgba(16,185,129,0.5)';
    document.getElementById('modalSemEven').style.color      = isOdd ? 'var(--text)' : '#34d399';
}

// â”€â”€ Semester Reset (password-protected) â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
let _resetSemNum = null;

function openSemReset(s){
    _resetSemNum = s;
    document.getElementById('resetSemLabel').textContent = s;
    document.getElementById('resetSemConfirmWord').textContent = `RESET-SEM-${s}`;
    document.getElementById('resetSemPassword').value = '';
    document.getElementById('resetSemConfirmInput').value = '';
    document.getElementById('resetSemBtn').disabled = true;
    document.getElementById('resetSemBtn').style.opacity = '0.45';
    openModal('resetSemModal');
}

function checkResetConfirm(){
    const word  = document.getElementById('resetSemConfirmInput').value.trim();
    const match = word === `RESET-SEM-${_resetSemNum}`;
    document.getElementById('resetSemBtn').disabled = !match;
    document.getElementById('resetSemBtn').style.opacity = match ? '1' : '0.45';
    document.getElementById('resetSemBtn').style.cursor  = match ? 'pointer' : 'not-allowed';
}

async function confirmSemReset(){
    const password = document.getElementById('resetSemPassword').value.trim();
    const word     = document.getElementById('resetSemConfirmInput').value.trim();
    if(!password){ showToast('error','Password required','Enter your admin password.'); return; }
    if(word !== `RESET-SEM-${_resetSemNum}`){ showToast('error','Wrong confirmation','Type the exact confirmation word.'); return; }

    const btn = document.getElementById('resetSemBtn');
    btn.disabled = true; btn.textContent = 'Resetting';

    const r = await api(`/admin/semesters/${_resetSemNum}/reset`, {
        method: 'DELETE',
        body:   JSON.stringify({ password }),
    });

    btn.textContent = ' Permanently Reset Semester';
    btn.disabled = false;

    if(r?.success){
        showToast('success',`Semester ${_resetSemNum} Reset`,r.message || 'All data cleared.');
        closeModal('resetSemModal');
        // If we're viewing this sem, reset drill-down state
        if(selectedSem == _resetSemNum){ selectedSem = null; selectedDeptId = null; }
        await loadClasses();
    } else {
        showToast('error','Reset Failed', r?.message || 'Incorrect password or server error.');
    }
}

function openGenerateClassModal(){
    if(!selectedSem || !selectedDeptId){
        showToast('error','Select first','Pick a semester and department first.'); return;
    }
    const deptName = allDepts.find(d=>d.id==selectedDeptId)?.name || selectedDeptCode;

    // Find existing divisions for this sem+dept
    const existing = allClasses
        .filter(c => c.semester==selectedSem && c.department_id==selectedDeptId)
        .map(c => c.division.toUpperCase())
        .sort();

    // Store for use in preview + generate
    window._existingDivs = existing;

    const existingNote = existing.length
        ? `Already have: <strong style="color:#fbbf24;font-family:monospace;">${existing.join(', ')}</strong>`
        : 'No existing classes  will start from A';

    document.getElementById('genClassContext').innerHTML =
        `Sem ${selectedSem} &bull; <strong>${selectedDeptCode}</strong> &mdash; ${deptName}<br>
         <span style="font-size:11px;color:var(--text-muted);">${existingNote}</span>`;
    document.getElementById('genClassModalTitle').textContent =
        `âš¡ Generate Sem ${selectedSem} ${selectedDeptCode} Classes`;
    document.getElementById('classCount').value = '4';
    // Populate AY from cached settings
    const cachedSettings = _cache['/settings'];
    const ayLabel = cachedSettings?.data
        ? `${cachedSettings.data.academic_year} ${cachedSettings.data.semester_type}`
        : ' Set in Academic Year page';
    const cd = document.getElementById('cAcYearDisplay'); if(cd) cd.textContent = ayLabel;
    const ch = document.getElementById('cAcYear'); if(ch) ch.value = ayLabel;
    updateClassPreview();
    openModal('createClassModal');
}

function autoDetectSemType(){
    // July-Dec = Odd, Jan-June = Even
    const month = new Date().getMonth() + 1;
    return month >= 7 ? 'odd' : 'even';
}

function updateClassPreview(){
    const count    = parseInt(document.getElementById('classCount').value) || 0;
    const tags     = document.getElementById('classPreviewTags');
    const allDivs  = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ'.split('');
    const existing = window._existingDivs || [];
    // Only pick divisions NOT already used
    const available = allDivs.filter(d => !existing.includes(d));
    const toCreate  = available.slice(0, count);
    tags.innerHTML  = '';
    if(!count){
        tags.innerHTML = '<span style="color:var(--text-dim);font-size:12px;">Enter a number above</span>';
        return;
    }
    toCreate.forEach(div => {
        const name = `${selectedSem}${selectedDeptCode}-${div}`;
        const tag  = document.createElement('span');
        tag.textContent  = name;
        tag.style.cssText = 'background:rgba(16,185,129,0.2);color:#34d399;padding:4px 14px;border-radius:20px;font-size:13px;font-weight:700;font-family:monospace;';
        tags.appendChild(tag);
    });
    if(toCreate.length < count){
        const extra = document.createElement('span');
        extra.textContent = `+${count - toCreate.length} already exist`;
        extra.style.cssText = 'color:var(--text-dim);font-size:12px;align-self:center;';
        tags.appendChild(extra);
    }
}

async function generateClasses(){
    const count  = parseInt(document.getElementById('classCount').value);
    const acYear = document.getElementById('cAcYear').value.trim();
    if(!count || count < 1){ showToast('error','Error','Enter how many new divisions to create.'); return; }
    // acYear might be '2025-26 Odd', '2025-26', or ' Set in Academic Year page' (not set)
    const yearOnly = acYear.replace(/\s+(Odd|Even)$/i, '').trim();
    if(!yearOnly || yearOnly.startsWith('') || yearOnly.startsWith('-')){ 
        showToast('error','Not Set','Go to  Academic Year page and save the year first.'); return; 
    }

    const allDivs  = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ'.split('');
    const existing = window._existingDivs || [];
    const toCreate = allDivs.filter(d => !existing.includes(d)).slice(0, count);

    if(!toCreate.length){
        showToast('warning','Nothing to do','All divisions already exist for this class.');
        return;
    }

    const btn = event.target; btn.disabled = true; btn.textContent = 'Creating';
    let created = 0, failed = 0;
    for(const div of toCreate){
        const name = `${selectedSem}${selectedDeptCode}-${div}`;
        const r = await api('/admin/classes', { method:'POST', body: JSON.stringify({
            class_name:    name,
            semester:      selectedSem,
            year:          new Date().getFullYear(),
            department_id: selectedDeptId,
            division:      div,
            academic_year: yearOnly,
        })});
        if(r?.success) created++; else failed++;
    }
    btn.disabled = false; btn.textContent = 'âš¡ Generate All Classes';
    showToast(created>0?'success':'warning','Done',
        `${created} class${created>1?'es':''} created${failed>0?' ('+failed+' failed)':''}!`);
    closeModal('createClassModal');
    await loadClasses();
    populateSpClasses();  // refresh import panel dropdown
    if(selectedDeptId){ renderDeptStep(); renderClassStep(); }
}

async function loadSubjects(){
    const r=await api('/admin/subjects');
    if(!r?.success)return;
    allSubjects=r.data;
    document.getElementById('afSubject').innerHTML='<option value="">Select Subject...</option>'+allSubjects.map(s=>`<option value="${s.id}">${s.subject_name} (${s.subject_code})</option>`).join('');
    document.getElementById('subjectsBody').innerHTML=allSubjects.map(s=>`
        <tr>
            <td><strong>${s.subject_name}</strong></td>
            <td><span class="badge badge-blue">${s.subject_code}</span></td>
            <td>${s.department?.name||''}</td>
            <td>Sem ${s.semester}</td>
            <td>${s.credits}</td>
        </tr>`).join('');
}

async function loadAssignments(){
    // Fetch everything in parallel  no dependency on other pages having been visited
    const [rAssign, rClasses, rSubjects, rUsers] = await Promise.all([
        api('/admin/assignments'),
        api('/admin/classes'),
        api('/admin/subjects'),
        api('/admin/users?per_page=200'),
    ]);

    if(!rAssign?.success) return;

    allAssignments = rAssign.data;
    renderAssignments(allAssignments);

    // Sync globals so other parts of the page stay consistent
    if(rClasses?.success)  allClasses  = rClasses.data;
    if(rSubjects?.success) allSubjects = rSubjects.data;
    if(rUsers?.success)    allUsers    = rUsers.data.data || [];

    // Populate Class dropdown
    const classOpts = allClasses.map(c=>`<option value="${c.id}">${c.class_name}</option>`).join('');
    document.getElementById('afClass').innerHTML = '<option value=""> Select Class </option>' + classOpts;

    // Populate Subject dropdown
    const subjOpts = allSubjects.map(s=>`<option value="${s.id}">${s.subject_name} (${s.subject_code})</option>`).join('');
    document.getElementById('afSubject').innerHTML = '<option value=""> Select Subject </option>' + subjOpts;

    // Populate Faculty dropdown (faculty users only)
    const facOpts = allUsers.filter(u=>u.role==='faculty')
        .map(u=>`<option value="${u.id}">${u.first_name} ${u.last_name}</option>`).join('');
    document.getElementById('afFaculty').innerHTML = '<option value=""> Select Faculty </option>' + facOpts;
}
let allAssignments = [];
function renderAssignments(list){
    document.getElementById('assignmentsBody').innerHTML=list.length ? list.map(a=>`
        <tr>
            <td><span class="badge ${a.session_type==='lab'?'badge-amber':'badge-blue'}">${a.session_type==='lab'?' Lab':' Lecture'}</span></td>
            <td>${a.class||''}</td>
            <td>${a.batch ? `<span class="badge badge-amber">${a.batch}</span>` : '<span style="color:var(--text-dim)">All</span>'}</td>
            <td>${a.subject||''} <span style="font-size:11px;color:var(--text-dim);">(${a.subject_code||''})</span></td>
            <td>${a.faculty||''}</td>
            <td>${a.academic_year}</td>
        </tr>`).join('') : '<tr><td colspan="6" class="empty-state">No assignments yet.</td></tr>';
}
function filterAssignments(type, el){
    document.querySelectorAll('.filter-chip').forEach(c=>c.classList.remove('active')); el.classList.add('active');
    renderAssignments(type ? allAssignments.filter(a=>a.session_type===type) : allAssignments);
}

async function loadClassrooms(){
    const r=await api('/admin/classrooms');
    if(!r?.success)return;
    document.getElementById('classroomsBody').innerHTML=r.data.map(c=>`
        <tr>
            <td><strong>${c.room_number}</strong></td>
            <td>${c.building}</td>
            <td>Floor ${c.floor}</td>
            <td>${c.capacity}</td>
            <td>${(c.routers||[]).map(rt=>`<span class="badge badge-green" style="margin-right:4px;">${rt.router_name}</span>`).join('')||'None'}</td>
        </tr>`).join('');
}

async function loadRouters(){
    const r=await api('/admin/routers');
    if(!r?.success)return;
    document.getElementById('routersBody').innerHTML=r.data.map(rt=>`
        <tr>
            <td><strong>${rt.router_name}</strong></td>
            <td style="font-family:monospace;font-size:12px;">${rt.mac_address}</td>
            <td style="color:var(--text-muted);">${rt.location_description||''}</td>
            <td><span class="badge ${rt.is_active?'badge-green':'badge-red'}">${rt.is_active?'Active':'Inactive'}</span></td>
            <td><button class="icon-btn btn-edit" onclick="toggleRouter(${rt.id},${!rt.is_active})">${rt.is_active?'':''}</button></td>
        </tr>`).join('');
}

async function loadLogs(){
    const r=await api('/admin/audit-logs');
    if(!r?.success)return;
    document.getElementById('logsBody').innerHTML=(r.data.data||[]).map(l=>`
        <tr>
            <td style="font-size:11px;color:var(--text-muted);">${new Date(l.created_at).toLocaleString()}</td>
            <td>${l.user?.first_name||''} ${l.user?.last_name||''}</td>
            <td><span class="badge badge-blue">${l.action}</span></td>
            <td style="color:var(--text-muted);">${l.table_name||''}</td>
            <td style="font-size:11px;color:var(--text-dim);">${l.ip_address||''}</td>
        </tr>`).join('');
}

async function loadAnalytics(){
    const r=await api('/admin/analytics/college-wide');
    if(!r?.success)return;
    const colors=['#6366f1','#10b981','#f59e0b','#ef4444','#3b82f6','#a78bfa'];
    document.getElementById('analyticsChart').innerHTML=r.data.department_analytics.map((d,i)=>`
        <div class="bar-row">
            <div class="bar-label">${d.department}</div>
            <div class="bar-track"><div class="bar-fill" style="width:${d.percentage}%;background:${colors[i%6]};">${d.percentage}%</div></div>
            <div class="bar-pct">${d.student_count} students</div>
        </div>`).join('');
    document.getElementById('monthlyChart').innerHTML=r.data.monthly_trend.map((m,i)=>`
        <div class="bar-row">
            <div class="bar-label">${m.month}</div>
            <div class="bar-track"><div class="bar-fill" style="width:${m.percentage}%;background:${colors[i%6]};">${m.percentage}%</div></div>
            <div class="bar-pct">${m.sessions} sessions</div>
        </div>`).join('');
}

// CRUD actions
async function createUser(){
    const r=await api('/admin/users',{method:'POST',body:JSON.stringify({first_name:$('uFirstName'),last_name:$('uLastName'),email:$('uEmail'),password:$('uPass'),role:$('uRole'),phone:$('uPhone'),department_id:$('uDept')||null})});
    if(r?.success){clearCache('/admin/users?per_page=100');closeModal('createUserModal');showToast('success','User Created','New user added.');loadUsers();}
    else showToast('error','Error',r?.message||'Failed');
}
async function createDept(){
    const r=await api('/admin/departments',{method:'POST',body:JSON.stringify({name:$('dName'),code:$('dCode'),hod_id:$('dHod')||null})});
    if(r?.success){clearCache('/admin/departments');closeModal('createDeptModal');showToast('success','Done','Department added.');loadDepts();}
    else showToast('error','Error',r?.message||'Failed');
}

async function openEditDept(id){
    const d = allDepts.find(x => x.id == id);
    if(!d) return;
    document.getElementById('eDeptId').value   = d.id;
    document.getElementById('eDeptName').value = d.name;
    document.getElementById('eDeptCode').value = d.code;
    // Lazily load users if not yet fetched
    if(!allUsers.length){
        const ru = await cachedApi('/admin/users?per_page=100');
        if(ru?.success) allUsers = ru.data.data || [];
    }
    const facOpts = allUsers
        .filter(u => u.role === 'faculty')
        .map(u => `<option value="${u.id}" ${d.hod?.id == u.id ? 'selected' : ''}>${u.first_name} ${u.last_name}</option>`)
        .join('');
    document.getElementById('eDeptHod').innerHTML = '<option value="">None</option>' + facOpts;
    openModal('editDeptModal');
}

async function updateDept(){
    const id   = document.getElementById('eDeptId').value;
    const name = document.getElementById('eDeptName').value.trim();
    const code = document.getElementById('eDeptCode').value.trim().toUpperCase();
    const hod  = document.getElementById('eDeptHod').value || null;
    if(!name || !code){ showToast('error','Required','Name and Code are required.'); return; }
    const r = await api(`/admin/departments/${id}`, { method:'PUT', body: JSON.stringify({ name, code, hod_id: hod }) });
    if(r?.success){
        clearCache('/admin/departments');
        closeModal('editDeptModal');
        showToast('success','Saved','Department updated successfully.');
        loadDepts();
    } else showToast('error','Error', r?.message || 'Update failed');
}
async function createClass(){
    // Legacy single-class creation (still works via API if needed)
    const r=await api('/admin/classes',{method:'POST',body:JSON.stringify({class_name:$('cName'),semester:parseInt($('cSem')),year:parseInt($('cYear')),department_id:$('cDept'),division:$('cDiv'),academic_year:$('cAcYear')})});
    if(r?.success){
        closeModal('createClassModal');
        showToast('success','Done','Class added.');
        await loadClasses();
        populateSpClasses();  // refresh import panel dropdown
    }
    else showToast('error','Error',r?.message||'Failed');
}
async function createSubject(){
    const r=await api('/admin/subjects',{method:'POST',body:JSON.stringify({subject_name:$('sName'),subject_code:$('sCode'),department_id:$('sDept'),semester:parseInt($('sSem')),credits:parseInt($('sCredits'))})});
    if(r?.success){closeModal('createSubjectModal');showToast('success','Done','Subject added.');loadSubjects();}
    else showToast('error','Error',r?.message||'Failed');
}
async function assignFaculty(){
    const sessionType = document.getElementById('afSessionType').value;
    const sem     = document.getElementById('afSem').value;
    const classId = $('afClass');
    const batchId = $('afBatch');
    if(!sem)    { showToast('error','Error','Please select a semester.'); return; }
    if(!$('afDept')){ showToast('error','Error','Please select a department.'); return; }
    if(!classId){ showToast('error','Error','Please select a class.'); return; }
    if(sessionType==='lab' && !batchId){ showToast('error','Error','Please select a lab batch.'); return; }
    if(!$('afSubject')){ showToast('error','Error','Please select a subject.'); return; }
    if(!$('afFaculty')){ showToast('error','Error','Please select a faculty.'); return; }

    const payload = {
        session_type:  sessionType,
        class_id:      classId,
        lab_batch_id:  sessionType==='lab' ? batchId : null,
        subject_id:    $('afSubject'),
        faculty_id:    $('afFaculty'),
        academic_year: $('afYear'),
    };
    const r = await api('/admin/assign-faculty',{method:'POST',body:JSON.stringify(payload)});
    if(r?.success){ closeModal('assignFacultyModal'); showToast('success','Assigned!','Faculty assigned.'); loadAssignments(); }
    else showToast('error','Error', r?.message||'Failed');
}

function pickAfSem(s){
    document.getElementById('afSem').value = s;

    // Highlight selected sem button
    document.querySelectorAll('.af-sem-btn').forEach(btn => {
        const active = parseInt(btn.dataset.sem) === s;
        btn.style.background  = active ? 'rgba(99,102,241,0.35)' : 'rgba(255,255,255,0.04)';
        btn.style.borderColor = active ? 'rgba(99,102,241,0.7)'  : 'var(--border)';
        btn.style.color       = active ? '#a5b4fc'               : 'var(--text)';
    });

    // Reset ALL downstream fields
    document.getElementById('afDept').value             = '';
    document.getElementById('afClass').innerHTML        = '<option value=""> Select Class </option>';
    document.getElementById('afBatch').innerHTML        = '<option value=""> Select Batch </option>';
    document.getElementById('afSubject').innerHTML      = '<option value=""> Select Subject </option>';

    // Show dept, hide class/batch
    document.getElementById('afDeptGroup').style.display  = 'block';
    document.getElementById('afClassGroup').style.display = 'none';
    document.getElementById('afBatchGroup').style.display = 'none';

    // Refresh dept options
    const deptOpts = allDepts.map(d=>`<option value="${d.id}">${d.code}  ${d.name}</option>`).join('');
    document.getElementById('afDept').innerHTML = '<option value=""> Select Department </option>' + deptOpts;
}

function filterClassesForAssign(){
    const sem    = Number(document.getElementById('afSem').value);   // int
    const deptId = Number($('afDept'));                               // int

    document.getElementById('afClassGroup').style.display = 'block';
    document.getElementById('afClass').innerHTML  = '<option value=""> Select Class </option>';
    document.getElementById('afBatch').innerHTML  = '<option value=""> Select Batch </option>';

    // Filter: must match BOTH sem AND dept (both must be selected)
    const filtered = allClasses.filter(c =>
        Number(c.semester)      === sem    &&
        Number(c.department_id) === deptId
    );

    if(!filtered.length){
        document.getElementById('afClass').innerHTML =
            `<option value="" disabled>No classes for Sem ${sem}  selected dept</option>`;
        return;
    }

    document.getElementById('afClass').innerHTML =
        '<option value=""> Select Class </option>' +
        filtered.map(c => `<option value="${c.id}">${c.class_name}</option>`).join('');

    // Filter subjects by BOTH department AND semester
    const deptSubjects = allSubjects.filter(s =>
        Number(s.semester)     === sem    &&
        Number(s.department_id) === deptId
    );
    document.getElementById('afSubject').innerHTML =
        deptSubjects.length
            ? '<option value=""> Select Subject </option>' +
              deptSubjects.map(s => `<option value="${s.id}">${s.subject_name} (${s.subject_code})</option>`).join('')
            : `<option value="" disabled>No subjects found for Sem ${sem}  add them in Subjects page</option>`;
}

function setSessionType(type){
    document.getElementById('afSessionType').value = type;
    const isLab = type === 'lab';
    document.getElementById('typeBtn-lecture').className  = isLab ? 'btn btn-ghost'   : 'btn btn-primary';
    document.getElementById('typeBtn-lab').className      = isLab ? 'btn btn-primary'  : 'btn btn-ghost';
    document.getElementById('typeBtn-lecture').style.cssText = 'justify-content:center;padding:12px;';
    document.getElementById('typeBtn-lab').style.cssText     = 'justify-content:center;padding:12px;';
    // Show/hide batch field
    document.getElementById('afBatchGroup').style.display = isLab ? 'block' : 'none';
    document.getElementById('afBatch').innerHTML = '<option value=""> Select Batch </option>';
}

async function onClassChangeForAssign(){
    const classId  = $('afClass');
    const batchSel = document.getElementById('afBatch');
    if(!classId){ batchSel.innerHTML='<option value=""> Select Class first </option>'; return; }
    batchSel.innerHTML = '<option value="">Loading</option>';
    const r = await api(`/admin/classes/${classId}/batches-list`);
    batchSel.innerHTML = r?.success
        ? '<option value=""> Select Batch </option>' + r.data.map(b=>`<option value="${b.id}">${b.batch_name}</option>`).join('')
        : '<option value="">No batches found</option>';
}

async function createClassroom(){
    const r=await api('/admin/classrooms',{method:'POST',body:JSON.stringify({room_number:$('rmNum'),building:$('rmBldg'),floor:parseInt($('rmFloor')),capacity:parseInt($('rmCap'))})});
    if(r?.success){closeModal('createClassroomModal');showToast('success','Done','Classroom added.');loadClassrooms();}
    else showToast('error','Error',r?.message||'Failed');
}
async function createRouter(){
    const r=await api('/admin/routers',{method:'POST',body:JSON.stringify({router_name:$('rtName'),mac_address:$('rtMac'),location_description:$('rtLoc')})});
    if(r?.success){closeModal('createRouterModal');showToast('success','Done','Router registered.');loadRouters();}
    else showToast('error','Error',r?.message||'Failed');
}
async function deactivateUser(id){
    if(!confirm('Deactivate this user?')) return;
    const r = await api(`/admin/users/${id}`, {method:'DELETE'});
    if(r?.success){
        showToast('success','Done','User deactivated.');
        // Optimistic: mark as inactive immediately
        allUsers = allUsers.map(u => u.id == id ? {...u, is_active: false} : u);
        renderUsers(allUsers);
        clearCache('/admin/users?per_page=100');
        loadUsers();
    }
}
async function toggleRouter(id,active){
    const r=await api(`/admin/routers/${id}`,{method:'PUT',body:JSON.stringify({is_active:active})});
    if(r?.success){showToast('success','Updated','Router status changed.');loadRouters();}
}

// Helpers
function $(id){const el=document.getElementById(id);return el?el.value:'';}
function openModal(id){document.getElementById(id).classList.add('show');}
function closeModal(id){document.getElementById(id).classList.remove('show');}
function showToast(type,title,msg){
    const icons={success:'âœ…',error:'âŒ',warning:'âš ï¸',info:'â„¹ï¸'};
    document.getElementById('toastIcon').textContent=icons[type]||'âœ…';
    document.getElementById('toastTitle').textContent=title;
    document.getElementById('toastMsg').textContent=msg;
    const t=document.getElementById('toast');t.classList.add('show');
    setTimeout(()=>t.classList.remove('show'),4000);
}
function showView(view,btn){
    ['dashboard','analytics','users','departments','classes','students','subjects','assignments','classrooms','routers','logs','academic']
        .forEach(v=>{ const el=document.getElementById('view-'+v); if(el) el.style.display = v===view?'block':'none'; });
    document.querySelectorAll('.nav-item').forEach(el=>el.classList.remove('active'));
    if(btn) btn.classList.add('active');
    if(view === 'academic') initSpPanel();
    if(view === 'students') loadStudentsView();
    loadView(view);
}
// â”€â”€ Batch management â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
let currentClassId = null;
let currentClassName = '';
async function manageBatches(classId, className){
    currentClassId  = classId;
    currentClassName = className;
    document.getElementById('batchClassName').textContent = className;
    document.getElementById('batchCountInput').value = '3';
    document.getElementById('newBatchMax').value = '20';
    updateBatchPreview();
    openModal('manageBatchesModal');
    await refreshBatchList();
}
function updateBatchPreview(){
    const count = parseInt(document.getElementById('batchCountInput').value) || 0;
    const tags  = document.getElementById('batchPreviewTags');
    tags.innerHTML = '';
    for(let i = 1; i <= count; i++){
        const name = currentClassName + i;
        const tag  = document.createElement('span');
        tag.textContent = name;
        tag.style.cssText = 'background:rgba(99,102,241,0.2);color:#a5b4fc;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:600;font-family:monospace;';
        tags.appendChild(tag);
    }
    if(count === 0) tags.innerHTML = '<span style="color:var(--text-dim);font-size:12px;">Enter a number above</span>';
}
async function refreshBatchList(){
    const r = await api(`/admin/classes/${currentClassId}/batches`);
    if(!r?.success){ document.getElementById('batchList').innerHTML='<p style="color:var(--danger);text-align:center;">Failed to load batches</p>'; return; }
    const batches = r.data.batches;
    document.getElementById('batchList').innerHTML = batches.length
        ? `<table style="width:100%;"><thead><tr><th>Batch</th><th>Max</th><th>Enrolled</th><th></th></tr></thead><tbody>`
          + batches.map(b=>`<tr>
              <td><strong style="font-family:monospace;color:#a5b4fc;">${b.batch_name}</strong></td>
              <td>${b.max_students}</td>
              <td><span class="badge badge-green">${b.current_strength}</span></td>
              <td><button class="icon-btn btn-del" onclick="deleteBatch(${b.id})" title="Delete"></button></td>
          </tr>`).join('')
          + '</tbody></table>'
        : '<div style="text-align:center;color:var(--text-dim);padding:16px;">No batches yet. Generate some above.</div>';
}
async function generateBatches(){
    const count = parseInt(document.getElementById('batchCountInput').value);
    const max   = parseInt(document.getElementById('newBatchMax').value);
    if(!count || count < 1){ showToast('error','Error','Enter how many batches to create.'); return; }

    const btn = event.target;
    btn.disabled = true;
    btn.textContent = 'Creating...';

    let created = 0, skipped = 0;
    for(let i = 1; i <= count; i++){
        const batchName = currentClassName + i;  // e.g. 1CE-A1
        const r = await api(`/admin/classes/${currentClassId}/batches`,
            {method:'POST', body:JSON.stringify({batch_name: batchName, max_students: max})});
        if(r?.success) created++;
        else skipped++;   // already exists  skip silently
    }

    btn.disabled = false;
    btn.textContent = 'âš¡ Generate All Batches';

    const msg = skipped > 0
        ? `${created} created, ${skipped} already existed.`
        : `${created} batch${created>1?'es':''} created successfully.`;
    showToast(created > 0 ? 'success' : 'warning', 'Done', msg);
    await refreshBatchList();
    // Clear batch cache so import panel re-fetches fresh batch list
    delete _cache[`/admin/classes/${currentClassId}/batches`];
}
async function deleteBatch(id){
    if(!confirm('Delete this batch?')) return;
    const r = await api(`/admin/batches/${id}`, {method:'DELETE'});
    if(r?.success){
        showToast('success','Deleted','Batch removed.');
        delete _cache[`/admin/classes/${currentClassId}/batches`]; // clear cache
        await refreshBatchList();
    }
    else showToast('error','Cannot Delete', r?.message||'Failed');
}
async function deleteClass(id){
    if(!confirm('Delete this class and all its batches?')) return;
    const r = await api(`/admin/classes/${id}`, {method:'DELETE'});
    if(r?.success){
        showToast('success','Deleted','Class removed.');
        // Optimistic update: remove from memory immediately so re-render is instant
        allClasses = allClasses.filter(c => c.id != id);
        const counts = {};
        allClasses.forEach(c => { counts[c.semester] = (counts[c.semester]||0) + 1; });
        buildSemGrid(counts);
        if(selectedSem)    renderDeptStep();
        if(selectedDeptId) renderClassStep();
        // Then background-sync with server
        loadClasses();
    } else {
        showToast('error','Cannot Delete', r?.message||'Classes with enrolled students cannot be deleted.');
    }
}
async function logout(){
    await api('/auth/logout',{method:'POST'});
    localStorage.removeItem('access_token');localStorage.removeItem('user');
    window.location.href='/login';
}
// â”€â”€ Sem filter for Classes page â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
let _semFilter = 'all';
function setSemFilter(type, btn){
    _semFilter = type;
    ['all','odd','even'].forEach(t=>{
        const el = document.getElementById('semFilter-'+t);
        if(el) el.classList.toggle('active', t===type);
    });
    // Rebuild the semester grid with the new filter
    buildSemGrid(window._latestSemStats || []);
}

// â”€â”€ Academic Year page JS â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
function setAcYearType(type){
    document.getElementById('acYearTypeVal').value = type;
    const isOdd = type === 'Odd';
    document.getElementById('acYearOddBtn').style.background  = isOdd ? 'rgba(99,102,241,0.2)' : 'rgba(255,255,255,0.04)';
    document.getElementById('acYearOddBtn').style.borderColor = isOdd ? 'rgba(99,102,241,0.5)' : 'var(--border)';
    document.getElementById('acYearOddBtn').style.color       = isOdd ? '#a5b4fc' : 'var(--text)';
    document.getElementById('acYearEvenBtn').style.background = isOdd ? 'rgba(255,255,255,0.04)' : 'rgba(16,185,129,0.15)';
    document.getElementById('acYearEvenBtn').style.borderColor= isOdd ? 'var(--border)' : 'rgba(16,185,129,0.5)';
    document.getElementById('acYearEvenBtn').style.color      = isOdd ? 'var(--text)' : '#34d399';
    updateAcYearPreview();
}
function updateAcYearPreview(){
    const year = (document.getElementById('acYearInput')?.value || '').trim();
    const type = document.getElementById('acYearTypeVal')?.value || 'Odd';
    const preview = document.getElementById('acYearPreview');
    if(preview) preview.textContent = year ? `${year} ${type}` : '';
}
async function saveAcademicYearFull(){
    const year = (document.getElementById('acYearInput')?.value || '').trim();
    const type = document.getElementById('acYearTypeVal')?.value || 'Odd';
    if(!year){ showToast('error','Required','Enter an academic year (e.g. 2025-26)'); return; }
    const r = await api('/admin/settings',{ method:'PUT', body:JSON.stringify({ academic_year:year, semester_type:type }) });
    if(r?.success){
        clearCache('/settings');
        // Update all badges
        const label = `${year} ${type}`;
        ['acYearBadge','classesAyBadge'].forEach(id=>{ const el=document.getElementById(id); if(el) el.textContent=label; });
        const cd = document.getElementById('cAcYearDisplay'); if(cd) cd.textContent=label;
        const ch = document.getElementById('cAcYear'); if(ch) ch.value=label;
        showToast('success','Saved',`Academic year updated to ${label}`);
    } else { showToast('error','Error', r?.message||'Save failed'); }
}


// â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
//  STUDENT PROFILES  Academic Year page JS
// â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
let spSelectedFile = null;
let spProfiles     = [];   // current loaded list

let spSelectedSem = null;

function selectSpSem(sem, el) {
    spSelectedSem = sem;
    // Highlight active pill
    document.querySelectorAll('.sp-sem-pill').forEach(p => {
        const active = parseInt(p.dataset.sem) === sem;
        p.style.background     = active ? 'rgba(99,102,241,0.25)' : 'rgba(255,255,255,0.04)';
        p.style.borderColor    = active ? 'rgba(99,102,241,0.6)'  : 'var(--border)';
        p.style.color          = active ? '#a5b4fc'                : 'var(--text-muted)';
        p.style.transform      = active ? 'scale(1.07)'           : 'scale(1)';
    });
    populateSpClasses();
    // Reset class & batch when sem changes
    document.getElementById('spClassId').value = '';
    const bg = document.getElementById('spBatchGroup');
    if(bg) bg.style.display = 'none';
    document.getElementById('spBatchId').innerHTML = '<option value=""> No batch / Class only </option>';
    document.getElementById('spTableSection').style.display = 'none';
}

function populateSpClasses() {
    const sel = document.getElementById('spClassId');
    if (!sel) return;
    // Filter by selected semester if set
    const filtered = spSelectedSem
        ? (allClasses || []).filter(c => c.semester == spSelectedSem)
        : (allClasses || []);
    sel.innerHTML = filtered.length
        ? '<option value=""> Select class </option>' + filtered.map(c =>
            `<option value="${c.id}">${c.class_name}</option>`
          ).join('')
        : '<option value=""> No classes for Sem ' + (spSelectedSem || '?') + ' </option>';
}

// Called when class dropdown changes  load batches then reload table
async function onSpClassChange() {
    const classId = document.getElementById('spClassId')?.value;
    const batchGroup = document.getElementById('spBatchGroup');
    const batchSel   = document.getElementById('spBatchId');
    const batchHint  = document.getElementById('spBatchHint');

    // Reset batch dropdown
    batchSel.innerHTML = '<option value=""> No batch / Class only </option>';
    if(batchGroup) batchGroup.style.display = 'none';
    if(batchHint)  batchHint.style.display  = 'none';

    if(classId) {
        // Fetch batches for selected class
        const r = await cachedApi(`/admin/classes/${classId}/batches`);
        const batches = r?.data?.batches || [];

        if(batchGroup) batchGroup.style.display = 'block';

        if(batches.length === 0) {
            if(batchHint) batchHint.style.display = 'block';
        } else {
            batches.forEach(b => {
                batchSel.innerHTML += `<option value="${b.id}">${b.batch_name} (max ${b.max_students})</option>`;
            });
        }
    }
    loadSpProfiles();
}

// Populate academic year from settings as default
function initSpPanel() {
    spSelectedSem = null;
    // Reset sem pills
    document.querySelectorAll('.sp-sem-pill').forEach(p => {
        p.style.background  = 'rgba(255,255,255,0.04)';
        p.style.borderColor = 'var(--border)';
        p.style.color       = 'var(--text-muted)';
        p.style.transform   = 'scale(1)';
    });
    // Populate classes (may already be loaded via init())
    if(allClasses.length) {
        populateSpClasses();
    } else {
        // Fallback: fetch if not yet loaded
        loadClasses().then(() => populateSpClasses());
    }
    const ay = document.getElementById('spAcYear');
    if (ay && !ay.value && cachedSettings?.data?.academic_year) {
        ay.value = cachedSettings.data.academic_year;
    }
}

// Called when class or year changes  reload table
async function loadSpProfiles() {
    const classId = document.getElementById('spClassId')?.value;
    const acYear  = document.getElementById('spAcYear')?.value.trim();
    const section = document.getElementById('spTableSection');
    if (!classId || !acYear) { if(section) section.style.display='none'; return; }

    const r = await cachedApi(`/admin/student-profiles?class_id=${classId}&academic_year=${encodeURIComponent(acYear)}&per_page=100`);
    if (!r?.success) return;

    spProfiles = r.data.data || [];
    renderSpTable(spProfiles);
    if(section) section.style.display = 'block';

    const cls = allClasses?.find(c => c.id == classId);
    const title = document.getElementById('spTableTitle');
    const sub   = document.getElementById('spTableSub');
    if(title) title.textContent = `${cls?.class_name || 'Class'}  Student Profiles`;
    if(sub)   sub.textContent   = `${spProfiles.length} student${spProfiles.length !== 1 ? 's' : ''}  ${acYear}`;
}

function renderSpTable(list) {
    const body  = document.getElementById('spTableBody');
    const empty = document.getElementById('spTableEmpty');
    if(!body) return;
    if(!list.length) {
        body.innerHTML = '';
        if(empty) empty.style.display = 'block';
        return;
    }
    if(empty) empty.style.display = 'none';
    body.innerHTML = list.map((p, i) => `
        <tr style="border-bottom:1px solid rgba(255,255,255,0.04);transition:background 0.15s;" onmouseenter="this.style.background='rgba(255,255,255,0.03)'" onmouseleave="this.style.background=''">
            <td style="padding:10px 12px;color:var(--text-dim);">${i+1}</td>
            <td style="padding:10px 12px;font-weight:600;font-family:monospace;color:#a5b4fc;">${p.enrollment_number}</td>
            <td style="padding:10px 12px;">${p.full_name}</td>
            <td style="padding:10px 12px;">
                ${p.has_account
                    ? '<span style="background:rgba(16,185,129,0.15);color:#34d399;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600;">âœ… Registered</span>'
                    : '<span style="background:rgba(255,255,255,0.06);color:var(--text-dim);padding:3px 10px;border-radius:20px;font-size:11px;">â³ Pending</span>'
                }
            </td>
            <td style="padding:10px 12px;color:var(--text-muted);font-size:12px;">${p.email || ''}</td>
            <td style="padding:10px 12px;text-align:center;">
                ${!p.has_account
                    ? `<button onclick="deleteSpProfile(${p.id})" style="background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.25);color:#f87171;padding:5px 12px;border-radius:8px;font-size:11px;cursor:pointer;">Delete</button>`
                    : '<span style="color:var(--text-dim);font-size:11px;"></span>'
                }
            </td>
        </tr>`).join('');
}

function filterSpTable() {
    const q = (document.getElementById('spSearch')?.value || '').toLowerCase();
    const filtered = q ? spProfiles.filter(p =>
        p.full_name.toLowerCase().includes(q) ||
        p.enrollment_number.toLowerCase().includes(q)
    ) : spProfiles;
    renderSpTable(filtered);
}

// â”€â”€ File handling â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
function handleSpFile(event) {
    const f = event.target.files[0];
    if(!f) return;
    spSelectedFile = f;
    const nameEl = document.getElementById('spFileName');
    if(nameEl){ nameEl.textContent = ` ${f.name} (${(f.size/1024).toFixed(1)} KB)`; nameEl.style.display='block'; }
    document.getElementById('spImportBtn').disabled = false;
    document.getElementById('spDropZone').style.borderColor = 'var(--success)';
    document.getElementById('spDropZone').style.background  = 'rgba(16,185,129,0.05)';
}

function handleSpDrop(event) {
    event.preventDefault();
    document.getElementById('spDropZone').style.borderColor = 'rgba(99,102,241,0.4)';
    document.getElementById('spDropZone').style.background  = '';
    const f = event.dataTransfer.files[0];
    if(!f) return;
    // Simulate file input change
    const input = document.getElementById('spFileInput');
    const dt = new DataTransfer(); dt.items.add(f); input.files = dt.files;
    handleSpFile({ target: { files: [f] } });
}

// â”€â”€ Import â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
async function importStudentProfiles() {
    const classId = document.getElementById('spClassId')?.value;
    const acYear  = document.getElementById('spAcYear')?.value.trim();
    const resultEl = document.getElementById('spImportResult');

    if(!spSelectedFile){ showToast('error','No File','Please select an Excel/CSV file first.'); return; }
    if(!classId){ showToast('error','No Class','Please select a target class.'); return; }
    if(!acYear){ showToast('error','No Year','Please enter the academic year.'); return; }

    const btn = document.getElementById('spImportBtn');
    btn.disabled = true; btn.innerHTML = '<div class="spinner"></div> Importing';

    const formData = new FormData();
    formData.append('file', spSelectedFile);
    formData.append('class_id', classId);
    formData.append('academic_year', acYear);
    const batchId = document.getElementById('spBatchId')?.value || '';
    if(batchId) formData.append('lab_batch_id', batchId);

    try {
        const res = await fetch(API + '/admin/student-profiles/import', {
            method: 'POST',
            headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' },
            body: formData,
        });
        const r = await res.json();

        btn.disabled = false; btn.innerHTML = 'â¬†ï¸ Import Students';

        if(r.success) {
            resultEl.style.display = 'block';
            resultEl.style.background = 'rgba(16,185,129,0.1)';
            resultEl.style.border = '1px solid rgba(16,185,129,0.25)';
            resultEl.style.color  = '#6ee7b7';
            const d = r.data;
            const batchSel  = document.getElementById('spBatchId');
            const batchName = batchSel?.options[batchSel.selectedIndex]?.text || '';
            const batchInfo = batchId ? ` â†’ Batch: <strong>${batchName}</strong>` : '';
            resultEl.innerHTML = `âœ… <strong>${r.message}</strong>${batchInfo}
                ${d.errors?.length ? '<br>âš ï¸ Errors:<br>' + d.errors.slice(0,5).map(e=>`&nbsp;&nbsp; ${e}`).join('<br>') : ''}`;
            showToast('success','Import Done', r.message);
            clearCache();
            await loadSpProfiles();
            // Reset file
            spSelectedFile = null;
            document.getElementById('spFileInput').value = '';
            document.getElementById('spFileName').style.display = 'none';
            document.getElementById('spDropZone').style.borderColor = 'rgba(99,102,241,0.4)';
            document.getElementById('spDropZone').style.background  = '';
            btn.disabled = true;
        } else {
            resultEl.style.display = 'block';
            resultEl.style.background = 'rgba(239,68,68,0.1)';
            resultEl.style.border = '1px solid rgba(239,68,68,0.25)';
            resultEl.style.color  = '#fca5a5';
            resultEl.innerHTML = `âŒ ${r.message}`;
            showToast('error','Import Failed', r.message);
        }
    } catch(err) {
        btn.disabled = false; btn.innerHTML = 'â¬†ï¸ Import Students';
        showToast('error','Network Error', 'Import request failed.');
    }
}

async function downloadSpTemplate() {
    showToast('info','Downloading','Template is being generated');
    const res = await fetch(API + '/admin/student-profiles/template', {
        headers: { 'Authorization': `Bearer ${token}` }
    });
    if(!res.ok){
        showToast('error','Download Failed',`Server returned ${res.status}`);
        return;
    }
    const blob = await res.blob();
    const url  = URL.createObjectURL(blob);
    const a    = document.createElement('a'); a.href = url;
    a.download = 'student_import_template.xlsx'; a.click();
    URL.revokeObjectURL(url);
}

async function deleteSpProfile(id) {
    if(!confirm('Delete this student profile? (Only possible if they have not signed up yet)')) return;
    const r = await api(`/admin/student-profiles/${id}`, { method: 'DELETE' });
    if(r?.success) {
        showToast('success','Deleted','Profile removed.');
        clearCache();
        spProfiles = spProfiles.filter(p => p.id !== id);
        renderSpTable(spProfiles);
    } else {
        showToast('error','Error', r?.message || 'Delete failed.');
    }
}

async function clearSpClass() {
    const classId = document.getElementById('spClassId')?.value;
    if(!classId){ showToast('error','No Class','Select a class first.'); return; }
    const cls = allClasses?.find(c => c.id == classId);
    if(!confirm(`Remove all UNLINKED profiles from "${cls?.class_name}"? (Students who have already signed up are safe.)`)) return;
    const r = await api(`/admin/student-profiles/class/${classId}/clear`, { method: 'DELETE' });
    if(r?.success){
        showToast('success','Cleared', r.message);
        clearCache(); loadSpProfiles();
    } else { showToast('error','Error', r?.message || 'Clear failed.'); }
}


// â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
//  THEME TOGGLE
// â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
(function applyTheme() {
    // html attr already set in <head>; now update button icon
    const saved = localStorage.getItem('adminTheme') || 'dark';
    document.addEventListener('DOMContentLoaded', () => {
        const btn = document.getElementById('themeToggle');
        if (btn) btn.textContent = saved === 'light' ? '' : 'â˜€ï¸';
    });
})();

function toggleTheme() {
    const current = document.documentElement.getAttribute('data-theme') || 'dark';
    const next    = current === 'dark' ? 'light' : 'dark';
    document.documentElement.setAttribute('data-theme', next);
    localStorage.setItem('adminTheme', next);
    const btn = document.getElementById('themeToggle');
    if (btn) {
        btn.textContent = next === 'light' ? '' : 'â˜€ï¸';
        btn.style.transform = 'scale(1.2) rotate(20deg)';
        setTimeout(() => btn.style.transform = '', 300);
    }
}

// â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
//  STUDENTS MODULE
// â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
let stuSemFilter  = 0;    // 0 = all
let stuPage       = 1;
let stuTotalPages = 1;

// â”€â”€ Semester pills â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
function setStuSem(sem, el) {
    stuSemFilter = sem;
    stuPage = 1;
    document.querySelectorAll('#view-students button[onclick^="setStuSem"]').forEach(b => {
        const isSem = b === el;
        b.style.background  = isSem ? 'rgba(99,102,241,0.2)' : 'rgba(255,255,255,0.04)';
        b.style.borderColor = isSem ? 'rgba(99,102,241,0.5)' : 'var(--border)';
        b.style.color       = isSem ? '#a5b4fc'              : 'var(--text-muted)';
    });
    // Filter class dropdown by selected sem
    const classSel = document.getElementById('stuClassFilter');
    classSel.innerHTML = '<option value="">All Classes</option>' +
        (allClasses || [])
            .filter(c => sem === 0 || c.semester == sem)
            .map(c => `<option value="${c.id}">${c.class_name}</option>`)
            .join('');
    loadStudentsView();
}

// â”€â”€ Populate filter dropdowns â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
function initStudentsFilters() {
    // Populate class dropdown
    const classSel = document.getElementById('stuClassFilter');
    classSel.innerHTML = '<option value="">All Classes</option>' +
        (allClasses || []).map(c => `<option value="${c.id}">${c.class_name}</option>`).join('');
    // Populate dept dropdown
    const deptSel = document.getElementById('stuDeptFilter');
    deptSel.innerHTML = '<option value="">All Departments</option>' +
        (allDepts || []).map(d => `<option value="${d.id}">${d.name}</option>`).join('');
}

// â”€â”€ Main loader â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
async function loadStudentsView(page = stuPage) {
    stuPage = page;
    initStudentsFilters();

    const body    = document.getElementById('stuTableBody');
    const empty   = document.getElementById('stuTableEmpty');
    const loading = document.getElementById('stuTableLoading');
    const pager   = document.getElementById('stuPagination');

    loading.style.display = 'block';
    empty.style.display   = 'none';
    if(body) body.innerHTML = '';
    if(pager) pager.innerHTML = '';

    // Build query
    const params = new URLSearchParams({ per_page: 20, page });
    if (stuSemFilter)                                   params.set('semester', stuSemFilter);
    const classId = document.getElementById('stuClassFilter')?.value;
    if (classId)                                        params.set('class_id', classId);
    const deptId  = document.getElementById('stuDeptFilter')?.value;
    if (deptId)                                         params.set('department_id', deptId);
    const search  = document.getElementById('stuSearch')?.value.trim();
    if (search)                                         params.set('search', search);

    const r = await api(`/admin/student-profiles?${params}`);
    loading.style.display = 'none';
    if (!r?.success) { showToast('error','Error','Failed to load students.'); return; }

    const data   = r.data;
    const items  = data.data || [];
    stuTotalPages = data.last_page || 1;

    // Update subtitle
    document.getElementById('stuTableSub').textContent =
        `${data.total || items.length} student${(data.total||items.length)!==1?'s':''}`;

    if (!items.length) { empty.style.display = 'block'; return; }
    empty.style.display = 'none';

    body.innerHTML = items.map((p, i) => `
        <tr style="border-bottom:1px solid rgba(255,255,255,0.04);transition:background 0.15s;"
            onmouseenter="this.style.background='rgba(255,255,255,0.03)'"
            onmouseleave="this.style.background=''">
            <td style="padding:11px 16px;color:var(--text-dim);">${(page-1)*20 + i + 1}</td>
            <td style="padding:11px 16px;font-family:monospace;font-weight:600;color:#a5b4fc;">${p.enrollment_number}</td>
            <td style="padding:11px 16px;font-weight:500;">${p.full_name}</td>
            <td style="padding:11px 16px;">
                <span style="background:rgba(99,102,241,0.15);color:#a5b4fc;padding:2px 9px;border-radius:20px;font-size:11px;font-weight:700;">${p.semester ?? ''}</span>
            </td>
            <td style="padding:11px 16px;color:var(--text-muted);">${p.class?.class_name ?? ''}</td>
            <td style="padding:11px 16px;color:var(--text-muted);">${p.lab_batch?.batch_name ?? '<span style="color:var(--text-dim);font-size:11px;">No batch</span>'}</td>
            <td style="padding:11px 16px;">
                ${p.has_account
                    ? '<span style="background:rgba(16,185,129,0.15);color:#34d399;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600;">âœ… Active</span>'
                    : '<span style="background:rgba(255,255,255,0.06);color:var(--text-dim);padding:3px 10px;border-radius:20px;font-size:11px;">â³ Pending</span>'
                }
            </td>
            <td style="padding:11px 16px;text-align:center;">
                <button onclick='openEditStudent(${JSON.stringify(p)})'
                    style="background:rgba(99,102,241,0.15);border:1px solid rgba(99,102,241,0.3);color:#a5b4fc;padding:5px 14px;border-radius:8px;font-size:12px;cursor:pointer;transition:all 0.15s;"
                    onmouseenter="this.style.background='rgba(99,102,241,0.3)'"
                    onmouseleave="this.style.background='rgba(99,102,241,0.15)'">Edit</button>
            </td>
        </tr>`).join('');

    // Pagination
    if (stuTotalPages > 1) {
        let pg = '';
        for (let p = 1; p <= stuTotalPages; p++) {
            pg += `<button onclick="loadStudentsView(${p})"
                style="padding:6px 13px;border-radius:8px;cursor:pointer;font-size:12px;border:1px solid ${p===stuPage?'rgba(99,102,241,0.6)':'var(--border)'};background:${p===stuPage?'rgba(99,102,241,0.2)':'rgba(255,255,255,0.04)'};color:${p===stuPage?'#a5b4fc':'var(--text-muted)'};">${p}</button>`;
        }
        pager.innerHTML = pg;
    }
}

// â”€â”€ Edit modal â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
let espCurrentSem = null;

function openEditStudent(profile) {
    document.getElementById('eSpId').value     = profile.id;
    document.getElementById('eSpName').textContent   = profile.full_name;
    document.getElementById('eSpEnroll').textContent = profile.enrollment_number;

    // Reset sem pills
    espCurrentSem = profile.semester;
    document.querySelectorAll('.esp-sem').forEach(p => {
        const active = parseInt(p.dataset.sem) === espCurrentSem;
        p.style.background  = active ? 'rgba(99,102,241,0.25)' : 'rgba(255,255,255,0.04)';
        p.style.borderColor = active ? 'rgba(99,102,241,0.6)'  : 'var(--border)';
        p.style.color       = active ? '#a5b4fc'               : 'var(--text-muted)';
    });

    // Populate class dropdown filtered by current sem
    populateEspClasses(profile.class_id);

    openModal('editStudentModal');
    // Load batches after modal opens
    loadEspBatches(profile.lab_batch_id);
}

function selectEspSem(sem, el) {
    espCurrentSem = sem;
    document.querySelectorAll('.esp-sem').forEach(p => {
        const active = parseInt(p.dataset.sem) === sem;
        p.style.background  = active ? 'rgba(99,102,241,0.25)' : 'rgba(255,255,255,0.04)';
        p.style.borderColor = active ? 'rgba(99,102,241,0.6)'  : 'var(--border)';
        p.style.color       = active ? '#a5b4fc'               : 'var(--text-muted)';
    });
    populateEspClasses(null);
    document.getElementById('eSpBatch').innerHTML = '<option value=""> No batch </option>';
}

function populateEspClasses(selectedClassId) {
    const sel = document.getElementById('eSpClass');
    const filtered = espCurrentSem
        ? (allClasses || []).filter(c => c.semester == espCurrentSem)
        : (allClasses || []);
    sel.innerHTML = filtered.length
        ? '<option value=""> Select class </option>' + filtered.map(c =>
            `<option value="${c.id}" ${c.id == selectedClassId ? 'selected' : ''}>${c.class_name}</option>`
          ).join('')
        : '<option value=""> No classes for this sem </option>';
}

async function loadEspBatches(selectedBatchId = null) {
    const classId = document.getElementById('eSpClass')?.value;
    const sel     = document.getElementById('eSpBatch');
    sel.innerHTML = '<option value=""> No batch </option>';
    if (!classId) return;
    const r = await cachedApi(`/admin/classes/${classId}/batches`);
    const batches = r?.data?.batches || [];
    batches.forEach(b => {
        sel.innerHTML += `<option value="${b.id}" ${b.id == selectedBatchId ? 'selected' : ''}>${b.batch_name}</option>`;
    });
}

async function saveStudentProfile() {
    const id      = document.getElementById('eSpId').value;
    const classId = document.getElementById('eSpClass').value;
    const batchId = document.getElementById('eSpBatch').value || null;
    const sem     = espCurrentSem;

    if (!classId) { showToast('error','Incomplete','Please select a class.'); return; }
    if (!sem)     { showToast('error','Incomplete','Please select a semester.'); return; }

    const r = await api(`/admin/student-profiles/${id}`, {
        method: 'PUT',
        body: JSON.stringify({ class_id: classId, lab_batch_id: batchId, semester: sem }),
    });

    if (r?.success) {
        showToast('success','Saved','Student profile updated.');
        closeModal('editStudentModal');
        loadStudentsView();  // refresh table
    } else {
        showToast('error','Error', r?.message || 'Update failed.');
    }
}

init();
</script>
</body>
</html>
