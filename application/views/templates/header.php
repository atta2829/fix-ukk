<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title . ' - ' : '' ?> My Perpustakaan</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #2563eb;
            --secondary-color: #1e40af;
            --accent-color: #3b82f6;
            --dark-color: #0f172a;
            --light-color: #f8fafc;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --border-color: #e2e8f0;
            --text-color: #334155;
            --text-muted: #64748b;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: var(--light-color);
            color: var(--text-color);
            min-height: 100vh;
        }

        .wrapper {
            display: flex;
            width: 100%;
            align-items: stretch;
        }

        .main-content {
            flex: 1;
            padding: 40px;
            background: transparent;
            min-height: 100vh;
            width: 100%;
            position: relative;
            z-index: 1;
        }

        .card {
            background: white;
            border: 1px solid var(--border-color);
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            transition: all 0.2s ease;
        }

        .card:hover {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.08), 0 4px 6px -2px rgba(0, 0, 0, 0.04);
        }

        .card-header {
            background: white;
            color: var(--dark-color);
            border-bottom: 1px solid var(--border-color);
            border-radius: 16px 16px 0 0 !important;
            padding: 24px;
            font-weight: 600;
            font-size: 1.1rem;
        }

        .btn {
            border-radius: 8px;
            padding: 10px 20px;
            font-weight: 500;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-primary {
            background: var(--primary-color);
            border: none;
            color: white;
        }

        .btn-primary:hover {
            background: var(--secondary-color);
            transform: translateY(-1px);
        }

        .btn-success { background: var(--success-color); border: none; color: white; }
        .btn-success:hover { background: #059669; transform: translateY(-1px); color: white;}
        .btn-danger { background: var(--danger-color); border: none; color: white; }
        .btn-danger:hover { background: #dc2626; transform: translateY(-1px); color: white;}
        .btn-warning { background: var(--warning-color); border: none; color: white; }
        .btn-warning:hover { background: #d97706; transform: translateY(-1px); color: white;}
        .btn-info { background: #0ea5e9; border: none; color: white; }
        .btn-info:hover { background: #0284c7; transform: translateY(-1px); color: white;}

        .table {
            border-collapse: separate;
            border-spacing: 0;
            width: 100%;
            margin-bottom: 0;
        }

        .table thead {
            background: transparent;
        }

        .table thead th {
            background: #f8fafc;
            color: var(--text-muted);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            padding: 16px 24px;
            border-bottom: 1px solid var(--border-color);
            border-top: none;
        }

        .table tbody td {
            padding: 16px 24px;
            vertical-align: middle;
            color: var(--text-color);
            border-top: none;
            border-bottom: 1px solid var(--border-color);
        }

        .table tbody tr:last-child td {
            border-bottom: none;
        }

        .table tbody tr {
            transition: background 0.2s ease;
        }

        .table tbody tr:hover {
            background: #f8fafc;
        }

        .form-control, .form-select {
            border-radius: 8px;
            padding: 12px 16px;
            border: 1px solid var(--border-color);
            color: var(--text-color);
            transition: all 0.2s ease;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            font-size: 0.95rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
            outline: none;
            background: white;
        }

        .form-label {
            font-weight: 500;
            color: var(--dark-color);
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .badge {
            padding: 6px 12px;
            border-radius: 9999px;
            font-weight: 500;
            font-size: 0.75rem;
        }

        .alert {
            border: 1px solid transparent;
            border-radius: 12px;
            padding: 16px 20px;
        }
        
        .alert-success { background-color: #ecfdf5; color: #065f46; border-color: #a7f3d0; }
        .alert-danger { background-color: #fef2f2; color: #991b1b; border-color: #fecaca; }

        .page-header {
            margin-bottom: 32px;
        }

        .page-header h2 {
            color: var(--dark-color);
            font-weight: 700;
            font-size: 1.75rem;
            letter-spacing: -0.025em;
        }

        .stat-card {
            background: white;
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.08);
        }

        .stat-card .icon {
            width: 56px;
            height: 56px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-right: 20px;
            background: rgba(37, 99, 235, 0.1);
            color: var(--primary-color);
        }
        
        .stat-card.success .icon { background: rgba(16, 185, 129, 0.1); color: var(--success-color); }
        .stat-card.warning .icon { background: rgba(245, 158, 11, 0.1); color: var(--warning-color); }
        .stat-card.danger .icon { background: rgba(239, 68, 68, 0.1); color: var(--danger-color); }

        .stat-card .stat-content {
            flex: 1;
        }

        .stat-card .value {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 4px;
            line-height: 1.2;
        }

        .stat-card .label {
            color: var(--text-muted);
            font-size: 0.875rem;
            font-weight: 500;
        }

        @media (max-width: 992px) {
            .main-content {
                margin-left: 0;
                width: 100%;
                padding: 20px;
            }
        }

        /* Modal Backdrop Blur */
        .modal-backdrop {
            backdrop-filter: blur(10px);
            background-color: rgba(0, 0, 0, 0.6);
        }

        /* Dark Mode Preferences */
        @keyframes neonGlowWalk {
            0% { box-shadow: 0 0 5px rgba(0, 255, 255, 0.4), inset 0 0 5px rgba(0, 255, 255, 0.2); border-color: rgba(0, 255, 255, 0.5); }
            33% { box-shadow: 0 0 15px rgba(255, 0, 255, 0.4), inset 0 0 5px rgba(255, 0, 255, 0.2); border-color: rgba(255, 0, 255, 0.5); }
            66% { box-shadow: 0 0 15px rgba(0, 255, 0, 0.4), inset 0 0 5px rgba(0, 255, 0, 0.2); border-color: rgba(0, 255, 0, 0.5); }
            100% { box-shadow: 0 0 5px rgba(0, 255, 255, 0.4), inset 0 0 5px rgba(0, 255, 255, 0.2); border-color: rgba(0, 255, 255, 0.5); }
        }

        [data-theme="dark"] body {
            --light-color: #0f172a;
            --dark-color: #f8fafc;
            --text-color: #e2e8f0;
            --text-muted: #94a3b8;
            --border-color: #334155;
            background-color: var(--light-color);
            color: var(--text-color);
        }
        
        [data-theme="dark"] .card {
            background-color: #1e293b;
            color: var(--text-color);
            border-color: transparent !important;
            position: relative;
            overflow: hidden;
            z-index: 1; /* Create stacking context */
        }
        
        /* Premium Neon Border Radar Sweep */
        [data-theme="dark"] .card::before {
            content: '';
            position: absolute;
            top: -50%; left: -50%; width: 200%; height: 200%;
            background: conic-gradient(from 0deg, transparent 65%, rgba(0, 255, 255, 0.8) 100%);
            animation: rotateNeon 3s linear infinite;
            z-index: -2;
            pointer-events: none;
            opacity: 0.8;
        }
        
        [data-theme="dark"] .card::after {
            content: '';
            position: absolute;
            inset: 2px; /* Lebar border neon */
            background-color: #1e293b; /* Warna selaras dengan .card */
            border-radius: inherit; /* Ikuti lengkungan card asli */
            z-index: -1;
            pointer-events: none;
        }

        @keyframes rotateNeon {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        [data-theme="dark"] .card > * {
            position: relative;
            z-index: 1;
        }
        
        [data-theme="dark"] .card-header {
            background-color: #1e293b;
            color: var(--dark-color);
            border-bottom-color: var(--border-color);
        }
        
        /* Tema Gelap Sidebar */
        [data-theme="dark"] .sidebar {
            background-color: #1e293b !important;
            border-right-color: var(--border-color) !important;
        }
        [data-theme="dark"] .sidebar .nav-link { color: var(--text-color); }
        [data-theme="dark"] .sidebar .nav-link:hover { background-color: rgba(255,255,255,0.05); }
        [data-theme="dark"] .sidebar .nav-link.active {
            background-color: rgba(37, 99, 235, 0.15) !important;
            color: #60a5fa !important;
        }
        [data-theme="dark"] .sidebar .nav-link.active i { color: #60a5fa !important; }
        [data-theme="dark"] .sidebar .text-muted { color: var(--text-muted) !important; }
        [data-theme="dark"] .sidebar .text-dark { color: var(--dark-color) !important; }

        /* Sidebar Profile Card Styles (Light & Dark) */
        .profile-card-sidebar { background: #f8fafc; border: 1px solid #e2e8f0; }
        .profile-name-sidebar { color: #0f172a; }
        .profile-badge-sidebar { background-color: #dbeafe; color: #1e40af; }
        .profile-badge-siswa { background-color: #ecfdf5; color: #065f46; }

        [data-theme="dark"] .profile-card-sidebar { background: #0f172a; border-color: rgba(0,255,255,0.2) !important; box-shadow: 0 0 10px rgba(0,255,255,0.05); }
        [data-theme="dark"] .profile-name-sidebar { color: #f8fafc !important; }
        [data-theme="dark"] .profile-badge-sidebar { background-color: rgba(37,99,235,0.2); color: #60a5fa; border: 1px solid #3b82f6; }
        [data-theme="dark"] .profile-badge-siswa { background-color: rgba(16,185,129,0.2); color: #34d399; border: 1px solid #10b981; }

        /* Tema Gelap Tabel */
        [data-theme="dark"] .table { 
            --bs-table-bg: transparent !important;
            --bs-table-striped-bg: transparent !important;
            background-color: transparent !important; 
            color: var(--text-color) !important; 
        }
        [data-theme="dark"] .table *,
        [data-theme="dark"] .table tbody td {
            background-color: transparent !important;
            color: var(--text-color) !important;
        }
        [data-theme="dark"] .text-dark,
        [data-theme="dark"] strong, 
        [data-theme="dark"] h1, [data-theme="dark"] h2, [data-theme="dark"] h3, [data-theme="dark"] h4, [data-theme="dark"] h5, [data-theme="dark"] h6 { 
            color: var(--dark-color) !important; 
        }
        [data-theme="dark"] .text-muted { 
            color: var(--text-muted) !important; 
        }
        
        [data-theme="dark"] .table thead th { 
            background-color: #0f172a !important; 
            color: var(--text-muted) !important; 
            border-bottom-color: rgba(0, 255, 255, 0.3) !important; /* Neon border for header */
            font-weight: 700;
        }
        [data-theme="dark"] .table tbody td { border-bottom-color: var(--border-color); }
        [data-theme="dark"] .table tbody tr { transition: all 0.3s ease; }
        [data-theme="dark"] .table tbody tr:hover { 
            background-color: rgba(0, 255, 255, 0.05); 
            box-shadow: inset 0 0 10px rgba(0, 255, 255, 0.2); 
        }
        [data-theme="dark"] .table tbody tr:hover * { color: #fff !important; }
        
        /* Dark Mode Buttons (Neon Outlines) */
        [data-theme="dark"] .btn-primary { background: transparent; border: 1px solid #3b82f6; color: #60a5fa; box-shadow: 0 0 10px rgba(59, 130, 246, 0.2); }
        [data-theme="dark"] .btn-primary:hover { background: #3b82f6; color: white; box-shadow: 0 0 15px rgba(59, 130, 246, 0.5); }
        [data-theme="dark"] .btn-success { background: transparent; border: 1px solid #10b981; color: #34d399; box-shadow: 0 0 10px rgba(16, 185, 129, 0.2); }
        [data-theme="dark"] .btn-success:hover { background: #10b981; color: white; box-shadow: 0 0 15px rgba(16, 185, 129, 0.5); }
        [data-theme="dark"] .btn-warning { background: transparent; border: 1px solid #f59e0b; color: #fbbf24; box-shadow: 0 0 10px rgba(245, 158, 11, 0.2); }
        [data-theme="dark"] .btn-warning:hover { background: #f59e0b; color: white; box-shadow: 0 0 15px rgba(245, 158, 11, 0.5); }
        [data-theme="dark"] .btn-info { background: transparent; border: 1px solid #0ea5e9; color: #38bdf8; box-shadow: 0 0 10px rgba(14, 165, 233, 0.2); }
        [data-theme="dark"] .btn-info:hover { background: #0ea5e9; color: white; box-shadow: 0 0 15px rgba(14, 165, 233, 0.5); }
        [data-theme="dark"] .btn-danger { background: transparent; border: 1px solid #ef4444; color: #f87171; box-shadow: 0 0 10px rgba(239, 68, 68, 0.2); }
        [data-theme="dark"] .btn-danger:hover { background: #ef4444; color: white; box-shadow: 0 0 15px rgba(239, 68, 68, 0.5); }
        
        
        /* Filter Box UI */
        .filter-box { background: rgba(59, 130, 246, 0.05); border: 1px dashed rgba(59, 130, 246, 0.3); border-radius: 15px; position: relative; overflow: hidden; }
        .filter-box::before { content: ''; position: absolute; top:0; left:0; width: 4px; height: 100%; background: #3b82f6; }
        [data-theme="dark"] .filter-box { background: rgba(0, 255, 255, 0.03); border-color: rgba(0, 255, 255, 0.2); }
        [data-theme="dark"] .filter-box::before { background: #0ff; box-shadow: 0 0 10px #0ff; }
        
        [data-theme="dark"] .btn-light { background-color: #334155; color: #f8fafc !important; border:none; }
        [data-theme="dark"] .form-control, [data-theme="dark"] .form-select, [data-theme="dark"] input, [data-theme="dark"] textarea { 
            background-color: #0f172a !important; 
            border-color: var(--border-color) !important; 
            color: #f8fafc !important; 
        }
        [data-theme="dark"] .form-control:focus, [data-theme="dark"] .form-select:focus { 
            border-color: #0ff !important; 
            box-shadow: 0 0 10px rgba(0, 255, 255, 0.2) !important; 
            color: #ffffff !important; 
            background-color: #0f172a !important;
        }
        [data-theme="dark"] .form-control::placeholder { color: #64748b !important; }
        
        [data-theme="dark"] .modal-content { background-color: #1e293b; color: var(--text-color); }
        [data-theme="dark"] .modal-header, [data-theme="dark"] .modal-footer { border-color: var(--border-color); }
        [data-theme="dark"] .stat-card { background-color: #1e293b; }
        [data-theme="dark"] .page-header h2 { color: var(--dark-color); }
        
        /* Fix visibility for generic elements in dark mode */
        [data-theme="dark"] .list-group-item { background-color: transparent; border-color: var(--border-color); color: var(--text-color); }
        [data-theme="dark"] .notif-clickable:hover { background-color: rgba(0, 255, 255, 0.05) !important; }
        [data-theme="dark"] .list-group { background-color: #1e293b; }
        [data-theme="dark"] .bg-light { background-color: #0f172a !important; color: #e2e8f0 !important; border: 1px solid var(--border-color); }
        [data-theme="dark"] .text-dark { color: #f8fafc !important; }
        [data-theme="dark"] .form-text { color: #94a3b8 !important; }
        
        [data-theme="dark"] .dropdown-menu { background-color: #1e293b; border-color: var(--border-color); box-shadow: 0 4px 6px rgba(0,0,0,0.3); }
        [data-theme="dark"] .dropdown-item { color: var(--text-color); }
        [data-theme="dark"] .dropdown-item:hover { background-color: rgba(0, 255, 255, 0.05); color: #fff; }
        [data-theme="dark"] .dropdown-divider { border-color: var(--border-color); }
        [data-theme="dark"] .dropdown-header { color: #94a3b8; }

        /* Unified Premium Modal Blur Effect */
        .modal-backdrop.show {
            opacity: 1 !important;
        }
        .modal-backdrop {
            backdrop-filter: blur(4px) saturate(120%);
            -webkit-backdrop-filter: blur(4px) saturate(120%);
            background-color: rgba(0, 0, 0, 0.4) !important;
        }
        [data-theme="dark"] .modal-backdrop {
            background-color: rgba(0, 0, 0, 0.6) !important;
        }
    </style>
    <script>
        <?php 
            // Ambil role secara aman, jika belum login biarkan kosong/guest
            $current_role = $this->session->userdata('role') ?? 'guest';
            $themeKey = ($current_role == 'admin') ? 'theme_admin' : 'theme_user';
        ?>
        const themeKey = '<?= $themeKey ?>';
        if (localStorage.getItem(themeKey) === 'dark') {
            document.documentElement.setAttribute('data-theme', 'dark');
        }
    </script>
</head>
<body>
