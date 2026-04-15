<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title') - SimAset</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * { font-family: 'Inter', sans-serif; }
        html, body { height: 100%; background-color: #f8fafc; }
        .wrapper { display: flex; min-height: 100vh; flex-direction: row; }
        .sidebar { width: 280px; background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); height: 100vh; padding: 0; box-shadow: 2px 0 8px rgba(0, 0, 0, 0.1); position: fixed; left: 0; top: 0; z-index: 1030; overflow-y: auto; }
        .sidebar-header { padding: 24px 20px; border-bottom: 1px solid rgba(255, 255, 255, 0.1); background: rgba(0, 0, 0, 0.2); }
        .sidebar-logo { display: flex; align-items: center; gap: 10px; text-decoration: none; color: white; font-size: 22px; font-weight: 700; line-height: 1; }
        .sidebar-logo i { font-size: 28px; background: linear-gradient(135deg, #2563eb, #3b82f6); padding: 8px; border-radius: 8px; }
        .sidebar-menu { padding: 20px 0; }
        .menu-section { margin-bottom: 24px; }
        .sidebar-link { display: flex; align-items: center; gap: 12px; color: #cbd5e1; text-decoration: none; padding: 12px 20px; transition: all 0.3s ease; font-size: 14px; font-weight: 500; margin: 4px 10px; border-radius: 8px; }
        .sidebar-link:hover { background-color: rgba(255, 255, 255, 0.1); color: #ffffff; transform: translateX(4px); }
        .sidebar-link.active { background: linear-gradient(135deg, #3b82f6, #2563eb); color: #ffffff; font-weight: 600; box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3); }
        .sidebar-logout { padding: 20px; margin-top: auto; border-top: 1px solid rgba(255, 255, 255, 0.1); }
        .sidebar-logout .btn { width: 100%; padding: 10px; background-color: rgba(239, 68, 68, 0.2); border: 1px solid rgba(239, 68, 68, 0.4); color: #fca5a5; transition: all 0.3s ease; }
        .sidebar-logout .btn:hover { background-color: #ef4444; border-color: #dc2626; color: white; }
        .main-content { margin-left: 280px; flex: 1; display: flex; flex-direction: column; min-height: 100vh; }
        .topbar { background: white; border-bottom: 1px solid #e2e8f0; padding: 16px 32px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05); }
        .hamburger { display: none; align-items: center; justify-content: center; width: 40px; height: 40px; cursor: pointer; padding: 0; background: none; border: none; color: #1e293b; font-size: 20px; transition: all 0.3s ease; }
        .hamburger:hover { background: rgba(59, 130, 246, 0.1); color: #3b82f6; border-radius: 8px; }
        .topbar-title { font-size: 20px; font-weight: 700; color: #1e293b; }
        .topbar-right { display: flex; align-items: center; gap: 20px; }
        .user-info { display: flex; align-items: center; gap: 12px; }
        .user-avatar { width: 40px; height: 40px; border-radius: 50%; background: linear-gradient(135deg, #3b82f6, #2563eb); display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 16px; }
        .content-area { flex: 1; padding: 32px; overflow-y: auto; }
        .footer { background: white; border-top: 1px solid #e2e8f0; padding: 20px 32px; text-align: center; color: #64748b; font-size: 13px; }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); transition: transform 0.3s ease; z-index: 1040; }
            .sidebar.active { transform: translateX(0); }
            .sidebar-overlay { position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0, 0, 0, 0.5); z-index: 1035; display: none; }
            .sidebar-overlay.active { display: block; }
            .main-content { margin-left: 0; width: 100%; }
            .hamburger { display: flex !important; }
        }
    </style>
</head>
<body>

<div class="wrapper">
    <div class="sidebar">
        <div class="sidebar-header">
            <a href="{{ route('assets.index') }}" class="sidebar-logo">
                <i class="fas fa-cube"></i>
                <span>SimAset</span>
            </a>
        </div>

        <div class="sidebar-menu">
            <div class="menu-section">
                <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('assets.index') }}" class="sidebar-link {{ request()->routeIs('assets.*') ? 'active' : '' }}">
                    <i class="fas fa-database"></i>
                    <span>Data Barang</span>
                </a>

                <a href="{{ route('mutasi.index') }}" class="sidebar-link {{ request()->routeIs('mutasi.*') ? 'active' : '' }}">
                    <i class="fas fa-exchange-alt"></i>
                    <span>Mutasi Barang</span>
                </a>
                
                <a href="{{ route('import.create') }}" class="sidebar-link {{ request()->routeIs('import.*') ? 'active' : '' }}">
                    <i class="fas fa-upload"></i>
                    <span>Import Data</span>
                </a>
                
                <a href="{{ route('laporan.index') }}" class="sidebar-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                    <i class="fas fa-file-pdf"></i>
                    <span>Export Laporan</span>
                </a>
                
                <a href="{{ route('qrcode.scanner') }}" class="sidebar-link {{ request()->routeIs('qrcode.*') ? 'active' : '' }}">
                    <i class="fas fa-qrcode"></i>
                    <span>Scan QR</span>
                </a>

                @if(auth()->check() && auth()->user()->role === 'admin')
                <a href="{{ route('users.index') }}" class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <i class="fas fa-users"></i>
                    <span>Kelola Anggota</span>
                </a>
                <a href="{{ route('audit-log.index') }}" class="sidebar-link {{ request()->routeIs('audit-log.*') ? 'active' : '' }}">
                    <i class="fas fa-clipboard-list"></i>
                    <span>Log Aktivitas</span>
                </a>
                @endif

                <a href="{{ route('profile.edit') }}" class="sidebar-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                    <i class="fas fa-user"></i>
                    <span>Profil</span>
                </a>
            </div>
        </div>

        <div class="sidebar-logout">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="main-content">
        <div class="topbar">
            <div class="topbar-left">
                <button class="hamburger" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <h1 class="topbar-title">@yield('title')</h1>
            </div>
            <div class="topbar-right">
                <div class="user-info">
                    <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                    <div>
                        <div>{{ auth()->user()->name }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="content-area">
            @yield('content')
        </div>

        <footer class="footer">
            <p>© 2026 Admin Panel Master Data</p>
        </footer>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('sidebarToggle').onclick = () => {
        document.querySelector('.sidebar').classList.toggle('active');
        document.getElementById('sidebarOverlay').classList.toggle('active');
    };
    document.getElementById('sidebarOverlay').onclick = () => {
        document.querySelector('.sidebar').classList.remove('active');
        document.getElementById('sidebarOverlay').classList.remove('active');
    };
</script>
@stack('scripts')
</body>
</html>
