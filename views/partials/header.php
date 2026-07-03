<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="FitConnect - Gestion du réseau de salles de sport">
    <title><?= htmlspecialchars($pageTitle ?? 'FitConnect') ?> | FitConnect</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #CB2957;
            --primary-hover: #a81c43;
            --dark-color: #000000;
            --light-gray: rgba(0, 0, 0, 0.08);
            --bg-gray: #EEEEEE;
            --card-bg: rgba(255, 255, 255, 0.75);
            --text-color: #212529;
        }

        body { 
            background: linear-gradient(135deg, #EEEEEE 0%, #DDDDDD 100%);
            min-height: 100vh;
            color: var(--text-color);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
        }

        .navbar { 
            background-color: var(--dark-color) !important; 
            border-bottom: 2px solid var(--primary-color);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        }
        .navbar-dark .navbar-nav .nav-link.active {
            color: var(--primary-color) !important;
            font-weight: 600;
        }
        .navbar-dark .navbar-nav .nav-link:hover {
            color: var(--primary-color) !important;
        }
        .navbar-brand .logo-text { 
            font-weight: 700; 
            font-size: 1.3rem; 
        }

        .btn-primary, .btn-warning {
            background-color: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
            color: #ffffff !important;
            transition: all 0.2s ease-in-out;
            font-weight: 500;
            border-radius: 8px;
        }
        .btn-primary:hover, .btn-warning:hover {
            background-color: var(--primary-hover) !important;
            border-color: var(--primary-hover) !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(203, 41, 87, 0.35);
        }

        .btn-outline-primary {
            color: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
            border-radius: 8px;
        }
        .btn-outline-primary:hover {
            background-color: var(--primary-color) !important;
            color: #ffffff !important;
        }

        /* Glassmorphism Cards */
        .card { 
            border: 1px solid rgba(255, 255, 255, 0.4); 
            border-radius: 16px;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.05); 
            background-color: var(--card-bg) !important;
            backdrop-filter: blur(12px) saturate(180%);
            -webkit-backdrop-filter: blur(12px) saturate(180%);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .card-header { 
            background: rgba(255, 255, 255, 0.4) !important; 
            border-bottom: 1px solid rgba(0, 0, 0, 0.05); 
            font-weight: 600; 
            backdrop-filter: blur(12px);
        }

        /* Harmonize dashboard texts/icons with theme */
        .text-primary, .text-warning, .text-success, .text-info {
            color: var(--primary-color) !important;
        }

        /* Override Bootstrap blue/green/info badges to use our smooth palette */
        .bg-success {
            background-color: rgba(203, 41, 87, 0.15) !important;
            color: var(--primary-color) !important;
            border: 1px solid rgba(203, 41, 87, 0.3) !important;
            font-weight: 600;
        }

        .bg-primary {
            background-color: var(--dark-color) !important;
            color: #ffffff !important;
            border: 1px solid rgba(0, 0, 0, 0.15) !important;
            font-weight: 500;
        }

        .bg-info {
            background-color: rgba(203, 41, 87, 0.08) !important;
            color: var(--primary-color) !important;
            border: 1px solid rgba(203, 41, 87, 0.2) !important;
            font-weight: 500;
        }

        .stat-icon { 
            width: 52px; 
            height: 52px; 
            border-radius: 14px; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            font-size: 1.4rem; 
            background-color: rgba(203, 41, 87, 0.1) !important;
            color: var(--primary-color) !important;
            border: 1px solid rgba(203, 41, 87, 0.15);
        }
        
        .badge-mensuel { 
            background-color: rgba(203, 41, 87, 0.08) !important; 
            color: var(--primary-color) !important; 
            border: 1px solid rgba(203, 41, 87, 0.2);
            font-weight: 500;
        }
        .badge-trimestriel { 
            background-color: rgba(0, 0, 0, 0.05) !important; 
            color: var(--dark-color) !important; 
            border: 1px solid rgba(0, 0, 0, 0.15);
            font-weight: 500;
        }
        .badge-annuel { 
            background-color: rgba(203, 41, 87, 0.16) !important; 
            color: var(--primary-color) !important; 
            border: 1px solid rgba(203, 41, 87, 0.3);
            font-weight: 700;
        }
        .table th { 
            font-size: 0.85rem; 
            text-transform: uppercase; 
            letter-spacing: 0.05em; 
        }

        /* ── Panel cards ─────────────────────────── */
        .panel-card {
            border-radius: 18px !important;
            border: 1px solid rgba(255,255,255,.55) !important;
            background: rgba(255,255,255,.8) !important;
            backdrop-filter: blur(14px) saturate(160%) !important;
            -webkit-backdrop-filter: blur(14px) saturate(160%) !important;
            box-shadow: 0 4px 20px rgba(0,0,0,.04) !important;
        }
        .panel-card .card-header {
            background: rgba(255,255,255,.45) !important;
            border-bottom: 1px solid rgba(0,0,0,.05) !important;
            border-radius: 18px 18px 0 0 !important;
            padding: 1.1rem 1.5rem !important;
        }
        .panel-title { font-weight: 700; font-size: .95rem; color: #111; }

        /* ── Table ───────────────────────────────── */
        .dash-table {
            background: transparent !important;
        }
        .dash-table thead tr th {
            font-size: .72rem;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: #aaa;
            font-weight: 700;
            padding: 1rem 1.4rem;
            border-bottom: 1px solid rgba(0,0,0,.05);
            background: transparent;
        }
        .dash-table tbody tr td {
            padding: 1rem 1.4rem;
            border-bottom: 1px solid rgba(0,0,0,.03);
            vertical-align: middle;
        }
        .dash-table tbody tr:last-child td { border-bottom: none; }
        .dash-table tbody tr:hover td { background: rgba(203,41,87,.025); }

        .duration-badge {
            background: rgba(203,41,87,.08);
            color: #CB2957;
            border: 1px solid rgba(203,41,87,.18);
            font-size: .78rem;
            font-weight: 600;
            padding: .25rem .8rem;
            border-radius: 50px;
            display: inline-block;
        }
        .session-id {
            font-family: 'Courier New', monospace;
            font-size: .8rem;
            color: #aaa;
            font-weight: 600;
        }
    </style>
</head>
<body>
