<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>AI Chatbot Dashboard</title>
    <link rel="stylesheet" href="style.css" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
</head>
<style>
    /* ====== RESET & BASE ====== */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

:root {
    --sidebar-width: 260px;
    --primary: #6366f1;
    --primary-dark: #4f46e5;
    --primary-light: #818cf8;
    --success: #10b981;
    --warning: #f59e0b;
    --danger: #ef4444;
    --gray-50: #f9fafb;
    --gray-100: #f3f4f6;
    --gray-200: #e5e7eb;
    --gray-300: #d1d5db;
    --gray-400: #9ca3af;
    --gray-500: #6b7280;
    --gray-600: #4b5563;
    --gray-700: #374151;
    --gray-800: #1f2937;
    --gray-900: #111827;
    --shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    --radius: 12px;
    --transition: all 0.3s ease;
}

body {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    background: var(--gray-50);
    color: var(--gray-800);
    display: flex;
    min-height: 100vh;
}

/* ====== SCROLLBAR ====== */
::-webkit-scrollbar {
    width: 6px;
    height: 6px;
}
::-webkit-scrollbar-track {
    background: var(--gray-100);
}
::-webkit-scrollbar-thumb {
    background: var(--gray-300);
    border-radius: 10px;
}
::-webkit-scrollbar-thumb:hover {
    background: var(--gray-400);
}

/* ====== SIDEBAR ====== */
.sidebar {
    width: var(--sidebar-width);
    height: 100vh;
    background: var(--gray-900);
    color: white;
    display: flex;
    flex-direction: column;
    position: fixed;
    left: 0;
    top: 0;
    z-index: 1000;
    transition: var(--transition);
    overflow-y: auto;
}

.sidebar-brand {
    padding: 24px 24px 32px;
    display: flex;
    align-items: center;
    gap: 12px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.06);
}

.brand-icon {
    width: 40px;
    height: 40px;
    background: var(--primary);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    flex-shrink: 0;
}

.brand-text {
    font-size: 22px;
    font-weight: 700;
    letter-spacing: -0.5px;
    background: linear-gradient(135deg, #fff 0%, var(--primary-light) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.sidebar-nav {
    flex: 1;
    padding: 16px 12px;
}

.sidebar-nav ul {
    list-style: none;
}

.sidebar-nav li {
    margin-bottom: 4px;
}

.sidebar-nav li a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    border-radius: 10px;
    color: var(--gray-400);
    text-decoration: none;
    transition: var(--transition);
    position: relative;
    font-weight: 500;
    font-size: 14px;
}

.sidebar-nav li a i {
    width: 20px;
    font-size: 16px;
    flex-shrink: 0;
}

.sidebar-nav li a .badge {
    margin-left: auto;
    background: var(--primary);
    color: white;
    font-size: 11px;
    font-weight: 600;
    padding: 2px 8px;
    border-radius: 20px;
}

.sidebar-nav li.active a {
    background: rgba(99, 102, 241, 0.15);
    color: white;
}

.sidebar-nav li.active a::before {
    content: '';
    position: absolute;
    left: 0;
    top: 50%;
    transform: translateY(-50%);
    width: 3px;
    height: 24px;
    background: var(--primary);
    border-radius: 0 4px 4px 0;
}

.sidebar-nav li a:hover:not(.active) {
    background: rgba(255, 255, 255, 0.05);
    color: white;
}

.sidebar-footer {
    padding: 16px 12px;
    border-top: 1px solid rgba(255, 255, 255, 0.06);
}

.user-profile {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 8px 12px;
    border-radius: 10px;
    background: rgba(255, 255, 255, 0.05);
}

.user-profile img {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid rgba(255, 255, 255, 0.1);
}

.user-info {
    flex: 1;
}

.user-name {
    display: block;
    font-size: 14px;
    font-weight: 600;
    color: white;
}

.user-role {
    font-size: 12px;
    color: var(--gray-400);
}

.logout-btn {
    background: none;
    border: none;
    color: var(--gray-400);
    font-size: 18px;
    cursor: pointer;
    transition: var(--transition);
    padding: 4px 8px;
    border-radius: 6px;
}

.logout-btn:hover {
    color: var(--danger);
    background: rgba(239, 68, 68, 0.1);
}

/* ====== MAIN CONTENT ====== */
.main-content {
    margin-left: var(--sidebar-width);
    flex: 1;
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}

/* ====== HEADER ====== */
.header {
    background: white;
    padding: 16px 32px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 1px solid var(--gray-200);
    position: sticky;
    top: 0;
    z-index: 100;
    flex-wrap: wrap;
    gap: 12px;
}

.header-left {
    display: flex;
    align-items: center;
    gap: 16px;
}

.toggle-sidebar {
    display: none;
    background: none;
    border: none;
    font-size: 22px;
    color: var(--gray-600);
    cursor: pointer;
    padding: 4px;
}

.header h1 {
    font-size: 20px;
    font-weight: 600;
    color: var(--gray-900);
}

.header-right {
    display: flex;
    align-items: center;
    gap: 12px;
}

.search-box {
    display: flex;
    align-items: center;
    background: var(--gray-50);
    border: 1px solid var(--gray-200);
    border-radius: 8px;
    padding: 8px 14px;
    transition: var(--transition);
}

.search-box:focus-within {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
}

.search-box i {
    color: var(--gray-400);
    font-size: 14px;
}

.search-box input {
    border: none;
    background: none;
    outline: none;
    padding: 0 10px;
    font-size: 14px;
    color: var(--gray-700);
    width: 180px;
}

.search-box input::placeholder {
    color: var(--gray-400);
}

.icon-btn {
    position: relative;
    width: 40px;
    height: 40px;
    border: 1px solid var(--gray-200);
    border-radius: 8px;
    background: white;
    color: var(--gray-600);
    font-size: 18px;
    cursor: pointer;
    transition: var(--transition);
    display: flex;
    align-items: center;
    justify-content: center;
}

.icon-btn:hover {
    background: var(--gray-50);
    border-color: var(--gray-300);
}

.notification-dot {
    position: absolute;
    top: 8px;
    right: 8px;
    width: 8px;
    height: 8px;
    background: var(--danger);
    border-radius: 50%;
    border: 2px solid white;
}

/* ====== DASHBOARD CONTENT ====== */
.dashboard-content {
    flex: 1;
    padding: 24px 32px;
    max-width: 1440px;
    width: 100%;
    margin: 0 auto;
}

/* Stats Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
    margin-bottom: 28px;
}

.stat-card {
    background: white;
    padding: 20px 24px;
    border-radius: var(--radius);
    display: flex;
    align-items: center;
    gap: 16px;
    box-shadow: var(--shadow);
    border: 1px solid var(--gray-200);
    transition: var(--transition);
}

.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
}

.stat-icon {
    width: 52px;
    height: 52px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    flex-shrink: 0;
}

.stat-icon.blue {
    background: rgba(99, 102, 241, 0.1);
    color: var(--primary);
}
.stat-icon.green {
    background: rgba(16, 185, 129, 0.1);
    color: var(--success);
}
.stat-icon.purple {
    background: rgba(139, 92, 246, 0.1);
    color: #8b5cf6;
}
.stat-icon.orange {
    background: rgba(245, 158, 11, 0.1);
    color: var(--warning);
}

.stat-info h3 {
    font-size: 13px;
    font-weight: 500;
    color: var(--gray-500);
    margin-bottom: 4px;
}

.stat-info p {
    font-size: 24px;
    font-weight: 700;
    color: var(--gray-900);
}

.stat-change {
    font-size: 12px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    margin-top: 4px;
}

.stat-change.positive {
    color: var(--success);
}
.stat-change.negative {
    color: var(--danger);
}

/* Dashboard Grid */
.dashboard-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 24px;
    margin-bottom: 24px;
}

/* Cards */
.card {
    background: white;
    border-radius: var(--radius);
    border: 1px solid var(--gray-200);
    box-shadow: var(--shadow);
    overflow: hidden;
}

.card-header {
    padding: 18px 24px;
    border-bottom: 1px solid var(--gray-200);
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 8px;
}

.card-header h3 {
    font-size: 16px;
    font-weight: 600;
    color: var(--gray-900);
}

.card-header .view-all {
    font-size: 13px;
    color: var(--primary);
    text-decoration: none;
    font-weight: 500;
}

.card-header .view-all:hover {
    text-decoration: underline;
}

.chart-select {
    padding: 4px 12px;
    border: 1px solid var(--gray-200);
    border-radius: 6px;
    font-size: 13px;
    color: var(--gray-700);
    background: white;
    cursor: pointer;
}

.chart-container {
    padding: 20px;
    height: 280px;
    position: relative;
}

/* Activity List */
.activity-list {
    padding: 8px 0;
}

.activity-item {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    padding: 12px 24px;
    border-bottom: 1px solid var(--gray-100);
    transition: var(--transition);
}

.activity-item:hover {
    background: var(--gray-50);
}

.activity-item:last-child {
    border-bottom: none;
}

.activity-icon {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    flex-shrink: 0;
}

.activity-icon.blue {
    background: rgba(99, 102, 241, 0.1);
    color: var(--primary);
}
.activity-icon.green {
    background: rgba(16, 185, 129, 0.1);
    color: var(--success);
}
.activity-icon.purple {
    background: rgba(139, 92, 246, 0.1);
    color: #8b5cf6;
}
.activity-icon.orange {
    background: rgba(245, 158, 11, 0.1);
    color: var(--warning);
}

.activity-content {
    flex: 1;
}

.activity-text {
    font-size: 14px;
    color: var(--gray-700);
    margin-bottom: 2px;
}

.activity-text strong {
    color: var(--gray-900);
}

.activity-time {
    font-size: 12px;
    color: var(--gray-400);
}

/* Chat Preview */
.chat-preview-card {
    margin-bottom: 24px;
}

.chat-status {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    color: var(--gray-600);
}

.status-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
}

.status-dot.online {
    background: var(--success);
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

.chat-preview {
    padding: 20px 24px;
    max-height: 250px;
    overflow-y: auto;
    background: var(--gray-50);
}

.chat-message {
    display: flex;
    gap: 12px;
    margin-bottom: 16px;
}

.chat-message:last-child {
    margin-bottom: 0;
}

.chat-message.received {
    justify-content: flex-start;
}

.chat-message.sent {
    justify-content: flex-end;
}

.chat-message.sent .message-content {
    background: var(--primary);
    color: white;
    border-radius: 12px 12px 4px 12px;
}

.chat-message.received .message-content {
    background: white;
    border: 1px solid var(--gray-200);
    border-radius: 12px 12px 12px 4px;
}

.message-avatar {
    flex-shrink: 0;
}

.message-avatar img {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    object-fit: cover;
}

.message-content {
    padding: 10px 14px;
    max-width: 70%;
}

.message-content p {
    font-size: 14px;
    line-height: 1.5;
}

.message-time {
    font-size: 11px;
    color: var(--gray-400);
    margin-top: 4px;
    display: block;
}

.chat-message.sent .message-time {
    color: rgba(255, 255, 255, 0.7);
}

.chat-input-wrapper {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 16px 24px;
    background: white;
    border-top: 1px solid var(--gray-200);
}

.chat-input {
    flex: 1;
    padding: 10px 16px;
    border: 1px solid var(--gray-200);
    border-radius: 8px;
    font-size: 14px;
    outline: none;
    transition: var(--transition);
}

.chat-input:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
}

.send-btn, .voice-btn {
    width: 40px;
    height: 40px;
    border-radius: 8px;
    border: none;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    cursor: pointer;
    transition: var(--transition);
    flex-shrink: 0;
}

.send-btn {
    background: var(--primary);
    color: white;
}

.send-btn:hover {
    background: var(--primary-dark);
    transform: scale(1.05);
}

.voice-btn {
    background: var(--gray-100);
    color: var(--gray-600);
}

.voice-btn:hover {
    background: var(--gray-200);
}

/* ====== FOOTER ====== */
.footer {
    background: white;
    padding: 20px 32px;
    border-top: 1px solid var(--gray-200);
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
}

.footer p {
    font-size: 14px;
    color: var(--gray-500);
}

.footer-links {
    display: flex;
    gap: 24px;
}

.footer-links a {
    color: var(--gray-500);
    text-decoration: none;
    font-size: 14px;
    transition: var(--transition);
}

.footer-links a:hover {
    color: var(--primary);
}

/* ====== RESPONSIVE ====== */

/* Tablets */
@media (max-width: 1024px) {
    .dashboard-grid {
        grid-template-columns: 1fr;
    }
    
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

/* Mobile */
@media (max-width: 768px) {
    .sidebar {
        transform: translateX(-100%);
        width: 280px;
    }
    
    .sidebar.open {
        transform: translateX(0);
    }
    
    .main-content {
        margin-left: 0;
    }
    
    .toggle-sidebar {
        display: block;
    }
    
    .header {
        padding: 12px 16px;
    }
    
    .search-box input {
        width: 120px;
    }
    
    .dashboard-content {
        padding: 16px;
    }
    
    .stats-grid {
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }
    
    .stat-card {
        padding: 16px;
        flex-direction: column;
        text-align: center;
    }
    
    .stat-icon {
        width: 44px;
        height: 44px;
        font-size: 18px;
    }
    
    .stat-info p {
        font-size: 20px;
    }
    
    .footer {
        flex-direction: column;
        text-align: center;
        padding: 16px;
    }
    
    .footer-links {
        flex-wrap: wrap;
        justify-content: center;
        gap: 16px;
    }
    
    .chat-message {
        max-width: 100%;
    }
    
    .message-content {
        max-width: 85%;
    }
}

/* Small Mobile */
@media (max-width: 480px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .header h1 {
        font-size: 18px;
    }
    
    .search-box input {
        width: 80px;
        font-size: 13px;
    }
    
    .card-header {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .chat-input-wrapper {
        flex-wrap: wrap;
    }
    
    .chat-input {
        min-width: 100%;
        order: 2;
    }
    
    .send-btn, .voice-btn {
        width: 44px;
        height: 44px;
    }
}

/* ====== SIDEBAR OVERLAY (Mobile) ====== */
.sidebar-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.5);
    z-index: 999;
}

.sidebar-overlay.active {
    display: block;
}

/* ====== DARK MODE TOGGLE (Optional) ====== */
body.dark-mode {
    --gray-50: #111827;
    --gray-100: #1f2937;
    --gray-200: #374151;
    --gray-300: #4b5563;
    --gray-400: #6b7280;
    --gray-500: #9ca3af;
    --gray-600: #d1d5db;
    --gray-700: #e5e7eb;
    --gray-800: #f3f4f6;
    --gray-900: #f9fafb;
    background: #0f172a;
}

body.dark-mode .header,
body.dark-mode .card,
body.dark-mode .stat-card,
body.dark-mode .footer,
body.dark-mode .chat-message.received .message-content,
body.dark-mode .chat-input-wrapper {
    background: #1e293b;
    border-color: #334155;
}

body.dark-mode .header h1,
body.dark-mode .card-header h3,
body.dark-mode .stat-info p,
body.dark-mode .footer p {
    color: #f1f5f9;
}

body.dark-mode .stat-info h3 {
    color: #94a3b8;
}

body.dark-mode .search-box {
    background: #0f172a;
    border-color: #334155;
}

body.dark-mode .search-box input {
    color: #f1f5f9;
}

body.dark-mode .icon-btn {
    background: #1e293b;
    border-color: #334155;
    color: #94a3b8;
}

body.dark-mode .chat-preview {
    background: #0f172a;
}

body.dark-mode .chat-input {
    background: #0f172a;
    border-color: #334155;
    color: #f1f5f9;
}

body.dark-mode .activity-item:hover {
    background: #1e293b;
}

body.dark-mode .activity-text {
    color: #e2e8f0;
}

body.dark-mode .activity-text strong {
    color: #f1f5f9;
}
</style>
<body>
    <!-- ====== SIDEBAR ====== -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="brand-icon">
                <i class="fas fa-robot"></i>
            </div>
            <span class="brand-text">ChatAI</span>
        </div>

        <nav class="sidebar-nav">
            <ul>
                <li class="active">
                    <a href="#">
                        <i class="fas fa-th-large"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="#">
                        <i class="fas fa-comment-dots"></i>
                        <span>Chat</span>
                        <span class="badge">12</span>
                    </a>
                </li>
                <li>
                    <a href="#">
                        <i class="fas fa-microphone"></i>
                        <span>Voice</span>
                    </a>
                </li>
                <li>
                    <a href="#">
                        <i class="fas fa-file-invoice"></i>
                        <span>PDP Inch</span>
                    </a>
                </li>
                <li>
                    <a href="#">
                        <i class="fas fa-history"></i>
                        <span>History</span>
                    </a>
                </li>
                <li>
                    <a href="#">
                        <i class="fas fa-cog"></i>
                        <span>Settings</span>
                    </a>
                </li>
            </ul>
        </nav>

        <div class="sidebar-footer">
            <div class="user-profile">
                <img src="https://ui-avatars.com/api/?name=John+Doe&background=6366f1&color=fff&size=40" alt="User" />
                <div class="user-info">
                    <span class="user-name">John Doe</span>
                    <span class="user-role">Admin</span>
                </div>
                <button class="logout-btn" title="Logout">
                    <i class="fas fa-sign-out-alt"></i>
                </button>
            </div>
        </div>
    </aside>

    <!-- ====== MAIN CONTENT ====== -->
    <main class="main-content">
        <!-- ====== HEADER ====== -->
        <header class="header">
            <div class="header-left">
                <button class="toggle-sidebar" id="toggleSidebar">
                    <i class="fas fa-bars"></i>
                </button>
                <h1>Dashboard</h1>
            </div>

            <div class="header-right">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Search..." />
                </div>
                
                <button class="icon-btn" title="Notifications">
                    <i class="fas fa-bell"></i>
                    <span class="notification-dot"></span>
                </button>
                
                <button class="icon-btn" title="Settings">
                    <i class="fas fa-moon"></i>
                </button>
            </div>
        </header>

        <!-- ====== DASHBOARD CONTENT ====== -->
        <section class="dashboard-content">
            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <i class="fas fa-comments"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Total Chats</h3>
                        <p>1,284</p>
                        <span class="stat-change positive">
                            <i class="fas fa-arrow-up"></i> 12.5%
                        </span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon green">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Active Users</h3>
                        <p>847</p>
                        <span class="stat-change positive">
                            <i class="fas fa-arrow-up"></i> 8.2%
                        </span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon purple">
                        <i class="fas fa-microphone"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Voice Interactions</h3>
                        <p>423</p>
                        <span class="stat-change positive">
                            <i class="fas fa-arrow-up"></i> 23.1%
                        </span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon orange">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="stat-info">
                        <h3>PDP Requests</h3>
                        <p>156</p>
                        <span class="stat-change negative">
                            <i class="fas fa-arrow-down"></i> 3.7%
                        </span>
                    </div>
                </div>
            </div>

            <!-- Charts & Activity -->
            <div class="dashboard-grid">
                <!-- Chat Activity Chart -->
                <div class="card chart-card">
                    <div class="card-header">
                        <h3>Chat Activity</h3>
                        <select class="chart-select">
                            <option>Last 7 days</option>
                            <option>Last 30 days</option>
                            <option>Last 90 days</option>
                        </select>
                    </div>
                    <div class="chart-container">
                        <canvas id="chatChart"></canvas>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="card activity-card">
                    <div class="card-header">
                        <h3>Recent Activity</h3>
                        <a href="#" class="view-all">View All</a>
                    </div>
                    <div class="activity-list">
                        <div class="activity-item">
                            <div class="activity-icon blue">
                                <i class="fas fa-comment"></i>
                            </div>
                            <div class="activity-content">
                                <p class="activity-text">New chat from <strong>Sarah Johnson</strong></p>
                                <span class="activity-time">2 min ago</span>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-icon green">
                                <i class="fas fa-microphone"></i>
                            </div>
                            <div class="activity-content">
                                <p class="activity-text">Voice command: <strong>"Check PDP status"</strong></p>
                                <span class="activity-time">15 min ago</span>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-icon purple">
                                <i class="fas fa-file-invoice"></i>
                            </div>
                            <div class="activity-content">
                                <p class="activity-text">New PDP file uploaded by <strong>Mike Chen</strong></p>
                                <span class="activity-time">1 hour ago</span>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-icon orange">
                                <i class="fas fa-user-plus"></i>
                            </div>
                            <div class="activity-content">
                                <p class="activity-text">New user registered: <strong>Emily Davis</strong></p>
                                <span class="activity-time">3 hours ago</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Chat Interface Preview -->
            <div class="card chat-preview-card">
                <div class="card-header">
                    <h3>Live Chat Preview</h3>
                    <div class="chat-status">
                        <span class="status-dot online"></span>
                        <span>Online</span>
                    </div>
                </div>
                <div class="chat-preview">
                    <div class="chat-message received">
                        <div class="message-avatar">
                            <img src="https://ui-avatars.com/api/?name=Bot&background=6366f1&color=fff&size=32" alt="Bot" />
                        </div>
                        <div class="message-content">
                            <p>Hello! How can I help you today? 😊</p>
                            <span class="message-time">10:30 AM</span>
                        </div>
                    </div>
                    <div class="chat-message sent">
                        <div class="message-content">
                            <p>I need help with my PDP configuration</p>
                            <span class="message-time">10:31 AM</span>
                        </div>
                        <div class="message-avatar">
                            <img src="https://ui-avatars.com/api/?name=You&background=10b981&color=fff&size=32" alt="You" />
                        </div>
                    </div>
                    <div class="chat-message received">
                        <div class="message-avatar">
                            <img src="https://ui-avatars.com/api/?name=Bot&background=6366f1&color=fff&size=32" alt="Bot" />
                        </div>
                        <div class="message-content">
                            <p>Sure! I can help with that. What specific PDP configuration do you need?</p>
                            <span class="message-time">10:32 AM</span>
                        </div>
                    </div>
                </div>
                <div class="chat-input-wrapper">
                    <input type="text" placeholder="Type a message..." class="chat-input" />
                    <button class="send-btn">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                    <button class="voice-btn">
                        <i class="fas fa-microphone"></i>
                    </button>
                </div>
            </div>
        </section>

        <!-- ====== FOOTER ====== -->
        <footer class="footer">
            <p>&copy; 2026 ChatAI - All rights reserved</p>
            <div class="footer-links">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
                <a href="#">Support</a>
            </div>
        </footer>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // ====== SIDEBAR TOGGLE ======
const sidebar = document.getElementById('sidebar');
const toggleBtn = document.getElementById('toggleSidebar');
let overlay = document.querySelector('.sidebar-overlay');

// Create overlay if it doesn't exist
if (!overlay) {
    overlay = document.createElement('div');
    overlay.className = 'sidebar-overlay';
    document.body.appendChild(overlay);
}

function toggleSidebar() {
    sidebar.classList.toggle('open');
    overlay.classList.toggle('active');
    document.body.style.overflow = sidebar.classList.contains('open') ? 'hidden' : '';
}

toggleBtn.addEventListener('click', toggleSidebar);
overlay.addEventListener('click', toggleSidebar);

// Close sidebar on window resize (if open on mobile)
window.addEventListener('resize', () => {
    if (window.innerWidth > 768 && sidebar.classList.contains('open')) {
        toggleSidebar();
    }
});

// ====== CHART.JS ======
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('chatChart')?.getContext('2d');
    
    if (ctx) {
        // Check if dark mode is active
        const isDark = document.body.classList.contains('dark-mode');
        const textColor = isDark ? '#e2e8f0' : '#4b5563';
        const gridColor = isDark ? 'rgba(255,255,255,0.05)' : 'rgba(0,0,0,0.05)';
        
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                datasets: [
                    {
                        label: 'Chats',
                        data: [65, 78, 90, 82, 105, 95, 120],
                        borderColor: '#6366f1',
                        backgroundColor: 'rgba(99, 102, 241, 0.1)',
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#6366f1',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                    },
                    {
                        label: 'Voice',
                        data: [30, 45, 38, 52, 48, 65, 55],
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#10b981',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        labels: {
                            color: textColor,
                            font: { size: 12, family: 'Inter' },
                            padding: 20,
                            usePointStyle: true,
                            pointStyle: 'circle'
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: textColor,
                            font: { size: 11, family: 'Inter' }
                        },
                        grid: {
                            color: gridColor
                        }
                    },
                    x: {
                        ticks: {
                            color: textColor,
                            font: { size: 11, family: 'Inter' }
                        },
                        grid: {
                            display: false
                        }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                elements: {
                    line: {
                        borderWidth: 2
                    }
                }
            }
        });
    }
});

// ====== DARK MODE TOGGLE ======
const darkModeBtn = document.querySelector('.icon-btn:last-child');
darkModeBtn?.addEventListener('click', function() {
    document.body.classList.toggle('dark-mode');
    const icon = this.querySelector('i');
    
    if (document.body.classList.contains('dark-mode')) {
        icon.className = 'fas fa-sun';
        icon.style.color = '#f59e0b';
        localStorage.setItem('theme', 'dark');
    } else {
        icon.className = 'fas fa-moon';
        icon.style.color = '';
        localStorage.setItem('theme', 'light');
    }
    
    // Refresh chart with new theme
    const chart = Chart.getChart('chatChart');
    if (chart) {
        const isDark = document.body.classList.contains('dark-mode');
        const textColor = isDark ? '#e2e8f0' : '#4b5563';
        const gridColor = isDark ? 'rgba(255,255,255,0.05)' : 'rgba(0,0,0,0.05)';
        
        chart.options.plugins.legend.labels.color = textColor;
        chart.options.scales.y.ticks.color = textColor;
        chart.options.scales.x.ticks.color = textColor;
        chart.options.scales.y.grid.color = gridColor;
        chart.update();
    }
});

// Load saved theme
if (localStorage.getItem('theme') === 'dark') {
    document.body.classList.add('dark-mode');
    const icon = darkModeBtn?.querySelector('i');
    if (icon) {
        icon.className = 'fas fa-sun';
        icon.style.color = '#f59e0b';
    }
}

// ====== CHAT INTERACTIONS ======
const chatInput = document.querySelector('.chat-input');
const sendBtn = document.querySelector('.send-btn');
const voiceBtn = document.querySelector('.voice-btn');
const chatPreview = document.querySelector('.chat-preview');

function addMessage(text, type = 'sent') {
    if (!chatPreview) return;
    
    const messageDiv = document.createElement('div');
    messageDiv.className = `chat-message ${type}`;
    
    const avatarName = type === 'sent' ? 'You' : 'Bot';
    const avatarColor = type === 'sent' ? '10b981' : '6366f1';
    const time = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    
    if (type === 'sent') {
        messageDiv.innerHTML = `
            <div class="message-content">
                <p>${text}</p>
                <span class="message-time">${time}</span>
            </div>
            <div class="message-avatar">
                <img src="https://ui-avatars.com/api/?name=${avatarName}&background=${avatarColor}&color=fff&size=32" alt="${avatarName}" />
            </div>
        `;
    } else {
        messageDiv.innerHTML = `
            <div class="message-avatar">
                <img src="https://ui-avatars.com/api/?name=${avatarName}&background=${avatarColor}&color=fff&size=32" alt="${avatarName}" />
            </div>
            <div class="message-content">
                <p>${text}</p>
                <span class="message-time">${time}</span>
            </div>
        `;
    }
    
    chatPreview.appendChild(messageDiv);
    chatPreview.scrollTop = chatPreview.scrollHeight;
}

// Send message
function sendMessage() {
    if (!chatInput || !chatInput.value.trim()) return;
    
    const message = chatInput.value.trim();
    addMessage(message, 'sent');
    chatInput.value = '';
    
    // Simulate bot response
    setTimeout(() => {
        const responses = [
            "That's interesting! Tell me more...",
            "I understand. Let me help you with that.",
            "Great question! Let me find the answer for you.",
            "Thanks for sharing! How can I assist further?",
            "I appreciate your input! Would you like to explore more?"
        ];
        const randomResponse = responses[Math.floor(Math.random() * responses.length)];
        addMessage(randomResponse, 'received');
    }, 1000 + Math.random() * 1500);
}

sendBtn?.addEventListener('click', sendMessage);
chatInput?.addEventListener('keypress', (e) => {
    if (e.key === 'Enter') sendMessage();
});

// Voice input (simulated)
voiceBtn?.addEventListener('click', function() {
    if (!('webkitSpeechRecognition' in window) && !('SpeechRecognition' in window)) {
        alert('Voice recognition is not supported in this browser.');
        return;
    }
    
    const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
    const recognition = new SpeechRecognition();
    
    recognition.lang = 'en-US';
    recognition.interimResults = false;
    recognition.maxAlternatives = 1;
    
    this.innerHTML = '<i class="fas fa-circle" style="color: #ef4444; animation: pulse 1s infinite;"></i>';
    this.style.background = '#fee2e2';
    
    recognition.start();
    
    recognition.onresult = (event) => {
        const transcript = event.results[0][0].transcript;
        chatInput.value = transcript;
        this.innerHTML = '<i class="fas fa-microphone"></i>';
        this.style.background = '';
        sendMessage();
    };
    
    recognition.onerror = () => {
        this.innerHTML = '<i class="fas fa-microphone"></i>';
        this.style.background = '';
        alert('Voice recognition failed. Please try again.');
    };
});

// ====== SIDEBAR NAVIGATION ======
document.querySelectorAll('.sidebar-nav li a').forEach(link => {
    link.addEventListener('click', function(e) {
        // Remove active from all
        document.querySelectorAll('.sidebar-nav li').forEach(li => li.classList.remove('active'));
        // Add active to parent
        this.parentElement.classList.add('active');
        
        // Close sidebar on mobile
        if (window.innerWidth <= 768) {
            toggleSidebar();
        }
    });
});

// ====== RESPONSIVE CHART RESIZE ======
let resizeTimeout;
window.addEventListener('resize', () => {
    clearTimeout(resizeTimeout);
    resizeTimeout = setTimeout(() => {
        const chart = Chart.getChart('chatChart');
        if (chart) {
            chart.resize();
        }
    }, 250);
});

console.log('🚀 ChatAI Dashboard initialized successfully!');


const logoutBtn = document.querySelector('.logout-btn');

logoutBtn?.addEventListener('click', async () => {
    const token = localStorage.getItem('token');

    await fetch('http://127.0.0.1:8000/api/logout', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'Authorization': `Bearer ${token}`
        }
    });

    localStorage.removeItem('token');
    localStorage.removeItem('user');

    window.location.href = '/';
});
    </script>
</body>

</html>