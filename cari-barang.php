<?php
require_once 'config/database.php';
include 'includes/header.php';

// Fungsi untuk validasi dan sanitasi input
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Ambil parameter pencarian dan filter dengan validasi
$keyword = isset($_GET['keyword']) ? sanitize_input($_GET['keyword']) : '';
$jenis_barang = isset($_GET['jenis_barang']) ? sanitize_input($_GET['jenis_barang']) : '';
$tipe_barang = isset($_GET['tipe_barang']) && in_array($_GET['tipe_barang'], ['semua', 'hilang', 'ditemukan']) ? $_GET['tipe_barang'] : 'semua';
$tanggal_awal = isset($_GET['tanggal_awal']) ? sanitize_input($_GET['tanggal_awal']) : '';
$tanggal_akhir = isset($_GET['tanggal_akhir']) ? sanitize_input($_GET['tanggal_akhir']) : '';
$lokasi = isset($_GET['lokasi']) ? sanitize_input($_GET['lokasi']) : '';
$sort_by = isset($_GET['sort_by']) && in_array($_GET['sort_by'], ['terbaru', 'terlama', 'a-z', 'z-a']) ? $_GET['sort_by'] : 'terbaru';

// Inisialisasi array untuk hasil pencarian
$hasil_lost = [];
$hasil_found = [];
$jumlah_hasil = 0;

// Cek koneksi database
if (!isset($conn) || $conn->connect_error) {
    die("Koneksi database gagal: " . ($conn->connect_error ?? "Unknown error"));
}

// Proses pencarian jika ada keyword atau filter
if ($_SERVER['REQUEST_METHOD'] == 'GET' && 
    (!empty($keyword) || !empty($jenis_barang) || $tipe_barang != 'semua' || 
     !empty($tanggal_awal) || !empty($tanggal_akhir) || !empty($lokasi))) {
    
    // Query untuk barang hilang
    if ($tipe_barang == 'semua' || $tipe_barang == 'hilang') {
        $conditions_lost = [];
        $params_lost = [];
        $types_lost = "";
        
        $query_lost = "SELECT * FROM lost_items WHERE 1=1";
        
        if (!empty($keyword)) {
            $query_lost .= " AND (nama_barang LIKE ? OR deskripsi LIKE ? OR nama_pelapor LIKE ? OR lokasi_hilang LIKE ?)";
            $search_term = "%$keyword%";
            array_push($params_lost, $search_term, $search_term, $search_term, $search_term);
            $types_lost .= "ssss";
        }
        
        if (!empty($jenis_barang)) {
            $query_lost .= " AND jenis_barang = ?";
            array_push($params_lost, $jenis_barang);
            $types_lost .= "s";
        }
        
        if (!empty($tanggal_awal)) {
            $query_lost .= " AND tanggal_hilang >= ?";
            array_push($params_lost, $tanggal_awal);
            $types_lost .= "s";
        }
        
        if (!empty($tanggal_akhir)) {
            $query_lost .= " AND tanggal_hilang <= ?";
            array_push($params_lost, $tanggal_akhir);
            $types_lost .= "s";
        }
        
        if (!empty($lokasi)) {
            $query_lost .= " AND lokasi_hilang LIKE ?";
            $lokasi_term = "%$lokasi%";
            array_push($params_lost, $lokasi_term);
            $types_lost .= "s";
        }
        
        // Sorting
        switch($sort_by) {
            case 'terlama': $query_lost .= " ORDER BY tanggal_hilang ASC"; break;
            case 'a-z': $query_lost .= " ORDER BY nama_barang ASC"; break;
            case 'z-a': $query_lost .= " ORDER BY nama_barang DESC"; break;
            default: $query_lost .= " ORDER BY tanggal_hilang DESC";
        }
        
        try {
            if (!empty($params_lost)) {
                $stmt_lost = $conn->prepare($query_lost);
                if ($stmt_lost) {
                    $stmt_lost->bind_param($types_lost, ...$params_lost);
                    $stmt_lost->execute();
                    $result_lost = $stmt_lost->get_result();
                    if ($result_lost) {
                        $hasil_lost = $result_lost->fetch_all(MYSQLI_ASSOC);
                        $jumlah_hasil += count($hasil_lost);
                    }
                    $stmt_lost->close();
                }
            } else if (empty($keyword) && empty($jenis_barang) && empty($tanggal_awal) && 
                      empty($tanggal_akhir) && empty($lokasi) && $tipe_barang != 'ditemukan') {
                $query_lost_all = "SELECT * FROM lost_items ORDER BY tanggal_hilang DESC";
                $result_lost_all = $conn->query($query_lost_all);
                if ($result_lost_all) {
                    $hasil_lost = $result_lost_all->fetch_all(MYSQLI_ASSOC);
                    $jumlah_hasil += count($hasil_lost);
                }
            }
        } catch (Exception $e) {
            error_log("Error dalam query lost_items: " . $e->getMessage());
        }
    }
    
    // Query untuk barang ditemukan
    if ($tipe_barang == 'semua' || $tipe_barang == 'ditemukan') {
        $params_found = [];
        $types_found = "";
        
        $query_found = "SELECT * FROM found_items WHERE 1=1";
        
        if (!empty($keyword)) {
            $query_found .= " AND (nama_barang LIKE ? OR deskripsi LIKE ? OR nama_penemu LIKE ? OR lokasi_ditemukan LIKE ?)";
            $search_term = "%$keyword%";
            array_push($params_found, $search_term, $search_term, $search_term, $search_term);
            $types_found .= "ssss";
        }
        
        if (!empty($jenis_barang)) {
            $query_found .= " AND jenis_barang = ?";
            array_push($params_found, $jenis_barang);
            $types_found .= "s";
        }
        
        if (!empty($tanggal_awal)) {
            $query_found .= " AND tanggal_ditemukan >= ?";
            array_push($params_found, $tanggal_awal);
            $types_found .= "s";
        }
        
        if (!empty($tanggal_akhir)) {
            $query_found .= " AND tanggal_ditemukan <= ?";
            array_push($params_found, $tanggal_akhir);
            $types_found .= "s";
        }
        
        if (!empty($lokasi)) {
            $query_found .= " AND lokasi_ditemukan LIKE ?";
            $lokasi_term = "%$lokasi%";
            array_push($params_found, $lokasi_term);
            $types_found .= "s";
        }
        
        // Sorting
        switch($sort_by) {
            case 'terlama': $query_found .= " ORDER BY tanggal_ditemukan ASC"; break;
            case 'a-z': $query_found .= " ORDER BY nama_barang ASC"; break;
            case 'z-a': $query_found .= " ORDER BY nama_barang DESC"; break;
            default: $query_found .= " ORDER BY tanggal_ditemukan DESC";
        }
        
        try {
            if (!empty($params_found)) {
                $stmt_found = $conn->prepare($query_found);
                if ($stmt_found) {
                    $stmt_found->bind_param($types_found, ...$params_found);
                    $stmt_found->execute();
                    $result_found = $stmt_found->get_result();
                    if ($result_found) {
                        $hasil_found = $result_found->fetch_all(MYSQLI_ASSOC);
                        $jumlah_hasil += count($hasil_found);
                    }
                    $stmt_found->close();
                }
            } else if (empty($keyword) && empty($jenis_barang) && empty($tanggal_awal) && 
                      empty($tanggal_akhir) && empty($lokasi) && $tipe_barang != 'hilang') {
                $query_found_all = "SELECT * FROM found_items ORDER BY tanggal_ditemukan DESC";
                $result_found_all = $conn->query($query_found_all);
                if ($result_found_all) {
                    $hasil_found = $result_found_all->fetch_all(MYSQLI_ASSOC);
                    $jumlah_hasil += count($hasil_found);
                }
            }
        } catch (Exception $e) {
            error_log("Error dalam query found_items: " . $e->getMessage());
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.5, user-scalable=yes">
    <title>Cari Barang • LOFO</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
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
            --secondary-light: #F472B6;
            --success: #10B981;
            --warning: #F59E0B;
            --info: #14B8A6;
            --danger: #EF4444;
            --purple: #8B5CF6;
            
            /* Gradients */
            --gradient-primary: linear-gradient(135deg, #6366F1, #8B5CF6);
            --gradient-secondary: linear-gradient(135deg, #EC4899, #8B5CF6);
            --gradient-success: linear-gradient(135deg, #10B981, #14B8A6);
            --gradient-danger: linear-gradient(135deg, #EF4444, #F87171);
            --gradient-warning: linear-gradient(135deg, #F59E0B, #FBBF24);
            --gradient-dark: linear-gradient(145deg, #0A0F1E, #151B2B);
            --gradient-search: linear-gradient(135deg, #6366F1, #8B5CF6, #EC4899);
            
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
            --shadow-glow-danger: 0 0 30px rgba(239, 68, 68, 0.3);
            --shadow-glow-success: 0 0 30px rgba(16, 185, 129, 0.3);
            --shadow-glow-warning: 0 0 30px rgba(245, 158, 11, 0.3);
            
            /* Border Radius */
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --radius-xl: 20px;
            --radius-2xl: 24px;
            --radius-3xl: 32px;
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

        .gradient-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.15;
            mix-blend-mode: screen;
            animation: orbFloat 20s ease-in-out infinite;
        }

        .orb-1 {
            width: 600px;
            height: 600px;
            background: var(--primary);
            top: -200px;
            right: -200px;
            animation-delay: 0s;
        }

        .orb-2 {
            width: 500px;
            height: 500px;
            background: var(--secondary);
            bottom: -200px;
            left: -200px;
            animation-delay: 5s;
        }

        .orb-3 {
            width: 400px;
            height: 400px;
            background: var(--success);
            top: 50%;
            left: 30%;
            transform: translate(-50%, -50%);
            animation-delay: 10s;
        }

        .orb-4 {
            width: 350px;
            height: 350px;
            background: var(--warning);
            bottom: 20%;
            right: 10%;
            animation-delay: 7s;
            opacity: 0.1;
        }

        .orb-5 {
            width: 450px;
            height: 450px;
            background: var(--purple);
            top: 20%;
            left: 5%;
            animation-delay: 3s;
            opacity: 0.1;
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
            25% { transform: translate(40px, -40px) scale(1.1); }
            50% { transform: translate(-20px, 30px) scale(0.95); }
            75% { transform: translate(-40px, -20px) scale(1.05); }
        }

        /* ===== PREMIUM CONTAINER ===== */
        .premium-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 var(--space-3xl);
            position: relative;
            z-index: 1;
        }

        /* ===== SEARCH HEADER ===== */
        .search-header-premium {
            padding: var(--space-5xl) 0 var(--space-5xl);
            position: relative;
            overflow: hidden;
            text-align: center;
        }

        .search-header-premium::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -20%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.1), transparent 70%);
            border-radius: 50%;
            animation: pulseGlow 8s ease-in-out infinite;
        }

        .search-header-premium::after {
            content: '';
            position: absolute;
            bottom: -50%;
            right: -20%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(236, 72, 153, 0.1), transparent 70%);
            border-radius: 50%;
            animation: pulseGlow 10s ease-in-out infinite reverse;
        }

        @keyframes pulseGlow {
            0%, 100% { opacity: 0.1; transform: scale(1); }
            50% { opacity: 0.2; transform: scale(1.1); }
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

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        .premium-title {
            font-size: clamp(2rem, 5vw, 4rem);
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: var(--space-lg);
            color: var(--text-primary);
            animation: slideInUp 1s ease;
        }

        .premium-gradient-text {
            background: var(--gradient-search);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            position: relative;
            display: inline-block;
        }

        .premium-desc {
            font-size: 1.1rem;
            color: var(--text-secondary);
            max-width: 600px;
            margin: 0 auto var(--space-4xl);
            line-height: 1.6;
            animation: slideInUp 1.2s ease;
        }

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

        /* ===== SEARCH BOX ===== */
        .search-box-premium {
            max-width: 700px;
            margin: var(--space-4xl) auto 0;
            position: relative;
            z-index: 10;
            animation: slideInUp 1.4s ease;
        }

        .search-box-premium .input-group {
            background: rgba(21, 27, 43, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(99, 102, 241, 0.2);
            border-radius: var(--radius-full);
            padding: var(--space-xs);
            box-shadow: var(--shadow-lg), var(--shadow-glow);
        }

        .search-box-premium input {
            background: transparent;
            border: none;
            color: var(--text-primary);
            font-size: 1rem;
            padding: var(--space-lg) var(--space-2xl);
        }

        .search-box-premium input::placeholder {
            color: var(--text-muted);
            font-weight: 300;
        }

        .search-box-premium input:focus {
            box-shadow: none;
            outline: none;
        }

        .search-box-premium button {
            background: var(--gradient-primary);
            border: none;
            color: white;
            padding: 0 var(--space-3xl);
            border-radius: var(--radius-full) !important;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            border-bottom: 3px solid var(--primary-dark);
        }

        .search-box-premium button:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-glow);
        }

        /* ===== QUICK TAGS ===== */
        .quick-tags-premium {
            margin-top: var(--space-2xl);
            display: flex;
            gap: var(--space-sm);
            flex-wrap: wrap;
            justify-content: center;
            animation: slideInUp 1.6s ease;
        }

        .quick-tag-premium {
            background: rgba(21, 27, 43, 0.6);
            backdrop-filter: blur(5px);
            border: 1px solid rgba(99, 102, 241, 0.2);
            color: var(--text-primary);
            padding: var(--space-sm) var(--space-xl);
            border-radius: var(--radius-full);
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: var(--space-xs);
        }

        .quick-tag-premium:hover {
            background: rgba(99, 102, 241, 0.2);
            border-color: var(--primary);
            transform: translateY(-2px);
            box-shadow: var(--shadow-glow);
        }

        .quick-tag-premium i {
            color: var(--primary);
        }

        /* ===== FILTER CARD ===== */
        .filter-card-premium {
            background: rgba(21, 27, 43, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(99, 102, 241, 0.2);
            border-radius: var(--radius-2xl);
            padding: var(--space-3xl);
            margin-bottom: var(--space-3xl);
            box-shadow: var(--shadow-lg), var(--shadow-glow);
            animation: slideInUp 0.8s ease;
        }

        .filter-title-premium {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: var(--space-2xl);
            display: flex;
            align-items: center;
            gap: var(--space-sm);
            border-bottom: 2px solid rgba(99, 102, 241, 0.2);
            padding-bottom: var(--space-lg);
        }

        .filter-title-premium i {
            font-size: 1.3rem;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .form-label-premium {
            color: var(--text-secondary);
            font-weight: 500;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: var(--space-sm);
        }

        .form-control-premium, .form-select-premium {
            background: rgba(10, 15, 30, 0.6);
            border: 1px solid rgba(99, 102, 241, 0.2);
            border-radius: var(--radius-lg);
            padding: 12px 16px;
            color: var(--text-primary);
            font-size: 0.95rem;
            transition: all 0.3s ease;
            border-bottom: 3px solid rgba(99, 102, 241, 0.2);
            width: 100%;
        }

        .form-control-premium:focus, .form-select-premium:focus {
            background: rgba(10, 15, 30, 0.8);
            border-color: var(--primary);
            border-bottom-color: var(--primary);
            box-shadow: 0 6px 12px rgba(99, 102, 241, 0.2);
            color: var(--text-primary);
            outline: none;
        }

        .form-control-premium::placeholder {
            color: var(--text-muted);
        }

        .form-select-premium option {
            background: var(--bg-secondary);
            color: var(--text-primary);
        }

        .btn-filter-premium {
            background: var(--gradient-primary);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: var(--radius-lg);
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            border-bottom: 3px solid var(--primary-dark);
        }

        .btn-filter-premium:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-glow);
            color: white;
        }

        .btn-reset-premium {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(99, 102, 241, 0.2);
            color: var(--text-primary);
            padding: 12px 30px;
            border-radius: var(--radius-lg);
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            text-decoration: none;
            border-bottom: 3px solid rgba(99, 102, 241, 0.2);
        }

        .btn-reset-premium:hover {
            background: rgba(239, 68, 68, 0.1);
            border-color: var(--danger);
            color: #FCA5A5;
        }

        /* ===== ACTIVE FILTERS ===== */
        .active-filters-premium {
            background: rgba(21, 27, 43, 0.7);
            backdrop-filter: blur(10px);
            border-left: 6px solid var(--primary);
            border-radius: var(--radius-xl);
            padding: var(--space-lg) var(--space-2xl);
            margin-bottom: var(--space-2xl);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: var(--space-md);
            box-shadow: var(--shadow-md);
        }

        .filter-badge-premium {
            background: rgba(99, 102, 241, 0.1);
            border: 1px solid rgba(99, 102, 241, 0.2);
            color: var(--text-primary);
            padding: var(--space-xs) var(--space-lg);
            border-radius: var(--radius-full);
            font-size: 0.85rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: var(--space-xs);
        }

        .filter-badge-premium i {
            color: var(--primary);
        }

        /* ===== RESULTS SUMMARY ===== */
        .results-summary-premium {
            background: rgba(21, 27, 43, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(99, 102, 241, 0.2);
            border-radius: var(--radius-xl);
            padding: var(--space-xl) var(--space-2xl);
            margin-bottom: var(--space-2xl);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            box-shadow: var(--shadow-md);
        }

        .result-count-premium {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--text-primary);
        }

        .result-count-premium span {
            background: var(--gradient-primary);
            color: white;
            padding: var(--space-xs) var(--space-lg);
            border-radius: var(--radius-full);
            margin-right: var(--space-sm);
        }

        .result-stats-premium {
            display: flex;
            gap: var(--space-xl);
        }

        .stat-item-premium {
            display: flex;
            align-items: center;
            gap: var(--space-xs);
            font-size: 0.95rem;
        }

        .stat-lost-premium {
            color: #FCA5A5;
        }

        .stat-found-premium {
            color: #6EE7B7;
        }

        .view-toggle-premium {
            display: flex;
            gap: var(--space-xs);
        }

        .view-btn-premium {
            width: 44px;
            height: 44px;
            border-radius: var(--radius-md);
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(99, 102, 241, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-secondary);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .view-btn-premium.active {
            background: var(--gradient-primary);
            border-color: var(--primary);
            color: white;
        }

        .view-btn-premium:hover {
            transform: translateY(-2px);
            border-color: var(--primary);
            color: var(--primary);
        }

        /* ===== ITEM CARDS ===== */
        .items-grid-premium {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: var(--space-xl);
        }

        .item-card-premium {
            background: rgba(21, 27, 43, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(99, 102, 241, 0.1);
            border-radius: var(--radius-2xl);
            overflow: hidden;
            box-shadow: var(--shadow-md);
            transition: all 0.3s ease;
            height: 100%;
            position: relative;
        }

        .item-card-premium:hover {
            transform: translateY(-5px);
            border-color: rgba(99, 102, 241, 0.3);
            box-shadow: var(--shadow-lg), var(--shadow-glow);
        }

        .item-header-premium {
            padding: var(--space-lg) var(--space-xl);
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .item-header-premium::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, rgba(255,255,255,0.1), transparent);
            pointer-events: none;
        }

        .item-header-premium.lost {
            background: var(--gradient-danger);
        }

        .item-header-premium.found {
            background: var(--gradient-success);
        }

        .item-title-premium {
            font-weight: 700;
            font-size: 1.1rem;
            margin: 0;
            position: relative;
            z-index: 2;
        }

        .item-badge-premium {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(5px);
            padding: var(--space-xs) var(--space-md);
            border-radius: var(--radius-full);
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            position: relative;
            z-index: 2;
        }

        .item-body-premium {
            padding: var(--space-xl);
        }

        .info-row-premium {
            display: flex;
            align-items: center;
            gap: var(--space-sm);
            margin-bottom: var(--space-md);
            color: var(--text-secondary);
            font-size: 0.95rem;
        }

        .info-row-premium i {
            width: 20px;
            color: var(--primary);
        }

        .info-row-premium strong {
            color: var(--text-primary);
            font-weight: 600;
            margin-right: var(--space-xs);
        }

        .info-grid-premium {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: var(--space-md);
            margin-bottom: var(--space-lg);
            padding: var(--space-md);
            background: rgba(10, 15, 30, 0.4);
            border-radius: var(--radius-lg);
        }

        .info-grid-item-premium {
            display: flex;
            flex-direction: column;
        }

        .info-grid-label-premium {
            font-size: 0.65rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .info-grid-value-premium {
            font-weight: 600;
            color: var(--text-primary);
        }

        .description-premium {
            font-size: 0.9rem;
            color: var(--text-secondary);
            margin-bottom: var(--space-lg);
            padding: var(--space-md);
            background: rgba(10, 15, 30, 0.4);
            border-radius: var(--radius-lg);
            line-height: 1.6;
            border-left: 3px solid var(--primary);
        }

        .item-footer-premium {
            padding: var(--space-lg) var(--space-xl);
            border-top: 1px solid rgba(99, 102, 241, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(10, 15, 30, 0.4);
        }

        .item-time-premium {
            font-size: 0.8rem;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            gap: var(--space-xs);
        }

        .btn-detail-premium {
            background: var(--gradient-primary);
            color: white;
            padding: var(--space-xs) var(--space-xl);
            border-radius: var(--radius-full);
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: var(--space-xs);
            border-bottom: 2px solid var(--primary-dark);
        }

        .btn-detail-premium:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-glow);
            color: white;
        }

        /* ===== TABLE VIEW ===== */
        .table-view-premium {
            background: rgba(21, 27, 43, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(99, 102, 241, 0.2);
            border-radius: var(--radius-2xl);
            overflow: hidden;
            box-shadow: var(--shadow-lg);
        }

        .table-section-premium {
            padding: var(--space-2xl);
        }

        .table-section-premium:not(:last-child) {
            border-bottom: 2px solid rgba(99, 102, 241, 0.1);
        }

        .section-title-premium {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: var(--space-xl);
            display: flex;
            align-items: center;
            gap: var(--space-sm);
        }

        .section-title-premium .badge-premium {
            background: var(--gradient-primary);
            color: white;
            padding: var(--space-xs) var(--space-md);
            border-radius: var(--radius-full);
            font-size: 0.8rem;
        }

        .table-custom-premium {
            width: 100%;
            border-collapse: collapse;
        }

        .table-custom-premium th {
            background: rgba(10, 15, 30, 0.6);
            padding: var(--space-md) var(--space-lg);
            font-weight: 600;
            color: var(--text-secondary);
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid rgba(99, 102, 241, 0.2);
        }

        .table-custom-premium td {
            padding: var(--space-md) var(--space-lg);
            border-bottom: 1px solid rgba(99, 102, 241, 0.1);
            color: var(--text-primary);
            font-size: 0.9rem;
        }

        .table-custom-premium tr:hover td {
            background: rgba(99, 102, 241, 0.05);
        }

        .status-badge-premium {
            padding: var(--space-xs) var(--space-md);
            border-radius: var(--radius-full);
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-block;
        }

        .status-lost-premium {
            background: rgba(239, 68, 68, 0.1);
            color: #FCA5A5;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .status-found-premium {
            background: rgba(16, 185, 129, 0.1);
            color: #6EE7B7;
            border: 1px solid rgba(16, 185, 129, 0.2);
        }

        .btn-table-premium {
            width: 36px;
            height: 36px;
            border-radius: var(--radius-md);
            background: rgba(99, 102, 241, 0.1);
            color: var(--primary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all 0.3s ease;
            border: 1px solid rgba(99, 102, 241, 0.2);
        }

        .btn-table-premium:hover {
            background: var(--gradient-primary);
            color: white;
            transform: translateY(-2px);
            box-shadow: var(--shadow-glow);
        }

        /* ===== EMPTY STATE ===== */
        .empty-state-premium {
            background: rgba(21, 27, 43, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(99, 102, 241, 0.2);
            border-radius: var(--radius-3xl);
            padding: var(--space-5xl) var(--space-2xl);
            text-align: center;
            box-shadow: var(--shadow-lg);
        }

        .empty-icon-premium {
            font-size: 5rem;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: var(--space-2xl);
        }

        .empty-title-premium {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: var(--space-md);
        }

        .empty-text-premium {
            color: var(--text-secondary);
            margin-bottom: var(--space-3xl);
            max-width: 400px;
            margin-left: auto;
            margin-right: auto;
        }

        .empty-actions-premium {
            display: flex;
            gap: var(--space-lg);
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-empty-primary-premium {
            background: var(--gradient-primary);
            color: white;
            padding: var(--space-md) var(--space-2xl);
            border-radius: var(--radius-full);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: var(--space-sm);
            border-bottom: 3px solid var(--primary-dark);
        }

        .btn-empty-primary-premium:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-glow);
            color: white;
        }

        .btn-empty-secondary-premium {
            background: rgba(255, 255, 255, 0.03);
            color: var(--text-primary);
            padding: var(--space-md) var(--space-2xl);
            border-radius: var(--radius-full);
            text-decoration: none;
            font-weight: 600;
            border: 1px solid rgba(99, 102, 241, 0.3);
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: var(--space-sm);
            border-bottom: 3px solid rgba(99, 102, 241, 0.2);
        }

        .btn-empty-secondary-premium:hover {
            background: rgba(99, 102, 241, 0.1);
            border-color: var(--primary);
            color: var(--text-primary);
            transform: translateY(-2px);
        }

        /* ===== TIPS SECTION ===== */
        .tips-section-premium {
            margin-top: var(--space-5xl);
        }

        .tips-title-premium {
            text-align: center;
            font-size: 2rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: var(--space-3xl);
        }

        .tip-card-premium {
            background: rgba(21, 27, 43, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(99, 102, 241, 0.1);
            border-radius: var(--radius-2xl);
            padding: var(--space-2xl);
            text-align: center;
            height: 100%;
            box-shadow: var(--shadow-md);
            transition: all 0.3s ease;
        }

        .tip-card-premium:hover {
            transform: translateY(-5px);
            border-color: rgba(99, 102, 241, 0.3);
            box-shadow: var(--shadow-lg), var(--shadow-glow);
        }

        .tip-icon-premium {
            width: 80px;
            height: 80px;
            background: var(--gradient-primary);
            border-radius: var(--radius-full);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto var(--space-xl);
            color: white;
            font-size: 2rem;
            box-shadow: var(--shadow-glow);
        }

        .tip-card-premium h4 {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: var(--space-sm);
        }

        .tip-card-premium p {
            color: var(--text-secondary);
            font-size: 0.9rem;
            margin-bottom: 0;
            line-height: 1.6;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 992px) {
            .premium-container {
                padding: 0 var(--space-xl);
            }

            .items-grid-premium {
                grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            }
        }

        @media (max-width: 768px) {
            .search-header-premium {
                padding: var(--space-4xl) 0;
            }

            .premium-title {
                font-size: 2rem;
            }

            .premium-desc {
                font-size: 1rem;
            }

            .search-box-premium .input-group {
                flex-direction: column;
                background: transparent;
                gap: var(--space-md);
            }

            .search-box-premium input {
                background: rgba(21, 27, 43, 0.8);
                border: 1px solid rgba(99, 102, 241, 0.2);
                border-radius: var(--radius-full);
                width: 100%;
            }

            .search-box-premium button {
                width: 100%;
                padding: var(--space-md);
            }

            .results-summary-premium {
                flex-direction: column;
                gap: var(--space-lg);
            }

            .result-stats-premium {
                flex-wrap: wrap;
                justify-content: center;
            }

            .items-grid-premium {
                grid-template-columns: 1fr;
            }

            .filter-card-premium {
                padding: var(--space-xl);
            }

            .table-custom-premium {
                font-size: 0.8rem;
            }

            .table-custom-premium th,
            .table-custom-premium td {
                padding: var(--space-sm);
            }

            .empty-actions-premium {
                flex-direction: column;
                padding: 0 var(--space-xl);
            }

            .btn-empty-primary-premium,
            .btn-empty-secondary-premium {
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 576px) {
            .premium-container {
                padding: 0 var(--space-lg);
            }

            .premium-title {
                font-size: 1.8rem;
            }

            .quick-tags-premium {
                gap: var(--space-xs);
            }

            .quick-tag-premium {
                font-size: 0.8rem;
                padding: var(--space-xs) var(--space-md);
            }

            .filter-card-premium {
                padding: var(--space-lg);
            }

            .item-header-premium {
                flex-direction: column;
                align-items: flex-start;
                gap: var(--space-xs);
            }

            .item-badge-premium {
                align-self: flex-start;
            }

            .info-grid-premium {
                grid-template-columns: 1fr;
            }

            .view-toggle-premium {
                margin-top: var(--space-sm);
            }

            .table-custom-premium {
                display: block;
                overflow-x: auto;
            }

            .empty-icon-premium {
                font-size: 4rem;
            }

            .empty-title-premium {
                font-size: 1.5rem;
            }

            .tip-card-premium {
                padding: var(--space-xl);
            }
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

        /* ===== ERROR MESSAGE STYLE ===== */
        .error-message {
            background: rgba(239, 68, 68, 0.1);
            border-left: 4px solid #EF4444;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            color: #FCA5A5;
        }
    </style>
</head>
<body>
    <!-- PREMIUM ANIMATED BACKGROUND -->
    <div class="premium-bg">
        <div class="gradient-orb orb-1"></div>
        <div class="gradient-orb orb-2"></div>
        <div class="gradient-orb orb-3"></div>
        <div class="gradient-orb orb-4"></div>
        <div class="gradient-orb orb-5"></div>
        <div class="noise-overlay"></div>
        <div class="grid-overlay"></div>
        <div class="vignette-overlay"></div>
    </div>

    <!-- SEARCH HEADER -->
    <div class="search-header-premium">
        <div class="premium-container">
            <div class="premium-badge" data-aos="fade-up">
                <i class="bi bi-stars"></i>
                <span>#CariBarangLOFO</span>
            </div>
            
            <h1 class="premium-title" data-aos="fade-up" data-aos-delay="100">
                Cari <span class="premium-gradient-text">Barang</span>
            </h1>
            
            <p class="premium-desc" data-aos="fade-up" data-aos-delay="200">
                Temukan barang yang hilang atau cari barang temuan dengan mudah dan cepat
            </p>
            
            <!-- Search Box -->
            <div class="search-box-premium" data-aos="fade-up" data-aos-delay="300">
                <form method="GET" action="" id="searchForm">
                    <div class="input-group">
                        <input type="text" 
                               class="form-control-premium" 
                               name="keyword" 
                               id="main_keyword"
                               value="<?php echo htmlspecialchars($keyword); ?>" 
                               placeholder="Cari barang... (contoh: Buku, Dompet, Kunci)"
                               autocomplete="off">
                        <button type="submit">
                            <i class="bi bi-search"></i> Cari
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Quick Tags -->
            <div class="quick-tags-premium" data-aos="fade-up" data-aos-delay="400">
                <span class="quick-tag-premium" data-keyword="buku">
                    <i class="bi bi-book"></i> Buku
                </span>
                <span class="quick-tag-premium" data-keyword="dompet">
                    <i class="bi bi-wallet2"></i> Dompet
                </span>
                <span class="quick-tag-premium" data-keyword="kunci">
                    <i class="bi bi-key"></i> Kunci
                </span>
                <span class="quick-tag-premium" data-keyword="hp">
                    <i class="bi bi-phone"></i> HP
                </span>
                <span class="quick-tag-premium" data-keyword="tas">
                    <i class="bi bi-bag"></i> Tas
                </span>
                <span class="quick-tag-premium" data-keyword="alat tulis">
                    <i class="bi bi-pencil"></i> Alat Tulis
                </span>
            </div>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="premium-container">
        <!-- Filter Card -->
        <div class="filter-card-premium" data-aos="fade-up">
            <div class="filter-title-premium">
                <i class="bi bi-funnel"></i> Filter Pencarian
            </div>

            <form method="GET" action="" id="filterForm">
                <input type="hidden" name="keyword" id="keyword" value="<?php echo htmlspecialchars($keyword); ?>">
                
                <div class="row g-4">
                    <div class="col-md-3">
                        <label class="form-label-premium">Jenis Barang</label>
                        <select class="form-select-premium" name="jenis_barang">
                            <option value="">Semua Jenis</option>
                            <option value="Alat Tulis" <?php echo ($jenis_barang == 'Alat Tulis') ? 'selected' : ''; ?>>Alat Tulis</option>
                            <option value="Buku" <?php echo ($jenis_barang == 'Buku') ? 'selected' : ''; ?>>Buku</option>
                            <option value="Elektronik" <?php echo ($jenis_barang == 'Elektronik') ? 'selected' : ''; ?>>Elektronik</option>
                            <option value="Dompet" <?php echo ($jenis_barang == 'Dompet') ? 'selected' : ''; ?>>Dompet</option>
                            <option value="Kunci" <?php echo ($jenis_barang == 'Kunci') ? 'selected' : ''; ?>>Kunci</option>
                            <option value="Pakaian" <?php echo ($jenis_barang == 'Pakaian') ? 'selected' : ''; ?>>Pakaian</option>
                            <option value="Tas" <?php echo ($jenis_barang == 'Tas') ? 'selected' : ''; ?>>Tas</option>
                            <option value="Lainnya" <?php echo ($jenis_barang == 'Lainnya') ? 'selected' : ''; ?>>Lainnya</option>
                        </select>
                    </div>
                    
                    <div class="col-md-2">
                        <label class="form-label-premium">Status</label>
                        <select class="form-select-premium" name="tipe_barang">
                            <option value="semua" <?php echo ($tipe_barang == 'semua') ? 'selected' : ''; ?>>Semua</option>
                            <option value="hilang" <?php echo ($tipe_barang == 'hilang') ? 'selected' : ''; ?>>Hilang</option>
                            <option value="ditemukan" <?php echo ($tipe_barang == 'ditemukan') ? 'selected' : ''; ?>>Temuan</option>
                        </select>
                    </div>
                    
                    <div class="col-md-2">
                        <label class="form-label-premium">Tanggal Mulai</label>
                        <input type="date" class="form-control-premium" name="tanggal_awal" 
                               value="<?php echo htmlspecialchars($tanggal_awal); ?>">
                    </div>
                    
                    <div class="col-md-2">
                        <label class="form-label-premium">Tanggal Akhir</label>
                        <input type="date" class="form-control-premium" name="tanggal_akhir" 
                               value="<?php echo htmlspecialchars($tanggal_akhir); ?>">
                    </div>
                    
                    <div class="col-md-3">
                        <label class="form-label-premium">Lokasi</label>
                        <input type="text" class="form-control-premium" name="lokasi" 
                               value="<?php echo htmlspecialchars($lokasi); ?>" 
                               placeholder="Masukkan lokasi...">
                    </div>
                </div>
                
                <div class="row mt-4">
                    <div class="col-md-4">
                        <label class="form-label-premium">Urutkan</label>
                        <select class="form-select-premium" name="sort_by">
                            <option value="terbaru" <?php echo ($sort_by == 'terbaru') ? 'selected' : ''; ?>>Terbaru</option>
                            <option value="terlama" <?php echo ($sort_by == 'terlama') ? 'selected' : ''; ?>>Terlama</option>
                            <option value="a-z" <?php echo ($sort_by == 'a-z') ? 'selected' : ''; ?>>Nama A-Z</option>
                            <option value="z-a" <?php echo ($sort_by == 'z-a') ? 'selected' : ''; ?>>Nama Z-A</option>
                        </select>
                    </div>
                    
                    <div class="col-md-8 d-flex align-items-end justify-content-end">
                        <button type="submit" class="btn-filter-premium me-2">
                            <i class="bi bi-funnel"></i> Terapkan Filter
                        </button>
                        <a href="cari-barang.php" class="btn-reset-premium">
                            <i class="bi bi-arrow-counterclockwise"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <?php if ($_SERVER['REQUEST_METHOD'] == 'GET' && 
                 (!empty($keyword) || !empty($jenis_barang) || $tipe_barang != 'semua' || 
                  !empty($tanggal_awal) || !empty($tanggal_akhir) || !empty($lokasi))): ?>
        
        <!-- Active Filters -->
        <div class="active-filters-premium" data-aos="fade-up">
            <i class="bi bi-funnel" style="color: var(--primary);"></i>
            <strong style="color: var(--text-primary);">Filter Aktif:</strong>
            <?php if (!empty($keyword)): ?>
                <span class="filter-badge-premium"><i class="bi bi-search"></i> <?php echo htmlspecialchars($keyword); ?></span>
            <?php endif; ?>
            <?php if (!empty($jenis_barang)): ?>
                <span class="filter-badge-premium"><i class="bi bi-tag"></i> <?php echo htmlspecialchars($jenis_barang); ?></span>
            <?php endif; ?>
            <?php if ($tipe_barang != 'semua'): ?>
                <span class="filter-badge-premium"><i class="bi bi-info-circle"></i> <?php echo ucfirst($tipe_barang); ?></span>
            <?php endif; ?>
            <?php if (!empty($tanggal_awal)): ?>
                <span class="filter-badge-premium"><i class="bi bi-calendar"></i> Dari: <?php echo date('d/m/Y', strtotime($tanggal_awal)); ?></span>
            <?php endif; ?>
            <?php if (!empty($tanggal_akhir)): ?>
                <span class="filter-badge-premium"><i class="bi bi-calendar-check"></i> Sampai: <?php echo date('d/m/Y', strtotime($tanggal_akhir)); ?></span>
            <?php endif; ?>
            <?php if (!empty($lokasi)): ?>
                <span class="filter-badge-premium"><i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($lokasi); ?></span>
            <?php endif; ?>
        </div>

        <!-- Results Summary -->
        <div class="results-summary-premium" data-aos="fade-up">
            <div class="result-count-premium">
                <span><?php echo $jumlah_hasil; ?></span> hasil ditemukan
            </div>
            <div class="result-stats-premium">
                <?php if (!empty($hasil_lost)): ?>
                <div class="stat-item-premium stat-lost-premium">
                    <i class="bi bi-exclamation-triangle-fill"></i> <?php echo count($hasil_lost); ?> Hilang
                </div>
                <?php endif; ?>
                <?php if (!empty($hasil_found)): ?>
                <div class="stat-item-premium stat-found-premium">
                    <i class="bi bi-check-circle-fill"></i> <?php echo count($hasil_found); ?> Temuan
                </div>
                <?php endif; ?>
            </div>
            <?php if ($jumlah_hasil > 0): ?>
            <div class="view-toggle-premium">
                <div class="view-btn-premium active" onclick="setViewMode('grid')" title="Grid View">
                    <i class="bi bi-grid-3x3-gap-fill"></i>
                </div>
                <div class="view-btn-premium" onclick="setViewMode('list')" title="List View">
                    <i class="bi bi-list-ul"></i>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Grid View -->
        <div id="gridView">
            <?php if ($jumlah_hasil > 0): ?>
                <div class="items-grid-premium">
                    <?php if (!empty($hasil_lost)): ?>
                    <?php foreach ($hasil_lost as $item): ?>
                    <div class="item-card-premium" data-aos="fade-up">
                        <div class="item-header-premium lost">
                            <h6 class="item-title-premium"><?php echo htmlspecialchars($item['nama_barang']); ?></h6>
                            <span class="item-badge-premium">Hilang</span>
                        </div>
                        <div class="item-body-premium">
                            <div class="info-grid-premium">
                                <div class="info-grid-item-premium">
                                    <span class="info-grid-label-premium">Jenis</span>
                                    <span class="info-grid-value-premium"><?php echo htmlspecialchars($item['jenis_barang']); ?></span>
                                </div>
                                <div class="info-grid-item-premium">
                                    <span class="info-grid-label-premium">Tanggal</span>
                                    <span class="info-grid-value-premium"><?php echo date('d/m/Y', strtotime($item['tanggal_hilang'])); ?></span>
                                </div>
                            </div>
                            
                            <div class="info-row-premium">
                                <i class="bi bi-geo-alt"></i>
                                <span><?php echo htmlspecialchars($item['lokasi_hilang']); ?></span>
                            </div>
                            
                            <div class="info-row-premium">
                                <i class="bi bi-person"></i>
                                <span>
                                    <?php 
                                    $nama_pelapor = isset($item['nama_pelapor']) ? htmlspecialchars($item['nama_pelapor']) : 'Tidak diketahui';
                                    $kelas = isset($item['kelas']) ? htmlspecialchars($item['kelas']) : '-';
                                    echo $nama_pelapor . ' (' . $kelas . ')';
                                    ?>
                                </span>
                            </div>
                            
                            <?php if (!empty($item['deskripsi'])): ?>
                            <div class="description-premium">
                                <i class="bi bi-chat"></i> <?php echo htmlspecialchars(substr($item['deskripsi'], 0, 80)); ?>...
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="item-footer-premium">
                            <span class="item-time-premium">
                                <i class="bi bi-clock"></i> <?php echo isset($item['created_at']) ? date('H:i', strtotime($item['created_at'])) : '-'; ?>
                            </span>
                            <a href="detail-barang.php?type=lost&id=<?php echo $item['id']; ?>" class="btn-detail-premium">
                                Detail <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>

                    <?php if (!empty($hasil_found)): ?>
                    <?php foreach ($hasil_found as $item): ?>
                    <div class="item-card-premium" data-aos="fade-up">
                        <div class="item-header-premium found">
                            <h6 class="item-title-premium"><?php echo htmlspecialchars($item['nama_barang']); ?></h6>
                            <span class="item-badge-premium">Temuan</span>
                        </div>
                        <div class="item-body-premium">
                            <div class="info-grid-premium">
                                <div class="info-grid-item-premium">
                                    <span class="info-grid-label-premium">Jenis</span>
                                    <span class="info-grid-value-premium"><?php echo htmlspecialchars($item['jenis_barang']); ?></span>
                                </div>
                                <div class="info-grid-item-premium">
                                    <span class="info-grid-label-premium">Tanggal</span>
                                    <span class="info-grid-value-premium"><?php echo date('d/m/Y', strtotime($item['tanggal_ditemukan'])); ?></span>
                                </div>
                            </div>
                            
                            <div class="info-row-premium">
                                <i class="bi bi-geo-alt"></i>
                                <span><?php echo htmlspecialchars($item['lokasi_ditemukan']); ?></span>
                            </div>
                            
                            <div class="info-row-premium">
                                <i class="bi bi-person"></i>
                                <span>
                                    <?php 
                                    $nama_penemu = isset($item['nama_penemu']) ? htmlspecialchars($item['nama_penemu']) : 'Tidak diketahui';
                                    $kelas_penemu = isset($item['kelas']) ? htmlspecialchars($item['kelas']) : '-';
                                    echo $nama_penemu . ' (' . $kelas_penemu . ')';
                                    ?>
                                </span>
                            </div>
                            
                            <?php if (!empty($item['deskripsi'])): ?>
                            <div class="description-premium">
                                <i class="bi bi-chat"></i> <?php echo htmlspecialchars(substr($item['deskripsi'], 0, 80)); ?>...
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="item-footer-premium">
                            <span class="item-time-premium">
                                <i class="bi bi-clock"></i> <?php echo isset($item['created_at']) ? date('H:i', strtotime($item['created_at'])) : '-'; ?>
                            </span>
                            <a href="detail-barang.php?type=found&id=<?php echo $item['id']; ?>" class="btn-detail-premium">
                                Detail <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                
            <!-- Empty State -->
            <div class="empty-state-premium" data-aos="fade-up">
                <div class="empty-icon-premium">
                    <i class="bi bi-search"></i>
                </div>
                <h4 class="empty-title-premium">Tidak Ada Hasil</h4>
                <p class="empty-text-premium">Tidak ditemukan barang yang sesuai dengan kriteria pencarian Anda.</p>
                <div class="empty-actions-premium">
                    <a href="daftar-barang.php" class="btn-empty-primary-premium">
                        <i class="bi bi-list-ul"></i> Lihat Semua Barang
                    </a>
                    <a href="laporkan-hilang.php" class="btn-empty-secondary-premium">
                        <i class="bi bi-flag"></i> Laporkan Barang
                    </a>
                </div>
            </div>

            <?php endif; ?>
        </div>

        <!-- List View -->
        <div id="listView" style="display: none;">
            <div class="table-view-premium">
                <?php if (!empty($hasil_lost)): ?>
                <div class="table-section-premium">
                    <div class="section-title-premium">
                        <i class="bi bi-exclamation-triangle-fill" style="color: #FCA5A5;"></i>
                        Barang Hilang
                        <span class="badge-premium"><?php echo count($hasil_lost); ?></span>
                    </div>
                    <div class="table-responsive">
                        <table class="table-custom-premium">
                            <thead>
                                <tr>
                                    <th>Nama Barang</th>
                                    <th>Jenis</th>
                                    <th>Lokasi</th>
                                    <th>Tanggal</th>
                                    <th>Pelapor</th>
                                    <th>Status</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($hasil_lost as $item): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($item['nama_barang']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($item['jenis_barang']); ?></td>
                                    <td><?php echo htmlspecialchars($item['lokasi_hilang']); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($item['tanggal_hilang'])); ?></td>
                                    <td><?php echo isset($item['nama_pelapor']) ? htmlspecialchars($item['nama_pelapor']) : '-'; ?> 
                                        (<?php echo isset($item['kelas']) ? htmlspecialchars($item['kelas']) : '-'; ?>)</td>
                                    <td><span class="status-badge-premium status-lost-premium">Hilang</span></td>
                                    <td>
                                        <a href="detail-barang.php?type=lost&id=<?php echo $item['id']; ?>" class="btn-table-premium">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php endif; ?>

                <?php if (!empty($hasil_found)): ?>
                <div class="table-section-premium">
                    <div class="section-title-premium">
                        <i class="bi bi-check-circle-fill" style="color: #6EE7B7;"></i>
                        Barang Temuan
                        <span class="badge-premium"><?php echo count($hasil_found); ?></span>
                    </div>
                    <div class="table-responsive">
                        <table class="table-custom-premium">
                            <thead>
                                <tr>
                                    <th>Nama Barang</th>
                                    <th>Jenis</th>
                                    <th>Lokasi</th>
                                    <th>Tanggal</th>
                                    <th>Penemu</th>
                                    <th>Status</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($hasil_found as $item): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($item['nama_barang']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($item['jenis_barang']); ?></td>
                                    <td><?php echo htmlspecialchars($item['lokasi_ditemukan']); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($item['tanggal_ditemukan'])); ?></td>
                                    <td><?php echo isset($item['nama_penemu']) ? htmlspecialchars($item['nama_penemu']) : '-'; ?> 
                                        (<?php echo isset($item['kelas']) ? htmlspecialchars($item['kelas']) : '-'; ?>)</td>
                                    <td><span class="status-badge-premium status-found-premium">Temuan</span></td>
                                    <td>
                                        <a href="detail-barang.php?type=found&id=<?php echo $item['id']; ?>" class="btn-table-premium">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <?php else: ?>

        <!-- Tips Section -->
        <div class="tips-section-premium">
            <h2 class="tips-title-premium">Tips Pencarian <span class="premium-gradient-text">Efektif</span></h2>
            <div class="row g-4">
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="tip-card-premium">
                        <div class="tip-icon-premium">
                            <i class="bi bi-search"></i>
                        </div>
                        <h4>Kata Kunci Spesifik</h4>
                        <p>Gunakan nama barang lengkap seperti "Buku Matematika Kelas 10" untuk hasil lebih akurat</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="tip-card-premium">
                        <div class="tip-icon-premium">
                            <i class="bi bi-funnel"></i>
                        </div>
                        <h4>Manfaatkan Filter</h4>
                        <p>Gunakan filter jenis barang, tanggal, dan lokasi untuk mempersempit pencarian</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="tip-card-premium">
                        <div class="tip-icon-premium">
                            <i class="bi bi-clock-history"></i>
                        </div>
                        <h4>Cek Berkala</h4>
                        <p>Barang baru dilaporkan setiap hari. Cek secara berkala untuk peluang lebih besar</p>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-5" data-aos="fade-up" data-aos-delay="400">
                <a href="daftar-barang.php" class="btn-empty-primary-premium me-2">
                    <i class="bi bi-list-ul"></i> Lihat Semua Barang
                </a>
                <a href="laporkan-hilang.php" class="btn-empty-secondary-premium">
                    <i class="bi bi-flag"></i> Laporkan Barang
                </a>
            </div>
        </div>

        <?php endif; ?>

    </div>

    <!-- Footer Spacer -->
    <div style="height: 60px;"></div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script>
    // Inisialisasi AOS
    AOS.init({
        duration: 800,
        once: true,
        offset: 100
    });
    
    // Quick search tags
    document.querySelectorAll('.quick-tag-premium').forEach(tag => {
        tag.addEventListener('click', function() {
            const keyword = this.getAttribute('data-keyword');
            const mainKeyword = document.getElementById('main_keyword');
            const filterKeyword = document.getElementById('keyword');
            if (mainKeyword) mainKeyword.value = keyword;
            if (filterKeyword) filterKeyword.value = keyword;
            const searchForm = document.getElementById('searchForm');
            if (searchForm) searchForm.submit();
        });
    });

    // View mode toggle
    function setViewMode(mode) {
        const gridView = document.getElementById('gridView');
        const listView = document.getElementById('listView');
        const viewBtns = document.querySelectorAll('.view-btn-premium');
        
        if (gridView && listView) {
            if (mode === 'grid') {
                gridView.style.display = 'block';
                listView.style.display = 'none';
            } else {
                gridView.style.display = 'none';
                listView.style.display = 'block';
            }
        }
        
        viewBtns.forEach(btn => {
            btn.classList.remove('active');
            if ((mode === 'grid' && btn.querySelector('.bi-grid-3x3-gap-fill')) ||
                (mode === 'list' && btn.querySelector('.bi-list-ul'))) {
                btn.classList.add('active');
            }
        });
        
        try {
            localStorage.setItem('searchViewMode', mode);
        } catch(e) {
            console.log('Local storage not available');
        }
    }

    // Load saved view preference
    document.addEventListener('DOMContentLoaded', function() {
        // Inisialisasi AOS untuk elemen yang dinamis
        if (typeof AOS !== 'undefined') {
            AOS.refresh();
        }
        
        // Load view mode
        let savedMode = 'grid';
        try {
            savedMode = localStorage.getItem('searchViewMode') || 'grid';
        } catch(e) {
            console.log('Local storage not available');
        }
        setViewMode(savedMode);
        
        // Copy keyword from main search to filter
        const mainKeyword = document.getElementById('main_keyword');
        const filterKeyword = document.getElementById('keyword');
        
        if (mainKeyword && filterKeyword) {
            mainKeyword.addEventListener('input', function() {
                filterKeyword.value = this.value;
            });
        }
        
        // Add loading state to forms
        const forms = document.querySelectorAll('form');
        forms.forEach(form => {
            form.addEventListener('submit', function() {
                const submitBtn = this.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Memproses...';
                }
            });
        });
    });

    // Date validation
    const filterForm = document.getElementById('filterForm');
    if (filterForm) {
        filterForm.addEventListener('submit', function(e) {
            const tanggalAwal = this.querySelector('input[name="tanggal_awal"]')?.value;
            const tanggalAkhir = this.querySelector('input[name="tanggal_akhir"]')?.value;
            
            if (tanggalAwal && tanggalAkhir && tanggalAwal > tanggalAkhir) {
                e.preventDefault();
                alert('⚠️ Tanggal mulai tidak boleh lebih besar dari tanggal akhir!');
                return false;
            }
            return true;
        });
    }
    
    // Error handling untuk gambar yang gagal load
    document.querySelectorAll('img').forEach(img => {
        img.addEventListener('error', function() {
            this.style.display = 'none';
        });
    });
    </script>

<?php include 'includes/footer.php'; ?>
</body>
</html>