<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cortex App - Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #4361ee;
            --secondary: #3a0ca3;
            --accent: #4cc9f0;
            --light: #f8f9fa;
            --dark: #212529;
            --success: #4bb543;
            --warning: #ff9500;
            --danger: #e63946;
            --sidebar-width: 280px;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fb;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            color: #333;
        }
        
        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(to bottom, var(--primary), var(--secondary));
            color: white;
            height: 100vh;
            position: fixed;
            overflow-y: auto;
            transition: all 0.3s;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            display: flex;
            flex-direction: column;
        }
        
        .sidebar-header {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .logo {
            font-size: 24px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        
        .logo-icon {
            background: white;
            color: var(--primary);
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .search-container {
            padding: 15px 20px;
        }
        
        .search-box {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            padding: 8px 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .search-box input {
            background: transparent;
            border: none;
            color: white;
            width: 100%;
        }
        
        .search-box input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }
        
        .sidebar-menu {
            padding: 15px 0;
            flex: 1;
        }
        
        .menu-section {
            padding: 5px 20px;
            font-size: 12px;
            color: rgba(255, 255, 255, 0.6);
            margin-top: 15px;
        }
        
        .menu-item {
            padding: 12px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }
        
        .menu-item:hover, .menu-item.active {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border-left: 3px solid var(--accent);
        }
        
        .menu-item i {
            width: 20px;
            text-align: center;
        }
        
        .submenu {
            padding-left: 30px;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }
        
        .submenu.show {
            max-height: 500px;
        }
        
        .submenu-item {
            padding: 10px 15px;
            display: block;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s;
            font-size: 14px;
        }
        
        .submenu-item:hover {
            color: white;
        }
        
        .sidebar-footer {
            padding: 15px 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .logout-btn {
            display: flex;
            align-items: center;
            gap: 12px;
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            padding: 12px 20px;
            transition: all 0.3s;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.1);
        }
        
        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }
        
        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            padding: 20px;
            transition: all 0.3s;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 25px;
        }
        
        .page-title {
            font-size: 24px;
            font-weight: 700;
            color: var(--dark);
            margin: 0;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        
        /* Dashboard Cards */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .dashboard-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        }
        
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        
        .card-title {
            font-size: 18px;
            font-weight: 600;
            margin: 0;
        }
        
        .card-more {
            color: var(--primary);
            text-decoration: none;
            font-size: 14px;
        }
        
        /* System Status */
        .status-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .status-label {
            font-size: 14px;
            color: #6c757d;
        }
        
        .status-value {
            font-weight: 600;
        }
        
        .progress {
            height: 8px;
            margin-top: 5px;
        }
        
        /* Server Info */
        .info-item {
            margin-bottom: 12px;
        }
        
        .info-label {
            font-size: 12px;
            color: #6c757d;
            margin-bottom: 3px;
        }
        
        .info-value {
            font-size: 14px;
            font-weight: 500;
        }
        
        /* Offers Table */
        .offers-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .offers-table th, .offers-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        .offers-table th {
            background: #f8f9fa;
            font-weight: 600;
            color: #6c757d;
            font-size: 14px;
        }
        
        /* Responsive Design */
        @media (max-width: 992px) {
            .sidebar {
                margin-left: -280px;
            }
            
            .sidebar.active {
                margin-left: 0;
            }
            
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <div class="logo">
                <div class="logo-icon">
                    <i class="fas fa-brain"></i>
                </div>
                <span>Cortex App</span>
            </div>
        </div>
        
        <div class="search-container">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Search...">
            </div>
        </div>
        
        <div class="sidebar-menu">
            <div class="menu-section">ADMIN</div>
            <a href="#" class="menu-item">
                <i class="fas fa-cog"></i>
                <span>Administration</span>
            </a>
            
            <div class="menu-section">CAMPAIGNS</div>
            <a href="#" class="menu-item" onclick="toggleSubmenu('campaignsSubmenu')">
                <i class="fas fa-bullhorn"></i>
                <span>Campaigns</span>
                <i class="fas fa-chevron-down ms-auto"></i>
            </a>
            <div class="submenu" id="campaignsSubmenu">
                <a href="#" class="submenu-item">Subscribers</a>
                <a href="#" class="submenu-item">Deliverability</a>
                <a href="#" class="submenu-item">Networks & Offers</a>
                <a href="#" class="submenu-item">Media</a>
                <a href="#" class="submenu-item">Performance Reports</a>
                <a href="#" class="submenu-item">Apps & Tools</a>
                <a href="#" class="submenu-item">Settings</a>
                <a href="#" class="submenu-item">Automation</a>
                <a href="#" class="submenu-item">Security & Production</a>
            </div>
        </div>
        
        <!-- Logout button at the bottom of the sidebar -->
        <div class="sidebar-footer">
            <a href="#" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <div class="header">
            <h1 class="page-title">Cortex Dashboard</h1>
            <div class="user-info">
                <div class="user-avatar">A</div>
                <div>
                    <div>Admin User</div>
                    <div class="text-muted" style="font-size: 12px;">Administrator</div>
                </div>
            </div>
        </div>
        
        <!-- Dashboard Grid -->
        <div class="dashboard-grid">
            <!-- Active Delivery Servers Card -->
            <div class="dashboard-card">
                <div class="card-header">
                    <h3 class="card-title">Active Delivery Servers</h3>
                    <a href="#" class="card-more">More info</a>
                </div>
                <div class="card-body">
                    <p>Information about active delivery servers will be displayed here.</p>
                </div>
            </div>
            
            <!-- Databoard Card -->
            <div class="dashboard-card">
                <div class="card-header">
                    <h3 class="card-title">Databoard</h3>
                </div>
                <div class="card-body">
                    <p>Control panel</p>
                    
                    <div class="status-item">
                        <div>
                            <div class="status-label">Today Sent</div>
                            <div class="status-value">12,458</div>
                        </div>
                        <div>Email Campaigns</div>
                    </div>
                    
                    <div class="status-item">
                        <div>
                            <div class="status-label">Today Delivered</div>
                            <div class="status-value">11,892</div>
                        </div>
                        <div>Email Campaigns</div>
                    </div>
                </div>
            </div>
            
            <!-- System Status Card -->
            <div class="dashboard-card">
                <div class="card-header">
                    <h3 class="card-title">System status</h3>
                </div>
                <div class="card-body">
                    <div class="status-item">
                        <div class="status-label">CPU USAGE</div>
                        <div class="status-value">12.00 %</div>
                    </div>
                    <div class="progress">
                        <div class="progress-bar bg-success" role="progressbar" style="width: 12%" aria-valuenow="12" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    
                    <div class="status-item">
                        <div class="status-label">RAM USAGE</div>
                        <div class="status-value">76.29 % LOAD USE 4 ...</div>
                    </div>
                    <div class="progress">
                        <div class="progress-bar bg-warning" role="progressbar" style="width: 76%" aria-valuenow="76" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    
                    <div class="status-item">
                        <div class="status-label">STORAGE US...</div>
                        <div class="status-value">55.00 %</div>
                    </div>
                    <div class="progress">
                        <div class="progress-bar bg-info" role="progressbar" style="width: 55%" aria-valuenow="55" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    
                    <div class="status-item">
                        <div class="status-label">DATABASE C...</div>
                        <div class="status-value">ACTIVE</div>
                    </div>
                </div>
            </div>
            
            <!-- More Server Informations Card -->
            <div class="dashboard-card">
                <div class="card-header">
                    <h3 class="card-title">More Server Informations</h3>
                </div>
                <div class="card-body">
                    <div class="info-item">
                        <div class="info-label">CPU cores</div>
                        <div class="info-value">8</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">HTTP connections</div>
                        <div class="info-value">124 active</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">kernel version</div>
                        <div class="info-value">5.15.0-60-generic</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Tracking Micro-Service</div>
                        <div class="info-value">Running</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Microsoft Windows Version</div>
                        <div class="info-value">10.0 (p345.5377)</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Stopcall</div>
                        <div class="info-value">Disabled</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Installed App</div>
                        <div class="info-value">Cortex v2.4.1</div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Top Offers Card -->
        <div class="dashboard-card">
            <div class="card-header">
                <h3 class="card-title">Top 5 offers last 7 days (By clicks)</h3>
            </div>
            <div class="card-body">
                <table class="offers-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Offer name</th>
                            <th>Clicks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Summer Promotion 2023</td>
                            <td>12,458</td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Black Friday Early Access</td>
                            <td>9,876</td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>Holiday Special Discount</td>
                            <td>8,542</td>
                        </tr>
                        <tr>
                            <td>4</td>
                            <td>New Product Launch</td>
                            <td>7,321</td>
                        </tr>
                        <tr>
                            <td>5</td>
                            <td>Referral Program</td>
                            <td>6,154</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Function to show/hide submenus
        function toggleSubmenu(id) {
            const submenu = document.getElementById(id);
            submenu.classList.toggle('show');
        }
    </script>
</body>
</html>