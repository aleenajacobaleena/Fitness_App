<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>iron pulse - Admin Dashboard</title>
    <link rel="stylesheet" href="{{ asset('resources/css/dashboard-showcase.css') }}">
</head>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --bg-primary: #0D0D0D;
            --bg-secondary: #1A1A1A;
            --bg-tertiary: #222222;
            --bg-hover: #2A2A2A;
            --accent-red: #FF3B3B;
            --accent-red-dark: #E53935;
            --text-primary: #FFFFFF;
            --text-secondary: #B0B0B0;
            --text-tertiary: #808080;
            --border-color: #2B2B2B;
            --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.3);
            --shadow-md: 0 4px 16px rgba(0, 0, 0, 0.4);
            --shadow-lg: 0 8px 32px rgba(0, 0, 0, 0.5);
            --transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        html, body {
            width: 100%;
            height: 100%;
            background: var(--bg-primary);
            color: var(--text-primary);
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Oxygen', 'Ubuntu', 'Cantarell', sans-serif;
            line-height: 1.6;
        }

        .dashboard-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* ========== SIDEBAR ========== */
        .sidebar {
            width: 280px;
            background: linear-gradient(180deg, var(--bg-secondary) 0%, var(--bg-primary) 100%);
            border-right: 1px solid var(--border-color);
            padding: 24px 0;
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: var(--border-color);
            border-radius: 3px;
        }

        .sidebar::-webkit-scrollbar-thumb:hover {
            background: var(--accent-red-dark);
        }

        .sidebar-header {
            padding: 0 16px 24px;
            border-bottom: 1px solid var(--border-color);
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar-logo {
            font-size: 28px;
        }

        .sidebar-title {
            font-size: 18px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .sidebar-section {
            padding: 0 12px;
        }

        .sidebar-section-label {
            font-size: 11px;
            font-weight: 700;
            color: var(--accent-red);
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 12px 16px;
            margin-bottom: 4px;
        }

        .sidebar-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            margin: 4px 0;
            border-radius: 8px;
            color: var(--text-primary);
            text-decoration: none;
            transition: all var(--transition);
            border-left: 3px solid transparent;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
        }

        .sidebar-item:hover {
            background: rgba(255, 59, 59, 0.1);
            border-left-color: var(--accent-red);
        }

        .sidebar-item.active {
            background: rgba(255, 59, 59, 0.15);
            border-left-color: var(--accent-red);
            color: var(--accent-red);
        }

        .sidebar-item-icon {
            font-size: 18px;
            flex-shrink: 0;
        }

        .sidebar-footer {
            margin-top: auto;
            padding-top: 12px;
            border-top: 1px solid var(--border-color);
        }

        /* ========== MAIN CONTENT ========== */
        .main-content {
            margin-left: 280px;
            display: flex;
            flex-direction: column;
            width: calc(100% - 280px);
        }

        /* ========== HEADER ========== */
        .header {
            height: 70px;
            background: var(--bg-secondary);
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 32px;
            gap: 24px;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-search-wrapper {
            flex: 1;
            max-width: 500px;
        }

        .header-search {
            display: flex;
            align-items: center;
            background: var(--bg-tertiary);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 10px 14px;
            gap: 10px;
            transition: all var(--transition);
        }

        .header-search:focus-within {
            border-color: var(--accent-red);
            box-shadow: 0 0 0 3px rgba(255, 59, 59, 0.15);
        }

        .header-search input {
            background: transparent;
            border: none;
            color: var(--text-primary);
            font-size: 13px;
            flex: 1;
            outline: none;
            font-family: inherit;
        }

        .header-search input::placeholder {
            color: var(--text-tertiary);
        }

        .header-search-icon {
            color: var(--text-secondary);
            font-size: 16px;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .header-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent-red) 0%, var(--accent-red-dark) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            cursor: pointer;
            transition: all var(--transition);
            border: 2px solid var(--border-color);
        }

        .header-avatar:hover {
            border-color: var(--accent-red);
            box-shadow: 0 0 0 3px rgba(255, 59, 59, 0.2);
        }

        /* ========== DASHBOARD CONTENT ========== */
        .dashboard-content {
            padding: 32px;
            flex: 1;
            overflow-y: auto;
        }

        .dashboard-header {
            margin-bottom: 32px;
        }

        .dashboard-title {
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 8px;
            letter-spacing: -1px;
        }

        .dashboard-subtitle {
            color: var(--text-secondary);
            font-size: 14px;
        }

        /* ========== GRID LAYOUT ========== */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 32px;
        }

        .grid-4 {
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        }

        /* ========== STAT CARD ========== */
        .stat-card {
            background: linear-gradient(135deg, var(--bg-secondary) 0%, var(--bg-tertiary) 100%);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 24px;
            transition: all var(--transition);
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(255, 59, 59, 0.1) 0%, transparent 70%);
            border-radius: 50%;
            opacity: 0;
            transition: all var(--transition);
        }

        .stat-card:hover {
            border-color: var(--accent-red);
            transform: translateY(-4px);
            box-shadow: 0 12px 32px rgba(255, 59, 59, 0.15);
        }

        .stat-card:hover::before {
            opacity: 1;
        }

        .stat-card-icon {
            font-size: 32px;
            margin-bottom: 12px;
        }

        .stat-card-label {
            font-size: 12px;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }

        .stat-card-value {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .stat-card-change {
            font-size: 12px;
            color: var(--text-secondary);
        }

        .stat-card-change.positive {
            color: #10B981;
        }

        .stat-card-change.negative {
            color: #EF4444;
        }

        /* ========== SECTION ========== */
        .section {
            margin-bottom: 32px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }

        .section-title {
            font-size: 18px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        /* ========== TABLE ========== */
        .table-wrapper {
            background: var(--bg-secondary);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            overflow: hidden;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th {
            background: rgba(255, 59, 59, 0.08);
            padding: 14px 16px;
            text-align: left;
            font-size: 12px;
            font-weight: 700;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid var(--border-color);
        }

        .table td {
            padding: 14px 16px;
            border-bottom: 1px solid var(--border-color);
            font-size: 13px;
        }

        .table tr:last-child td {
            border-bottom: none;
        }

        .table tbody tr {
            transition: all var(--transition);
        }

        .table tbody tr:hover {
            background: rgba(255, 59, 59, 0.05);
        }

        /* ========== BUTTONS ========== */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 18px;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all var(--transition);
            text-decoration: none;
            font-family: inherit;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent-red) 0%, var(--accent-red-dark) 100%);
            color: white;
            box-shadow: 0 4px 16px rgba(255, 59, 59, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 24px rgba(255, 59, 59, 0.4);
        }

        .btn-secondary {
            background: var(--bg-tertiary);
            color: var(--text-primary);
            border: 1px solid var(--border-color);
        }

        .btn-secondary:hover {
            background: var(--bg-hover);
            border-color: var(--accent-red);
            color: var(--accent-red);
        }

        .btn-ghost {
            background: transparent;
            color: var(--text-secondary);
            border: 1px solid transparent;
        }

        .btn-ghost:hover {
            color: var(--accent-red);
            border-color: var(--accent-red);
        }

        /* ========== BADGE ========== */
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
        }

        .badge-success {
            background: rgba(16, 185, 129, 0.15);
            color: #10B981;
        }

        .badge-warning {
            background: rgba(245, 158, 11, 0.15);
            color: #F59E0B;
        }

        .badge-error {
            background: rgba(239, 68, 68, 0.15);
            color: #EF4444;
        }

        .badge-info {
            background: rgba(59, 130, 246, 0.15);
            color: #3B82F6;
        }

        /* ========== RESPONSIVE ========== */
        @media (max-width: 1024px) {
            .sidebar {
                width: 240px;
            }

            .main-content {
                margin-left: 240px;
                width: calc(100% - 240px);
            }

            .dashboard-content {
                padding: 24px;
            }

            .grid {
                grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
                gap: 16px;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                left: -280px;
                width: 280px;
                height: 100vh;
                z-index: 999;
                transition: left var(--transition);
                box-shadow: 2px 0 12px rgba(0, 0, 0, 0.5);
            }

            .sidebar.open {
                left: 0;
            }

            .main-content {
                margin-left: 0;
                width: 100%;
            }

            .header {
                padding: 0 16px;
            }

            .header-search-wrapper {
                max-width: 100%;
            }

            .dashboard-content {
                padding: 16px;
            }

            .grid {
                grid-template-columns: 1fr;
            }

            .dashboard-title {
                font-size: 22px;
            }
        }
    <link rel="stylesheet" href="{{ asset('resources/css/dashboard-showcase.css') }}">
</head>
<body>
    <div class="dashboard-wrapper">
        <!-- SIDEBAR -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <span class="sidebar-logo">⚡</span>
                <h1 class="sidebar-title">iron pulse</h1>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-item active">
                    <span class="sidebar-item-icon">📊</span>
                    <span>Dashboard</span>
                </div>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-section-label">👥 Management</div>
                <div class="sidebar-item">
                    <span class="sidebar-item-icon">👥</span>
                    <span>Users</span>
                </div>
                <div class="sidebar-item">
                    <span class="sidebar-item-icon">🏋️</span>
                    <span>Workouts</span>
                </div>
                <div class="sidebar-item">
                    <span class="sidebar-item-icon">💳</span>
                    <span>Payments</span>
                </div>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-section-label">💎 Plans</div>
                <div class="sidebar-item">
                    <span class="sidebar-item-icon">📋</span>
                    <span>Subscriptions</span>
                </div>
                <div class="sidebar-item">
                    <span class="sidebar-item-icon">🔄</span>
                    <span>Membership</span>
                </div>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-section-label">⚙️ Master Data</div>
                <div class="sidebar-item">
                    <span class="sidebar-item-icon">💪</span>
                    <span>Exercises</span>
                </div>
                <div class="sidebar-item">
                    <span class="sidebar-item-icon">🎯</span>
                    <span>Goals</span>
                </div>
                <div class="sidebar-item">
                    <span class="sidebar-item-icon">🏆</span>
                    <span>Coaches</span>
                </div>
            </div>

            <div class="sidebar-section sidebar-footer">
                <div class="sidebar-item">
                    <span class="sidebar-item-icon">⚙️</span>
                    <span>Settings</span>
                </div>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <div class="main-content">
            <!-- HEADER -->
            <header class="header">
                <div class="header-search-wrapper">
                    <div class="header-search">
                        <span class="header-search-icon">🔍</span>
                        <input type="text" placeholder="Search (Ctrl+/)" />
                    </div>
                </div>

                <div class="header-actions">
                    <div class="header-avatar">AD</div>
                </div>
            </header>

            <!-- DASHBOARD CONTENT -->
            <div class="dashboard-content">
                <!-- Page Header -->
                <div class="dashboard-header">
                    <h1 class="dashboard-title">Dashboard</h1>
                    <p class="dashboard-subtitle">Welcome back! Here's your fitness app overview.</p>
                </div>

                <!-- Stat Cards -->
                <div class="grid grid-4">
                    <div class="stat-card">
                        <div class="stat-card-icon">👥</div>
                        <div class="stat-card-label">Total Users</div>
                        <div class="stat-card-value">1,234</div>
                        <div class="stat-card-change positive">↑ 12% from last month</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-card-icon">💪</div>
                        <div class="stat-card-label">Active Workouts</div>
                        <div class="stat-card-value">567</div>
                        <div class="stat-card-change positive">↑ 8% from last week</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-card-icon">💳</div>
                        <div class="stat-card-label">Revenue</div>
                        <div class="stat-card-value">$45.2K</div>
                        <div class="stat-card-change positive">↑ 23% from last month</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-card-icon">🎯</div>
                        <div class="stat-card-label">Active Goals</div>
                        <div class="stat-card-value">892</div>
                        <div class="stat-card-change negative">↓ 3% from last week</div>
                    </div>
                </div>

                <!-- Recent Activities Section -->
                <div class="section">
                    <div class="section-header">
                        <h2 class="section-title">Recent Users</h2>
                        <button class="btn btn-secondary" style="font-size: 12px; padding: 8px 14px;">View All</button>
                    </div>

                    <div class="table-wrapper">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Status</th>
                                    <th>Joined</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td style="font-weight: 600;">John Doe</td>
                                    <td>john@example.com</td>
                                    <td><span class="badge badge-success">Active</span></td>
                                    <td>2 days ago</td>
                                    <td><button class="btn btn-ghost" style="font-size: 11px;">View</button></td>
                                </tr>
                                <tr>
                                    <td style="font-weight: 600;">Jane Smith</td>
                                    <td>jane@example.com</td>
                                    <td><span class="badge badge-success">Active</span></td>
                                    <td>5 days ago</td>
                                    <td><button class="btn btn-ghost" style="font-size: 11px;">View</button></td>
                                </tr>
                                <tr>
                                    <td style="font-weight: 600;">Mike Johnson</td>
                                    <td>mike@example.com</td>
                                    <td><span class="badge badge-warning">Pending</span></td>
                                    <td>1 week ago</td>
                                    <td><button class="btn btn-ghost" style="font-size: 11px;">View</button></td>
                                </tr>
                                <tr>
                                    <td style="font-weight: 600;">Sarah Williams</td>
                                    <td>sarah@example.com</td>
                                    <td><span class="badge badge-error">Inactive</span></td>
                                    <td>2 weeks ago</td>
                                    <td><button class="btn btn-ghost" style="font-size: 11px;">View</button></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="section">
                    <h2 class="section-title">Quick Actions</h2>
                    <div class="grid">
                        <button class="btn btn-primary" style="justify-content: center;">
                            <span>✨</span> Add New User
                        </button>
                        <button class="btn btn-secondary" style="justify-content: center;">
                            <span>📊</span> View Reports
                        </button>
                        <button class="btn btn-secondary" style="justify-content: center;">
                            <span>⚙️</span> System Settings
                        </button>
                        <button class="btn btn-secondary" style="justify-content: center;">
                            <span>📧</span> Send Newsletter
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
