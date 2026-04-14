<?php
session_start();
require_once '../config/database.php';

// Cek login
if(!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}

// Set security headers
header("X-Frame-Options: DENY");
header("X-XSS-Protection: 1; mode=block");
header("X-Content-Type-Options: nosniff");
header("Referrer-Policy: strict-origin-when-cross-origin");

// ===== CEK ACTIVITY SESSION =====
$timeout = 1800;
if(isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $timeout)) {
    session_unset();
    session_destroy();
    header('Location: login.php?timeout=1');
    exit();
}
$_SESSION['last_activity'] = time();

// ===== GENERATE CSRF TOKEN =====
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Inisialisasi admin_id
$admin_id = $_SESSION['admin_id'] ?? null;

if (!$admin_id && isset($_SESSION['admin_username'])) {
    $query = "SELECT id FROM users WHERE username = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $_SESSION['admin_username']);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $admin_id = $row['id'];
        $_SESSION['admin_id'] = $admin_id;
    }
    $stmt->close();
}

// Proses perubahan status
if(isset($_POST['update_status'])) {
    $id = $_POST['id'] ?? 0;
    $type = $_POST['type'] ?? '';
    $status = $_POST['status'] ?? '';
    
    if($id && $type && $status) {
        $allowed_status_lost = ['hilang', 'ditemukan', 'dikembalikan'];
        $allowed_status_found = ['ditemukan', 'dikembalikan'];
        
        $table = ($type == 'lost') ? 'lost_items' : 'found_items';
        $allowed = ($type == 'lost') ? $allowed_status_lost : $allowed_status_found;
        
        if(in_array($status, $allowed)) {
            $query = "UPDATE $table SET status = ? WHERE id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("si", $status, $id);
            
            if ($stmt->execute()) {
                $success_message = "✅ Status berhasil diperbarui!";
            } else {
                $error_message = "❌ Gagal memperbarui status.";
            }
            $stmt->close();
        } else {
            $error_message = "❌ Status tidak valid!";
        }
    }
}

// Proses hapus data dengan menghapus file gambar juga
if(isset($_GET['delete']) && isset($_GET['id']) && isset($_GET['type'])) {
    if(!isset($_GET['token']) || $_GET['token'] !== $_SESSION['csrf_token']) {
        $error_message = "❌ Token keamanan tidak valid!";
    } else {
        $id = (int)$_GET['id'];
        $type = $_GET['type'];
        
        if($id > 0 && in_array($type, ['lost', 'found'])) {
            $table = ($type == 'lost') ? 'lost_items' : 'found_items';
            $upload_dir = "../assets/uploads/";
            
            // Ambil data untuk mendapatkan nama file gambar
            $select = "SELECT foto_barang FROM $table WHERE id = ?";
            $stmt = $conn->prepare($select);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $data = $result->fetch_assoc();
            
            if($data) {
                // Hapus file gambar jika ada
                if(!empty($data['foto_barang'])) {
                    $file_path = $upload_dir . $data['foto_barang'];
                    if(file_exists($file_path)) {
                        if(unlink($file_path)) {
                            error_log("File gambar dihapus: " . $file_path);
                        } else {
                            error_log("Gagal menghapus file gambar: " . $file_path);
                        }
                    } else {
                        error_log("File gambar tidak ditemukan: " . $file_path);
                    }
                }
                
                // Hapus data dari database
                $query = "DELETE FROM $table WHERE id = ?";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("i", $id);
                
                if ($stmt->execute()) {
                    $success_message = "✅ Data berhasil dihapus! File gambar juga ikut terhapus.";
                    error_log("Data $type ID $id dihapus oleh admin ID: $admin_id");
                } else {
                    $error_message = "❌ Gagal menghapus data.";
                }
            } else {
                $error_message = "❌ Data tidak ditemukan!";
            }
            $stmt->close();
        }
    }
}

// Ambil statistik
$stats_lost = $conn->query("SELECT status, COUNT(*) as total FROM lost_items GROUP BY status");
$stats_found = $conn->query("SELECT status, COUNT(*) as total FROM found_items GROUP BY status");

// Ambil semua data dengan pagination
$page_lost = isset($_GET['page_lost']) ? max(1, (int)$_GET['page_lost']) : 1;
$page_found = isset($_GET['page_found']) ? max(1, (int)$_GET['page_found']) : 1;
$limit = 10;

$offset_lost = ($page_lost - 1) * $limit;
$offset_found = ($page_found - 1) * $limit;

$total_lost = $conn->query("SELECT COUNT(*) as total FROM lost_items")->fetch_assoc()['total'] ?? 0;
$total_found = $conn->query("SELECT COUNT(*) as total FROM found_items")->fetch_assoc()['total'] ?? 0;
$total_pages_lost = ceil($total_lost / $limit);
$total_pages_found = ceil($total_found / $limit);

$lost_items = $conn->query("SELECT * FROM lost_items ORDER BY created_at DESC LIMIT $limit OFFSET $offset_lost");
$found_items = $conn->query("SELECT * FROM found_items ORDER BY created_at DESC LIMIT $limit OFFSET $offset_found");

// Ambil data user untuk ditampilkan
$user_data = [];
if ($admin_id) {
    $query_user = "SELECT * FROM users WHERE id = ?";
    $user_stmt = $conn->prepare($query_user);
    $user_stmt->bind_param("i", $admin_id);
    $user_stmt->execute();
    $user_result = $user_stmt->get_result();
    $user_data = $user_result->fetch_assoc();
    $user_stmt->close();
}

// Hitung waktu sejak login
$login_time = $_SESSION['login_time'] ?? time();
$time_online = time() - $login_time;
$hours = floor($time_online / 3600);
$minutes = floor(($time_online % 3600) / 60);

// Regenerasi session ID secara periodik untuk keamanan
if(!isset($_SESSION['last_regeneration']) || (time() - $_SESSION['last_regeneration'] > 300)) {
    session_regenerate_id(true);
    $_SESSION['last_regeneration'] = time();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin • LOFO</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        /* ===== PREMIUM DARK THEME WITH GRADIENTS ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --bg-primary: #0A0F1E;
            --bg-secondary: #151B2B;
            --bg-card: rgba(21, 27, 43, 0.95);
            --primary: #6366F1;
            --primary-dark: #4F46E5;
            --primary-light: #818CF8;
            --secondary: #EC4899;
            --secondary-dark: #DB2777;
            --success: #10B981;
            --warning: #F59E0B;
            --danger: #EF4444;
            --info: #14B8A6;
            --gradient-primary: linear-gradient(135deg, #6366F1, #8B5CF6);
            --gradient-secondary: linear-gradient(135deg, #EC4899, #8B5CF6);
            --gradient-success: linear-gradient(135deg, #10B981, #14B8A6);
            --gradient-warning: linear-gradient(135deg, #F59E0B, #FBBF24);
            --gradient-danger: linear-gradient(135deg, #EF4444, #F87171);
            --text-primary: #FFFFFF;
            --text-secondary: #94A3B8;
            --text-muted: #64748B;
            --shadow-sm: 0 4px 6px rgba(0, 0, 0, 0.1);
            --shadow-md: 0 10px 15px rgba(0, 0, 0, 0.2);
            --shadow-lg: 0 20px 25px rgba(0, 0, 0, 0.3);
            --shadow-xl: 0 30px 40px rgba(0, 0, 0, 0.4);
            --shadow-2xl: 0 40px 50px rgba(0, 0, 0, 0.5);
            --shadow-glow: 0 0 40px rgba(99, 102, 241, 0.3);
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --radius-xl: 20px;
            --radius-2xl: 24px;
            --radius-3xl: 32px;
            --radius-full: 9999px;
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

        .gradient-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(120px);
            opacity: 0.15;
            mix-blend-mode: screen;
            animation: orbFloat 25s ease-in-out infinite;
        }

        .orb-1 {
            width: 800px;
            height: 800px;
            background: var(--primary);
            top: -300px;
            right: -300px;
            animation-delay: 0s;
        }

        .orb-2 {
            width: 700px;
            height: 700px;
            background: var(--secondary);
            bottom: -300px;
            left: -300px;
            animation-delay: 7s;
        }

        .orb-3 {
            width: 600px;
            height: 600px;
            background: var(--success);
            top: 50%;
            left: 30%;
            transform: translate(-50%, -50%);
            animation-delay: 14s;
            opacity: 0.1;
        }

        .noise-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIzMDAiIGhlaWdodD0iMzAwIj48ZmlsdGVyIGlkPSJmIj48ZmVUdXJidWxlbmNlIHR5cGU9ImZyYWN0YWxOb2lzZSIgYmFzZUZyZXF1ZW5jeT0iLjc0IiBudW1PY3RhdmVzPSIzIiAvPjwvZmlsdGVyPjxyZWN0IHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiIGZpbHRlcj0idXJsKCNmKSIgb3BhY2l0eT0iMC4wMjUiIC8+PC9zdmc+');
            opacity: 0.1;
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
                linear-gradient(rgba(99, 102, 241, 0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(99, 102, 241, 0.05) 1px, transparent 1px);
            background-size: 60px 60px;
            pointer-events: none;
            z-index: -1;
        }

        .vignette-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at center, transparent 0%, rgba(10, 15, 30, 0.8) 100%);
            pointer-events: none;
            z-index: -1;
        }

        @keyframes orbFloat {
            0%, 100% { transform: translate(0, 0) scale(1); }
            25% { transform: translate(50px, -50px) scale(1.1); }
            50% { transform: translate(-30px, 40px) scale(0.95); }
            75% { transform: translate(-50px, -30px) scale(1.05); }
        }

        /* ===== CONTAINER ===== */
        .container-fluid {
            position: relative;
            z-index: 10;
            padding: var(--space-2xl) var(--space-3xl);
        }

        /* ===== NAVBAR PREMIUM ===== */
        .navbar-premium {
            background: rgba(21, 27, 43, 0.8);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(99, 102, 241, 0.2);
            padding: var(--space-lg) 0;
            margin-bottom: var(--space-3xl);
            box-shadow: var(--shadow-md);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-brand-premium {
            display: flex;
            align-items: center;
            gap: var(--space-sm);
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--text-primary);
            text-decoration: none;
        }

        .navbar-brand-premium i {
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 2rem;
        }

        .navbar-brand-premium span span {
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: var(--space-xl);
        }

        .user-avatar {
            width: 50px;
            height: 50px;
            background: var(--gradient-primary);
            border-radius: var(--radius-lg);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            font-weight: 700;
            box-shadow: var(--shadow-glow);
        }

        .user-details {
            display: flex;
            flex-direction: column;
        }

        .user-name {
            font-weight: 700;
            color: var(--text-primary);
            font-size: 1rem;
        }

        .user-role {
            font-size: 0.8rem;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-logout {
            background: rgba(239, 68, 68, 0.1);
            color: #FCA5A5;
            border: 1px solid rgba(239, 68, 68, 0.3);
            padding: var(--space-sm) var(--space-2xl);
            border-radius: var(--radius-full);
            font-weight: 600;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: var(--space-sm);
            transition: all 0.3s;
            text-decoration: none;
        }

        .btn-logout:hover {
            background: rgba(239, 68, 68, 0.2);
            border-color: var(--danger);
            transform: translateY(-2px);
            box-shadow: var(--shadow-glow);
            color: white;
        }

        /* ===== SIDEBAR ===== */
        .sidebar-premium {
            background: rgba(21, 27, 43, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(99, 102, 241, 0.2);
            border-radius: var(--radius-2xl);
            overflow: hidden;
            box-shadow: var(--shadow-lg);
            position: sticky;
            top: 100px;
            margin-bottom: var(--space-2xl);
        }

        .sidebar-header {
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.2), rgba(139, 92, 246, 0.1));
            color: var(--text-primary);
            padding: var(--space-xl) var(--space-2xl);
            font-weight: 700;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: var(--space-sm);
            border-bottom: 1px solid rgba(99, 102, 241, 0.2);
        }

        .sidebar-header i {
            color: var(--primary);
        }

        .sidebar-menu {
            padding: var(--space-lg);
        }

        .sidebar-item {
            display: flex;
            align-items: center;
            gap: var(--space-md);
            padding: var(--space-md) var(--space-xl);
            border-radius: var(--radius-lg);
            color: var(--text-secondary);
            text-decoration: none;
            transition: all 0.3s;
            margin-bottom: var(--space-xs);
            font-weight: 500;
            cursor: pointer;
            border: none;
            background: transparent;
            width: 100%;
            text-align: left;
        }

        .sidebar-item i {
            width: 22px;
            font-size: 1.2rem;
            color: var(--primary);
        }

        .sidebar-item:hover {
            background: rgba(99, 102, 241, 0.1);
            color: var(--text-primary);
            transform: translateX(5px);
        }

        .sidebar-item.active {
            background: rgba(99, 102, 241, 0.15);
            color: var(--text-primary);
            font-weight: 600;
            border-left: 4px solid var(--primary);
        }

        /* ===== STATISTICS CARDS ===== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: var(--space-xl);
            margin-bottom: var(--space-3xl);
        }

        .stat-card-premium {
            background: rgba(21, 27, 43, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(99, 102, 241, 0.2);
            border-radius: var(--radius-2xl);
            padding: var(--space-2xl);
            box-shadow: var(--shadow-md);
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }

        .stat-card-premium::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 6px;
            height: 100%;
            background: var(--gradient-primary);
            opacity: 0;
            transition: opacity 0.3s;
        }

        .stat-card-premium:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-xl), var(--shadow-glow);
        }

        .stat-card-premium:hover::before {
            opacity: 1;
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: var(--space-lg);
        }

        .stat-title {
            font-size: 0.9rem;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: var(--radius-lg);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
        }

        .stat-icon.lost { background: var(--gradient-danger); }
        .stat-icon.found { background: var(--gradient-warning); }
        .stat-icon.returned { background: var(--gradient-success); }

        .stat-value {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--text-primary);
            line-height: 1;
            margin-bottom: var(--space-xs);
        }

        .stat-detail {
            font-size: 0.9rem;
            color: var(--text-secondary);
            display: flex;
            gap: var(--space-lg);
            flex-wrap: wrap;
        }

        .stat-detail span {
            display: flex;
            align-items: center;
            gap: var(--space-xs);
        }

        .stat-detail i {
            color: var(--primary);
        }

        /* ===== CARDS TABEL ===== */
        .table-card {
            background: rgba(21, 27, 43, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(99, 102, 241, 0.2);
            border-radius: var(--radius-2xl);
            overflow: hidden;
            box-shadow: var(--shadow-lg);
            margin-bottom: var(--space-3xl);
        }

        .card-header-premium {
            padding: var(--space-xl) var(--space-2xl);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: var(--space-lg);
            border-bottom: 2px solid rgba(99, 102, 241, 0.2);
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.1), transparent);
        }

        .card-header-premium.lost {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.1), transparent);
        }

        .card-header-premium.found {
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.1), transparent);
        }

        .header-title {
            display: flex;
            align-items: center;
            gap: var(--space-md);
        }

        .header-title i {
            font-size: 2rem;
        }

        .header-title.lost i {
            background: var(--gradient-danger);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .header-title.found i {
            background: var(--gradient-warning);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .header-title h3 {
            margin: 0;
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--text-primary);
        }

        .badge-count {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(99, 102, 241, 0.2);
            padding: var(--space-sm) var(--space-xl);
            border-radius: var(--radius-full);
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--text-secondary);
        }

        /* ===== TABEL MODERN ===== */
        .table-responsive {
            overflow-x: auto;
        }

        .table-premium {
            width: 100%;
            border-collapse: collapse;
        }

        .table-premium thead th {
            background: rgba(10, 15, 30, 0.6);
            padding: var(--space-lg) var(--space-xl);
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-secondary);
            border-bottom: 2px solid rgba(99, 102, 241, 0.2);
            white-space: nowrap;
        }

        .table-premium tbody td {
            padding: var(--space-lg) var(--space-xl);
            vertical-align: middle;
            border-bottom: 1px solid rgba(99, 102, 241, 0.1);
            color: var(--text-primary);
            font-size: 0.95rem;
        }

        .table-premium tbody tr {
            transition: all 0.2s;
        }

        .table-premium tbody tr:hover {
            background: rgba(99, 102, 241, 0.05);
        }

        /* ===== STATUS BADGE ===== */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: var(--space-xs);
            padding: var(--space-xs) var(--space-lg);
            border-radius: var(--radius-full);
            font-size: 0.8rem;
            font-weight: 600;
        }

        .status-badge.hilang {
            background: rgba(239, 68, 68, 0.1);
            color: #FCA5A5;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }
        .status-badge.ditemukan {
            background: rgba(245, 158, 11, 0.1);
            color: #FCD34D;
            border: 1px solid rgba(245, 158, 11, 0.3);
        }
        .status-badge.dikembalikan {
            background: rgba(16, 185, 129, 0.1);
            color: #6EE7B7;
            border: 1px solid rgba(16, 185, 129, 0.3);
        }

        /* ===== FORM SELECT ===== */
        .status-select {
            background: rgba(10, 15, 30, 0.6);
            border: 1px solid rgba(99, 102, 241, 0.2);
            border-radius: var(--radius-lg);
            padding: var(--space-sm) var(--space-lg);
            font-size: 0.85rem;
            color: var(--text-primary);
            cursor: pointer;
            transition: all 0.2s;
            min-width: 140px;
            border-bottom: 3px solid rgba(99, 102, 241, 0.2);
        }

        .status-select:focus {
            border-color: var(--primary);
            border-bottom-color: var(--primary);
            outline: none;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.2);
        }

        .status-select option {
            background: var(--bg-secondary);
            color: var(--text-primary);
        }

        /* ===== ACTION BUTTONS ===== */
        .action-group {
            display: flex;
            gap: var(--space-sm);
            flex-wrap: wrap;
        }

        .btn-action {
            width: 38px;
            height: 38px;
            border-radius: var(--radius-md);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            transition: all 0.2s;
            color: white;
            text-decoration: none;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(99, 102, 241, 0.2);
        }

        .btn-view {
            background: rgba(99, 102, 241, 0.1);
            color: var(--primary);
        }
        .btn-view:hover {
            background: var(--gradient-primary);
            color: white;
            transform: translateY(-2px);
            box-shadow: var(--shadow-glow);
        }

        .btn-delete {
            background: rgba(239, 68, 68, 0.1);
            color: #FCA5A5;
        }
        .btn-delete:hover {
            background: var(--gradient-danger);
            color: white;
            transform: translateY(-2px);
            box-shadow: var(--shadow-glow);
        }

        /* ===== PAGINATION ===== */
        .pagination-premium {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: var(--space-sm);
            padding: var(--space-xl) var(--space-2xl);
            flex-wrap: wrap;
            border-top: 1px solid rgba(99, 102, 241, 0.1);
        }

        .page-link {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: var(--radius-md);
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(99, 102, 241, 0.2);
            color: var(--text-secondary);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s;
        }

        .page-link:hover,
        .page-link.active {
            background: var(--gradient-primary);
            color: white;
            border-color: transparent;
            transform: translateY(-2px);
            box-shadow: var(--shadow-glow);
        }

        /* ===== NOTIFICATION ===== */
        .notification-premium {
            background: rgba(21, 27, 43, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(99, 102, 241, 0.2);
            border-radius: var(--radius-xl);
            padding: var(--space-lg) var(--space-2xl);
            margin-bottom: var(--space-2xl);
            display: flex;
            align-items: center;
            gap: var(--space-lg);
            box-shadow: var(--shadow-lg);
            animation: slideIn 0.3s ease;
            border-left: 6px solid;
        }

        .notification-premium.success {
            border-left-color: var(--success);
            background: rgba(16, 185, 129, 0.1);
        }
        .notification-premium.error {
            border-left-color: var(--danger);
            background: rgba(239, 68, 68, 0.1);
        }

        .notification-premium i {
            font-size: 1.5rem;
        }

        .notification-premium.success i {
            color: var(--success);
        }
        .notification-premium.error i {
            color: var(--danger);
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ===== ONLINE TIME BADGE ===== */
        .online-time {
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.3);
            border-radius: var(--radius-full);
            padding: var(--space-xs) var(--space-lg);
            font-size: 0.8rem;
            color: #A7F3D0;
            display: inline-flex;
            align-items: center;
            gap: var(--space-xs);
            margin-left: var(--space-lg);
        }

        .online-time i {
            color: var(--success);
        }

        /* ===== RESPONSIVE ===== */
        @media (min-width: 1400px) {
            .container-fluid {
                max-width: 1600px;
                margin: 0 auto;
            }
        }

        @media (max-width: 1200px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 992px) {
            .sidebar-premium {
                position: static;
                margin-bottom: var(--space-2xl);
            }
            
            .col-lg-3, .col-lg-9 {
                width: 100%;
            }
        }

        @media (max-width: 768px) {
            .container-fluid {
                padding: var(--space-lg);
            }
            
            .navbar-brand-premium span:not(.text-gradient) {
                display: none;
            }
            
            .user-info {
                gap: var(--space-md);
            }
            
            .user-details {
                display: none;
            }
            
            .btn-logout span {
                display: none;
            }
            
            .btn-logout {
                padding: var(--space-sm) var(--space-lg);
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
                gap: var(--space-lg);
            }

            .stat-card-premium {
                padding: var(--space-lg);
            }

            .stat-value {
                font-size: 2rem;
            }

            .stat-detail {
                font-size: 0.85rem;
                gap: var(--space-md);
            }
            
            .table-premium thead {
                display: none;
            }
            
            .table-premium tbody td {
                display: block;
                padding: var(--space-md) var(--space-lg);
                text-align: right;
                border-bottom: 1px dashed rgba(99, 102, 241, 0.2);
            }
            
            .table-premium tbody td:before {
                content: attr(data-label);
                float: left;
                font-weight: 600;
                color: var(--text-secondary);
                text-transform: uppercase;
                font-size: 0.8rem;
            }
            
            .table-premium tbody tr {
                display: block;
                margin-bottom: var(--space-lg);
                border: 1px solid rgba(99, 102, 241, 0.2);
                border-radius: var(--radius-xl);
                background: rgba(21, 27, 43, 0.5);
            }
            
            .action-group {
                justify-content: flex-end;
            }

            .card-header-premium {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .pagination-premium {
                gap: var(--space-xs);
            }
            
            .page-link {
                width: 35px;
                height: 35px;
            }
        }

        @media (max-width: 576px) {
            .stat-detail {
                flex-direction: column;
                gap: var(--space-xs);
            }

            .stat-detail span {
                justify-content: flex-start;
            }

            .action-group {
                flex-wrap: nowrap;
            }

            .btn-action {
                width: 42px;
                height: 42px;
            }
        }

        /* ===== CUSTOM SCROLLBAR ===== */
        ::-webkit-scrollbar {
            width: 10px;
            height: 10px;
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

        /* ===== LOADING SPINNER ===== */
        .spin {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        /* ===== UTILITY ===== */
        .text-gradient {
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body>
    <!-- PREMIUM ANIMATED BACKGROUND -->
    <div class="premium-bg">
        <div class="gradient-orb orb-1"></div>
        <div class="gradient-orb orb-2"></div>
        <div class="gradient-orb orb-3"></div>
        <div class="noise-overlay"></div>
        <div class="grid-overlay"></div>
        <div class="vignette-overlay"></div>
    </div>

    <!-- NAVBAR PREMIUM -->
    <nav class="navbar-premium">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center">
                <a href="dashboard.php" class="navbar-brand-premium">
                    <i class="bi bi-shield-lock"></i>
                    <span>LOFO <span>ADMIN</span></span>
                </a>
                
                <div class="user-info">
                    <div class="online-time">
                        <i class="bi bi-clock"></i>
                        <?php 
                        if($hours > 0) {
                            echo $hours . " jam " . $minutes . " menit";
                        } else {
                            echo $minutes . " menit";
                        }
                        ?>
                    </div>
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($_SESSION['admin_nama'] ?? 'A', 0, 1)); ?>
                    </div>
                    <div class="user-details">
                        <span class="user-name"><?php echo htmlspecialchars($_SESSION['admin_nama'] ?? 'Admin'); ?></span>
                        <span class="user-role">Administrator</span>
                    </div>
                    <a href="logout.php" class="btn-logout" onclick="return confirm('Yakin ingin logout?')">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Logout</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <!-- Notifications -->
        <?php if(isset($success_message)): ?>
            <div class="notification-premium success">
                <i class="bi bi-check-circle-fill"></i>
                <span><?php echo $success_message; ?></span>
            </div>
        <?php endif; ?>
        
        <?php if(isset($error_message)): ?>
            <div class="notification-premium error">
                <i class="bi bi-exclamation-circle-fill"></i>
                <span><?php echo $error_message; ?></span>
            </div>
        <?php endif; ?>
        
        <!-- PASSWORD WARNING TELAH DIHAPUS -->

        <div class="row g-4">
            <div class="col-lg-3">
                <!-- SIDEBAR PREMIUM -->
                <div class="sidebar-premium">
                    <div class="sidebar-header">
                        <i class="bi bi-grid"></i>
                        Menu Admin
                    </div>
                    <div class="sidebar-menu">
                        <a href="#stats" class="sidebar-item active" onclick="smoothScroll('stats')">
                            <i class="bi bi-bar-chart"></i>
                            Statistik
                        </a>
                        <a href="#lost-items" class="sidebar-item" onclick="smoothScroll('lost-items')">
                            <i class="bi bi-exclamation-triangle"></i>
                            Barang Hilang
                        </a>
                        <a href="#found-items" class="sidebar-item" onclick="smoothScroll('found-items')">
                            <i class="bi bi-gift"></i>
                            Barang Temuan
                        </a>
                        <a href="../index.php" class="sidebar-item" target="_blank">
                            <i class="bi bi-house-door"></i>
                            Kembali ke Website
                        </a>
                    </div>
                </div>

                <!-- QUICK STATS -->
                <div class="sidebar-premium" id="stats">
                    <div class="sidebar-header">
                        <i class="bi bi-pie-chart"></i>
                        Statistik Cepat
                    </div>
                    <div class="p-3">
                        <?php
                        // Reset pointer statistik
                        $stats_lost = $conn->query("SELECT status, COUNT(*) as total FROM lost_items GROUP BY status");
                        $stats_found = $conn->query("SELECT status, COUNT(*) as total FROM found_items GROUP BY status");
                        
                        $stat_lost_array = [];
                        $stat_found_array = [];
                        while($row = $stats_lost->fetch_assoc()) $stat_lost_array[$row['status']] = $row['total'];
                        while($row = $stats_found->fetch_assoc()) $stat_found_array[$row['status']] = $row['total'];
                        ?>
                        
                        <div class="stats-grid" style="grid-template-columns: 1fr; gap: var(--space-lg);">
                            <div class="stat-card-premium">
                                <div class="stat-header">
                                    <span class="stat-title">Barang Hilang</span>
                                    <div class="stat-icon lost">
                                        <i class="bi bi-box-seam"></i>
                                    </div>
                                </div>
                                <div class="stat-value"><?php echo array_sum($stat_lost_array); ?></div>
                                <div class="stat-detail">
                                    <span><i class="bi bi-exclamation-circle"></i> Hilang: <?php echo $stat_lost_array['hilang'] ?? 0; ?></span>
                                    <span><i class="bi bi-search"></i> Ditemukan: <?php echo $stat_lost_array['ditemukan'] ?? 0; ?></span>
                                    <span><i class="bi bi-check-circle"></i> Kembali: <?php echo $stat_lost_array['dikembalikan'] ?? 0; ?></span>
                                </div>
                            </div>
                            
                            <div class="stat-card-premium">
                                <div class="stat-header">
                                    <span class="stat-title">Barang Temuan</span>
                                    <div class="stat-icon found">
                                        <i class="bi bi-gift"></i>
                                    </div>
                                </div>
                                <div class="stat-value"><?php echo array_sum($stat_found_array); ?></div>
                                <div class="stat-detail">
                                    <span><i class="bi bi-search"></i> Ditemukan: <?php echo $stat_found_array['ditemukan'] ?? 0; ?></span>
                                    <span><i class="bi bi-check-circle"></i> Dikembalikan: <?php echo $stat_found_array['dikembalikan'] ?? 0; ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-9">
                <!-- BARANG HILANG TABLE -->
                <div class="table-card" id="lost-items">
                    <div class="card-header-premium lost">
                        <div class="header-title lost">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                            <h3>Barang Hilang</h3>
                        </div>
                        <span class="badge-count">Total: <?php echo $total_lost; ?> barang</span>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table-premium">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nama Barang</th>
                                    <th>Pelapor</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($lost_items && $lost_items->num_rows > 0): ?>
                                    <?php while($item = $lost_items->fetch_assoc()): ?>
                                    <tr>
                                        <td data-label="ID">#<?php echo $item['id']; ?></td>
                                        <td data-label="Nama Barang"><strong><?php echo htmlspecialchars($item['nama_barang']); ?></strong></td>
                                        <td data-label="Pelapor"><?php echo htmlspecialchars($item['nama_pelapor']); ?></td>
                                        <td data-label="Tanggal"><?php echo date('d/m/Y', strtotime($item['tanggal_hilang'])); ?></td>
                                        <td data-label="Status">
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                                                <input type="hidden" name="type" value="lost">
                                                <input type="hidden" name="update_status" value="1">
                                                <select name="status" class="status-select" onchange="this.form.submit()">
                                                    <option value="hilang" <?php echo ($item['status'] == 'hilang') ? 'selected' : ''; ?>>🏷️ Hilang</option>
                                                    <option value="ditemukan" <?php echo ($item['status'] == 'ditemukan') ? 'selected' : ''; ?>>🔍 Ditemukan</option>
                                                    <option value="dikembalikan" <?php echo ($item['status'] == 'dikembalikan') ? 'selected' : ''; ?>>✅ Dikembalikan</option>
                                                </select>
                                            </form>
                                        </td>
                                        <td data-label="Aksi">
                                            <div class="action-group">
                                                <a href="../detail-barang.php?type=lost&id=<?php echo $item['id']; ?>" 
                                                   class="btn-action btn-view" target="_blank" title="Lihat Detail">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="dashboard.php?delete=1&id=<?php echo $item['id']; ?>&type=lost&token=<?php echo $_SESSION['csrf_token']; ?>" 
                                                   class="btn-action btn-delete" 
                                                   onclick="return confirm('⚠️ PERINGATAN: Data dan file gambar akan dihapus secara permanen! Lanjutkan?')"
                                                   title="Hapus Data">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" style="text-align: center; padding: 50px;">
                                            <i class="bi bi-inbox" style="font-size: 3rem; color: var(--text-muted);"></i>
                                            <p style="margin-top: var(--space-lg); color: var(--text-secondary);">Belum ada data barang hilang.</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- PAGINATION -->
                    <?php if($total_pages_lost > 1): ?>
                    <div class="pagination-premium">
                        <?php for($i = 1; $i <= $total_pages_lost; $i++): ?>
                            <a href="?page_lost=<?php echo $i; ?>&page_found=<?php echo $page_found; ?>#lost-items" 
                               class="page-link <?php echo ($page_lost == $i) ? 'active' : ''; ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- BARANG TEMUAN TABLE -->
                <div class="table-card" id="found-items">
                    <div class="card-header-premium found">
                        <div class="header-title found">
                            <i class="bi bi-gift-fill"></i>
                            <h3>Barang Temuan</h3>
                        </div>
                        <span class="badge-count">Total: <?php echo $total_found; ?> barang</span>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table-premium">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nama Barang</th>
                                    <th>Penemu</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($found_items && $found_items->num_rows > 0): ?>
                                    <?php while($item = $found_items->fetch_assoc()): ?>
                                    <tr>
                                        <td data-label="ID">#<?php echo $item['id']; ?></td>
                                        <td data-label="Nama Barang"><strong><?php echo htmlspecialchars($item['nama_barang']); ?></strong></td>
                                        <td data-label="Penemu"><?php echo htmlspecialchars($item['nama_penemu']); ?></td>
                                        <td data-label="Tanggal"><?php echo date('d/m/Y', strtotime($item['tanggal_ditemukan'])); ?></td>
                                        <td data-label="Status">
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                                                <input type="hidden" name="type" value="found">
                                                <input type="hidden" name="update_status" value="1">
                                                <select name="status" class="status-select" onchange="this.form.submit()">
                                                    <option value="ditemukan" <?php echo ($item['status'] == 'ditemukan') ? 'selected' : ''; ?>>🔍 Ditemukan</option>
                                                    <option value="dikembalikan" <?php echo ($item['status'] == 'dikembalikan') ? 'selected' : ''; ?>>✅ Dikembalikan</option>
                                                </select>
                                            </form>
                                        </td>
                                        <td data-label="Aksi">
                                            <div class="action-group">
                                                <a href="../detail-barang.php?type=found&id=<?php echo $item['id']; ?>" 
                                                   class="btn-action btn-view" target="_blank" title="Lihat Detail">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="dashboard.php?delete=1&id=<?php echo $item['id']; ?>&type=found&token=<?php echo $_SESSION['csrf_token']; ?>" 
                                                   class="btn-action btn-delete" 
                                                   onclick="return confirm('⚠️ PERINGATAN: Data dan file gambar akan dihapus secara permanen! Lanjutkan?')"
                                                   title="Hapus Data">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" style="text-align: center; padding: 50px;">
                                            <i class="bi bi-inbox" style="font-size: 3rem; color: var(--text-muted);"></i>
                                            <p style="margin-top: var(--space-lg); color: var(--text-secondary);">Belum ada data barang temuan.</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- PAGINATION -->
                    <?php if($total_pages_found > 1): ?>
                    <div class="pagination-premium">
                        <?php for($i = 1; $i <= $total_pages_found; $i++): ?>
                            <a href="?page_lost=<?php echo $page_lost; ?>&page_found=<?php echo $i; ?>#found-items" 
                               class="page-link <?php echo ($page_found == $i) ? 'active' : ''; ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Smooth scroll ke section
        function smoothScroll(target) {
            document.getElementById(target).scrollIntoView({
                behavior: 'smooth'
            });
            
            // Update active class
            document.querySelectorAll('.sidebar-item').forEach(item => {
                item.classList.remove('active');
                if (item.getAttribute('onclick')?.includes(target)) {
                    item.classList.add('active');
                }
            });
        }

        // Auto hide notification
        setTimeout(() => {
            document.querySelectorAll('.notification-premium').forEach(notif => {
                notif.style.transition = 'opacity 0.5s';
                notif.style.opacity = '0';
                setTimeout(() => notif.remove(), 500);
            });
        }, 5000);

        // Highlight active menu berdasarkan scroll
        window.addEventListener('scroll', function() {
            const sections = ['stats', 'lost-items', 'found-items'];
            const scrollPos = window.scrollY + 150;
            
            sections.forEach(section => {
                const element = document.getElementById(section);
                if (element) {
                    const top = element.offsetTop;
                    const bottom = top + element.offsetHeight;
                    
                    if (scrollPos >= top && scrollPos < bottom) {
                        document.querySelectorAll('.sidebar-item').forEach(item => {
                            item.classList.remove('active');
                            if (item.getAttribute('onclick')?.includes(section)) {
                                item.classList.add('active');
                            }
                        });
                    }
                }
            });
        });
    </script>
</body>
</html>