<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Campaign Builder - MailerDash</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/codemirror.min.css">
    <style>
        :root {
            --primary: #4361ee;
            --secondary: #3a0ca3;
            --accent: #4cc9f0;
            --warning: #ff9500;
            --success: #4bb543;
            --sidebar-width: 280px;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fb;
            margin: 0;
            padding: 0;
        }
        
        .campaign-builder {
            display: flex;
            height: 100vh;
        }
        
        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(to bottom, var(--primary), var(--secondary));
            color: white;
            overflow-y: auto;
            padding: 20px 0;
        }
        
        .sidebar-header {
            padding: 0 20px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .logo {
            font-size: 20px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .sidebar-menu {
            padding: 20px 0;
        }
        
        .menu-item {
            padding: 12px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .menu-item:hover, .menu-item.active {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }
        
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        
        /* Top Bar */
        .top-bar {
            background: white;
            padding: 15px 20px;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .campaign-title {
            font-size: 18px;
            font-weight: 600;
            margin: 0;
        }
        
        .test-mode-badge {
            background: linear-gradient(45deg, #ff9500, #ffb347);
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            margin-left: 10px;
        }
        
        .action-buttons {
            display: flex;
            gap: 10px;
        }
        
        /* Tabs */
        .tabs {
            display: flex;
            border-bottom: 1px solid #e9ecef;
            background: white;
        }
        
        .tab {
            padding: 15px 20px;
            cursor: pointer;
            border-bottom: 2px solid transparent;
            color: #6c757d;
            transition: all 0.3s;
            font-size: 14px;
        }
        
        .tab.active {
            color: var(--primary);
            border-bottom-color: var(--primary);
            background: #f8f9fa;
        }
        
        .tab i {
            margin-right: 8px;
        }
        
        /* Content Area */
        .content-area {
            flex: 1;
            display: flex;
            overflow: hidden;
        }
        
        .builder-content {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            background: #f8f9fa;
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        .section-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .section-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 15px;
            color: var(--primary);
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-label {
            font-weight: 500;
            margin-bottom: 5px;
            display: block;
        }
        
        .form-control {
            border-radius: 6px;
            border: 1px solid #ddd;
            padding: 8px 12px;
        }
        
        .code-editor {
            height: 300px;
            border: 1px solid #ddd;
            border-radius: 6px;
        }
        
        .btn-primary {
            background: linear-gradient(to right, var(--primary), var(--secondary));
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 500;
            color: white;
        }
        
        .btn-success {
            background: var(--success);
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            color: white;
        }
        
        .btn-warning {
            background: var(--warning);
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            color: white;
        }
        
        .btn-outline-secondary {
            border: 1px solid #6c757d;
            color: #6c757d;
            background: transparent;
            padding: 8px 16px;
            border-radius: 6px;
        }
        
        .server-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px;
            border: 1px solid #e9ecef;
            border-radius: 6px;
            margin-bottom: 10px;
        }
        
        .status-indicator {
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            margin-right: 8px;
        }
        
        .status-active { background: var(--success); }
        .status-warning { background: var(--warning); }
        
        .yellow-stripe {
            background: repeating-linear-gradient(
                45deg,
                #ffc107,
                #ffc107 10px,
                #212529 10px,
                #212529 20px
            );
            height: 8px;
            margin: 15px 0;
        }
    </style>
</head>
<body>
    <div class="campaign-builder">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <i class="fas fa-envelope"></i>
                    <span>MailerDash</span>
                </div>
            </div>
            
            <div class="sidebar-menu">
                <a href="{{ route('dashboard') }}" class="menu-item">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('email-campaigns.index') }}" class="menu-item active">
                    <i class="fas fa-paper-plane"></i>
                    <span>Email Campaigns</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-users"></i>
                    <span>Email Lists</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-chart-line"></i>
                    <span>Analytics</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-cog"></i>
                    <span>Settings</span>
                </a>
            </div>
            
            <div style="padding: 15px 20px; border-top: 1px solid rgba(255, 255, 255, 0.1); margin-top: auto;">
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" style="display: flex; align-items: center; gap: 12px; color: rgba(255, 255, 255, 0.9); text-decoration: none; padding: 12px 20px; border-radius: 8px; background: rgba(255, 255, 255, 0.1);">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Bar -->
            <div class="top-bar">
                <div class="d-flex align-items-center">
                    <h1 class="campaign-title">Email Campaign Builder</h1>
                    <span class="test-mode-badge">
                        <i class="fas fa-flask"></i> Test Mode
                    </span>
                </div>
                <div class="action-buttons">
                    <button class="btn btn-outline-secondary" onclick="previewEmail()">
                        <i class="fas fa-eye"></i> Preview
                    </button>
                    <button class="btn btn-warning" onclick="sendTest()">
                        <i class="fas fa-paper-plane"></i> Send Test
                    </button>
                    <button class="btn btn-success" onclick="saveCampaign()">
                        <i class="fas fa-save"></i> Save Campaign
                    </button>
                </div>
            </div>

            <!-- Yellow Stripe -->
            <div class="yellow-stripe"></div>

            <!-- Tabs -->
            <div class="tabs">
                <div class="tab active" onclick="switchTab('general')">
                    <i class="fas fa-cog"></i> General
                </div>
                <div class="tab" onclick="switchTab('headers')">
                    <i class="fas fa-envelope-open"></i> Message Header / Settings
                </div>
                <div class="tab" onclick="switchTab('content')">
                    <i class="fas fa-edit"></i> Message Body
                </div>
                <div class="tab" onclick="switchTab('servers')">
                    <i class="fas fa-server"></i> Delivery Servers Interfaces
                </div>
                <div class="tab" onclick="switchTab('results')">
                    <i class="fas fa-chart-bar"></i> Tests Results
                </div>
            </div>

            <!-- Content Area -->
            <div class="content-area">
                <div class="builder-content">
                    <form action="{{ route('email-campaigns.store') }}" method="POST" id="campaignForm">
                        @csrf
                        
                        <!-- General Tab -->
                        <div id="general" class="tab-content active">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="section-card">
                                        <h3 class="section-title">Campaign Information</h3>
                                        <div class="form-group">
                                            <label class="form-label">Campaign Name</label>
                                            <input type="text" class="form-control" name="campaign_name" placeholder="Enter campaign name" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">From Name</label>
                                            <input type="text" class="form-control" name="from_name" placeholder="Your Name" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">From Email</label>
                                            <input type="email" class="form-control" name="from_email" placeholder="your@email.com" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">Reply Email</label>
                                            <input type="email" class="form-control" name="reply_email" placeholder="reply@email.com">
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">Subject Line</label>
                                            <input type="text" class="form-control" name="subject" placeholder="Enter email subject" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="section-card">
                                        <h3 class="section-title">Send Test</h3>
                                        <div class="form-group">
                                            <label class="form-label">Test Rate</label>
                                            <input type="number" class="form-control" value="500" readonly>
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">Test Email</label>
                                            <input type="email" class="form-control" id="testEmail" placeholder="test@example.com">
                                        </div>
                                        <button type="button" class="btn btn-warning w-100" onclick="sendTest()">
                                            <i class="fas fa-paper-plane"></i> Send Test Email
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Headers Tab -->
                        <div id="headers" class="tab-content">
                            <div class="section-card">
                                <h3 class="section-title">Message Header Settings</h3>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="form-label">Content Type</label>
                                            <select class="form-control" name="content_type">
                                                <option value="text/html">HTML</option>
                                                <option value="text/plain">Plain Text</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="form-label">Charset</label>
                                            <select class="form-control" name="charset">
                                                <option value="UTF-8">UTF-8</option>
                                                <option value="ISO-8859-1">ISO-8859-1</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="form-label">Encoding</label>
                                            <select class="form-control" name="encoding">
                                                <option value="8bit">8bit Encoding</option>
                                                <option value="base64">Base64</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Content Tab -->
                        <div id="content" class="tab-content">
                            <div class="section-card">
                                <h3 class="section-title">HTML Content Editor</h3>
                                <div class="form-group">
                                    <label class="form-label">Email Body (HTML)</label>
                                    <textarea id="htmlEditor" class="code-editor" name="content"></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Servers Tab -->
                        <div id="servers" class="tab-content">
                            <div class="section-card">
                                <h3 class="section-title">Delivery Servers</h3>
                                
                                <div class="server-item">
                                    <div>
                                        <div class="d-flex align-items-center">
                                            <span class="status-indicator status-active"></span>
                                            <strong>SERVER DEV [Google]</strong>
                                        </div>
                                        <small class="text-muted">smtp.gmail.com</small>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="text" class="form-control form-control-sm" value="500" style="width: 80px;">
                                        <button class="btn btn-success btn-sm">Active</button>
                                    </div>
                                </div>

                                <div class="server-item">
                                    <div>
                                        <div class="d-flex align-items-center">
                                            <span class="status-indicator status-active"></span>
                                            <strong>s411 [Google]</strong>
                                        </div>
                                        <small class="text-muted">smtp.gmail.com</small>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="text" class="form-control form-control-sm" value="500" style="width: 80px;">
                                        <button class="btn btn-success btn-sm">Active</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Results Tab -->
                        <div id="results" class="tab-content">
                            <div class="section-card">
                                <h3 class="section-title">Test Results</h3>
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Server</th>
                                                <th>Interface</th>
                                                <th>Tag</th>
                                                <th>Bounce Email</th>
                                                <th>Receiver Email</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td><span class="badge bg-success">DEV</span></td>
                                                <td>smtp.gmail.com</td>
                                                <td>vista.1</td>
                                                <td>bounce@example.com</td>
                                                <td>test.001.bb@gmail.com</td>
                                                <td><span class="badge bg-success">Sent</span></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/codemirror.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/mode/xml/xml.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/mode/htmlmixed/htmlmixed.min.js"></script>
    
    <script>
        // Initialize Code Editor
        let htmlEditor = CodeMirror.fromTextArea(document.getElementById('htmlEditor'), {
            mode: 'htmlmixed',
            theme: 'default',
            lineNumbers: true,
            autoCloseTags: true
        });

        // Tab switching function
        function switchTab(tabName) {
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
            });
            
            // Remove active class from all tabs
            document.querySelectorAll('.tab').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Show selected tab content
            document.getElementById(tabName).classList.add('active');
            
            // Add active class to clicked tab
            event.target.closest('.tab').classList.add('active');
        }

        // Send test email function
        function sendTest() {
            const testEmail = document.getElementById('testEmail').value;
            if (!testEmail) {
                alert('Please enter a test email address');
                return;
            }
            alert(`Test email sent to: ${testEmail}`);
        }

        // Preview email function
        function previewEmail() {
            const htmlContent = htmlEditor.getValue() || '<p>No content to preview</p>';
            const newWindow = window.open('', '_blank');
            newWindow.document.write(htmlContent);
            newWindow.document.close();
        }

        // Save campaign function
        function saveCampaign() {
            document.getElementById('campaignForm').submit();
        }
    </script>
</body>
</html>
