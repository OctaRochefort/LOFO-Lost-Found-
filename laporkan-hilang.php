<?php
require_once 'config/database.php';
include 'includes/header.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

$success_message = '';
$error_message = '';
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
$kode_unik_generated = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validasi input wajib
    $required_fields = ['nama_pelapor', 'status_pelapor', 'jurusan_kelas', 'jenis_barang', 'nama_barang', 
                       'deskripsi', 'lokasi_hilang', 'tanggal_hilang', 'kontak'];
    
    $error_message = '';
    foreach ($required_fields as $field) {
        if (empty($_POST[$field])) {
            $error_message = "Field $field wajib diisi!";
            break;
        }
    }
    
    // Jika semua validasi sukses
    if (empty($error_message)) {
        // Ambil data dari form
        $nama_pelapor = htmlspecialchars(trim($_POST['nama_pelapor']));
        $status_pelapor = htmlspecialchars(trim($_POST['status_pelapor'])); // Guru atau Siswa
        $jurusan_kelas = htmlspecialchars(trim($_POST['jurusan_kelas'])); // Jurusan/Kelas (isi sendiri)
        $jenis_barang = htmlspecialchars(trim($_POST['jenis_barang']));
        $nama_barang = htmlspecialchars(trim($_POST['nama_barang']));
        $deskripsi = htmlspecialchars(trim($_POST['deskripsi']));
        $lokasi_hilang = htmlspecialchars(trim($_POST['lokasi_hilang']));
        $tanggal_hilang = $_POST['tanggal_hilang'];
        $kontak = htmlspecialchars(trim($_POST['kontak']));
        
        // Gabungkan status dan jurusan untuk disimpan ke database
        $pelapor = $status_pelapor . ($jurusan_kelas ? ' - ' . $jurusan_kelas : '');
        
        // Proses upload foto
        $foto_barang = null;
        
        if (isset($_FILES['foto_barang']) && $_FILES['foto_barang']['error'] == 0) {
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $max_size = 5 * 1024 * 1024; // 5MB
            
            if (in_array($_FILES['foto_barang']['type'], $allowed_types) && 
                $_FILES['foto_barang']['size'] <= $max_size) {
                
                $upload_dir = "assets/uploads/";
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                
                $ext = pathinfo($_FILES['foto_barang']['name'], PATHINFO_EXTENSION);
                $filename = 'lost_' . time() . '_' . uniqid() . '.' . $ext;
                $target_path = $upload_dir . $filename;
                
                if (move_uploaded_file($_FILES['foto_barang']['tmp_name'], $target_path)) {
                    $foto_barang = $filename;
                }
            } else {
                if ($_FILES['foto_barang']['size'] > $max_size) {
                    $error_message = "Ukuran file terlalu besar. Maksimal 5MB.";
                } elseif (!in_array($_FILES['foto_barang']['type'], $allowed_types)) {
                    $error_message = "Format file tidak didukung. Hanya JPG, PNG, GIF, WEBP.";
                }
            }
        }
        
        // Jika tidak ada error, lanjut ke database
        if (empty($error_message)) {
            // Generate kode unik terlebih dahulu
            $kode_unik = strtoupper(substr(md5(uniqid() . time()), 0, 8));
            $kode_unik_generated = $kode_unik;
            
            // Siapkan query INSERT - menggunakan kolom 'pelapor'
            if ($foto_barang) {
                $query = "INSERT INTO lost_items (nama_pelapor, pelapor, status_pelapor, jurusan_kelas, jenis_barang, nama_barang, 
                          deskripsi, lokasi_hilang, tanggal_hilang, kontak, foto_barang, status, user_id, kode_konfirmasi) 
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'hilang', ?, ?)";
            } else {
                $query = "INSERT INTO lost_items (nama_pelapor, pelapor, status_pelapor, jurusan_kelas, jenis_barang, nama_barang, 
                          deskripsi, lokasi_hilang, tanggal_hilang, kontak, status, user_id, kode_konfirmasi) 
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'hilang', ?, ?)";
            }
            
            // Eksekusi query
            $stmt = $conn->prepare($query);
            
            if ($stmt) {
                if ($foto_barang) {
                    $stmt->bind_param("sssssssssssss", 
                        $nama_pelapor, $pelapor, $status_pelapor, $jurusan_kelas, $jenis_barang, $nama_barang, 
                        $deskripsi, $lokasi_hilang, $tanggal_hilang, $kontak, 
                        $foto_barang, $user_id, $kode_unik
                    );
                } else {
                    $stmt->bind_param("ssssssssssss", 
                        $nama_pelapor, $pelapor, $status_pelapor, $jurusan_kelas, $jenis_barang, $nama_barang, 
                        $deskripsi, $lokasi_hilang, $tanggal_hilang, $kontak, 
                        $user_id, $kode_unik
                    );
                }
                
                if ($stmt->execute()) {
                    $success_message = "Laporan barang hilang berhasil dikirim!";
                    $_POST = array(); // Reset form
                } else {
                    $error_message = "Error: " . $stmt->error;
                }
                
                $stmt->close();
            } else {
                $error_message = "Error preparing statement: " . $conn->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporkan Barang Hilang - LOFO Premium</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Cropper.js CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.css">
    
    <style>
        /* ===== PREMIUM DARK THEME WITH GRADIENTS ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            /* Premium Dark Color Palette */
            --bg-primary: #0A0F1E;
            --bg-secondary: #151B2B;
            --bg-card: rgba(21, 27, 43, 0.95);
            
            /* Accent Colors */
            --primary: #6366F1;
            --primary-dark: #4F46E5;
            --primary-light: #818CF8;
            --secondary: #EC4899;
            --secondary-dark: #DB2777;
            --success: #10B981;
            --warning: #F59E0B;
            --info: #3B82F6;
            --danger: #EF4444;
            
            /* Gradients */
            --gradient-primary: linear-gradient(135deg, #6366F1, #8B5CF6);
            --gradient-secondary: linear-gradient(135deg, #EC4899, #8B5CF6);
            --gradient-success: linear-gradient(135deg, #10B981, #059669);
            --gradient-warning: linear-gradient(135deg, #F59E0B, #D97706);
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
            --shadow-2xl: 0 40px 50px rgba(0, 0, 0, 0.5);
            --shadow-glow: 0 0 40px rgba(99, 102, 241, 0.3);
            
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
            --space-6xl: 56px;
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
            filter: blur(100px);
            opacity: 0.15;
            animation: orbFloat 25s ease-in-out infinite;
        }

        .orb-1 {
            width: 700px;
            height: 700px;
            background: var(--primary);
            top: -200px;
            right: -200px;
        }

        .orb-2 {
            width: 600px;
            height: 600px;
            background: var(--secondary);
            bottom: -200px;
            left: -200px;
            animation-delay: 7s;
        }

        .orb-3 {
            width: 500px;
            height: 500px;
            background: var(--success);
            top: 50%;
            left: 30%;
            transform: translate(-50%, -50%);
            animation-delay: 14s;
            opacity: 0.1;
        }

        .orb-4 {
            width: 450px;
            height: 450px;
            background: var(--warning);
            top: 20%;
            right: 10%;
            animation-delay: 5s;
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

        /* ===== MAIN CONTAINER ===== */
        .premium-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: var(--space-4xl) var(--space-3xl);
            position: relative;
            z-index: 10;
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
            box-shadow: var(--shadow-md);
            border-left: 3px solid var(--primary);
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
            position: fixed;
            top: 100px;
            right: var(--space-4xl);
            background: var(--bg-card);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(99, 102, 241, 0.2);
            border-radius: var(--radius-2xl);
            padding: var(--space-lg) var(--space-2xl);
            box-shadow: var(--shadow-xl), var(--shadow-glow);
            z-index: 9999;
            animation: slideInRight 0.5s ease;
            max-width: 400px;
            width: 100%;
            border-left: 6px solid var(--primary);
        }

        .notification-premium.success {
            border-left-color: var(--success);
        }

        .notification-premium i {
            font-size: 1.8rem;
            color: var(--success);
            margin-right: var(--space-lg);
        }

        .notification-premium strong {
            display: block;
            font-size: 1rem;
            margin-bottom: var(--space-xs);
        }

        .notification-premium small {
            color: var(--text-secondary);
            font-size: 0.85rem;
        }

        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        /* ===== MAIN CARD ===== */
        .premium-card {
            background: var(--bg-card);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(99, 102, 241, 0.2);
            border-radius: var(--radius-3xl);
            overflow: hidden;
            box-shadow: var(--shadow-xl), var(--shadow-glow);
            animation: fadeInUp 0.8s ease;
        }

        .card-header-premium {
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.2), rgba(139, 92, 246, 0.1));
            padding: var(--space-4xl) var(--space-4xl);
            border-bottom: 2px solid rgba(99, 102, 241, 0.2);
            position: relative;
            overflow: hidden;
        }

        .card-header-premium::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.15), transparent 70%);
            border-radius: 50%;
            animation: pulse 6s ease-in-out infinite;
        }

        .card-header-premium h2 {
            font-size: clamp(2rem, 5vw, 2.8rem);
            font-weight: 800;
            margin-bottom: var(--space-md);
            position: relative;
            z-index: 2;
        }

        .card-header-premium h2 i {
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-right: var(--space-sm);
        }

        .card-header-premium p {
            color: var(--text-secondary);
            font-size: 1.1rem;
            max-width: 600px;
            position: relative;
            z-index: 2;
        }

        .card-body-premium {
            padding: var(--space-4xl);
        }

        @keyframes fadeInUp {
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
            0%, 100% { transform: scale(1); opacity: 0.15; }
            50% { transform: scale(1.2); opacity: 0.25; }
        }

        /* ===== SUCCESS CARD ===== */
        .success-card-premium {
            background: var(--bg-card);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(99, 102, 241, 0.3);
            border-radius: var(--radius-3xl);
            overflow: hidden;
            box-shadow: var(--shadow-xl), var(--shadow-glow);
        }

        .success-header-premium {
            background: var(--gradient-primary);
            padding: var(--space-4xl) var(--space-4xl);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .success-header-premium::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, transparent 70%);
            animation: rotate 30s linear infinite;
        }

        .success-header-premium h3 {
            font-size: clamp(1.8rem, 4vw, 2.5rem);
            font-weight: 800;
            margin-bottom: var(--space-sm);
            position: relative;
            z-index: 2;
        }

        .success-header-premium p {
            font-size: 1.1rem;
            opacity: 0.9;
            position: relative;
            z-index: 2;
        }

        .success-body-premium {
            padding: var(--space-4xl);
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        /* ===== KODE CARD ===== */
        .kode-card-premium {
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.15), rgba(139, 92, 246, 0.05));
            border: 2px solid rgba(99, 102, 241, 0.3);
            border-radius: var(--radius-2xl);
            padding: var(--space-4xl);
            text-align: center;
            position: relative;
            overflow: hidden;
            margin-bottom: var(--space-4xl);
        }

        .kode-card-premium::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: conic-gradient(transparent, rgba(99, 102, 241, 0.1), transparent 30%);
            animation: rotate 15s linear infinite;
        }

        .kode-icon-premium {
            width: 100px;
            height: 100px;
            background: var(--gradient-primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto var(--space-2xl);
            color: white;
            font-size: 3rem;
            box-shadow: var(--shadow-lg), var(--shadow-glow);
            position: relative;
            z-index: 2;
        }

        .kode-label-premium {
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 3px;
            color: var(--text-secondary);
            margin-bottom: var(--space-lg);
            position: relative;
            z-index: 2;
        }

        .kode-display-premium {
            font-size: clamp(2.5rem, 6vw, 3.5rem);
            font-weight: 800;
            letter-spacing: 12px;
            background: rgba(10, 15, 30, 0.6);
            padding: var(--space-2xl) var(--space-4xl);
            border-radius: var(--radius-2xl);
            margin: var(--space-2xl) 0;
            font-family: 'Courier New', monospace;
            border: 2px dashed var(--primary);
            color: var(--primary);
            position: relative;
            z-index: 2;
            box-shadow: var(--shadow-lg);
        }

        .btn-copy-premium {
            background: var(--gradient-primary);
            color: white;
            border: none;
            padding: var(--space-lg) var(--space-3xl);
            border-radius: var(--radius-full);
            font-size: 1.1rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: var(--space-md);
            margin: var(--space-2xl) 0;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: var(--shadow-lg), var(--shadow-glow);
            position: relative;
            z-index: 2;
            overflow: hidden;
        }

        .btn-copy-premium::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s ease;
        }

        .btn-copy-premium:hover::before {
            left: 100%;
        }

        .btn-copy-premium:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: var(--shadow-2xl), var(--shadow-glow);
        }

        /* ===== ACTION BUTTONS ===== */
        .action-buttons-premium {
            display: flex;
            gap: var(--space-lg);
            justify-content: center;
            flex-wrap: wrap;
            margin-top: var(--space-4xl);
        }

        .btn-primary-premium {
            background: var(--gradient-primary);
            color: white;
            padding: var(--space-lg) var(--space-3xl);
            border-radius: var(--radius-full);
            font-weight: 600;
            font-size: 1rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: var(--space-sm);
            transition: all 0.3s ease;
            box-shadow: var(--shadow-lg), var(--shadow-glow);
            border: none;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .btn-primary-premium::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s ease;
        }

        .btn-primary-premium:hover::before {
            left: 100%;
        }

        .btn-primary-premium:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-2xl), var(--shadow-glow);
            color: white;
        }

        .btn-secondary-premium {
            background: transparent;
            color: var(--text-primary);
            padding: var(--space-lg) var(--space-3xl);
            border-radius: var(--radius-full);
            font-weight: 600;
            font-size: 1rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: var(--space-sm);
            transition: all 0.3s ease;
            border: 2px solid rgba(99, 102, 241, 0.3);
            cursor: pointer;
        }

        .btn-secondary-premium:hover {
            border-color: var(--primary);
            background: rgba(99, 102, 241, 0.1);
            transform: translateY(-3px);
            box-shadow: var(--shadow-glow);
            color: var(--text-primary);
        }

        /* ===== FORM ELEMENTS ===== */
        .form-group-premium {
            margin-bottom: var(--space-2xl);
        }

        .form-label-premium {
            display: flex;
            align-items: center;
            gap: var(--space-sm);
            color: var(--text-secondary);
            font-weight: 600;
            font-size: 0.95rem;
            margin-bottom: var(--space-md);
        }

        .form-label-premium i {
            color: var(--primary);
            font-size: 1.1rem;
        }

        .form-label-premium.required::after {
            content: '*';
            color: var(--primary);
            margin-left: var(--space-xs);
        }

        .form-control-premium, .form-select-premium {
            width: 100%;
            padding: var(--space-lg) var(--space-xl);
            background: rgba(10, 15, 30, 0.6);
            border: 1px solid rgba(99, 102, 241, 0.2);
            border-radius: var(--radius-xl);
            color: var(--text-primary);
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-control-premium:focus, .form-select-premium:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
            outline: none;
            background: rgba(10, 15, 30, 0.8);
        }

        .form-control-premium::placeholder {
            color: var(--text-muted);
        }

        .form-select-premium option {
            background: var(--bg-secondary);
            color: var(--text-primary);
        }

        .form-text-premium {
            color: var(--text-muted);
            font-size: 0.85rem;
            margin-top: var(--space-sm);
            display: flex;
            align-items: center;
            gap: var(--space-xs);
        }

        .form-text-premium i {
            color: var(--primary);
        }

        /* Dynamic field styling */
        .dynamic-field {
            transition: all 0.3s ease;
        }

        .dynamic-field.hidden {
            display: none;
        }

        /* ===== FILE UPLOAD ===== */
        .file-upload-premium {
            position: relative;
            width: 100%;
            min-height: 300px;
            background: rgba(10, 15, 30, 0.4);
            border: 2px dashed rgba(99, 102, 241, 0.3);
            border-radius: var(--radius-2xl);
            overflow: hidden;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .file-upload-premium:hover {
            border-color: var(--primary);
            background: rgba(99, 102, 241, 0.05);
            box-shadow: var(--shadow-glow);
        }

        .file-upload-premium input[type="file"] {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
            z-index: 20;
        }

        .file-upload-label-premium {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100%;
            min-height: 300px;
            padding: var(--space-2xl);
            color: var(--text-secondary);
            transition: all 0.3s ease;
            z-index: 10;
        }

        .file-upload-label-premium i {
            font-size: 4rem;
            color: var(--primary);
            margin-bottom: var(--space-lg);
        }

        .file-upload-label-premium span {
            font-weight: 600;
            font-size: 1.2rem;
            margin-bottom: var(--space-sm);
        }

        .file-upload-label-premium small {
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        .preview-container {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 15;
            display: none;
            background: rgba(10, 15, 30, 0.9);
            backdrop-filter: blur(5px);
        }

        .preview-image {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: var(--radius-2xl);
            display: block;
        }

        .image-actions {
            position: absolute;
            bottom: var(--space-md);
            right: var(--space-md);
            display: flex;
            gap: var(--space-sm);
            z-index: 25;
        }

        .btn-image-action {
            background: var(--gradient-primary);
            color: white;
            border: none;
            border-radius: var(--radius-full);
            padding: var(--space-sm) var(--space-md);
            font-size: 0.8rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: var(--space-xs);
            cursor: pointer;
            box-shadow: var(--shadow-md);
            transition: all 0.3s ease;
        }

        .btn-image-action:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-glow);
        }

        .btn-image-action i {
            font-size: 1rem;
        }

        /* ===== MODAL CROP ===== */
        .crop-modal .modal-content {
            background: var(--bg-card);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(99, 102, 241, 0.2);
            border-radius: var(--radius-2xl);
            box-shadow: var(--shadow-2xl), var(--shadow-glow);
        }

        .crop-modal .modal-header {
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.2), rgba(139, 92, 246, 0.1));
            color: var(--text-primary);
            border-bottom: 1px solid rgba(99, 102, 241, 0.2);
            padding: var(--space-xl) var(--space-2xl);
        }

        .crop-modal .modal-header .btn-close {
            filter: brightness(0) invert(1);
            opacity: 0.5;
        }

        .crop-modal .modal-header .btn-close:hover {
            opacity: 1;
        }

        .crop-modal .modal-body {
            padding: var(--space-2xl);
        }

        .crop-container {
            max-height: 400px;
            background: rgba(10, 15, 30, 0.8);
            border-radius: var(--radius-xl);
            overflow: hidden;
        }

        #crop-image {
            max-width: 100%;
            display: block;
        }

        .crop-controls {
            display: flex;
            justify-content: center;
            gap: var(--space-md);
            margin-top: var(--space-xl);
            flex-wrap: wrap;
        }

        .btn-crop-action {
            padding: var(--space-md) var(--space-xl);
            border-radius: var(--radius-full);
            font-weight: 600;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: var(--space-sm);
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-crop-action.primary {
            background: var(--gradient-primary);
            color: white;
            box-shadow: var(--shadow-glow);
        }

        .btn-crop-action.primary:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-2xl), var(--shadow-glow);
        }

        .btn-crop-action.secondary {
            background: transparent;
            color: var(--text-secondary);
            border: 1px solid rgba(99, 102, 241, 0.3);
        }

        .btn-crop-action.secondary:hover {
            border-color: var(--primary);
            color: var(--text-primary);
            background: rgba(99, 102, 241, 0.1);
        }

        /* ===== INFO BOX ===== */
        .info-box-premium {
            background: rgba(99, 102, 241, 0.05);
            border: 1px solid rgba(99, 102, 241, 0.2);
            border-radius: var(--radius-2xl);
            padding: var(--space-2xl);
            margin: var(--space-3xl) 0;
        }

        .info-title-premium {
            display: flex;
            align-items: center;
            gap: var(--space-sm);
            color: var(--primary);
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: var(--space-xl);
        }

        .info-list-premium {
            list-style: none;
            padding: 0;
            margin: 0;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: var(--space-lg);
        }

        .info-list-premium li {
            display: flex;
            align-items: center;
            gap: var(--space-sm);
            color: var(--text-secondary);
            font-size: 0.95rem;
        }

        .info-list-premium li i {
            color: var(--primary);
            font-size: 1rem;
        }

        /* ===== ALERT ===== */
        .alert-premium {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.3);
            border-radius: var(--radius-xl);
            padding: var(--space-lg) var(--space-2xl);
            margin-bottom: var(--space-3xl);
            display: flex;
            align-items: center;
            gap: var(--space-lg);
            color: #FCA5A5;
        }

        .alert-premium i {
            font-size: 1.8rem;
            color: var(--danger);
        }

        /* ===== KONTAK FIELD ===== */
        .kontak-field {
            margin-top: var(--space-lg);
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 992px) {
            .premium-container {
                padding: var(--space-3xl) var(--space-2xl);
            }

            .info-list-premium {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .premium-container {
                padding: var(--space-2xl) var(--space-lg);
            }

            .card-header-premium,
            .success-header-premium,
            .card-body-premium,
            .success-body-premium {
                padding: var(--space-2xl);
            }

            .kode-card-premium {
                padding: var(--space-2xl);
            }

            .kode-display-premium {
                font-size: 1.8rem;
                letter-spacing: 6px;
                padding: var(--space-lg);
            }

            .action-buttons-premium {
                flex-direction: column;
            }

            .btn-primary-premium,
            .btn-secondary-premium {
                width: 100%;
                justify-content: center;
            }

            .notification-premium {
                max-width: calc(100% - var(--space-3xl));
                right: var(--space-lg);
                left: var(--space-lg);
            }
        }

        @media (max-width: 576px) {
            .premium-container {
                padding: var(--space-xl) var(--space-md);
            }

            .back-link-premium {
                padding: var(--space-sm) var(--space-lg);
                font-size: 0.85rem;
            }

            .card-header-premium h2 {
                font-size: 1.8rem;
            }

            .card-header-premium p {
                font-size: 0.95rem;
            }

            .form-control-premium,
            .form-select-premium {
                padding: var(--space-md) var(--space-lg);
                font-size: 0.95rem;
            }

            .kode-icon-premium {
                width: 70px;
                height: 70px;
                font-size: 2.2rem;
            }

            .kode-display-premium {
                font-size: 1.4rem;
                letter-spacing: 4px;
                padding: var(--space-md);
            }

            .btn-copy-premium {
                padding: var(--space-md) var(--space-2xl);
                font-size: 0.95rem;
            }

            .file-upload-premium {
                min-height: 250px;
            }

            .file-upload-label-premium {
                min-height: 250px;
                padding: var(--space-xl);
            }

            .file-upload-label-premium i {
                font-size: 3rem;
            }

            .file-upload-label-premium span {
                font-size: 1rem;
            }

            .image-actions {
                flex-wrap: wrap;
                right: var(--space-sm);
                bottom: var(--space-sm);
            }

            .btn-image-action {
                padding: var(--space-xs) var(--space-sm);
                font-size: 0.7rem;
            }

            .crop-controls {
                flex-direction: column;
            }
        }

        /* ===== CUSTOM SCROLLBAR ===== */
        ::-webkit-scrollbar {
            width: 10px;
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
    <div class="gradient-orb orb-1"></div>
    <div class="gradient-orb orb-2"></div>
    <div class="gradient-orb orb-3"></div>
    <div class="gradient-orb orb-4"></div>
    <div class="noise-overlay"></div>
    <div class="grid-overlay"></div>
    <div class="vignette-overlay"></div>
</div>

<!-- Notification for Copy -->
<div id="copyNotification" class="notification-premium success" style="display: none;">
    <div class="d-flex align-items-center">
        <i class="bi bi-check-circle-fill"></i>
        <div>
            <strong>Berhasil Disalin!</strong>
            <small>Kode verifikasi telah disalin ke clipboard</small>
        </div>
    </div>
</div>

<!-- MAIN CONTAINER -->
<div class="premium-container">
    <!-- Back Link -->
    <a href="index.php" class="back-link-premium">
        <i class="bi bi-arrow-left"></i>
        Kembali ke Beranda
    </a>

    <?php if(!empty($success_message) && !empty($kode_unik_generated)): ?>
    <!-- SUCCESS CARD -->
    <div class="success-card-premium">
        <div class="success-header-premium">
            <h3><i class="bi bi-check-circle"></i> Berhasil Dilaporkan!</h3>
            <p>Simpan atau screenshot kode unik ini untuk konfirmasi</p>
        </div>
        <div class="success-body-premium">
            <!-- Kode Unik Card -->
            <div class="kode-card-premium">
                <div class="kode-icon-premium">
                    <i class="bi bi-shield-check"></i>
                </div>
                <div class="kode-label-premium">KODE KONFIRMASI</div>
                <div class="kode-display-premium" id="kodeUnikText"><?php echo $kode_unik_generated; ?></div>
                <button class="btn-copy-premium" onclick="copyKode()">
                    <i class="bi bi-files"></i>
                    Salin Kode
                </button>
            </div>
            
            <!-- Action Buttons -->
            <div class="action-buttons-premium">
                <a href="daftar-barang.php" class="btn-secondary-premium">
                    <i class="bi bi-list-ul"></i>
                    Lihat Daftar Barang
                </a>
                <a href="laporkan-hilang.php" class="btn-primary-premium">
                    <i class="bi bi-plus-circle"></i>
                    Lapor Barang Lain
                </a>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <?php if(empty($success_message)): ?>
    <!-- FORM CARD -->
    <div class="premium-card">
        <div class="card-header-premium">
            <h2>
                <i class="bi bi-exclamation-triangle"></i>
                Laporkan Barang Hilang
            </h2>
            <p>Isi data dengan lengkap dan benar untuk memudahkan pencarian</p>
        </div>
        
        <div class="card-body-premium">
            <?php if(!empty($error_message)): ?>
            <div class="alert-premium">
                <i class="bi bi-exclamation-circle"></i>
                <div><?php echo $error_message; ?></div>
            </div>
            <?php endif; ?>
            
            <form method="POST" enctype="multipart/form-data" id="formLaporan">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group-premium">
                            <label for="nama_pelapor" class="form-label-premium required">
                                <i class="bi bi-person"></i> Nama Pelapor
                            </label>
                            <input type="text" class="form-control-premium" id="nama_pelapor" name="nama_pelapor" 
                                   value="<?php echo isset($_POST['nama_pelapor']) ? htmlspecialchars($_POST['nama_pelapor']) : ''; ?>" 
                                   placeholder="Masukkan nama lengkap"
                                   required>
                            <div class="form-text-premium">
                                <i class="bi bi-info-circle"></i> Nama sesuai identitas
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group-premium">
                            <label for="status_pelapor" class="form-label-premium required">
                                <i class="bi bi-person-badge"></i> Status Pelapor
                            </label>
                            <select class="form-select-premium" id="status_pelapor" name="status_pelapor" required>
                                <option value="">Pilih Status Pelapor</option>
                                <option value="Guru" <?php echo (isset($_POST['status_pelapor']) && $_POST['status_pelapor'] == 'Guru') ? 'selected' : ''; ?>>Guru</option>
                                <option value="Siswa" <?php echo (isset($_POST['status_pelapor']) && $_POST['status_pelapor'] == 'Siswa') ? 'selected' : ''; ?>>Siswa</option>
                            </select>
                            <div class="form-text-premium">
                                <i class="bi bi-info-circle"></i> Pilih status Anda sebagai Guru atau Siswa
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Field untuk Jurusan/Kelas (untuk semua status) -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group-premium">
                            <label for="jurusan_kelas" class="form-label-premium required">
                                <i class="bi bi-building"></i> Jurusan / Kelas / Bidang
                            </label>
                            <input type="text" class="form-control-premium" id="jurusan_kelas" name="jurusan_kelas" 
                                   value="<?php echo isset($_POST['jurusan_kelas']) ? htmlspecialchars($_POST['jurusan_kelas']) : ''; ?>" 
                                   required>
                            <div class="form-text-premium">
                                <i class="bi bi-pencil"></i> Isi sendiri jurusan/kelas/bidang Anda (wajib untuk semua)
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group-premium">
                            <label for="jenis_barang" class="form-label-premium required">
                                <i class="bi bi-tag"></i> Jenis Barang
                            </label>
                            <select class="form-select-premium" id="jenis_barang" name="jenis_barang" required>
                                <option value="">Pilih Jenis Barang</option>
                                <option value="Alat Tulis" <?php echo (isset($_POST['jenis_barang']) && $_POST['jenis_barang'] == 'Alat Tulis') ? 'selected' : ''; ?>>Alat Tulis</option>
                                <option value="Buku" <?php echo (isset($_POST['jenis_barang']) && $_POST['jenis_barang'] == 'Buku') ? 'selected' : ''; ?>>Buku</option>
                                <option value="Elektronik" <?php echo (isset($_POST['jenis_barang']) && $_POST['jenis_barang'] == 'Elektronik') ? 'selected' : ''; ?>>Elektronik</option>
                                <option value="Dompet" <?php echo (isset($_POST['jenis_barang']) && $_POST['jenis_barang'] == 'Dompet') ? 'selected' : ''; ?>>Dompet</option>
                                <option value="Kunci" <?php echo (isset($_POST['jenis_barang']) && $_POST['jenis_barang'] == 'Kunci') ? 'selected' : ''; ?>>Kunci</option>
                                <option value="Pakaian" <?php echo (isset($_POST['jenis_barang']) && $_POST['jenis_barang'] == 'Pakaian') ? 'selected' : ''; ?>>Pakaian</option>
                                <option value="Tas" <?php echo (isset($_POST['jenis_barang']) && $_POST['jenis_barang'] == 'Tas') ? 'selected' : ''; ?>>Tas</option>
                                <option value="Lainnya" <?php echo (isset($_POST['jenis_barang']) && $_POST['jenis_barang'] == 'Lainnya') ? 'selected' : ''; ?>>Lainnya</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group-premium">
                            <label for="nama_barang" class="form-label-premium required">
                                <i class="bi bi-box"></i> Nama Barang
                            </label>
                            <input type="text" class="form-control-premium" id="nama_barang" name="nama_barang" 
                                   value="<?php echo isset($_POST['nama_barang']) ? htmlspecialchars($_POST['nama_barang']) : ''; ?>" 
                                   placeholder="Contoh: Dompet Hitam"
                                   required>
                        </div>
                    </div>
                </div>
                
                <div class="form-group-premium">
                    <label for="deskripsi" class="form-label-premium required">
                        <i class="bi bi-chat"></i> Deskripsi Barang
                    </label>
                    <textarea class="form-control-premium" id="deskripsi" name="deskripsi" rows="4" 
                              placeholder="Jelaskan ciri-ciri barang (warna, merek, ukuran, dll)"
                              required><?php echo isset($_POST['deskripsi']) ? htmlspecialchars($_POST['deskripsi']) : ''; ?></textarea>
                    <div class="form-text-premium">
                        <i class="bi bi-info-circle"></i> Semakin detail semakin mudah ditemukan
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group-premium">
                            <label for="lokasi_hilang" class="form-label-premium required">
                                <i class="bi bi-geo-alt"></i> Lokasi Terakhir
                            </label>
                            <input type="text" class="form-control-premium" id="lokasi_hilang" name="lokasi_hilang" 
                                   value="<?php echo isset($_POST['lokasi_hilang']) ? htmlspecialchars($_POST['lokasi_hilang']) : ''; ?>" 
                                   placeholder="Contoh: Ruang Kelas, Kantin"
                                   required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group-premium">
                            <label for="tanggal_hilang" class="form-label-premium required">
                                <i class="bi bi-calendar"></i> Tanggal Kehilangan
                            </label>
                            <input type="date" class="form-control-premium" id="tanggal_hilang" name="tanggal_hilang" 
                                   value="<?php echo isset($_POST['tanggal_hilang']) ? $_POST['tanggal_hilang'] : date('Y-m-d'); ?>" 
                                   max="<?php echo date('Y-m-d'); ?>"
                                   required>
                        </div>
                    </div>
                </div>
                
                <div class="form-group-premium kontak-field">
                    <label for="kontak" class="form-label-premium required">
                        <i class="bi bi-whatsapp"></i> Nomor WhatsApp
                    </label>
                    <input type="text" class="form-control-premium" id="kontak" name="kontak" 
                           value="<?php echo isset($_POST['kontak']) ? htmlspecialchars($_POST['kontak']) : ''; ?>" 
                           placeholder="081234567890"
                           required>
                    <div class="form-text-premium">
                        <i class="bi bi-info-circle"></i> Nomor aktif yang bisa dihubungi
                    </div>
                </div>
                
                <div class="form-group-premium">
                    <label for="foto_barang" class="form-label-premium">
                        <i class="bi bi-image"></i> Foto Barang (Opsional)
                    </label>
                    
                    <!-- File Upload Container dengan Preview dan Edit -->
                    <div class="file-upload-premium" id="fileUploadContainer">
                        <input type="file" id="foto_barang" name="foto_barang" accept="image/*" onchange="handleImageUpload(this)">
                        
                        <!-- Label Upload -->
                        <div class="file-upload-label-premium" id="uploadLabel">
                            <i class="bi bi-cloud-upload"></i>
                            <span>Klik untuk upload foto</span>
                            <small>Maksimal 5MB (JPG, PNG, GIF, WEBP)</small>
                        </div>
                        
                        <!-- Container Preview -->
                        <div class="preview-container" id="previewContainer">
                            <img id="previewFoto" src="#" alt="Preview" class="preview-image">
                            <div class="image-actions">
                                <button type="button" class="btn-image-action" onclick="openCropModal()">
                                    <i class="bi bi-crop"></i> Crop
                                </button>
                                <button type="button" class="btn-image-action" onclick="triggerFileInput()">
                                    <i class="bi bi-pencil"></i> Ganti
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-text-premium mt-2">
                        <i class="bi bi-info-circle"></i> Klik tombol Crop untuk menyesuaikan gambar
                    </div>
                </div>
                
                <!-- Info Box -->
                <div class="info-box-premium">
                    <div class="info-title-premium">
                        <i class="bi bi-info-circle"></i>
                        Informasi Penting
                    </div>
                    <ul class="info-list-premium">
                        <li><i class="bi bi-check-circle"></i> Laporan akan diverifikasi admin</li>
                        <li><i class="bi bi-check-circle"></i> Anda akan mendapat kode unik, simpan dengan baik</li>
                        <li><i class="bi bi-check-circle"></i> Tunjukkan kode saat barang ditemukan</li>
                        <li><i class="bi bi-check-circle"></i> Pencarian berlaku 30 hari</li>
                    </ul>
                </div>
                
                <!-- Action Buttons -->
                <div class="action-buttons-premium">
                    <button type="submit" class="btn-primary-premium">
                        <i class="bi bi-send"></i>
                        Kirim Laporan
                    </button>
                    <a href="index.php" class="btn-secondary-premium">
                        <i class="bi bi-x-circle"></i>
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- MODAL CROP GAMBAR -->
<div class="modal fade crop-modal" id="cropModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-crop me-2"></i>Sesuaikan Gambar
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="crop-container">
                    <img id="crop-image" src="#" alt="Crop Preview">
                </div>
                <div class="crop-controls">
                    <button type="button" class="btn-crop-action secondary" onclick="resetCrop()">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </button>
                    <button type="button" class="btn-crop-action primary" onclick="applyCrop()">
                        <i class="bi bi-check-lg"></i> Terapkan
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Cropper.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.js"></script>

<script>
// Variabel global untuk cropper
let cropper;
let currentFile;

// Handle image upload
function handleImageUpload(input) {
    const previewContainer = document.getElementById('previewContainer');
    const preview = document.getElementById('previewFoto');
    const uploadLabel = document.getElementById('uploadLabel');
    
    if (input.files && input.files[0]) {
        currentFile = input.files[0];
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.src = e.target.result;
            previewContainer.style.display = 'block';
            uploadLabel.style.display = 'none';
        }
        
        reader.readAsDataURL(input.files[0]);
    }
}

// Trigger file input
function triggerFileInput() {
    document.getElementById('foto_barang').click();
}

// Open crop modal
function openCropModal() {
    const preview = document.getElementById('previewFoto');
    const cropImage = document.getElementById('crop-image');
    
    // Set gambar ke modal
    cropImage.src = preview.src;
    
    // Tampilkan modal
    const cropModal = new bootstrap.Modal(document.getElementById('cropModal'));
    cropModal.show();
    
    // Inisialisasi cropper setelah modal tampil
    setTimeout(() => {
        if (cropper) {
            cropper.destroy();
        }
        cropper = new Cropper(cropImage, {
            aspectRatio: NaN, // Bebas
            viewMode: 1,
            dragMode: 'move',
            autoCropArea: 0.8,
            restore: false,
            guides: true,
            center: true,
            highlight: false,
            cropBoxMovable: true,
            cropBoxResizable: true,
            toggleDragModeOnDblclick: false,
            background: false,
            modal: true,
            minContainerWidth: 300,
            minContainerHeight: 300
        });
    }, 500);
}

// Reset crop
function resetCrop() {
    if (cropper) {
        cropper.reset();
    }
}

// Apply crop
function applyCrop() {
    if (cropper) {
        // Dapatkan canvas hasil crop
        const canvas = cropper.getCroppedCanvas({
            width: 800,
            height: 600,
            fillColor: '#fff'
        });
        
        // Konversi ke blob
        canvas.toBlob(function(blob) {
            // Buat file baru dari blob
            const croppedFile = new File([blob], currentFile.name, {
                type: currentFile.type,
                lastModified: Date.now()
            });
            
            // Buat DataTransfer untuk mengganti file input
            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(croppedFile);
            document.getElementById('foto_barang').files = dataTransfer.files;
            
            // Update preview dengan hasil crop
            const preview = document.getElementById('previewFoto');
            preview.src = canvas.toDataURL(currentFile.type);
            
            // Tutup modal
            const cropModal = bootstrap.Modal.getInstance(document.getElementById('cropModal'));
            cropModal.hide();
            
            // Hancurkan cropper
            cropper.destroy();
            cropper = null;
        }, currentFile.type);
    }
}

// Copy kode
function copyKode() {
    const kode = document.getElementById('kodeUnikText').innerText;
    navigator.clipboard.writeText(kode).then(function() {
        const notif = document.getElementById('copyNotification');
        notif.style.display = 'flex';
        setTimeout(function() {
            notif.style.display = 'none';
        }, 3000);
    }).catch(function(err) {
        alert('Gagal menyalin kode');
    });
}

// Validasi form
document.getElementById('formLaporan')?.addEventListener('submit', function(e) {
    const tanggal = document.getElementById('tanggal_hilang');
    const today = new Date().toISOString().split('T')[0];
    
    if (tanggal.value > today) {
        e.preventDefault();
        alert('Tanggal tidak boleh lebih dari hari ini');
        return false;
    }
    
    const file = document.getElementById('foto_barang').files[0];
    if (file && file.size > 5242880) {
        e.preventDefault();
        alert('Ukuran file maksimal 5MB');
        return false;
    }
    
    const kontak = document.getElementById('kontak').value.replace(/\D/g, '');
    if (kontak.length < 10 || kontak.length > 13) {
        e.preventDefault();
        alert('Nomor telepon harus 10-13 digit');
        return false;
    }
    
    // Validasi jurusan/kelas untuk semua
    const jurusan = document.getElementById('jurusan_kelas').value.trim();
    if (!jurusan) {
        e.preventDefault();
        alert('Jurusan/Kelas/Bidang wajib diisi!');
        return false;
    }
});

// Set max date
const today = new Date().toISOString().split('T')[0];
document.getElementById('tanggal_hilang')?.setAttribute('max', today);
</script>

</body>
</html>