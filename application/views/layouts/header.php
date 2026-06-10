<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title . ' — E-Library' : 'E-Library' ?></title>
    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --sidebar-w: 260px;
            --primary: #1a2744;
            --primary-light: #243460;
            --accent: #4a90d9;
            --bg: #f0f2f7;
            --card-shadow: 0 2px 12px rgba(0,0,0,.08);
        }
        * { font-family: 'Inter', sans-serif; }
        body { background: var(--bg); min-height: 100vh; }

        /* Sidebar */
        #sidebar {
            position: fixed; top: 0; left: 0;
            width: var(--sidebar-w); height: 100vh;
            background: var(--primary);
            display: flex; flex-direction: column;
            z-index: 1000; transition: .3s;
            overflow-y: auto;
        }
        #sidebar .brand {
            padding: 24px 20px 16px;
            border-bottom: 1px solid rgba(255,255,255,.1);
        }
        #sidebar .brand h5 {
            color: #fff; margin: 0; font-weight: 700; font-size: 1.15rem;
        }
        #sidebar .brand small { color: rgba(255,255,255,.5); font-size: .72rem; }
        #sidebar .nav-section {
            padding: 8px 12px 4px;
            font-size: .68rem; font-weight: 600;
            color: rgba(255,255,255,.35);
            text-transform: uppercase; letter-spacing: .08em;
        }
        #sidebar .nav-link {
            display: flex; align-items: center; gap: 10px;
            color: rgba(255,255,255,.75); padding: 9px 20px;
            border-radius: 8px; margin: 1px 8px;
            font-size: .875rem; font-weight: 500;
            transition: .2s; text-decoration: none;
        }
        #sidebar .nav-link:hover, #sidebar .nav-link.active {
            background: rgba(255,255,255,.12); color: #fff;
        }
        #sidebar .nav-link.active { background: rgba(74,144,217,.25) !important; color: #7db8ea !important; }
        #sidebar .nav-link i { font-size: 1rem; width: 20px; text-align: center; }
        #sidebar .sidebar-footer {
            margin-top: auto; padding: 16px;
            border-top: 1px solid rgba(255,255,255,.1);
        }
        #sidebar .user-info {
            display: flex; align-items: center; gap: 10px;
        }
        #sidebar .user-avatar {
            width: 36px; height: 36px; border-radius: 50%;
            background: #4a90d9; display: flex;
            align-items: center; justify-content: center;
            font-weight: 700; color: #fff; font-size: .9rem;
        }
        #sidebar .user-name { color: #fff; font-size: .82rem; font-weight: 600; }
        #sidebar .user-role {
            display: inline-block; font-size: .68rem;
            background: rgba(255,255,255,.15); color: rgba(255,255,255,.8);
            border-radius: 20px; padding: 1px 8px;
        }

        /* Main content */
        #main { margin-left: var(--sidebar-w); min-height: 100vh; }

        /* Topbar */
        #topbar {
            background: #fff; padding: 14px 28px;
            display: flex; align-items: center; justify-content: space-between;
            box-shadow: 0 1px 8px rgba(0,0,0,.06); position: sticky; top: 0; z-index: 100;
        }
        #topbar h6 { margin: 0; font-weight: 600; color: #2c3e50; font-size: 1rem; }
        #topbar .breadcrumb { margin: 0; font-size: .8rem; }

        /* Content area */
        #content { padding: 24px 28px; }

        /* Cards */
        .card { border: none; border-radius: 14px; box-shadow: var(--card-shadow); }
        .card-header {
            background: #fff; border-bottom: 1px solid #f0f0f0;
            border-radius: 14px 14px 0 0 !important;
            padding: 16px 20px;
        }
        .card-header h6 { margin: 0; font-weight: 600; font-size: .95rem; }

        /* Stat cards */
        .stat-card {
            background: #fff; border-radius: 14px;
            padding: 20px; box-shadow: var(--card-shadow);
            display: flex; align-items: center; gap: 16px;
        }
        .stat-card > div:last-child { flex: 1; text-align: center; }
        .stat-icon {
            width: 52px; height: 52px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem;
        }
        .stat-label { font-size: .78rem; color: #888; font-weight: 500; }
        .stat-value { font-size: 1.6rem; font-weight: 700; color: #2c3e50; line-height: 1.2; }

        /* Badges */
        .badge-dipinjam { background: #3498db22; color: #2980b9; }
        .badge-dikembalikan { background: #2ecc7122; color: #27ae60; }
        .badge-terlambat { background: #e74c3c22; color: #c0392b; }

        /* Table */
        .table thead th {
            background: #f8fafc; font-size: .8rem;
            font-weight: 600; color: #555; border-bottom: 2px solid #e8ecf0;
            padding: 12px 16px;
        }
        .table tbody td { padding: 11px 16px; vertical-align: middle; font-size: .875rem; }
        .table tbody tr:hover { background: #f8fafc; }

        /* Buttons */
        .btn { border-radius: 8px; font-weight: 500; font-size: .875rem; }
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: var(--primary-light); border-color: var(--primary-light); }

        /* Flash messages */
        .alert { border-radius: 10px; border: none; font-size: .875rem; }

        /* Forms */
        .form-control, .form-select {
            border-radius: 8px; font-size: .875rem;
            border-color: #dde3ec; padding: 9px 14px;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary); box-shadow: 0 0 0 3px rgba(30,58,95,.1);
        }
        .form-label { font-weight: 500; font-size: .875rem; color: #444; }

        /* Mobile toggle */
        .sidebar-toggle { display: none; }

        @media (max-width: 768px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.show { transform: translateX(0); }
            #main { margin-left: 0; }
            .sidebar-toggle { display: inline-flex; }
            #content { padding: 16px; }
        }
    </style>
</head>
<body>
