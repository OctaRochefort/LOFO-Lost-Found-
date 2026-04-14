<?php
// session_start(); // <-- HAPUS BARIS INI!

require_once 'config/database.php';
include 'includes/header.php';

$type = $_GET['type'] ?? ''; // 'lost' atau 'found'
$id = $_GET['id'] ?? 0;

// Validasi input
if (!in_array($type, ['lost', 'found']) || !is_numeric($id) || $id <= 0) {
    header("Location: daftar-barang.php");
    exit;
}

if ($type == 'lost') {
    $query = "SELECT * FROM lost_items WHERE id = ?";
    $table = 'lost_items';
} else {
    $query = "SELECT * FROM found_items WHERE id = ?";
    $table = 'found_items';
}

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

// Cek apakah barang ditemukan
if ($result->num_rows == 0) {
    header("Location: daftar-barang.php?error=notfound");
    exit;
}

$item = $result->fetch_assoc();

// CEK APAKAH BARANG SUDAH DIKEMBALIKAN
$is_already_returned = false;

if ($type == 'lost' && $item['status'] == 'dikembalikan') {
    $is_already_returned = true;
} elseif ($type == 'found' && $item['status'] == 'dikembalikan') {
    $is_already_returned = true;
}

// PROSES FORM LAPORAN DITEMUKAN (untuk barang hilang)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['report_found']) && $type == 'lost' && $item['status'] == 'hilang') {
    $kode_konfirmasi = $_POST['kode_konfirmasi'] ?? '';
    
    // Validasi kode konfirmasi
    if ($kode_konfirmasi == $item['kode_konfirmasi']) {
        // Update status barang menjadi 'ditemukan' (sementara)
        $update_query = "UPDATE lost_items SET status = 'ditemukan' WHERE id = ?";
        $stmt_update = $conn->prepare($update_query);
        $stmt_update->bind_param("i", $id);
        
        if ($stmt_update->execute()) {
            $success_message = "✅ Barang berhasil dilaporkan ditemukan! Menunggu konfirmasi pengembalian dari pemilik.";
            
            // Refresh data
            $stmt->execute();
            $result = $stmt->get_result();
            $item = $result->fetch_assoc();
        } else {
            $error_message = "❌ Gagal memperbarui status. Silakan coba lagi.";
        }
    } else {
        $error_message = "❌ Kode konfirmasi salah! Silakan periksa kembali.";
    }
}

// PROSES FORM KONFIRMASI PENGEMBALIAN (untuk barang temuan)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirm_return']) && $type == 'found' && $item['status'] == 'ditemukan') {
    $kode_pengembalian = $_POST['kode_pengembalian'] ?? '';
    
    // Validasi kode pengembalian
    if ($kode_pengembalian == $item['kode_pengembalian']) {
        // Update status barang menjadi 'dikembalikan'
        $update_query = "UPDATE found_items SET status = 'dikembalikan' WHERE id = ?";
        $stmt_update = $conn->prepare($update_query);
        $stmt_update->bind_param("i", $id);
        
        if ($stmt_update->execute()) {
            $success_message = "✅ Barang berhasil dikonfirmasi telah dikembalikan! Terima kasih telah menggunakan LOFO.";
            
            // Refresh data
            $stmt->execute();
            $result = $stmt->get_result();
            $item = $result->fetch_assoc();
        } else {
            $error_message = "❌ Gagal memproses pengembalian. Silakan coba lagi.";
        }
    } else {
        $error_message = "❌ Kode pengembalian salah! Silakan periksa kembali.";
    }
}

// PROSES FORM KONFIRMASI PENGEMBALIAN OLEH PEMILIK (untuk barang hilang yang sudah ditemukan)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirm_received']) && $type == 'lost' && $item['status'] == 'ditemukan') {
    $kode_konfirmasi = $_POST['kode_konfirmasi'] ?? '';
    
    // Validasi kode konfirmasi
    if ($kode_konfirmasi == $item['kode_konfirmasi']) {
        // Update status barang menjadi 'dikembalikan'
        $update_query = "UPDATE lost_items SET status = 'dikembalikan' WHERE id = ?";
        $stmt_update = $conn->prepare($update_query);
        $stmt_update->bind_param("i", $id);
        
        if ($stmt_update->execute()) {
            $success_message = "✅ Selamat! Barang Anda telah dikonfirmasi diterima. Terima kasih telah menggunakan LOFO.";
            
            // Refresh data
            $stmt->execute();
            $result = $stmt->get_result();
            $item = $result->fetch_assoc();
        } else {
            $error_message = "❌ Gagal memproses konfirmasi. Silakan coba lagi.";
        }
    } else {
        $error_message = "❌ Kode konfirmasi salah! Silakan periksa kembali.";
    }
}

// PROSES PEMBATALAN LAPORAN (jika barang ditemukan tapi bukan milik yang melapor)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cancel_report']) && $type == 'lost' && $item['status'] == 'ditemukan') {
    // Update status kembali ke 'hilang'
    $update_query = "UPDATE lost_items SET status = 'hilang' WHERE id = ?";
    $stmt_update = $conn->prepare($update_query);
    $stmt_update->bind_param("i", $id);
    
    if ($stmt_update->execute()) {
        $success_message = "✅ Laporan ditemukan dibatalkan. Status barang dikembalikan ke 'Hilang'.";
        
        // Refresh data
        $stmt->execute();
        $result = $stmt->get_result();
        $item = $result->fetch_assoc();
    } else {
        $error_message = "❌ Gagal membatalkan laporan. Silakan coba lagi.";
    }
}

// Fungsi untuk mendapatkan teks pelapor yang diformat
function getPelaporText($item, $type) {
    // Cek apakah ada kolom status_pelapor dan jurusan_kelas
    if (isset($item['status_pelapor']) && !empty($item['status_pelapor'])) {
        $status = $item['status_pelapor'];
        $jurusan = isset($item['jurusan_kelas']) ? $item['jurusan_kelas'] : '';
        
        if (!empty($jurusan)) {
            return $status . ' - ' . $jurusan;
        }
        return $status;
    }
    
    // Fallback ke kolom kelas lama jika ada
    if (isset($item['kelas']) && !empty($item['kelas'])) {
        return $item['kelas'];
    }
    
    // Default
    return $type == 'lost' ? ($item['nama_pelapor'] ?? '-') : ($item['nama_penemu'] ?? '-');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.5, user-scalable=yes">
    <title><?php echo htmlspecialchars($item['nama_barang']); ?> • LOFO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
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

        /* Gradient Orbs */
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

        /* Noise Overlay */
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

        /* Grid Overlay */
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

        /* Vignette Effect */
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
            padding: var(--space-3xl) var(--space-3xl);
            position: relative;
            z-index: 1;
        }

        /* ===== BACK LINK ===== */
        .back-link-premium {
            display: inline-flex;
            align-items: center;
            gap: var(--space-sm);
            background: rgba(21, 27, 43, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(99, 102, 241, 0.2);
            padding: var(--space-md) var(--space-2xl);
            border-radius: var(--radius-full);
            color: var(--text-primary);
            font-weight: 600;
            font-size: 0.95rem;
            margin-bottom: var(--space-3xl);
            transition: all 0.3s ease;
            text-decoration: none;
            box-shadow: var(--shadow-sm);
            position: relative;
            z-index: 2;
        }

        .back-link-premium:hover {
            background: rgba(99, 102, 241, 0.15);
            border-color: var(--primary);
            transform: translateX(-5px);
            box-shadow: var(--shadow-glow);
            color: var(--text-primary);
        }

        /* ===== NOTIFICATION ===== */
        .notification-premium {
            background: rgba(21, 27, 43, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(99, 102, 241, 0.2);
            border-radius: var(--radius-xl);
            padding: var(--space-lg) var(--space-2xl);
            margin-bottom: var(--space-3xl);
            display: flex;
            align-items: center;
            gap: var(--space-lg);
            box-shadow: var(--shadow-lg);
            animation: slideIn 0.5s ease;
            position: relative;
            z-index: 2;
        }

        .notification-premium.success {
            border-left: 6px solid var(--success);
            background: rgba(16, 185, 129, 0.1);
        }
        .notification-premium.error {
            border-left: 6px solid var(--danger);
            background: rgba(239, 68, 68, 0.1);
        }
        .notification-premium.info {
            border-left: 6px solid var(--primary);
            background: rgba(99, 102, 241, 0.1);
        }
        .notification-premium.warning {
            border-left: 6px solid var(--warning);
            background: rgba(245, 158, 11, 0.1);
        }

        .notification-premium i {
            font-size: 1.8rem;
        }

        .notification-premium.success i {
            color: var(--success);
        }
        .notification-premium.error i {
            color: var(--danger);
        }
        .notification-premium.info i {
            color: var(--primary);
        }
        .notification-premium.warning i {
            color: var(--warning);
        }

        /* ===== MAIN CARD ===== */
        .detail-card-premium {
            background: rgba(21, 27, 43, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(99, 102, 241, 0.2);
            border-radius: var(--radius-3xl);
            overflow: hidden;
            box-shadow: var(--shadow-xl), var(--shadow-glow);
            animation: slideIn 0.6s ease;
            position: relative;
            z-index: 2;
        }

        .detail-card-premium::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 8px;
            height: 100%;
            background: <?php 
                if ($is_already_returned) {
                    echo 'var(--gradient-success)';
                } elseif ($type == 'lost') {
                    echo 'var(--gradient-danger)';
                } else {
                    echo 'var(--gradient-success)';
                }
            ?>;
            z-index: 2;
        }

        .detail-card-premium::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, <?php 
                if ($is_already_returned) {
                    echo 'rgba(16, 185, 129, 0.1)';
                } elseif ($type == 'lost') {
                    echo 'rgba(239, 68, 68, 0.1)';
                } else {
                    echo 'rgba(16, 185, 129, 0.1)';
                }
            ?>, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        /* ===== STATUS CARD ===== */
        .status-card-premium {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.1), rgba(16, 185, 129, 0.05));
            border: 1px solid rgba(16, 185, 129, 0.3);
            border-radius: var(--radius-2xl);
            padding: var(--space-2xl);
            margin-bottom: var(--space-2xl);
            position: relative;
            overflow: hidden;
        }

        .status-card-premium.warning {
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.1), rgba(245, 158, 11, 0.05));
            border-color: rgba(245, 158, 11, 0.3);
        }

        .status-icon-premium {
            width: 60px;
            height: 60px;
            background: var(--gradient-success);
            border-radius: var(--radius-lg);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: white;
            margin-bottom: var(--space-lg);
        }

        .status-icon-premium.warning {
            background: var(--gradient-warning);
        }

        .status-title-premium {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: var(--space-sm);
        }

        .status-text-premium {
            color: var(--text-secondary);
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: var(--space-lg);
        }

        .status-date-premium {
            color: var(--text-muted);
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: var(--space-sm);
        }

        /* ===== HEADER ===== */
        .detail-header-premium {
            padding: var(--space-3xl) var(--space-4xl);
            background: rgba(10, 15, 30, 0.6);
            border-bottom: 2px solid rgba(99, 102, 241, 0.2);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: var(--space-2xl);
            position: relative;
            overflow: hidden;
        }

        .badge-wrapper-premium {
            display: flex;
            align-items: center;
            gap: var(--space-md);
            flex-wrap: wrap;
            margin-bottom: var(--space-lg);
        }

        .badge-type-premium {
            display: inline-flex;
            align-items: center;
            gap: var(--space-sm);
            padding: var(--space-sm) var(--space-2xl);
            border-radius: var(--radius-full);
            font-weight: 700;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            background: <?php 
                if ($is_already_returned) {
                    echo 'var(--gradient-success)';
                } elseif ($type == 'lost') {
                    echo 'var(--gradient-danger)';
                } else {
                    echo 'var(--gradient-success)';
                }
            ?>;
            color: white;
            box-shadow: <?php 
                if ($is_already_returned) {
                    echo 'var(--shadow-glow-success)';
                } elseif ($type == 'lost') {
                    echo 'var(--shadow-glow-danger)';
                } else {
                    echo 'var(--shadow-glow-success)';
                }
            ?>;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .badge-status-premium {
            display: inline-flex;
            align-items: center;
            gap: var(--space-xs);
            padding: var(--space-sm) var(--space-2xl);
            border-radius: var(--radius-full);
            font-weight: 600;
            font-size: 0.8rem;
            background: rgba(255, 255, 255, 0.05);
            border: 2px solid;
            backdrop-filter: blur(5px);
        }

        .badge-status-premium.hilang {
            border-color: var(--danger);
            color: #FCA5A5;
        }
        .badge-status-premium.ditemukan {
            border-color: var(--warning);
            color: #FCD34D;
        }
        .badge-status-premium.dikembalikan {
            border-color: var(--success);
            color: #6EE7B7;
        }

        .item-title-premium {
            font-size: clamp(1.8rem, 4vw, 3rem);
            font-weight: 800;
            color: var(--text-primary);
            margin: 0;
            line-height: 1.2;
            letter-spacing: -0.02em;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .item-id-premium {
            display: inline-flex;
            align-items: center;
            gap: var(--space-xs);
            padding: var(--space-sm) var(--space-xl);
            background: rgba(99, 102, 241, 0.1);
            border: 1px solid rgba(99, 102, 241, 0.2);
            border-radius: var(--radius-full);
            color: var(--text-secondary);
            font-size: 0.85rem;
            font-weight: 600;
        }

        .date-badge-premium {
            display: inline-flex;
            align-items: center;
            gap: var(--space-sm);
            padding: var(--space-sm) var(--space-xl);
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(99, 102, 241, 0.2);
            border-radius: var(--radius-full);
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        /* ===== GRID LAYOUT ===== */
        .detail-grid-premium {
            display: grid;
            grid-template-columns: 1fr 380px;
            gap: var(--space-3xl);
            padding: var(--space-4xl);
            position: relative;
            z-index: 2;
        }

        @media (max-width: 1100px) {
            .detail-grid-premium {
                grid-template-columns: 1fr;
                padding: var(--space-3xl);
            }
        }

        /* ===== LEFT COLUMN ===== */
        .info-section-premium {
            display: flex;
            flex-direction: column;
            gap: var(--space-3xl);
        }

        .info-card-premium {
            background: rgba(10, 15, 30, 0.4);
            border: 1px solid rgba(99, 102, 241, 0.1);
            border-radius: var(--radius-2xl);
            padding: var(--space-2xl);
            transition: all 0.3s ease;
        }

        .info-card-premium:hover {
            border-color: rgba(99, 102, 241, 0.3);
            box-shadow: var(--shadow-glow);
        }

        .info-title-premium {
            font-size: 1rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-secondary);
            margin-bottom: var(--space-2xl);
            display: flex;
            align-items: center;
            gap: var(--space-sm);
            border-bottom: 2px solid rgba(99, 102, 241, 0.2);
            padding-bottom: var(--space-lg);
        }

        .info-title-premium i {
            font-size: 1.3rem;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .info-grid-premium {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: var(--space-lg);
        }

        @media (max-width: 576px) {
            .info-grid-premium {
                grid-template-columns: 1fr;
            }
        }

        .info-item-premium {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(99, 102, 241, 0.1);
            border-radius: var(--radius-xl);
            padding: var(--space-xl);
            transition: all 0.3s ease;
        }

        .info-item-premium:hover {
            background: rgba(99, 102, 241, 0.05);
            border-color: var(--primary);
            transform: translateY(-3px);
        }

        .info-label-premium {
            font-size: 0.7rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: var(--space-sm);
            display: flex;
            align-items: center;
            gap: var(--space-xs);
        }

        .info-label-premium i {
            color: var(--primary);
            font-size: 0.8rem;
        }

        .info-value-premium {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--text-primary);
            word-break: break-word;
        }

        .info-value-premium small {
            font-size: 0.75rem;
            color: var(--text-muted);
            font-weight: 400;
            margin-left: var(--space-xs);
        }

        .description-premium {
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.1), rgba(139, 92, 246, 0.1));
            border-radius: var(--radius-2xl);
            padding: var(--space-2xl);
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(99, 102, 241, 0.2);
        }

        .description-premium::before {
            content: '"';
            position: absolute;
            bottom: -20px;
            right: 20px;
            font-size: 120px;
            color: rgba(99, 102, 241, 0.1);
            font-family: serif;
        }

        .description-text-premium {
            font-size: 1rem;
            line-height: 1.8;
            position: relative;
            z-index: 2;
            color: var(--text-secondary);
        }

        /* ===== IMAGE GALLERY ===== */
        .image-gallery-premium {
            border-radius: var(--radius-2xl);
            overflow: hidden;
            border: 1px solid rgba(99, 102, 241, 0.2);
            box-shadow: var(--shadow-lg);
        }

        .main-image {
            width: 100%;
            max-height: 400px;
            object-fit: contain;
            background: rgba(10, 15, 30, 0.8);
            padding: var(--space-xl);
        }

        /* ===== SIDEBAR ===== */
        .sidebar-premium {
            display: flex;
            flex-direction: column;
            gap: var(--space-2xl);
        }

        .contact-card-premium {
            background: linear-gradient(145deg, rgba(21, 27, 43, 0.9), rgba(10, 15, 30, 0.9));
            backdrop-filter: blur(10px);
            border: 1px solid rgba(99, 102, 241, 0.2);
            border-radius: var(--radius-2xl);
            padding: var(--space-2xl);
            box-shadow: var(--shadow-lg);
            position: relative;
            overflow: hidden;
        }

        .contact-card-premium::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.1), transparent 70%);
            border-radius: 50%;
        }

        .contact-title-premium {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: var(--space-2xl);
            display: flex;
            align-items: center;
            gap: var(--space-sm);
        }

        .contact-title-premium i {
            color: var(--primary);
        }

        .contact-item-premium {
            display: flex;
            align-items: center;
            gap: var(--space-lg);
            padding: var(--space-lg) 0;
            border-bottom: 1px solid rgba(99, 102, 241, 0.1);
        }

        .contact-item-premium:last-child {
            border-bottom: none;
        }

        .contact-icon-premium {
            width: 48px;
            height: 48px;
            background: var(--gradient-primary);
            border-radius: var(--radius-lg);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.3rem;
            box-shadow: var(--shadow-glow);
        }

        .contact-detail-premium {
            flex: 1;
        }

        .contact-label-premium {
            font-size: 0.7rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .contact-value-premium {
            font-weight: 700;
            color: var(--text-primary);
            font-size: 1rem;
        }

        .contact-value-premium a {
            color: var(--success);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .contact-value-premium a:hover {
            color: var(--success-light);
            text-decoration: underline;
        }

        /* ===== FORM PELAPORAN ===== */
        .form-card-premium {
            background: rgba(21, 27, 43, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid;
            border-radius: var(--radius-2xl);
            padding: var(--space-2xl);
            box-shadow: var(--shadow-lg);
        }

        .form-card-premium.lost {
            border-color: rgba(239, 68, 68, 0.3);
        }
        .form-card-premium.found {
            border-color: rgba(16, 185, 129, 0.3);
        }
        .form-card-premium.warning {
            border-color: rgba(245, 158, 11, 0.3);
        }
        .form-card-premium.success {
            border-color: rgba(16, 185, 129, 0.3);
        }

        .form-header-premium {
            display: flex;
            align-items: center;
            gap: var(--space-lg);
            margin-bottom: var(--space-2xl);
        }

        .form-icon-premium {
            width: 60px;
            height: 60px;
            border-radius: var(--radius-lg);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            color: white;
        }

        .form-icon-premium.lost {
            background: var(--gradient-danger);
        }
        .form-icon-premium.found {
            background: var(--gradient-success);
        }
        .form-icon-premium.warning {
            background: var(--gradient-warning);
        }
        .form-icon-premium.success {
            background: var(--gradient-success);
        }

        .form-title-premium {
            font-size: 1.2rem;
            font-weight: 700;
            margin: 0;
            color: var(--text-primary);
        }

        .form-subtitle-premium {
            font-size: 0.75rem;
            color: var(--text-muted);
            margin: 0;
        }

        .input-premium {
            width: 100%;
            padding: 14px 18px;
            background: rgba(10, 15, 30, 0.6);
            border: 1px solid rgba(99, 102, 241, 0.2);
            border-radius: var(--radius-lg);
            color: var(--text-primary);
            font-size: 0.95rem;
            transition: all 0.3s ease;
            margin-bottom: var(--space-lg);
            border-bottom: 3px solid rgba(99, 102, 241, 0.2);
        }

        .input-premium:focus {
            border-color: var(--primary);
            border-bottom-color: var(--primary);
            box-shadow: 0 6px 12px rgba(99, 102, 241, 0.2);
            outline: none;
        }

        .input-premium::placeholder {
            color: var(--text-muted);
        }

        .btn-premium-success {
            background: var(--gradient-success);
            color: white;
            border: none;
            padding: 14px;
            border-radius: var(--radius-lg);
            font-weight: 700;
            font-size: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: var(--space-sm);
            width: 100%;
            border-bottom: 3px solid #0F766E;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .btn-premium-success:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-glow-success);
        }

        .btn-premium-danger {
            background: var(--gradient-danger);
            color: white;
            border: none;
            padding: 14px;
            border-radius: var(--radius-lg);
            font-weight: 700;
            font-size: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: var(--space-sm);
            width: 100%;
            border-bottom: 3px solid #991B1B;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .btn-premium-danger:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-glow-danger);
        }

        .btn-premium-warning {
            background: var(--gradient-warning);
            color: white;
            border: none;
            padding: 14px;
            border-radius: var(--radius-lg);
            font-weight: 700;
            font-size: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: var(--space-sm);
            width: 100%;
            border-bottom: 3px solid #B45309;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .btn-premium-warning:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-glow-warning);
        }

        .info-box-premium {
            background: rgba(245, 158, 11, 0.1);
            border: 1px solid rgba(245, 158, 11, 0.2);
            border-radius: var(--radius-lg);
            padding: var(--space-md) var(--space-lg);
            font-size: 0.85rem;
            color: #FCD34D;
            margin-bottom: var(--space-lg);
        }

        .info-box-premium.success {
            background: rgba(16, 185, 129, 0.1);
            border-color: rgba(16, 185, 129, 0.2);
            color: #6EE7B7;
        }

        .info-box-premium.danger {
            background: rgba(239, 68, 68, 0.1);
            border-color: rgba(239, 68, 68, 0.2);
            color: #FCA5A5;
        }

        /* ===== KODE BOX ===== */
        .kode-card-premium {
            background: linear-gradient(145deg, #0F172A, #1E293B);
            border: 1px solid rgba(99, 102, 241, 0.3);
            border-radius: var(--radius-2xl);
            overflow: hidden;
            box-shadow: var(--shadow-lg);
        }

        .kode-header-premium {
            background: rgba(99, 102, 241, 0.1);
            padding: var(--space-lg) var(--space-2xl);
            border-bottom: 2px solid rgba(99, 102, 241, 0.2);
        }

        .kode-title-premium {
            color: var(--text-primary);
            font-weight: 700;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: var(--space-sm);
        }

        .kode-title-premium i {
            color: var(--primary);
        }

        .kode-body-premium {
            padding: var(--space-2xl);
            text-align: center;
        }

        .kode-label-premium {
            font-size: 0.7rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .kode-value-premium {
            font-size: 2.2rem;
            font-weight: 800;
            letter-spacing: 8px;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-family: 'Courier New', monospace;
            margin: var(--space-lg) 0;
            word-break: break-all;
        }

        .kode-footer-premium {
            background: rgba(0, 0, 0, 0.2);
            padding: var(--space-lg);
            text-align: center;
            font-size: 0.75rem;
            color: var(--text-muted);
            border-top: 1px solid rgba(99, 102, 241, 0.1);
        }

        /* ===== ACTION FOOTER ===== */
        .action-footer-premium {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: var(--space-lg);
            padding: var(--space-2xl) var(--space-4xl);
            background: rgba(10, 15, 30, 0.6);
            border-top: 2px solid rgba(99, 102, 241, 0.2);
            position: relative;
            z-index: 2;
        }

        .btn-action-premium {
            padding: var(--space-md) var(--space-2xl);
            border-radius: var(--radius-full);
            font-weight: 600;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: var(--space-sm);
            transition: all 0.3s ease;
            border: none;
            text-decoration: none;
        }

        .btn-outline-primary-premium {
            background: rgba(255, 255, 255, 0.02);
            color: var(--text-primary);
            border: 1px solid rgba(99, 102, 241, 0.3);
            backdrop-filter: blur(5px);
        }

        .btn-outline-primary-premium:hover {
            background: rgba(99, 102, 241, 0.15);
            border-color: var(--primary);
            transform: translateY(-2px);
            box-shadow: var(--shadow-glow);
            color: var(--text-primary);
        }

        .btn-outline-danger-premium {
            background: rgba(239, 68, 68, 0.05);
            color: #FCA5A5;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        .btn-outline-danger-premium:hover {
            background: rgba(239, 68, 68, 0.15);
            border-color: var(--danger);
            transform: translateY(-2px);
            box-shadow: var(--shadow-glow-danger);
        }

        .btn-outline-success-premium {
            background: rgba(16, 185, 129, 0.05);
            color: #6EE7B7;
            border: 1px solid rgba(16, 185, 129, 0.3);
        }

        .btn-outline-success-premium:hover {
            background: rgba(16, 185, 129, 0.15);
            border-color: var(--success);
            transform: translateY(-2px);
            box-shadow: var(--shadow-glow-success);
        }

        .btn-warning-premium {
            background: var(--gradient-warning);
            color: white;
            border-bottom: 3px solid #B45309;
        }

        .btn-warning-premium:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px -5px var(--warning);
        }

        /* ===== FOOTER INFO ===== */
        .footer-info-premium {
            margin-top: var(--space-3xl);
            text-align: center;
            font-size: 0.8rem;
            color: var(--text-muted);
            position: relative;
            z-index: 2;
        }

        .footer-info-premium i {
            color: var(--primary);
        }

        .footer-info-premium span {
            color: var(--primary);
            font-weight: 600;
        }

        /* ===== ANIMATIONS ===== */
        @keyframes slideIn {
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
            50% { transform: scale(1.05); }
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .premium-container {
                padding: var(--space-xl);
            }

            .detail-header-premium {
                padding: var(--space-2xl);
            }

            .item-title-premium {
                font-size: 1.8rem;
            }
            
            .badge-wrapper-premium {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .action-footer-premium {
                flex-direction: column;
                align-items: stretch;
                padding: var(--space-2xl);
            }
            
            .action-footer-premium .btn-action-premium {
                width: 100%;
                justify-content: center;
            }
            
            .detail-grid-premium {
                padding: var(--space-2xl);
            }
        }

        @media (max-width: 576px) {
            .premium-container {
                padding: var(--space-lg);
            }

            .item-title-premium {
                font-size: 1.5rem;
            }
            
            .detail-grid-premium {
                padding: var(--space-lg);
            }
            
            .kode-value-premium {
                font-size: 1.5rem;
                letter-spacing: 4px;
            }
            
            .info-item-premium {
                padding: var(--space-lg);
            }
        }

        /* ===== CUSTOM SCROLLBAR ===== */
        ::-webkit-scrollbar {
            width: 8px;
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
</head>
<body>
    <!-- PREMIUM ANIMATED BACKGROUND -->
    <div class="premium-bg">
        <!-- Gradient Orbs -->
        <div class="gradient-orb orb-1"></div>
        <div class="gradient-orb orb-2"></div>
        <div class="gradient-orb orb-3"></div>
        <div class="gradient-orb orb-4"></div>
        <div class="gradient-orb orb-5"></div>
        
        <!-- Overlays -->
        <div class="noise-overlay"></div>
        <div class="grid-overlay"></div>
        <div class="vignette-overlay"></div>
    </div>

    <?php include 'includes/header.php'; ?>
    
    <div class="premium-container">
        <!-- Back Link -->
        <a href="daftar-barang.php" class="back-link-premium">
            <i class="bi bi-arrow-left"></i>
            Kembali ke Daftar Barang
        </a>
        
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
        
        <?php if(isset($_SESSION['notification'])): ?>
            <div class="notification-premium info">
                <i class="bi bi-info-circle-fill"></i>
                <span><?php echo $_SESSION['notification']['message']; ?></span>
            </div>
            <?php unset($_SESSION['notification']); ?>
        <?php endif; ?>
        
        <!-- Main Card -->
        <div class="detail-card-premium">
            <!-- Header -->
            <div class="detail-header-premium">
                <div>
                    <div class="badge-wrapper-premium">
                        <span class="badge-type-premium <?php echo $type; ?>">
                            <i class="bi bi-<?php 
                                if ($is_already_returned) {
                                    echo 'check2-circle';
                                } elseif ($type == 'lost') {
                                    echo 'exclamation-triangle-fill';
                                } else {
                                    echo 'gift-fill';
                                }
                            ?>"></i>
                            <?php 
                                if ($is_already_returned) {
                                    echo 'SELESAI';
                                } elseif ($type == 'lost') {
                                    echo 'BARANG HILANG';
                                } else {
                                    echo 'BARANG TEMUAN';
                                }
                            ?>
                        </span>
                        <span class="badge-status-premium <?php echo $item['status']; ?>">
                            <i class="bi bi-<?php 
                                echo $item['status'] == 'hilang' ? 'exclamation-circle' : 
                                    ($item['status'] == 'ditemukan' ? 'search' : 'check2-circle'); 
                            ?>"></i>
                            <?php echo ucfirst($item['status']); ?>
                        </span>
                    </div>
                    <h1 class="item-title-premium"><?php echo htmlspecialchars($item['nama_barang']); ?></h1>
                </div>
                <div class="d-flex align-items-center gap-3 flex-wrap">
                    <span class="item-id-premium">
                        <i class="bi bi-hash"></i> ID: <?php echo $id; ?>
                    </span>
                    <span class="date-badge-premium">
                        <i class="bi bi-clock"></i> <?php echo date('d/m/Y', strtotime($item['created_at'] ?? date('Y-m-d'))); ?>
                    </span>
                </div>
            </div>
            
            <!-- Content Grid -->
            <div class="detail-grid-premium">
                <!-- LEFT: Main Information -->
                <div class="info-section-premium">
                    <!-- Status Card untuk Barang yang Sudah Ditemukan/Dikembalikan -->
                    <?php if ($is_already_returned): ?>
                        <div class="status-card-premium">
                            <div class="status-icon-premium">
                                <i class="bi bi-check2-circle"></i>
                            </div>
                            <h3 class="status-title-premium">✅ Barang Telah Dikembalikan</h3>
                            <p class="status-text-premium">
                                Barang ini telah berhasil dikembalikan kepada pemiliknya.
                            </p>
                        </div>
                    <?php elseif ($type == 'lost' && $item['status'] == 'ditemukan'): ?>
                        <!-- Status Card untuk Barang Hilang yang Sudah Ditemukan -->
                        <div class="status-card-premium warning">
                            <div class="status-icon-premium warning">
                                <i class="bi bi-exclamation-triangle"></i>
                            </div>
                            <h3 class="status-title-premium">⚠️ Barang Telah Ditemukan</h3>
                            <p class="status-text-premium">
                                Seseorang telah melaporkan bahwa barang ini ditemukan. 
                                Jika Anda adalah pemilik, segera konfirmasi pengembalian dengan kode verifikasi Anda.
                            </p>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Detail Barang -->
                    <div class="info-card-premium">
                        <div class="info-title-premium">
                            <i class="bi bi-info-circle"></i>
                            INFORMASI DETAIL
                        </div>
                        <div class="info-grid-premium">
                            <div class="info-item-premium">
                                <div class="info-label-premium">
                                    <i class="bi bi-tag"></i> JENIS BARANG
                                </div>
                                <div class="info-value-premium">
                                    <?php echo htmlspecialchars($item['jenis_barang'] ?? '-'); ?>
                                </div>
                            </div>
                            
                            <?php if($type == 'lost'): ?>
                                <div class="info-item-premium">
                                    <div class="info-label-premium">
                                        <i class="bi bi-geo-alt"></i> LOKASI HILANG
                                    </div>
                                    <div class="info-value-premium">
                                        <?php echo htmlspecialchars($item['lokasi_hilang'] ?? '-'); ?>
                                    </div>
                                </div>
                                <div class="info-item-premium">
                                    <div class="info-label-premium">
                                        <i class="bi bi-calendar"></i> TANGGAL HILANG
                                    </div>
                                    <div class="info-value-premium">
                                        <?php echo isset($item['tanggal_hilang']) ? date('d F Y', strtotime($item['tanggal_hilang'])) : '-'; ?>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="info-item-premium">
                                    <div class="info-label-premium">
                                        <i class="bi bi-geo-alt"></i> LOKASI DITEMUKAN
                                    </div>
                                    <div class="info-value-premium">
                                        <?php echo htmlspecialchars($item['lokasi_ditemukan'] ?? '-'); ?>
                                    </div>
                                </div>
                                <div class="info-item-premium">
                                    <div class="info-label-premium">
                                        <i class="bi bi-calendar-check"></i> TANGGAL DITEMUKAN
                                    </div>
                                    <div class="info-value-premium">
                                        <?php echo isset($item['tanggal_ditemukan']) ? date('d F Y', strtotime($item['tanggal_ditemukan'])) : '-'; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <div class="info-item-premium">
                                <div class="info-label-premium">
                                    <i class="bi bi-person"></i> <?php echo $type == 'lost' ? 'PELAPOR' : 'PENEMU'; ?>
                                </div>
                                <div class="info-value-premium">
                                    <?php echo htmlspecialchars($type == 'lost' ? ($item['nama_pelapor'] ?? '-') : ($item['nama_penemu'] ?? '-')); ?>
                                </div>
                            </div>
                            
                            <!-- Menampilkan informasi status pelapor dan jurusan/kelas -->
                            <?php if(isset($item['status_pelapor']) && !empty($item['status_pelapor'])): ?>
                            <div class="info-item-premium">
                                <div class="info-label-premium">
                                    <i class="bi bi-person-badge"></i> STATUS PELAPOR
                                </div>
                                <div class="info-value-premium">
                                    <?php 
                                        $status_text = $item['status_pelapor'];
                                        if ($status_text == 'Guru') {
                                            echo '<span style="color: #818CF8;"><i class="bi bi-mortarboard"></i> ' . $status_text . '</span>';
                                        } else {
                                            echo '<span style="color: #34D399;"><i class="bi bi-backpack"></i> ' . $status_text . '</span>';
                                        }
                                    ?>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <?php if(isset($item['jurusan_kelas']) && !empty($item['jurusan_kelas'])): ?>
                            <div class="info-item-premium">
                                <div class="info-label-premium">
                                    <i class="bi bi-building"></i> JURUSAN / KELAS
                                </div>
                                <div class="info-value-premium">
                                    <?php echo htmlspecialchars($item['jurusan_kelas']); ?>
                                </div>
                            </div>
                            <?php elseif(isset($item['kelas']) && !empty($item['kelas'])): ?>
                            <div class="info-item-premium">
                                <div class="info-label-premium">
                                    <i class="bi bi-building"></i> KELAS
                                </div>
                                <div class="info-value-premium">
                                    <?php echo htmlspecialchars($item['kelas']); ?>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Deskripsi -->
                    <div class="info-card-premium">
                        <div class="info-title-premium">
                            <i class="bi bi-chat-text"></i>
                            DESKRIPSI BARANG
                        </div>
                        <div class="description-premium">
                            <div class="description-text-premium">
                                <?php echo nl2br(htmlspecialchars($item['deskripsi'] ?? 'Tidak ada deskripsi')); ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Foto -->
                    <?php if(!empty($item['foto_barang'])): ?>
                    <div class="info-card-premium">
                        <div class="info-title-premium">
                            <i class="bi bi-image"></i>
                            FOTO BARANG
                        </div>
                        <div class="image-gallery-premium">
                            <img src="assets/uploads/<?php echo htmlspecialchars($item['foto_barang']); ?>" 
                                 alt="Foto <?php echo htmlspecialchars($item['nama_barang'] ?? 'barang'); ?>"
                                 class="main-image"
                                 loading="lazy">
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                
                <!-- RIGHT: Sidebar -->
                <div class="sidebar-premium">
                    <!-- Contact Card -->
                    <div class="contact-card-premium">
                        <div class="contact-title-premium">
                            <i class="bi bi-person-badge"></i>
                            INFORMASI KONTAK
                        </div>
                        <div class="contact-item-premium">
                            <div class="contact-icon-premium">
                                <i class="bi bi-person"></i>
                            </div>
                            <div class="contact-detail-premium">
                                <div class="contact-label-premium">Nama Lengkap</div>
                                <div class="contact-value-premium">
                                    <?php echo htmlspecialchars($type == 'lost' ? ($item['nama_pelapor'] ?? '-') : ($item['nama_penemu'] ?? '-')); ?>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Menampilkan status pelapor di kontak card -->
                        <?php if(isset($item['status_pelapor']) && !empty($item['status_pelapor'])): ?>
                        <div class="contact-item-premium">
                            <div class="contact-icon-premium">
                                <i class="bi bi-person-badge"></i>
                            </div>
                            <div class="contact-detail-premium">
                                <div class="contact-label-premium">Status</div>
                                <div class="contact-value-premium">
                                    <?php echo htmlspecialchars($item['status_pelapor']); ?>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <!-- Menampilkan jurusan/kelas di kontak card -->
                        <?php if(isset($item['jurusan_kelas']) && !empty($item['jurusan_kelas'])): ?>
                        <div class="contact-item-premium">
                            <div class="contact-icon-premium">
                                <i class="bi bi-building"></i>
                            </div>
                            <div class="contact-detail-premium">
                                <div class="contact-label-premium">Jurusan / Kelas</div>
                                <div class="contact-value-premium">
                                    <?php echo htmlspecialchars($item['jurusan_kelas']); ?>
                                </div>
                            </div>
                        </div>
                        <?php elseif(isset($item['kelas']) && !empty($item['kelas'])): ?>
                        <div class="contact-item-premium">
                            <div class="contact-icon-premium">
                                <i class="bi bi-building"></i>
                            </div>
                            <div class="contact-detail-premium">
                                <div class="contact-label-premium">Kelas</div>
                                <div class="contact-value-premium">
                                    <?php echo htmlspecialchars($item['kelas']); ?>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <div class="contact-item-premium">
                            <div class="contact-icon-premium">
                                <i class="bi bi-whatsapp"></i>
                            </div>
                            <div class="contact-detail-premium">
                                <div class="contact-label-premium">Kontak Aktif</div>
                                <div class="contact-value-premium">
                                    <?php if(!empty($item['kontak'])): ?>
                                    <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $item['kontak']); ?>" target="_blank">
                                        <?php echo htmlspecialchars($item['kontak']); ?>
                                    </a>
                                    <?php else: ?>
                                    -
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- FORM PELAPORAN - KONDISI BERDASARKAN STATUS -->
                    
                    <!-- KASUS 1: Barang Hilang (status hilang) - Tampilkan form lapor ditemukan -->
                    <?php if($type == 'lost' && $item['status'] == 'hilang'): ?>
                    <div class="form-card-premium lost">
                        <div class="form-header-premium">
                            <div class="form-icon-premium lost">
                                <i class="bi bi-megaphone"></i>
                            </div>
                            <div>
                                <h4 class="form-title-premium">Laporkan Ditemukan</h4>
                                <p class="form-subtitle-premium">Apakah Anda menemukan barang ini?</p>
                            </div>
                        </div>
                        
                        <form method="POST">
                            <div class="info-box-premium">
                                <i class="bi bi-info-circle"></i> Masukkan kode konfirmasi 8 digit dari pelapor
                            </div>
                            <input type="text" class="input-premium" name="kode_konfirmasi" 
                                   placeholder="🔐 Kode konfirmasi" required maxlength="8">
                            <input type="hidden" name="report_found" value="1">
                            <button type="submit" class="btn-premium-success">
                                <i class="bi bi-check-circle"></i> Ya, Saya Menemukannya
                            </button>
                        </form>
                    </div>
                    <?php endif; ?>
                    
                    <!-- KASUS 2: Barang Hilang (status ditemukan) - Tampilkan form konfirmasi pengembalian untuk pemilik -->
                    <?php if($type == 'lost' && $item['status'] == 'ditemukan'): ?>
                    <div class="form-card-premium warning">
                        <div class="form-header-premium">
                            <div class="form-icon-premium warning">
                                <i class="bi bi-arrow-left-right"></i>
                            </div>
                            <div>
                                <h4 class="form-title-premium">Konfirmasi Pengembalian</h4>
                                <p class="form-subtitle-premium">Anda pemilik? Konfirmasi di sini</p>
                            </div>
                        </div>
                        
                        <form method="POST">
                            <div class="info-box-premium success">
                                <i class="bi bi-info-circle"></i> Masukkan kode konfirmasi Anda
                            </div>
                            <input type="text" class="input-premium" name="kode_konfirmasi" 
                                   placeholder="🔐 Kode konfirmasi Anda" required maxlength="8">
                            <input type="hidden" name="confirm_received" value="1">
                            <button type="submit" class="btn-premium-warning">
                                <i class="bi bi-check2-circle"></i> Konfirmasi Terima Barang
                            </button>
                        </form>
                        
                        <!-- Tombol untuk membatalkan laporan (jika bukan barang milik yang melapor) -->
                        <form method="POST" class="mt-3" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan laporan ini? Laporan akan dikembalikan ke status Hilang.');">
                            <input type="hidden" name="cancel_report" value="1">
                            <button type="submit" class="btn-premium-danger">
                                <i class="bi bi-x-circle"></i> Bukan Barang Saya (Batalkan)
                            </button>
                        </form>
                    </div>
                    <?php endif; ?>
                    
                    <!-- KASUS 3: Barang Temuan (status ditemukan) - Tampilkan form konfirmasi pengembalian -->
                    <?php if($type == 'found' && $item['status'] == 'ditemukan'): ?>
                    <div class="form-card-premium found">
                        <div class="form-header-premium">
                            <div class="form-icon-premium found">
                                <i class="bi bi-arrow-left-right"></i>
                            </div>
                            <div>
                                <h4 class="form-title-premium">Proses Pengembalian</h4>
                                <p class="form-subtitle-premium">Kembalikan ke pemilik</p>
                            </div>
                        </div>
                        
                        <form method="POST">
                            <div class="info-box-premium success">
                                <i class="bi bi-info-circle"></i> Verifikasi dengan kode pengembalian
                            </div>
                            <input type="password" class="input-premium" name="kode_pengembalian" 
                                   placeholder="🔑 Kode pengembalian" required maxlength="8">
                            <input type="hidden" name="confirm_return" value="1">
                            <button type="submit" class="btn-premium-success">
                                <i class="bi bi-arrow-left-right"></i> Konfirmasi Pengembalian
                            </button>
                        </form>
                    </div>
                    <?php endif; ?>
                    
                    <!-- KASUS 4: Barang sudah dikembalikan - Tampilkan pesan selesai -->
                    <?php if($is_already_returned): ?>
                    <div class="form-card-premium success">
                        <div class="form-header-premium">
                            <div class="form-icon-premium success">
                                <i class="bi bi-check2-circle"></i>
                            </div>
                            <div>
                                <h4 class="form-title-premium">Selesai</h4>
                                <p class="form-subtitle-premium">Barang telah dikembalikan</p>
                            </div>
                        </div>
                        <div class="info-box-premium success" style="text-align: center;">
                            <i class="bi bi-check-circle-fill"></i> 
                            Barang ini telah berhasil dikembalikan.
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Kode Verifikasi (Hanya untuk pemilik/penemu yang login) -->
                    <?php if(isset($_SESSION['user_id']) && $_SESSION['user_id'] == ($item['user_id'] ?? 0)): ?>
                    <div class="kode-card-premium">
                        <div class="kode-header-premium">
                            <span class="kode-title-premium">
                                <i class="bi bi-shield-shaded"></i>
                                KODE VERIFIKASI ANDA
                            </span>
                        </div>
                        <div class="kode-body-premium">
                            <div class="kode-label-premium">
                                <?php echo $type == 'lost' ? 'KODE KONFIRMASI' : 'KODE PENGEMBALIAN'; ?>
                            </div>
                            <div class="kode-value-premium">
                                <?php echo $type == 'lost' 
                                    ? htmlspecialchars($item['kode_konfirmasi'] ?? '------') 
                                    : htmlspecialchars($item['kode_pengembalian'] ?? '------'); ?>
                            </div>
                            <div style="color: var(--text-muted); font-size: 0.7rem;">
                                <i class="bi bi-info-circle"></i> Jangan bagikan ke siapapun!
                            </div>
                        </div>
                        <div class="kode-footer-premium">
                            <i class="bi bi-lightbulb"></i>
                            <?php echo $type == 'lost' 
                                ? 'Gunakan saat barang ditemukan' 
                                : 'Berikan ke admin saat pengembalian'; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Info Waktu -->
                    <div class="contact-card-premium">
                        <div class="d-flex align-items-center gap-3">
                            <div style="width: 50px; height: 50px; background: rgba(99, 102, 241, 0.1); border-radius: var(--radius-lg); display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-clock-history" style="color: var(--primary); font-size: 1.5rem;"></i>
                            </div>
                            <div>
                                <div style="font-size: 0.7rem; color: var(--text-muted); text-transform: uppercase;">Dilaporkan pada</div>
                                <div style="font-weight: 700; font-size: 1.1rem; color: var(--text-primary);">
                                    <?php echo isset($item['created_at']) ? date('d F Y', strtotime($item['created_at'])) : '-'; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Footer Actions -->
            <div class="action-footer-premium">
                <a href="daftar-barang.php" class="btn-action-premium btn-outline-primary-premium">
                    <i class="bi bi-table"></i> Daftar Barang
                </a>
                <div style="display: flex; gap: var(--space-sm); flex-wrap: wrap;">
                    <?php if($type == 'lost'): ?>
                    <a href="laporkan-hilang.php" class="btn-action-premium btn-outline-danger-premium">
                        <i class="bi bi-plus-circle"></i> Lapor Hilang
                    </a>
                    <?php else: ?>
                    <a href="laporkan-ditemukan.php" class="btn-action-premium btn-outline-success-premium">
                        <i class="bi bi-plus-circle"></i> Lapor Temuan
                    </a>
                    <?php endif; ?>
                    
                    <?php if(isset($_SESSION['admin_logged_in'])): ?>
                    <a href="admin/dashboard.php?edit=<?php echo $type; ?>&id=<?php echo $id; ?>" 
                       class="btn-action-premium btn-warning-premium">
                        <i class="bi bi-pencil-square"></i> Edit
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Footer Info -->
        <div class="footer-info-premium">
            <i class="bi bi-shield-check"></i> LOFO • Lost & Found SMKN 2 Bangkalan • 
            <span>#JujurPeduliBertanggungJawab</span>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    
    <script>
    // Validasi form
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function(e) {
            const kodeInput = this.querySelector('input[name="kode_konfirmasi"], input[name="kode_pengembalian"]');
            
            if (kodeInput && kodeInput.value.trim().length !== 8) {
                e.preventDefault();
                alert('⚠️ Kode harus 8 karakter.');
                kodeInput.focus();
            }
        });
    });
    </script>
</body>
</html>