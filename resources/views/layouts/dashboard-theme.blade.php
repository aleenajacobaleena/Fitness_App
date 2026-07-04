<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern Admin Dashboard</title>
    <style>
        /* ═══════════════════════════════════════════════════════════════
           DESIGN SYSTEM - COLOR TOKENS
           ═══════════════════════════════════════════════════════════════ */
        :root {
            /* Primary Colors */
            --bg-primary: #0D0D0D;
            --bg-secondary: #1A1A1A;
            --bg-tertiary: #222222;
            --accent-red: #E53935;
            --accent-red-hover: #FF5252;
            --accent-red-dark: #C62828;
            
            /* Text Colors */
            --text-primary: #FFFFFF;
            --text-secondary: #B0B0B0;
            --text-tertiary: #808080;
            
            /* Borders & Dividers */
            --border-light: #2A2A2A;
            --border-dark: #161616;
            
            /* Status Colors */
            --status-success: #4CAF50;
            --status-warning: #FFA726;
            --status-error: #EF5350;
            --status-info: #29B6F6;
            
            /* Shadows */
            --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.3);
            --shadow-md: 0 4px 16px rgba(0, 0, 0, 0.4);
            --shadow-lg: 0 8px 32px rgba(0, 0, 0, 0.5);
            --shadow-red: 0 4px 16px rgba(229, 57, 53, 0.2);
            
            /* Transitions */
            --transition-fast: 150ms ease-in-out;
            --transition-base: 250ms ease-in-out;
            --transition-slow: 350ms ease-in-out;
        }

        /* ═══════════════════════════════════════════════════════════════
           RESET & BASE STYLES
           ═══════════════════════════════════════════════════════════════ */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            width: 100%;
            height: 100%;
            background: var(--bg-primary);
            color: var(--text-primary);
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            font-size: 14px;
            line-height: 1.6;
            overflow: hidden;
        }

        /* ═══════════════════════════════════════════════════════════════
           LAYOUT STRUCTURE
           ═══════════════════════════════════════════════════════════════ */
        .dashboard-layout {
            display: flex;
            height: 100vh;
            gap: 0;
        }

        /* ═══════════════════════════════════════════════════════════════
           LEFT SIDEBAR
           ═══════════════════════════════════════════════════════════════ */
        .sidebar {
            width: 260px;
            background: var(--bg-secondary);
            border-right: 1px solid var(--border-light);
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            flex-shrink: 0;
            box-shadow: inset -1px 0 0 var(--border-dark);
        }

        /* Logo Section */
        .sidebar-logo {
            padding: 24px 20px;
            border-bottom: 1px solid var(--border-light);
            display: flex;
            align-items: center;
            gap: 12px;
            background: linear-gradient(135deg, rgba(229, 57, 53, 0.1) 0%, transparent 100%);
        }

        .sidebar-logo-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--accent-red) 0%, var(--accent-red-hover) 100%);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 18px;
            color: white;
        }

        .sidebar-logo-text {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .sidebar-logo-text h2 {
            font-size: 14px;
            font-weight: 700;
            color: var(--text-primary);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .sidebar-logo-text p {
            font-size: 11px;
            color: var(--text-tertiary);
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        /* Navigation Menu */
        .sidebar-nav {
            flex: 1;
            padding: 16px 8px;
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: var(--border-light) transparent;
        }

        .nav-section {
            margin-bottom: 20px;
        }

        .nav-section-title {
            font-size: 10px;
            font-weight: 700;
            color: var(--text-tertiary);
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 12px 16px 8px;
            margin-bottom: 4px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            margin: 2px 0;
            color: var(--text-secondary);
            text-decoration: none;
            border-radius: 8px;
            transition: all var(--transition-fast);
            position: relative;
            font-size: 13px;
            font-weight: 500;
        }

        .nav-item:hover {
            color: var(--text-primary);
            background: rgba(229, 57, 53, 0.1);
            transform: translateX(4px);
        }

        .nav-item.active {
            color: var(--text-primary);
            background: linear-gradient(90deg, var(--accent-red) 0%, rgba(229, 57, 53, 0.3) 100%);
            border-left: 3px solid var(--accent-red);
            padding-left: 13px;
        }

        .nav-item-icon {
            font-size: 16px;
            width: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .nav-item-badge {
            margin-left: auto;
            background: var(--accent-red);
            color: white;
            font-size: 10px;
            font-weight: 700;
            padding: 2px 6px;
            border-radius: 10px;
            min-width: 20px;
            text-align: center;
        }

        /* Sidebar Footer */
        .sidebar-footer {
            padding: 16px 8px;
            border-top: 1px solid var(--border-light);
            margin-top: auto;
        }

        /* ═══════════════════════════════════════════════════════════════
           TOP NAVBAR
           ═══════════════════════════════════════════════════════════════ */
        .navbar {
            height: 70px;
            background: var(--bg-secondary);
            border-bottom: 1px solid var(--border-light);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            flex-shrink: 0;
            box-shadow: inset 0 -1px 0 var(--border-dark);
        }

        .navbar-left {
            display: flex;
            align-items: center;
            gap: 20px;
            flex: 1;
        }

        .search-box {
            display: flex;
            align-items: center;
            gap: 8px;
            background: var(--bg-tertiary);
            border: 1px solid var(--border-light);
            border-radius: 8px;
            padding: 8px 12px;
            width: 280px;
            transition: all var(--transition-fast);
        }

        .search-box:focus-within {
            border-color: var(--accent-red);
            background: var(--bg-tertiary);
            box-shadow: 0 0 0 3px rgba(229, 57, 53, 0.15);
        }

        .search-box input {
            background: transparent;
            border: none;
            color: var(--text-primary);
            font-size: 13px;
            flex: 1;
            outline: none;
            width: 100%;
        }

        .search-box input::placeholder {
            color: var(--text-tertiary);
        }

        .search-icon {
            color: var(--text-tertiary);
            font-size: 16px;
        }

        .navbar-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .navbar-icon-btn {
            width: 40px;
            height: 40px;
            background: var(--bg-tertiary);
            border: 1px solid var(--border-light);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-secondary);
            cursor: pointer;
            font-size: 16px;
            transition: all var(--transition-fast);
            position: relative;
        }

        .navbar-icon-btn:hover {
            background: rgba(229, 57, 53, 0.1);
            border-color: var(--accent-red);
            color: var(--accent-red);
        }

        .navbar-notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--accent-red);
            color: white;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            font-weight: 700;
            border: 2px solid var(--bg-secondary);
        }

        .profile-section {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 12px;
            border-radius: 8px;
            cursor: pointer;
            transition: all var(--transition-fast);
        }

        .profile-section:hover {
            background: var(--bg-tertiary);
        }

        .profile-avatar {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: linear-gradient(135deg, var(--accent-red) 0%, var(--accent-red-hover) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 14px;
        }

        .profile-info {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .profile-name {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-primary);
        }

        .profile-role {
            font-size: 11px;
            color: var(--text-tertiary);
        }

        /* ═══════════════════════════════════════════════════════════════
           MAIN CONTENT AREA
           ═══════════════════════════════════════════════════════════════ */
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .content-wrapper {
            flex: 1;
            padding: 28px;
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: var(--border-light) transparent;
        }

        /* Page Header */
        .page-header {
            margin-bottom: 28px;
        }

        .page-title {
            font-size: 28px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 8px;
            text-transform: capitalize;
        }

        .page-description {
            font-size: 13px;
            color: var(--text-secondary);
        }

        /* Grid System */
        .grid {
            display: grid;
            gap: 20px;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        }

        .grid-2 {
            grid-template-columns: repeat(2, 1fr);
        }

        .grid-3 {
            grid-template-columns: repeat(3, 1fr);
        }

        .grid-4 {
            grid-template-columns: repeat(4, 1fr);
        }

        @media (max-width: 1400px) {
            .grid-4 { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 768px) {
            .grid-2, .grid-3, .grid-4 { grid-template-columns: 1fr; }
        }

        /* ═══════════════════════════════════════════════════════════════
           CARD COMPONENT
           ═══════════════════════════════════════════════════════════════ */
        .card {
            background: var(--bg-tertiary);
            border: 1px solid var(--border-light);
            border-radius: 12px;
            padding: 20px;
            transition: all var(--transition-base);
            position: relative;
            overflow: hidden;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--accent-red) 0%, transparent 100%);
            opacity: 0;
            transition: opacity var(--transition-base);
        }

        .card:hover {
            border-color: var(--accent-red);
            box-shadow: var(--shadow-red);
            transform: translateY(-2px);
        }

        .card:hover::before {
            opacity: 1;
        }

        .card-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 16px;
            gap: 12px;
        }

        .card-title {
            font-size: 15px;
            font-weight: 600;
            color: var(--text-primary);
        }

        .card-subtitle {
            font-size: 12px;
            color: var(--text-secondary);
            margin-top: 4px;
        }

        .card-menu {
            background: none;
            border: none;
            color: var(--text-tertiary);
            cursor: pointer;
            font-size: 18px;
            transition: color var(--transition-fast);
        }

        .card-menu:hover {
            color: var(--accent-red);
        }

        .card-content {
            color: var(--text-secondary);
            font-size: 13px;
            line-height: 1.6;
        }

        /* ═══════════════════════════════════════════════════════════════
           STAT CARD
           ═══════════════════════════════════════════════════════════════ */
        .stat-card {
            position: relative;
            overflow: hidden;
        }

        .stat-card-icon {
            position: absolute;
            top: -20px;
            right: -20px;
            font-size: 60px;
            opacity: 0.1;
        }

        .stat-card-value {
            font-size: 32px;
            font-weight: 700;
            color: var(--text-primary);
            margin: 0 0 8px 0;
        }

        .stat-card-label {
            font-size: 12px;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 12px;
        }

        .stat-card-change {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 12px;
            font-weight: 600;
            padding: 4px 8px;
            border-radius: 6px;
            background: rgba(76, 175, 80, 0.15);
            color: var(--status-success);
        }

        .stat-card-change.negative {
            background: rgba(239, 83, 80, 0.15);
            color: var(--status-error);
        }

        /* ═══════════════════════════════════════════════════════════════
           TABLE COMPONENT
           ═══════════════════════════════════════════════════════════════ */
        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        thead {
            background: rgba(0, 0, 0, 0.2);
        }

        th {
            padding: 12px 16px;
            text-align: left;
            font-weight: 600;
            color: var(--text-secondary);
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.5px;
            border-bottom: 1px solid var(--border-light);
        }

        td {
            padding: 14px 16px;
            border-bottom: 1px solid var(--border-light);
            color: var(--text-primary);
        }

        tbody tr {
            transition: background-color var(--transition-fast);
        }

        tbody tr:hover {
            background: rgba(229, 57, 53, 0.05);
        }

        /* ═══════════════════════════════════════════════════════════════
           BUTTON STYLES
           ═══════════════════════════════════════════════════════════════ */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all var(--transition-fast);
            text-decoration: none;
            white-space: nowrap;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent-red) 0%, var(--accent-red-hover) 100%);
            color: white;
            box-shadow: var(--shadow-red);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(229, 57, 53, 0.35);
        }

        .btn-secondary {
            background: var(--bg-tertiary);
            color: var(--text-primary);
            border: 1px solid var(--border-light);
        }

        .btn-secondary:hover {
            background: rgba(229, 57, 53, 0.1);
            border-color: var(--accent-red);
            color: var(--accent-red);
        }

        .btn-ghost {
            background: transparent;
            color: var(--text-secondary);
            border: 1px solid transparent;
        }

        .btn-ghost:hover {
            background: transparent;
            color: var(--accent-red);
            border-color: var(--accent-red);
        }

        /* ═══════════════════════════════════════════════════════════════
           BADGE COMPONENT
           ═══════════════════════════════════════════════════════════════ */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            width: fit-content;
        }

        .badge-success {
            background: rgba(76, 175, 80, 0.15);
            color: var(--status-success);
        }

        .badge-warning {
            background: rgba(255, 167, 38, 0.15);
            color: var(--status-warning);
        }

        .badge-error {
            background: rgba(239, 83, 80, 0.15);
            color: var(--status-error);
        }

        .badge-info {
            background: rgba(41, 182, 246, 0.15);
            color: var(--status-info);
        }

        /* ═══════════════════════════════════════════════════════════════
           SCROLLBAR STYLING
           ═══════════════════════════════════════════════════════════════ */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--border-light);
            border-radius: 3px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--accent-red);
        }

        /* ═══════════════════════════════════════════════════════════════
           RESPONSIVE DESIGN
           ═══════════════════════════════════════════════════════════════ */
        @media (max-width: 768px) {
            .sidebar {
                width: 80px;
            }

            .sidebar-logo-text,
            .nav-item:not(.nav-item-icon),
            .sidebar-footer {
                display: none;
            }

            .nav-item {
                justify-content: center;
            }

            .navbar {
                padding: 0 16px;
            }

            .content-wrapper {
                padding: 16px;
            }

            .page-title {
                font-size: 20px;
            }
        }
    <link rel="stylesheet" href="{{ asset('resources/css/dashboard-theme.css') }}">
</head>
<body>
    <div class="dashboard-layout">
        <!-- LEFT SIDEBAR -->
        <aside class="sidebar">
            <!-- Logo -->
            <div class="sidebar-logo">
                <div class="sidebar-logo-icon">💪</div>
                <div class="sidebar-logo-text">
                    <h2>Admin</h2>
                    <p>Panel</p>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="sidebar-nav">
                <div class="nav-section">
                    <div class="nav-section-title">Main</div>
                    <a href="#" class="nav-item active">
                        <span class="nav-item-icon">📊</span>
                        <span>Dashboard</span>
                    </a>
                    <a href="#" class="nav-item">
                        <span class="nav-item-icon">👥</span>
                        <span>Users</span>
                    </a>
                    <a href="#" class="nav-item">
                        <span class="nav-item-icon">📊</span>
                        <span>Analytics</span>
                    </a>
                </div>

                <div class="nav-section">
                    <div class="nav-section-title">Management</div>
                    <a href="#" class="nav-item">
                        <span class="nav-item-icon">💳</span>
                        <span>Payments</span>
                    </a>
                    <a href="#" class="nav-item">
                        <span class="nav-item-icon">📦</span>
                        <span>Products</span>
                        <span class="nav-item-badge">12</span>
                    </a>
                    <a href="#" class="nav-item">
                        <span class="nav-item-icon">📋</span>
                        <span>Orders</span>
                        <span class="nav-item-badge">5</span>
                    </a>
                </div>

                <div class="nav-section">
                    <div class="nav-section-title">Settings</div>
                    <a href="#" class="nav-item">
                        <span class="nav-item-icon">⚙️</span>
                        <span>Configuration</span>
                    </a>
                    <a href="#" class="nav-item">
                        <span class="nav-item-icon">🔒</span>
                        <span>Security</span>
                    </a>
                </div>
            </nav>

            <!-- Footer -->
            <div class="sidebar-footer">
                <a href="#" class="nav-item">
                    <span class="nav-item-icon">❓</span>
                    <span>Help</span>
                </a>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <div class="main-content">
            <!-- TOP NAVBAR -->
            <nav class="navbar">
                <div class="navbar-left">
                    <div class="search-box">
                        <span class="search-icon">🔍</span>
                        <input type="text" placeholder="Search anything...">
                    </div>
                </div>

                <div class="navbar-right">
                    <button class="navbar-icon-btn">
                        🔔
                        <span class="navbar-notification-badge">3</span>
                    </button>
                    <button class="navbar-icon-btn">⚙️</button>
                    
                    <div class="profile-section">
                        <div class="profile-avatar">AJ</div>
                        <div class="profile-info">
                            <div class="profile-name">Admin User</div>
                            <div class="profile-role">Administrator</div>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- CONTENT AREA -->
            <div class="content-wrapper">
                <!-- Page Header -->
                <div class="page-header">
                    <h1 class="page-title">Dashboard</h1>
                    <p class="page-description">Welcome back! Here's what's happening with your business today.</p>
                </div>

                <!-- Stats Grid -->
                <div class="grid grid-4">
                    <div class="card stat-card">
                        <div class="stat-card-icon">📈</div>
                        <div class="stat-card-label">Total Revenue</div>
                        <div class="stat-card-value">$24,580</div>
                        <div class="stat-card-change">
                            <span>↑</span> 12% from last month
                        </div>
                    </div>

                    <div class="card stat-card">
                        <div class="stat-card-icon">👥</div>
                        <div class="stat-card-label">Total Users</div>
                        <div class="stat-card-value">3,240</div>
                        <div class="stat-card-change">
                            <span>↑</span> 8% from last month
                        </div>
                    </div>

                    <div class="card stat-card">
                        <div class="stat-card-icon">📦</div>
                        <div class="stat-card-label">Orders</div>
                        <div class="stat-card-value">1,426</div>
                        <div class="stat-card-change negative">
                            <span>↓</span> 3% from last month
                        </div>
                    </div>

                    <div class="card stat-card">
                        <div class="stat-card-icon">⭐</div>
                        <div class="stat-card-label">Avg Rating</div>
                        <div class="stat-card-value">4.8</div>
                        <div class="stat-card-change">
                            <span>↑</span> 0.2 from last month
                        </div>
                    </div>
                </div>

                <!-- Content Grid -->
                <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px; margin-top: 28px;">
                    <!-- Main Content Card -->
                    <div class="card">
                        <div class="card-header">
                            <div>
                                <div class="card-title">Recent Orders</div>
                                <div class="card-subtitle">Latest transactions from your customers</div>
                            </div>
                            <button class="card-menu">⋮</button>
                        </div>

                        <div class="table-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Customer</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>#ORD-001</td>
                                        <td>John Doe</td>
                                        <td>$1,240</td>
                                        <td><span class="badge badge-success">✓ Completed</span></td>
                                        <td>Apr 28, 2024</td>
                                    </tr>
                                    <tr>
                                        <td>#ORD-002</td>
                                        <td>Jane Smith</td>
                                        <td>$856</td>
                                        <td><span class="badge badge-warning">⏱ Pending</span></td>
                                        <td>Apr 27, 2024</td>
                                    </tr>
                                    <tr>
                                        <td>#ORD-003</td>
                                        <td>Mike Johnson</td>
                                        <td>$2,150</td>
                                        <td><span class="badge badge-success">✓ Completed</span></td>
                                        <td>Apr 26, 2024</td>
                                    </tr>
                                    <tr>
                                        <td>#ORD-004</td>
                                        <td>Sarah Brown</td>
                                        <td>$445</td>
                                        <td><span class="badge badge-error">✕ Cancelled</span></td>
                                        <td>Apr 25, 2024</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div style="padding-top: 16px; border-top: 1px solid var(--border-light); display: flex; gap: 8px;">
                            <button class="btn btn-secondary">View All Orders</button>
                        </div>
                    </div>

                    <!-- Sidebar Card -->
                    <div class="card">
                        <div class="card-header">
                            <div>
                                <div class="card-title">Quick Actions</div>
                                <div class="card-subtitle">Common tasks</div>
                            </div>
                        </div>

                        <div style="display: flex; flex-direction: column; gap: 10px;">
                            <button class="btn btn-primary" style="justify-content: center;">
                                <span>➕</span> New Order
                            </button>
                            <button class="btn btn-secondary" style="justify-content: center;">
                                <span>👤</span> Add User
                            </button>
                            <button class="btn btn-secondary" style="justify-content: center;">
                                <span>📊</span> View Reports
                            </button>
                            <button class="btn btn-ghost" style="justify-content: center;">
                                <span>⚙️</span> Settings
                            </button>
                        </div>

                        <div style="margin-top: 20px; padding: 16px; background: rgba(229, 57, 53, 0.1); border-radius: 8px; border: 1px solid rgba(229, 57, 53, 0.2);">
                            <div style="font-size: 12px; color: var(--accent-red); font-weight: 600; margin-bottom: 4px;">⚠️ System Alert</div>
                            <div style="font-size: 12px; color: var(--text-secondary);">Scheduled maintenance on Apr 30 from 2-4 AM UTC.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
