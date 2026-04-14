<?php
require_once 'config/database.php';
include 'includes/header.php';

// Ambil parameter pencarian dan filter
$search = isset($_GET['search']) ? $_GET['search'] : '';
$jenis = isset($_GET['jenis']) ? $_GET['jenis'] : '';
$tipe = isset($_GET['tipe']) ? $_GET['tipe'] : 'semua';
?>

<style>
    /* ===== PREMIUM DARK THEME WITH GRADIENTS ===== */
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
    
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    :root {
        /* Premium Dark Color Palette */
        --bg-primary: #0A0F1E;
        --bg-secondary: #151B2B;
        --bg-card: rgba(21, 27, 43, 0.8);
        
        /* Accent Colors */
        --primary: #6366F1;
        --primary-dark: #4F46E5;
        --primary-light: #818CF8;
        --secondary: #EC4899;
        --secondary-dark: #DB2777;
        --success: #10B981;
        --warning: #F59E0B;
        --info: #14B8A6;
        --danger: #EF4444;
        
        /* Gradients */
        --gradient-primary: linear-gradient(135deg, #6366F1, #8B5CF6);
        --gradient-secondary: linear-gradient(135deg, #EC4899, #8B5CF6);
        --gradient-success: linear-gradient(135deg, #10B981, #14B8A6);
        --gradient-danger: linear-gradient(135deg, #EF4444, #F87171);
        
        /* Text Colors */
        --text-primary: #FFFFFF;
        --text-secondary: #94A3B8;
        --text-muted: #64748B;
        
        /* Shadows */
        --shadow-sm: 0 4px 6px rgba(0, 0, 0, 0.1);
        --shadow-md: 0 10px 15px rgba(0, 0, 0, 0.2);
        --shadow-lg: 0 20px 25px rgba(0, 0, 0, 0.3);
        --shadow-xl: 0 30px 40px rgba(0, 0, 0, 0.4);
        --shadow-glow: 0 0 30px rgba(99, 102, 241, 0.3);
        
        /* Border Radius */
        --radius-sm: 8px;
        --radius-md: 12px;
        --radius-lg: 16px;
        --radius-xl: 20px;
        --radius-2xl: 24px;
        --radius-full: 9999px;
        
        /* Spacing */
        --space-xs: 4px;
        --space-sm: 8px;
        --space-md: 12px;
        --space-lg: 16px;
        --space-xl: 20px;
        --space-2xl: 24px;
        --space-3xl: 32px;
        --space-4xl: 40px;
        --space-5xl: 48px;
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background: var(--bg-primary);
        color: var(--text-primary);
        min-height: 100vh;
        position: relative;
        overflow-x: hidden;
        line-height: 1.5;
    }

    /* ===== ANIMATED BACKGROUND ===== */
    .premium-bg {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -1;
        overflow: hidden;
    }

    .gradient-sphere {
        position: absolute;
        border-radius: 50%;
        filter: blur(80px);
        opacity: 0.1;
        mix-blend-mode: screen;
        animation: sphereFloat 20s ease-in-out infinite;
    }

    .sphere-1 {
        width: 600px;
        height: 600px;
        background: var(--primary);
        top: -200px;
        right: -200px;
        animation-delay: 0s;
    }

    .sphere-2 {
        width: 500px;
        height: 500px;
        background: var(--secondary);
        bottom: -200px;
        left: -200px;
        animation-delay: 5s;
    }

    .sphere-3 {
        width: 400px;
        height: 400px;
        background: var(--success);
        top: 50%;
        left: 30%;
        transform: translate(-50%, -50%);
        animation-delay: 10s;
    }

    .noise-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIzMDAiIGhlaWdodD0iMzAwIj48ZmlsdGVyIGlkPSJmIj48ZmVUdXJidWxlbmNlIHR5cGU9ImZyYWN0YWxOb2lzZSIgYmFzZUZyZXF1ZW5jeT0iLjc0IiBudW1PY3RhdmVzPSIzIiAvPjwvZmlsdGVyPjxyZWN0IHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiIGZpbHRlcj0idXJsKCNmKSIgb3BhY2l0eT0iMC4wMjUiIC8+PC9zdmc+');
        opacity: 0.15;
        pointer-events: none;
        z-index: -1;
    }

    .grid-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image: 
            linear-gradient(rgba(99, 102, 241, 0.03) 1px, transparent 1px),
            linear-gradient(90deg, rgba(99, 102, 241, 0.03) 1px, transparent 1px);
        background-size: 50px 50px;
        pointer-events: none;
        z-index: -1;
    }

    @keyframes sphereFloat {
        0%, 100% { transform: translate(0, 0) scale(1); }
        33% { transform: translate(30px, -30px) scale(1.1); }
        66% { transform: translate(-20px, 20px) scale(0.9); }
    }

    /* ===== PREMIUM CONTAINER ===== */
    .premium-container {
        max-width: 1280px;
        margin: 0 auto;
        padding: 0 var(--space-3xl);
        position: relative;
    }

    /* ===== PAGE HEADER ===== */
    .page-header {
        padding: 60px 0 80px;
        position: relative;
        overflow: hidden;
    }

    .header-content {
        position: relative;
        z-index: 2;
        max-width: 800px;
        margin: 0 auto;
        text-align: center;
    }

    .premium-badge {
        display: inline-flex;
        align-items: center;
        gap: var(--space-sm);
        background: rgba(99, 102, 241, 0.1);
        border: 1px solid rgba(99, 102, 241, 0.2);
        backdrop-filter: blur(10px);
        padding: var(--space-sm) var(--space-xl);
        border-radius: var(--radius-full);
        color: var(--text-primary);
        font-weight: 600;
        font-size: 0.9rem;
        margin-bottom: var(--space-3xl);
        animation: slideInUp 0.8s ease;
    }

    .premium-badge i {
        color: var(--primary);
        animation: pulse 2s ease-in-out infinite;
    }

    .premium-title {
        font-size: clamp(2rem, 5vw, 3.5rem);
        font-weight: 800;
        line-height: 1.1;
        margin-bottom: var(--space-2xl);
        color: var(--text-primary);
        animation: slideInUp 1s ease;
    }

    .premium-gradient-text {
        background: var(--gradient-primary);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        position: relative;
        display: inline-block;
    }

    .header-stats {
        display: flex;
        gap: var(--space-3xl);
        justify-content: center;
        animation: slideInUp 1.2s ease;
        flex-wrap: wrap;
    }

    .stat-item {
        display: flex;
        align-items: center;
        gap: var(--space-md);
        background: rgba(21, 27, 43, 0.7);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(99, 102, 241, 0.2);
        padding: var(--space-sm) var(--space-xl);
        border-radius: var(--radius-full);
    }

    .stat-item i {
        font-size: 1.2rem;
        color: var(--primary);
    }

    .stat-item span {
        font-weight: 600;
    }

    .stat-item small {
        color: var(--text-secondary);
        font-weight: 400;
    }

    /* ===== FILTER SECTION ===== */
    .filter-section {
        margin-top: -40px;
        margin-bottom: var(--space-4xl);
        position: relative;
        z-index: 10;
        animation: slideInUp 1.4s ease;
    }

    .filter-card {
        background: rgba(21, 27, 43, 0.8);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(99, 102, 241, 0.2);
        border-radius: var(--radius-2xl);
        padding: var(--space-3xl);
        box-shadow: var(--shadow-lg), var(--shadow-glow);
    }

    .filter-title {
        display: flex;
        align-items: center;
        gap: var(--space-md);
        margin-bottom: var(--space-2xl);
    }

    .filter-title i {
        font-size: 1.8rem;
        background: var(--gradient-primary);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .filter-title h3 {
        font-size: 1.3rem;
        font-weight: 700;
        margin: 0;
        color: var(--text-primary);
    }

    .form-label {
        color: var(--text-secondary);
        font-weight: 500;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: var(--space-sm);
    }

    .form-control, .form-select {
        background: rgba(10, 15, 30, 0.6);
        border: 1px solid rgba(99, 102, 241, 0.2);
        border-radius: var(--radius-lg);
        padding: 12px 16px;
        color: var(--text-primary);
        font-size: 0.95rem;
        transition: all 0.3s ease;
        border-bottom: 3px solid rgba(99, 102, 241, 0.2);
    }

    .form-control:focus, .form-select:focus {
        background: rgba(10, 15, 30, 0.8);
        border-color: var(--primary);
        border-bottom-color: var(--primary);
        box-shadow: 0 6px 12px rgba(99, 102, 241, 0.2);
        color: var(--text-primary);
        outline: none;
    }

    .form-control::placeholder {
        color: var(--text-muted);
    }

    .form-select option {
        background: var(--bg-secondary);
        color: var(--text-primary);
    }

    .btn-filter {
        background: var(--gradient-primary);
        color: var(--text-primary);
        border: none;
        border-radius: var(--radius-lg);
        padding: 12px 24px;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        border-bottom: 3px solid var(--primary-dark);
        transition: all 0.3s ease;
    }

    .btn-filter:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-glow);
    }

    .btn-reset {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(99, 102, 241, 0.2);
        border-radius: var(--radius-lg);
        padding: 12px 24px;
        font-weight: 500;
        color: var(--text-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border-bottom: 3px solid rgba(99, 102, 241, 0.2);
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .btn-reset:hover {
        background: rgba(99, 102, 241, 0.1);
        border-color: var(--primary);
        color: var(--text-primary);
    }

    /* ===== SECTION CARDS ===== */
    .section-card {
        background: rgba(21, 27, 43, 0.7);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(99, 102, 241, 0.1);
        border-radius: var(--radius-2xl);
        overflow: hidden;
        box-shadow: var(--shadow-md);
        margin-bottom: var(--space-4xl);
    }

    .section-header {
        padding: var(--space-xl) var(--space-2xl);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: var(--space-lg);
        border-bottom: 2px solid rgba(99, 102, 241, 0.1);
        position: relative;
        overflow: hidden;
    }

    .section-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 200px;
        height: 200px;
        background: radial-gradient(circle, rgba(99, 102, 241, 0.1), transparent 70%);
        border-radius: 50%;
    }

    .section-header.lost {
        background: linear-gradient(90deg, rgba(239, 68, 68, 0.1), transparent);
    }

    .section-header.found {
        background: linear-gradient(90deg, rgba(16, 185, 129, 0.1), transparent);
    }

    .section-title {
        display: flex;
        align-items: center;
        gap: var(--space-md);
        position: relative;
        z-index: 2;
    }

    .section-title i {
        font-size: 2rem;
    }

    .section-title.lost i {
        background: var(--gradient-danger);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .section-title.found i {
        background: var(--gradient-success);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .section-title h2 {
        font-size: 1.8rem;
        font-weight: 700;
        margin: 0;
        background: var(--gradient-primary);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .badge-count {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(99, 102, 241, 0.2);
        padding: 8px 16px;
        border-radius: var(--radius-full);
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--text-secondary);
    }

    /* ===== TABLE STYLES ===== */
    .table-responsive {
        overflow-x: auto;
    }

    .premium-table {
        width: 100%;
        border-collapse: collapse;
    }

    .premium-table thead th {
        background: rgba(10, 15, 30, 0.6);
        color: var(--text-secondary);
        font-weight: 600;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 16px 20px;
        border-bottom: 2px solid rgba(99, 102, 241, 0.2);
        white-space: nowrap;
    }

    .premium-table tbody td {
        padding: 16px 20px;
        border-bottom: 1px solid rgba(99, 102, 241, 0.1);
        color: var(--text-primary);
        font-size: 0.95rem;
    }

    .premium-table tbody tr:hover {
        background: rgba(99, 102, 241, 0.05);
    }

    /* ===== BADGE STATUS ===== */
    .badge-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: var(--radius-full);
        font-size: 0.75rem;
        font-weight: 600;
        border: 1px solid transparent;
    }

    .badge-hilang {
        background: rgba(239, 68, 68, 0.1);
        color: #FCA5A5;
        border-color: rgba(239, 68, 68, 0.2);
    }

    .badge-ditemukan {
        background: rgba(245, 158, 11, 0.1);
        color: #FCD34D;
        border-color: rgba(245, 158, 11, 0.2);
    }

    .badge-dikembalikan {
        background: rgba(16, 185, 129, 0.1);
        color: #6EE7B7;
        border-color: rgba(16, 185, 129, 0.2);
    }

    /* ===== ACTION BUTTONS ===== */
    .action-buttons {
        display: flex;
        gap: 8px;
    }

    .btn-action {
        width: 36px;
        height: 36px;
        border-radius: var(--radius-md);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(99, 102, 241, 0.2);
        color: var(--text-secondary);
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .btn-action:hover {
        background: var(--gradient-primary);
        color: white;
        transform: translateY(-2px);
        box-shadow: var(--shadow-glow);
    }

    /* ===== CARD VIEW (MOBILE) ===== */
    .items-grid {
        display: none;
        padding: var(--space-xl);
    }

    .item-card {
        background: rgba(21, 27, 43, 0.8);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(99, 102, 241, 0.1);
        border-radius: var(--radius-xl);
        padding: var(--space-xl);
        margin-bottom: var(--space-lg);
        transition: all 0.3s ease;
        position: relative;
        box-shadow: var(--shadow-md);
    }

    .item-card:hover {
        transform: translateY(-3px);
        border-color: rgba(99, 102, 241, 0.3);
        box-shadow: var(--shadow-lg), var(--shadow-glow);
    }

    .item-card-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: var(--space-lg);
    }

    .item-name {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0;
    }

    .item-meta {
        display: flex;
        flex-wrap: wrap;
        gap: var(--space-md);
        margin-bottom: var(--space-lg);
        color: var(--text-secondary);
        font-size: 0.9rem;
    }

    .item-meta i {
        width: 18px;
        color: var(--primary);
    }

    .item-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: var(--space-lg);
        padding-top: var(--space-lg);
        border-top: 1px solid rgba(99, 102, 241, 0.1);
    }

    .btn-detail {
        background: var(--gradient-primary);
        color: white;
        padding: 8px 20px;
        border-radius: var(--radius-full);
        text-decoration: none;
        font-size: 0.85rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.3s ease;
    }

    .btn-detail:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-glow);
        color: white;
    }

    .btn-edit {
        color: var(--text-secondary);
        text-decoration: none;
        font-size: 0.85rem;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        transition: color 0.3s ease;
    }

    .btn-edit:hover {
        color: var(--primary);
    }

    /* ===== NO DATA ===== */
    .no-data {
        text-align: center;
        padding: 60px 24px;
        color: var(--text-secondary);
    }

    .no-data i {
        font-size: 3.5rem;
        background: var(--gradient-primary);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: var(--space-lg);
    }

    .no-data h5 {
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: var(--space-sm);
    }

    .no-data p {
        color: var(--text-muted);
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 992px) {
        .premium-container {
            padding: 0 var(--space-xl);
        }
    }

    @media (max-width: 768px) {
        .premium-container {
            padding: 0 var(--space-lg);
        }

        .page-header {
            padding: 40px 0 60px;
        }

        .header-stats {
            gap: var(--space-lg);
        }

        .stat-item {
            width: 100%;
            justify-content: center;
        }

        .filter-section {
            margin-top: -20px;
        }

        .filter-card {
            padding: var(--space-xl);
        }

        .table-responsive {
            display: none;
        }
        
        .items-grid {
            display: block;
        }
        
        .section-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .section-title h2 {
            font-size: 1.5rem;
        }
        
        .btn-filter, .btn-reset {
            width: 100%;
        }

        .badge-count {
            align-self: flex-start;
        }
    }

    @media (max-width: 576px) {
        .premium-title {
            font-size: 1.8rem;
        }

        .filter-card {
            padding: var(--space-lg);
        }

        .section-header {
            padding: var(--space-lg);
        }

        .section-title i {
            font-size: 1.5rem;
        }

        .section-title h2 {
            font-size: 1.3rem;
        }

        .item-card {
            padding: var(--space-lg);
        }

        .item-name {
            font-size: 1.1rem;
        }

        .item-meta {
            font-size: 0.85rem;
            gap: var(--space-sm);
        }

        .no-data {
            padding: 40px 16px;
        }
    }

    @media (min-width: 769px) {
        .items-grid {
            display: none;
        }
        
        .table-responsive {
            display: block;
        }
    }

    /* ===== ANIMATIONS ===== */
    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.1); }
    }

    /* ===== CUSTOM SCROLLBAR ===== */
    ::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }

    ::-webkit-scrollbar-track {
        background: var(--bg-secondary);
    }

    ::-webkit-scrollbar-thumb {
        background: var(--gradient-primary);
        border-radius: var(--radius-full);
    }

    ::-webkit-scrollbar-thumb:hover {
        background: var(--gradient-secondary);
    }
</style>

<!-- PREMIUM ANIMATED BACKGROUND -->
<div class="premium-bg">
    <div class="gradient-sphere sphere-1"></div>
    <div class="gradient-sphere sphere-2"></div>
    <div class="gradient-sphere sphere-3"></div>
    <div class="noise-overlay"></div>
    <div class="grid-overlay"></div>
</div>

<!-- PAGE HEADER -->
<section class="page-header">
    <div class="premium-container">
        <div class="header-content">
            <div class="premium-badge" data-aos="fade-up">
                <i class="bi bi-stars"></i>
                <span>#DaftarBarangLOFO</span>
            </div>
            
            <h1 class="premium-title" data-aos="fade-up" data-aos-delay="100">
                Daftar <span class="premium-gradient-text">Barang</span>
            </h1>
            
            <div class="header-stats" data-aos="fade-up" data-aos-delay="200">
                <?php
                $total_all = $conn->query("SELECT (SELECT COUNT(*) FROM lost_items WHERE status='hilang') + (SELECT COUNT(*) FROM found_items WHERE status='ditemukan') as total")->fetch_assoc()['total'] ?? 0;
                $total_returned = $conn->query("SELECT COUNT(*) as total FROM lost_items WHERE status='dikembalikan'")->fetch_assoc()['total'] ?? 0;
                ?>
                <div class="stat-item">
                    <i class="bi bi-box-seam"></i>
                    <span><?php echo $total_all; ?> <small>Total Aktif</small></span>
                </div>
                <div class="stat-item">
                    <i class="bi bi-check-circle"></i>
                    <span><?php echo $total_returned; ?> <small>Selesai</small></span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FILTER SECTION -->
<section class="filter-section">
    <div class="premium-container">
        <div class="filter-card" data-aos="fade-up" data-aos-delay="300">
            <div class="filter-title">
                <i class="bi bi-funnel-fill"></i>
                <h3>Cari & Filter Barang</h3>
            </div>
            
            <form method="GET" class="row g-4">
                <div class="col-lg-5 col-md-12">
                    <label class="form-label">🔍 Kata Kunci</label>
                    <input type="text" class="form-control" name="search" 
                           value="<?php echo htmlspecialchars($search); ?>" 
                           placeholder="Nama barang, deskripsi, pelapor...">
                </div>
                <div class="col-lg-3 col-md-6">
                    <label class="form-label">📦 Jenis Barang</label>
                    <select class="form-select" name="jenis">
                        <option value="">Semua Jenis</option>
                        <option value="Alat Tulis" <?php echo ($jenis == 'Alat Tulis') ? 'selected' : ''; ?>>Alat Tulis</option>
                        <option value="Buku" <?php echo ($jenis == 'Buku') ? 'selected' : ''; ?>>Buku</option>
                        <option value="Elektronik" <?php echo ($jenis == 'Elektronik') ? 'selected' : ''; ?>>Elektronik</option>
                        <option value="Dompet" <?php echo ($jenis == 'Dompet') ? 'selected' : ''; ?>>Dompet</option>
                        <option value="Kunci" <?php echo ($jenis == 'Kunci') ? 'selected' : ''; ?>>Kunci</option>
                        <option value="Pakaian" <?php echo ($jenis == 'Pakaian') ? 'selected' : ''; ?>>Pakaian</option>
                        <option value="Tas" <?php echo ($jenis == 'Tas') ? 'selected' : ''; ?>>Tas</option>
                        <option value="Lainnya" <?php echo ($jenis == 'Lainnya') ? 'selected' : ''; ?>>Lainnya</option>
                    </select>
                </div>
                <div class="col-lg-2 col-md-6">
                    <label class="form-label">📌 Status</label>
                    <select class="form-select" name="tipe">
                        <option value="semua" <?php echo ($tipe == 'semua') ? 'selected' : ''; ?>>Semua</option>
                        <option value="hilang" <?php echo ($tipe == 'hilang') ? 'selected' : ''; ?>>Barang Hilang</option>
                        <option value="ditemukan" <?php echo ($tipe == 'ditemukan') ? 'selected' : ''; ?>>Barang Temuan</option>
                    </select>
                </div>
                <div class="col-lg-2 col-md-12">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn-filter">
                            <i class="bi bi-funnel-fill"></i> Filter
                        </button>
                        <a href="daftar-barang.php" class="btn-reset">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- MAIN CONTENT -->
<div class="premium-container">
    <?php
    // Query barang hilang
    $query_lost = "SELECT * FROM lost_items WHERE status IN ('hilang', 'ditemukan')";
    
    if ($search) {
        $search_term = "%$search%";
        $query_lost .= " AND (nama_barang LIKE ? OR deskripsi LIKE ? OR nama_pelapor LIKE ?)";
    }
    
    if ($jenis && $tipe != 'ditemukan') {
        $query_lost .= " AND jenis_barang = ?";
    }
    
    if ($tipe == 'ditemukan') {
        $query_lost .= " AND 1=0";
    }
    
    $query_lost .= " ORDER BY created_at DESC";
    
    $stmt_lost = $conn->prepare($query_lost);
    
    if ($search) {
        if ($jenis && $tipe != 'ditemukan') {
            $stmt_lost->bind_param("ssss", $search_term, $search_term, $search_term, $jenis);
        } else {
            $stmt_lost->bind_param("sss", $search_term, $search_term, $search_term);
        }
    } else if ($jenis && $tipe != 'ditemukan') {
        $stmt_lost->bind_param("s", $jenis);
    }
    
    $stmt_lost->execute();
    $result_lost = $stmt_lost->get_result();
    ?>

    <!-- BARANG HILANG SECTION -->
    <div class="section-card" data-aos="fade-up">
        <div class="section-header lost">
            <div class="section-title lost">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <h2>Barang Hilang</h2>
            </div>
            <?php $count_lost = $result_lost->num_rows ?? 0; ?>
            <span class="badge-count">
                <i class="bi bi-box"></i> <?php echo $count_lost; ?> barang
            </span>
        </div>

        <!-- DESKTOP VIEW - TABLE -->
        <div class="table-responsive">
            <table class="premium-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Jenis</th>
                        <th>Lokasi Hilang</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result_lost && $result_lost->num_rows > 0): $no = 1; ?>
                        <?php while ($row = $result_lost->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td style="font-weight: 600;"><?php echo htmlspecialchars($row['nama_barang']); ?></td>
                                <td><?php echo htmlspecialchars($row['jenis_barang']); ?></td>
                                <td>
                                    <i class="bi bi-geo-alt" style="color: var(--danger);"></i> 
                                    <?php echo htmlspecialchars($row['lokasi_hilang']); ?>
                                </td>
                                <td>
                                    <i class="bi bi-calendar3"></i> 
                                    <?php echo date('d/m/Y', strtotime($row['tanggal_hilang'])); ?>
                                </td>
                                <td>
                                    <span class="badge-status badge-<?php echo $row['status']; ?>">
                                        <i class="bi bi-<?php echo $row['status'] == 'hilang' ? 'exclamation-circle' : 'search'; ?>"></i>
                                        <?php echo ucfirst($row['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="detail-barang.php?type=lost&id=<?php echo $row['id']; ?>" 
                                           class="btn-action" title="Lihat Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <?php if(isset($_SESSION['admin_logged_in'])): ?>
                                        <a href="admin/dashboard.php?edit=lost&id=<?php echo $row['id']; ?>" 
                                           class="btn-action" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="no-data">
                                <i class="bi bi-inbox"></i>
                                <h5>Belum Ada Laporan</h5>
                                <p>Tidak ada barang hilang yang ditemukan.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- MOBILE VIEW - CARD GRID -->
        <div class="items-grid">
            <?php if ($result_lost && $result_lost->num_rows > 0): 
                $result_lost->data_seek(0); // Reset pointer
                while ($row = $result_lost->fetch_assoc()): ?>
                    <div class="item-card">
                        <div class="item-card-header">
                            <h5 class="item-name"><?php echo htmlspecialchars($row['nama_barang']); ?></h5>
                            <span class="badge-status badge-<?php echo $row['status']; ?>">
                                <i class="bi bi-<?php echo $row['status'] == 'hilang' ? 'exclamation-circle' : 'search'; ?>"></i>
                                <?php echo ucfirst($row['status']); ?>
                            </span>
                        </div>
                        <div class="item-meta">
                            <div><i class="bi bi-tag"></i> <?php echo htmlspecialchars($row['jenis_barang']); ?></div>
                            <div><i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($row['lokasi_hilang']); ?></div>
                            <div><i class="bi bi-calendar3"></i> <?php echo date('d/m/Y', strtotime($row['tanggal_hilang'])); ?></div>
                        </div>
                        <div style="color: var(--text-secondary); font-size: 0.85rem; margin-bottom: var(--space-md);">
                            <i class="bi bi-person"></i> <?php echo htmlspecialchars($row['nama_pelapor']); ?>
                        </div>
                        <div class="item-footer">
                            <a href="detail-barang.php?type=lost&id=<?php echo $row['id']; ?>" class="btn-detail">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                            <?php if(isset($_SESSION['admin_logged_in'])): ?>
                            <a href="admin/dashboard.php?edit=lost&id=<?php echo $row['id']; ?>" class="btn-edit">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="no-data">
                    <i class="bi bi-inbox"></i>
                    <h5>Belum Ada Laporan</h5>
                    <p>Tidak ada barang hilang yang ditemukan.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php
    // Query barang ditemukan
    $query_found = "SELECT * FROM found_items WHERE status IN ('ditemukan', 'dikembalikan')";
    
    if ($search) {
        $search_term = "%$search%";
        $query_found .= " AND (nama_barang LIKE ? OR deskripsi LIKE ? OR nama_penemu LIKE ?)";
    }
    
    if ($jenis && $tipe != 'hilang') {
        $query_found .= " AND jenis_barang = ?";
    }
    
    if ($tipe == 'hilang') {
        $query_found .= " AND 1=0";
    }
    
    $query_found .= " ORDER BY created_at DESC";
    
    $stmt_found = $conn->prepare($query_found);
    
    if ($search) {
        if ($jenis && $tipe != 'hilang') {
            $stmt_found->bind_param("ssss", $search_term, $search_term, $search_term, $jenis);
        } else {
            $stmt_found->bind_param("sss", $search_term, $search_term, $search_term);
        }
    } else if ($jenis && $tipe != 'hilang') {
        $stmt_found->bind_param("s", $jenis);
    }
    
    $stmt_found->execute();
    $result_found = $stmt_found->get_result();
    ?>

    <!-- BARANG TEMUAN SECTION -->
    <div class="section-card" data-aos="fade-up" data-aos-delay="100">
        <div class="section-header found">
            <div class="section-title found">
                <i class="bi bi-gift-fill"></i>
                <h2>Barang Temuan</h2>
            </div>
            <?php $count_found = $result_found->num_rows ?? 0; ?>
            <span class="badge-count">
                <i class="bi bi-box"></i> <?php echo $count_found; ?> barang
            </span>
        </div>

        <!-- DESKTOP VIEW - TABLE -->
        <div class="table-responsive">
            <table class="premium-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Jenis</th>
                        <th>Lokasi Ditemukan</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result_found && $result_found->num_rows > 0): $no = 1; ?>
                        <?php while ($row = $result_found->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td style="font-weight: 600;"><?php echo htmlspecialchars($row['nama_barang']); ?></td>
                                <td><?php echo htmlspecialchars($row['jenis_barang']); ?></td>
                                <td>
                                    <i class="bi bi-geo-alt" style="color: var(--success);"></i> 
                                    <?php echo htmlspecialchars($row['lokasi_ditemukan']); ?>
                                </td>
                                <td>
                                    <i class="bi bi-calendar3"></i> 
                                    <?php echo date('d/m/Y', strtotime($row['tanggal_ditemukan'])); ?>
                                </td>
                                <td>
                                    <span class="badge-status badge-<?php echo $row['status']; ?>">
                                        <i class="bi bi-<?php echo $row['status'] == 'ditemukan' ? 'gift' : 'check-circle'; ?>"></i>
                                        <?php echo ucfirst($row['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="detail-barang.php?type=found&id=<?php echo $row['id']; ?>" 
                                           class="btn-action" title="Lihat Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <?php if(isset($_SESSION['admin_logged_in'])): ?>
                                        <a href="admin/dashboard.php?edit=found&id=<?php echo $row['id']; ?>" 
                                           class="btn-action" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="no-data">
                                <i class="bi bi-inbox"></i>
                                <h5>Belum Ada Laporan</h5>
                                <p>Tidak ada barang temuan yang ditemukan.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- MOBILE VIEW - CARD GRID -->
        <div class="items-grid">
            <?php if ($result_found && $result_found->num_rows > 0): 
                $result_found->data_seek(0); // Reset pointer
                while ($row = $result_found->fetch_assoc()): ?>
                    <div class="item-card">
                        <div class="item-card-header">
                            <h5 class="item-name"><?php echo htmlspecialchars($row['nama_barang']); ?></h5>
                            <span class="badge-status badge-<?php echo $row['status']; ?>">
                                <i class="bi bi-<?php echo $row['status'] == 'ditemukan' ? 'gift' : 'check-circle'; ?>"></i>
                                <?php echo ucfirst($row['status']); ?>
                            </span>
                        </div>
                        <div class="item-meta">
                            <div><i class="bi bi-tag"></i> <?php echo htmlspecialchars($row['jenis_barang']); ?></div>
                            <div><i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($row['lokasi_ditemukan']); ?></div>
                            <div><i class="bi bi-calendar3"></i> <?php echo date('d/m/Y', strtotime($row['tanggal_ditemukan'])); ?></div>
                        </div>
                        <div style="color: var(--text-secondary); font-size: 0.85rem; margin-bottom: var(--space-md);">
                            <i class="bi bi-person"></i> <?php echo htmlspecialchars($row['nama_penemu']); ?>
                        </div>
                        <div class="item-footer">
                            <a href="detail-barang.php?type=found&id=<?php echo $row['id']; ?>" class="btn-detail">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                            <?php if(isset($_SESSION['admin_logged_in'])): ?>
                            <a href="admin/dashboard.php?edit=found&id=<?php echo $row['id']; ?>" class="btn-edit">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="no-data">
                    <i class="bi bi-inbox"></i>
                    <h5>Belum Ada Laporan</h5>
                    <p>Tidak ada barang temuan yang ditemukan.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- SPACER -->
<div style="height: 60px;"></div>

<?php include 'includes/footer.php'; ?>