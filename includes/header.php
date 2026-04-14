<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.5, user-scalable=yes, viewport-fit=cover">
    <title>Aplikasi LOFO - Lost & Found SMKN 2 Bangkalan</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <style>
        /* ===== PREMIUM STYLING WITH MODERN DESIGN ===== */
        :root {
            --primary: #4f46e5;
            --primary-dark: #4338ca;
            --primary-light: #818cf8;
            --secondary: #06b6d4;
            --accent: #8b5cf6;
            --gradient-1: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --gradient-2: linear-gradient(135deg, #6366f1 0%, #a855f7 50%, #ec4899 100%);
            --gradient-3: linear-gradient(135deg, #0ea5e9, #6366f1);
            --gradient-gold: linear-gradient(135deg, #f59e0b, #d97706);
            --shadow-sm: 0 2px 4px rgba(0,0,0,0.02);
            --shadow-md: 0 4px 6px rgba(0,0,0,0.05);
            --shadow-lg: 0 10px 25px -5px rgba(0,0,0,0.1), 0 8px 10px -6px rgba(0,0,0,0.02);
            --shadow-xl: 0 20px 30px -10px rgba(79, 70, 229, 0.2);
            --shadow-inner: inset 0 2px 4px 0 rgba(0,0,0,0.01);
            --border-radius-sm: 12px;
            --border-radius: 16px;
            --border-radius-lg: 24px;
            --border-radius-xl: 32px;
            --border-radius-full: 9999px;
            --blur: blur(20px);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #ffffff 0%, #ffffff 100%);
            padding-top: 90px;
            overflow-x: hidden;
            color: #1e293b;
        }

        /* ===== NAVBAR STYLING ===== */
        .navbar {
            background: rgb(255, 255, 255) !important;
            backdrop-filter: var(--blur);
            -webkit-backdrop-filter: var(--blur);
            padding: 1rem 0;
            box-shadow: 0 4px 20px rgba(0,0,0,0.02);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1030;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            border-bottom: 1px solid rgba(255,255,255,0.3);
        }

        .navbar-scrolled {
            padding: 0.6rem 0;
            background: rgba(255, 255, 255, 0.98) !important;
            box-shadow: 0 10px 30px -10px rgba(79, 70, 229, 0.1);
            border-bottom: 1px solid rgba(79, 70, 229, 0.1);
        }

        /* ===== BRAND STYLING ===== */
        .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
            letter-spacing: -1px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: #1e293b !important;
            transition: all 0.3s ease;
            position: relative;
        }

        .navbar-brand img {
            transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
            border-radius: 14px;
            box-shadow: 0 10px 20px -5px rgb(0, 119, 255);
            border: 2px solid rgba(255,255,255,0.8);
        }

        .navbar-brand:hover img {
            transform: rotate(-5deg) scale(1.1);
            box-shadow: 0 20px 30px -5px rgba(79, 70, 229, 0.3);
        }

        .brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }

        .brand-main {
            font-size: 1.35rem;
            background: var(--gradient-2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .brand-sub {
            font-size: 0.75rem;
            color: #9fa0a0;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 2px;
            background: #f1f5f9;
            padding: 2px 8px;
            border-radius: 20px;
            display: inline-block;
            margin-top: 2px;
        }

        /* ===== DESKTOP NAVIGATION ===== */
        .desktop-nav .navbar-nav {
            align-items: center;
            gap: 6px;
        }

        .desktop-nav .nav-item {
            position: relative;
        }

        .desktop-nav .nav-link {
            font-weight: 600;
            font-size: 0.95rem;
            padding: 0.7rem 1.3rem !important;
            color: #475569 !important;
            border-radius: var(--border-radius-full);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            position: relative;
            background: transparent;
        }

        .desktop-nav .nav-link i {
            font-size: 1.2rem;
            color: #64748b;
            transition: all 0.3s ease;
        }

        .desktop-nav .nav-link:hover {
            background: linear-gradient(135deg, rgba(79, 70, 229, 0.05), rgba(139, 92, 246, 0.05));
            color: var(--primary) !important;
            transform: translateY(-2px);
        }

        .desktop-nav .nav-link:hover i {
            color: var(--primary);
            transform: scale(1.1);
        }

        .desktop-nav .nav-link.active {
            background: var(--gradient-1);
            color: white !important;
            box-shadow: 0 10px 20px -5px rgba(79, 70, 229, 0.3);
        }

        .desktop-nav .nav-link.active i {
            color: white;
        }

        /* Special button untuk Login/Logout di desktop */
        .desktop-nav .nav-item:last-child .nav-link {
            background: var(--gradient-3);
            color: white !important;
            padding-left: 1.8rem !important;
            padding-right: 1.8rem !important;
            border: none;
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        .desktop-nav .nav-item:last-child .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: var(--gradient-gold);
            opacity: 0;
            transition: opacity 0.4s ease;
            z-index: -1;
        }

        .desktop-nav .nav-item:last-child .nav-link:hover::before {
            opacity: 1;
        }

        .desktop-nav .nav-item:last-child .nav-link i {
            color: white;
        }

        .desktop-nav .nav-item:last-child .nav-link:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 25px -8px rgba(245, 158, 11, 0.3);
        }

        /* ===== MODERN OFF-CANVAS SIDEBAR ===== */
        .offcanvas {
            background: white !important;
            border-right: none;
            box-shadow: 30px 0 50px rgba(0,0,0,0.1);
            visibility: visible !important;
        }

        .offcanvas-header {
            background: var(--gradient-1);
            padding: 1.5rem;
            border-bottom: none;
            position: relative;
            overflow: hidden;
        }

        .offcanvas-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: rotate 20s linear infinite;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .offcanvas-title {
            font-weight: 800;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            gap: 15px;
            color: white;
            position: relative;
            z-index: 1;
        }

        .offcanvas-title img {
            border-radius: 14px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            border: 3px solid rgba(255,255,255,0.3);
            transition: all 0.3s ease;
        }

        .offcanvas-title:hover img {
            transform: scale(1.05) rotate(5deg);
        }

        .btn-close {
            background: transparent url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23ffffff'%3e%3cpath d='M.293.293a1 1 0 011.414 0L8 6.586 14.293.293a1 1 0 111.414 1.414L9.414 8l6.293 6.293a1 1 0 01-1.414 1.414L8 9.414l-6.293 6.293a1 1 0 01-1.414-1.414L6.586 8 .293 1.707a1 1 0 010-1.414z'/%3e%3c/svg%3e") center/1em auto no-repeat;
            opacity: 0.8;
            background-color: rgba(255,255,255,0.2);
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            border: 2px solid rgba(255,255,255,0.3);
        }

        .btn-close:hover {
            opacity: 1;
            transform: rotate(180deg) scale(1.1);
            background-color: rgba(255,255,255,0.3);
            border-color: rgba(255,255,255,0.5);
        }

        .offcanvas-body {
            padding: 1.5rem 1rem;
            background: linear-gradient(145deg, #ffffff, #fafafa);
        }

        /* ===== SIDEBAR NAVIGATION MENU ===== */
        .sidebar-nav {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .sidebar-nav .nav-item {
            width: 100%;
            margin: 0;
            transform: translateX(0);
            transition: all 0.3s ease;
        }

        .sidebar-nav .nav-link {
            color: #334155 !important;
            font-weight: 600;
            padding: 1rem 1.2rem !important;
            border-radius: 16px;
            display: flex;
            align-items: center;
            gap: 16px;
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            font-size: 1.05rem;
            position: relative;
            background: white;
            border: 1px solid rgba(0,0,0,0.02);
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        }

        .sidebar-nav .nav-link i {
            font-size: 1.3rem;
            width: 32px;
            text-align: center;
            color: var(--primary);
            transition: all 0.3s ease;
        }

        .sidebar-nav .nav-link:hover {
            background: var(--gradient-1);
            color: white !important;
            transform: translateX(8px) scale(1.02);
            box-shadow: 0 15px 25px -8px rgba(79, 70, 229, 0.3);
            border-color: transparent;
        }

        .sidebar-nav .nav-link:hover i {
            color: white;
            transform: scale(1.1);
        }

        .sidebar-nav .nav-link.active {
            background: var(--gradient-1);
            color: white !important;
            box-shadow: 0 15px 25px -8px rgba(79, 70, 229, 0.3);
            border-color: transparent;
        }

        .sidebar-nav .nav-link.active i {
            color: white;
        }

        /* Special button untuk Login/Logout di sidebar */
        .sidebar-nav .nav-item:last-child .nav-link {
            background: var(--gradient-3);
            color: white !important;
            border: none;
            margin-top: 20px;
            justify-content: center;
        }

        .sidebar-nav .nav-item:last-child .nav-link i {
            color: white;
        }

        .sidebar-nav .nav-item:last-child .nav-link:hover {
            background: var(--gradient-gold);
            transform: translateY(-3px) scale(1.02);
        }

        /* ===== USER PROFILE SECTION IN SIDEBAR ===== */
        .sidebar-profile {
            background: linear-gradient(145deg, #f8fafc, #f1f5f9);
            border-radius: 20px;
            padding: 1.2rem;
            margin-bottom: 1.5rem;
            border: 1px solid rgba(255,255,255,0.8);
            box-shadow: 0 5px 15px rgba(0,0,0,0.02);
        }

        .profile-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .profile-avatar {
            width: 50px;
            height: 50px;
            background: var(--gradient-1);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            font-weight: 700;
            box-shadow: 0 10px 20px -5px rgba(79, 70, 229, 0.3);
        }

        .profile-detail h6 {
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 4px;
        }

        .profile-detail p {
            font-size: 0.8rem;
            color: #64748b;
            margin-bottom: 0;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        /* ===== STATS CARD IN SIDEBAR ===== */
        .sidebar-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 20px;
        }

        .stat-item {
            background: white;
            border-radius: 16px;
            padding: 1rem;
            text-align: center;
            border: 1px solid rgba(0,0,0,0.02);
            box-shadow: 0 5px 15px rgba(0,0,0,0.02);
            transition: all 0.3s ease;
        }

        .stat-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 25px -8px rgba(79, 70, 229, 0.1);
            border-color: rgba(79, 70, 229, 0.1);
        }

        .stat-icon {
            font-size: 1.5rem;
            color: var(--primary);
            margin-bottom: 5px;
        }

        .stat-value {
            font-weight: 800;
            font-size: 1.2rem;
            color: #1e293b;
            line-height: 1;
        }

        .stat-label {
            font-size: 0.7rem;
            color: #64748b;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* ===== NAVBAR TOGGLER ===== */
        .navbar-toggler {
            border: 2px solid var(--primary);
            padding: 10px;
            border-radius: 14px;
            transition: all 0.3s ease;
            display: none !important;
            background: linear-gradient(135deg, rgba(79,70,229,0.1), rgba(139,92,246,0.1));
        }

        .navbar-toggler:focus {
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.2);
            border-color: var(--primary);
        }

        .navbar-toggler:hover {
            transform: scale(1.05);
            background: linear-gradient(135deg, rgba(79,70,229,0.2), rgba(139,92,246,0.2));
        }

        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(79,70,229,1)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        /* ===== ANIMATIONS ===== */
        @keyframes slideInDown {
            from {
                transform: translateY(-100%);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        @keyframes fadeInUp {
            from {
                transform: translateY(20px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-5px); }
            100% { transform: translateY(0px); }
        }

        @keyframes shimmer {
            0% { background-position: -100% 0; }
            100% { background-position: 200% 0; }
        }

        /* ===== RESPONSIVE BREAKPOINTS ===== */
        @media (min-width: 992px) {
            .desktop-nav { display: flex !important; }
            .mobile-nav-trigger { display: none !important; }
            .navbar-toggler { display: none !important; }
        }

        @media (max-width: 991.98px) {
            body { padding-top: 80px; }
            
            .navbar { padding: 0.6rem 0; }
            
            .navbar-brand { font-size: 0; }
            
            .navbar-brand img { width: 55px; }
            
            .brand-text { display: none; }
            
            .desktop-nav { display: none !important; }
            
            .navbar-toggler { 
                display: block !important;
                animation: fadeInUp 0.5s ease-out;
            }
            
            .offcanvas { 
                width: 85% !important; 
                max-width: 360px; 
            }
            
            /* Backdrop untuk klik di luar */
            .offcanvas-backdrop {
                cursor: pointer;
            }
        }

        @media (max-width: 575.98px) {
            body { padding-top: 75px; }
            
            .navbar { padding: 0.5rem 0; }
            
            .navbar-brand img { width: 50px; }
            
            .offcanvas { width: 90% !important; }
            
            .sidebar-nav .nav-link {
                padding: 0.9rem 1rem !important;
                font-size: 1rem;
            }
        }

        @media (max-height: 500px) and (orientation: landscape) and (max-width: 991.98px) {
            .offcanvas-body { padding: 1rem; }
            
            .sidebar-nav {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }
            
            .sidebar-nav .nav-item:last-child { grid-column: span 2; }
            
            .sidebar-profile { display: none; }
            .sidebar-stats { display: none; }
        }

        html { scroll-behavior: smooth; }
        
        body.offcanvas-open { overflow: hidden; }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        
        ::-webkit-scrollbar-thumb {
            background: var(--primary-light);
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary);
        }
    </style>
</head>
<body>
    <!-- Navbar Premium -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="img/lofo_logo's.png" alt="LOFO" class="img-fluid" width="65" height="auto" loading="lazy">
                <div class="brand-text">
                    <span class="brand-main">LOFO (Lost & Found)</span>
                    <span class="brand-sub">SMKN 2 BANGKALAN</span>
                </div>
            </a>
            
            <!-- Tombol Sidebar Premium -->
            <button class="navbar-toggler mobile-nav-trigger" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" 
                    aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <!-- Desktop Navigation Premium -->
            <div class="collapse navbar-collapse desktop-nav" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            <i class="bi bi-house-door"></i>
                            <span>Beranda</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="cari-barang.php">
                            <i class="bi bi-search"></i>
                            <span>Cari Barang</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="laporkan-hilang.php">
                            <i class="bi bi-flag"></i>
                            <span>Lapor Hilang</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="laporkan-ditemukan.php">
                            <i class="bi bi-gift"></i>
                            <span>Lapor Temuan</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="daftar-barang.php">
                            <i class="bi bi-list-ul"></i>
                            <span>Daftar Barang</span>
                        </a>
                    </li>
                    
                    <?php if(isset($_SESSION['admin_logged_in'])): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="admin/dashboard.php">
                            <i class="bi bi-speedometer2"></i>
                            <span>Panel Admin</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin/logout.php">
                            <i class="bi bi-box-arrow-right"></i>
                            <span>Logout</span>
                        </a>
                    </li>
                    <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="admin/login.php">
                            <i class="bi bi-box-arrow-in-right"></i>
                            <span>Login</span>
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- SIDEBAR PREMIUM - OFF-CANVAS -->
    <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel" data-bs-backdrop="true" data-bs-scroll="false">
        <div class="offcanvas-header">
            <div class="offcanvas-title" id="offcanvasNavbarLabel">
                <img src="img/lofo_logo's.png" alt="LOFO" width="50" height="auto" class="img-fluid rounded">
                LOFO
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        
        <div class="offcanvas-body">
            <!-- User Profile Section -->
            <div class="sidebar-profile">
                <div class="profile-info">
                    <div class="profile-avatar">
                        <?php if(isset($_SESSION['admin_logged_in'])): ?>
                            A
                        <?php else: ?>
                            G
                        <?php endif; ?>
                    </div>
                    <div class="profile-detail">
                        <?php if(isset($_SESSION['admin_logged_in'])): ?>
                            <h6>Administrator</h6>
                            <p><i class="bi bi-shield-check"></i> Admin</p>
                        <?php else: ?>
                            <h6>Guest User</h6>
                            <p><i class="bi bi-person"></i> Silakan Login untuk jadi Administrator LOFO</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Navigation Menu -->
            <ul class="sidebar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">
                        <i class="bi bi-house-door"></i>
                        <span>Beranda</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="cari-barang.php">
                        <i class="bi bi-search"></i>
                        <span>Cari Barang</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="laporkan-hilang.php">
                        <i class="bi bi-flag"></i>
                        <span>Lapor Hilang</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="laporkan-ditemukan.php">
                        <i class="bi bi-gift"></i>
                        <span>Lapor Temuan</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="daftar-barang.php">
                        <i class="bi bi-list-ul"></i>
                        <span>Daftar Barang</span>
                    </a>
                </li>
                
                <?php if(isset($_SESSION['admin_logged_in'])): ?>
                <li class="nav-item">
                    <a class="nav-link" href="admin/dashboard.php">
                        <i class="bi bi-speedometer2"></i>
                        <span>Panel Admin</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="admin/logout.php">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Logout</span>
                    </a>
                </li>
                <?php else: ?>
                <li class="nav-item">
                    <a class="nav-link" href="admin/login.php">
                        <i class="bi bi-box-arrow-in-right"></i>
                        <span>Login</span>
                    </a>
                </li>
                <?php endif; ?>
            </ul>
            
            <!-- Footer Info -->
            <div class="mt-4 pt-3 text-center small" style="color: #94a3b8; border-top: 1px solid #e2e8f0;">
                <i class="bi bi-shield-check me-1"></i> Lost & Found SMKN 2 Bangkalan
                <div class="mt-2">
                    <span class="mx-1">•</span> v2.0 <span class="mx-1">•</span> 2026
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AOS Animation -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <!-- ENHANCED JAVASCRIPT - SIDEBAR CLOSE IMPROVEMENTS -->
    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            once: true
        });

        document.addEventListener('DOMContentLoaded', function() {
            const currentLocation = window.location.pathname;
            const desktopNavLinks = document.querySelectorAll('.desktop-nav .nav-link');
            const sidebarNavLinks = document.querySelectorAll('.sidebar-nav .nav-link');
            
            // Highlight desktop nav
            desktopNavLinks.forEach(link => {
                const href = link.getAttribute('href');
                if (currentLocation.includes(href) && href !== '#') {
                    link.classList.add('active');
                }
            });
            
            // Highlight sidebar nav
            sidebarNavLinks.forEach(link => {
                const href = link.getAttribute('href');
                if (currentLocation.includes(href) && href !== '#') {
                    link.classList.add('active');
                }
            });
            
            // Navbar scroll effect
            const navbar = document.querySelector('.navbar');
            
            function updateNavbarOnScroll() {
                if (window.scrollY > 50) {
                    navbar.classList.add('navbar-scrolled');
                } else {
                    navbar.classList.remove('navbar-scrolled');
                }
            }
            
            window.addEventListener('scroll', updateNavbarOnScroll);
            updateNavbarOnScroll();

            // ===== PERBAIKAN SIDEBAR CLOSE =====
            const offcanvasNavbar = document.getElementById('offcanvasNavbar');
            
            if (offcanvasNavbar) {
                // 1. TUTUP OTOMATIS KETIKA KLIK LINK DI SIDEBAR
                const sidebarLinks = document.querySelectorAll('.sidebar-nav .nav-link');
                
                sidebarLinks.forEach(link => {
                    link.addEventListener('click', function(e) {
                        if (window.innerWidth < 992) {
                            const offcanvasInstance = bootstrap.Offcanvas.getInstance(offcanvasNavbar);
                            if (offcanvasInstance) {
                                offcanvasInstance.hide();
                            }
                        }
                    });
                });

                // 2. TUTUP KETIKA KLIK DI LUAR SIDEBAR (BACKDROP)
                // Bootstrap 5 sudah handle ini secara default dengan data-bs-backdrop="true"
                
                // 3. TUTUP KETIKA SCROLL DI MOBILE
                let scrollTimeout;
                window.addEventListener('scroll', function() {
                    if (window.innerWidth < 992) {
                        if (offcanvasNavbar.classList.contains('show')) {
                            clearTimeout(scrollTimeout);
                            scrollTimeout = setTimeout(function() {
                                const offcanvasInstance = bootstrap.Offcanvas.getInstance(offcanvasNavbar);
                                if (offcanvasInstance) {
                                    offcanvasInstance.hide();
                                }
                            }, 150); // Delay 150ms untuk menghindari false positive
                        }
                    }
                });

                // 4. TUTUP KETIKA RESIZE WINDOW (DARI MOBILE KE DESKTOP)
                window.addEventListener('resize', function() {
                    if (window.innerWidth >= 992) {
                        if (offcanvasNavbar.classList.contains('show')) {
                            const offcanvasInstance = bootstrap.Offcanvas.getInstance(offcanvasNavbar);
                            if (offcanvasInstance) {
                                offcanvasInstance.hide();
                            }
                        }
                    }
                });

                // 5. TUTUP KETIKA TEKAN TOMOL BACK (HISTORY)
                window.addEventListener('popstate', function() {
                    if (window.innerWidth < 992) {
                        if (offcanvasNavbar.classList.contains('show')) {
                            const offcanvasInstance = bootstrap.Offcanvas.getInstance(offcanvasNavbar);
                            if (offcanvasInstance) {
                                offcanvasInstance.hide();
                            }
                        }
                    }
                });

                // 6. TUTUP KETIKA KLIK TOGGLER LAGI (SUDAH OTOMATIS)
                
                // 7. TUTUP KETIKA ORIENTASI BERUBAH (LANDSCAPE/PORTRAIT)
                window.addEventListener('orientationchange', function() {
                    setTimeout(function() {
                        if (offcanvasNavbar.classList.contains('show')) {
                            const offcanvasInstance = bootstrap.Offcanvas.getInstance(offcanvasNavbar);
                            if (offcanvasInstance) {
                                offcanvasInstance.hide();
                            }
                        }
                    }, 100);
                });
            }
        });

        // Prevent body scroll ketika offcanvas terbuka
        document.addEventListener('shown.bs.offcanvas', function(event) {
            if (event.target.id === 'offcanvasNavbar') {
                document.body.classList.add('offcanvas-open');
                document.body.style.overflow = 'hidden';
            }
        });

        document.addEventListener('hidden.bs.offcanvas', function(event) {
            if (event.target.id === 'offcanvasNavbar') {
                document.body.classList.remove('offcanvas-open');
                document.body.style.overflow = '';
            }
        });

        // Close offcanvas dengan tombol ESC (SUDAH OTOMATIS DI BOOTSTRAP)
        // Tapi kita tambahkan handler tambahan untuk memastikan
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                const offcanvasNavbar = document.getElementById('offcanvasNavbar');
                if (offcanvasNavbar && offcanvasNavbar.classList.contains('show')) {
                    const offcanvasInstance = bootstrap.Offcanvas.getInstance(offcanvasNavbar);
                    if (offcanvasInstance) {
                        offcanvasInstance.hide();
                    }
                }
            }
        });

        // Lazy loading
        if ('loading' in HTMLImageElement.prototype) {
            const images = document.querySelectorAll('img[loading="lazy"]');
            images.forEach(img => {
                img.loading = 'lazy';
            });
        }

        // Tambahkan event listener untuk backdrop klik (manual fallback)
        document.addEventListener('click', function(e) {
            if (window.innerWidth < 992) {
                const offcanvasNavbar = document.getElementById('offcanvasNavbar');
                if (offcanvasNavbar && offcanvasNavbar.classList.contains('show')) {
                    // Cek apakah yang diklik adalah backdrop
                    if (e.target.classList.contains('offcanvas-backdrop')) {
                        const offcanvasInstance = bootstrap.Offcanvas.getInstance(offcanvasNavbar);
                        if (offcanvasInstance) {
                            offcanvasInstance.hide();
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>