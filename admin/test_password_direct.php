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

// ===== CEK ACTIVITY SESSION =====
$timeout = 1800;
if(isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $timeout)) {
    session_unset();
    session_destroy();
    header('Location: login.php?timeout=1');
    exit();
}
$_SESSION['last_activity'] = time();

// ===== FITUR GANTI PASSWORD - VERSION SEDERHANA (PASTI BERHASIL) =====
$password_error = '';
$password_success = '';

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

// PROSES GANTI PASSWORD - VERSION SIMPLIFIED
if(isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Validasi sederhana
    if(empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $password_error = "❌ Semua field harus diisi!";
    } elseif($new_password !== $confirm_password) {
        $password_error = "❌ Konfirmasi password tidak cocok!";
    } elseif(strlen($new_password) < 6) {
        $password_error = "❌ Password minimal 6 karakter!";
    } else {
        // Ambil data user
        $query = "SELECT password FROM users WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $admin_id);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        
        // Verifikasi password lama
        if(password_verify($current_password, $user['password'])) {
            // Hash password baru
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            
            // UPDATE password - PAKAI QUERY LANGSUNG SEPERTI DI TEST
            $sql = "UPDATE users SET password = '$hashed_password', updated_at = CURRENT_TIMESTAMP() WHERE id = $admin_id";
            
            if ($conn->query($sql) === TRUE) {
                $password_success = "✅ Password berhasil diubah menjadi: $new_password";
                
                // Log sukses
                error_log("✅ Password changed for user ID: $admin_id to: $new_password");
            } else {
                $password_error = "❌ Gagal mengubah password: " . $conn->error;
                error_log("❌ Error: " . $conn->error);
            }
        } else {
            $password_error = "❌ Password lama salah!";
        }
        $stmt->close();
    }
}

// ===== AMBIL DATA UNTUK DITAMPILKAN =====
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
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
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
            --success: #10B981;
            --warning: #F59E0B;
            --danger: #EF4444;
            --text-primary: #FFFFFF;
            --text-secondary: #94A3B8;
            --text-muted: #64748B;
            --gradient-primary: linear-gradient(135deg, #6366F1, #8B5CF6);
            --shadow-glow: 0 0 40px rgba(99, 102, 241, 0.3);
            --radius-2xl: 24px;
            --radius-full: 9999px;
            --space-lg: 16px;
            --space-xl: 20px;
            --space-2xl: 24px;
            --space-3xl: 32px;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg-primary);
            color: var(--text-primary);
            min-height: 100vh;
        }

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
            animation: orbFloat 25s ease-in-out infinite;
        }

        .orb-1 {
            width: 800px;
            height: 800px;
            background: var(--primary);
            top: -300px;
            right: -300px;
        }

        .orb-2 {
            width: 700px;
            height: 700px;
            background: var(--secondary);
            bottom: -300px;
            left: -300px;
            animation-delay: 7s;
        }

        @keyframes orbFloat {
            0%, 100% { transform: translate(0, 0) scale(1); }
            25% { transform: translate(50px, -50px) scale(1.1); }
            50% { transform: translate(-30px, 40px) scale(0.95); }
            75% { transform: translate(-50px, -30px) scale(1.05); }
        }

        .container-fluid {
            padding: var(--space-2xl) var(--space-3xl);
        }

        /* NAVBAR */
        .navbar-premium {
            background: rgba(21, 27, 43, 0.8);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(99, 102, 241, 0.2);
            padding: var(--space-lg) 0;
            margin-bottom: var(--space-3xl);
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
        }

        .user-role {
            font-size: 0.8rem;
            color: var(--text-secondary);
        }

        .btn-logout {
            background: rgba(239, 68, 68, 0.1);
            color: #FCA5A5;
            border: 1px solid rgba(239, 68, 68, 0.3);
            padding: var(--space-sm) var(--space-2xl);
            border-radius: var(--radius-full);
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
        }

        .btn-logout:hover {
            background: rgba(239, 68, 68, 0.2);
            border-color: var(--danger);
            color: white;
        }

        .online-time {
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.3);
            border-radius: var(--radius-full);
            padding: var(--space-xs) var(--space-lg);
            font-size: 0.8rem;
            color: #A7F3D0;
        }

        /* CARDS */
        .stat-card-premium, .table-card, .sidebar-premium {
            background: rgba(21, 27, 43, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(99, 102, 241, 0.2);
            border-radius: var(--radius-2xl);
            box-shadow: var(--shadow-md);
            margin-bottom: var(--space-2xl);
        }

        .sidebar-premium {
            position: sticky;
            top: 100px;
        }

        .sidebar-header {
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.2), rgba(139, 92, 246, 0.1));
            padding: var(--space-xl) var(--space-2xl);
            font-weight: 700;
            border-bottom: 1px solid rgba(99, 102, 241, 0.2);
        }

        .sidebar-item {
            display: flex;
            align-items: center;
            gap: var(--space-md);
            padding: var(--space-md) var(--space-xl);
            color: var(--text-secondary);
            text-decoration: none;
            transition: all 0.3s;
            cursor: pointer;
            background: transparent;
            width: 100%;
            border: none;
        }

        .sidebar-item:hover {
            background: rgba(99, 102, 241, 0.1);
            color: var(--text-primary);
        }

        .stat-card-premium {
            padding: var(--space-2xl);
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: 800;
        }

        /* MODAL */
        .modal-premium .modal-content {
            background: rgba(21, 27, 43, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(99, 102, 241, 0.2);
            border-radius: var(--radius-2xl);
        }

        .modal-premium .modal-header {
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.2), rgba(139, 92, 246, 0.1));
            border-bottom: 1px solid rgba(99, 102, 241, 0.2);
        }

        .password-input-group {
            margin-bottom: var(--space-xl);
        }

        .password-input-group label {
            font-weight: 600;
            margin-bottom: var(--space-sm);
            color: var(--text-secondary);
            display: block;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper input {
            width: 100%;
            padding: var(--space-lg) var(--space-xl);
            padding-right: 50px;
            background: rgba(10, 15, 30, 0.6);
            border: 1px solid rgba(99, 102, 241, 0.2);
            border-radius: var(--radius-xl);
            color: var(--text-primary);
            font-size: 1rem;
        }

        .input-wrapper input:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.3);
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            font-size: 1.3rem;
        }

        .btn-save-password {
            background: var(--gradient-primary);
            color: white;
            border: none;
            padding: var(--space-lg) var(--space-xl);
            border-radius: var(--radius-xl);
            font-weight: 700;
            width: 100%;
            transition: all 0.3s;
        }

        .btn-save-password:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-glow);
        }

        .notification-premium {
            background: rgba(21, 27, 43, 0.9);
            backdrop-filter: blur(10px);
            border-radius: var(--radius-xl);
            padding: var(--space-lg) var(--space-2xl);
            margin-bottom: var(--space-2xl);
            display: flex;
            align-items: center;
            gap: var(--space-lg);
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

        @media (max-width: 768px) {
            .container-fluid {
                padding: var(--space-lg);
            }
            .user-details, .online-time span {
                display: none;
            }
            .sidebar-premium {
                position: static;
            }
        }
    </style>
</head>
<body>
    <div class="premium-bg">
        <div class="gradient-orb orb-1"></div>
        <div class="gradient-orb orb-2"></div>
    </div>

    <!-- NAVBAR -->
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
                        <?php echo $minutes . " menit"; ?>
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
        <!-- NOTIFICATION -->
        <?php if($password_success): ?>
            <div class="notification-premium success">
                <i class="bi bi-check-circle-fill"></i>
                <span><?php echo $password_success; ?></span>
            </div>
            <script>
                Swal.fire({
                    title: '✅ Berhasil!',
                    text: '<?php echo addslashes($password_success); ?>',
                    icon: 'success',
                    background: '#151B2B',
                    color: '#fff',
                    confirmButtonColor: '#6366F1',
                    timer: 3000
                });
            </script>
        <?php endif; ?>

        <?php if($password_error): ?>
            <div class="notification-premium error">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span><?php echo $password_error; ?></span>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-lg-3">
                <!-- SIDEBAR -->
                <div class="sidebar-premium">
                    <div class="sidebar-header">
                        <i class="bi bi-grid"></i> Menu Admin
                    </div>
                    <div class="p-3">
                        <button class="sidebar-item" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                            <i class="bi bi-key"></i> Ganti Password
                        </button>
                        <a href="../index.php" class="sidebar-item" target="_blank">
                            <i class="bi bi-house-door"></i> Kembali ke Website
                        </a>
                    </div>
                </div>

                <!-- STATS CARD -->
                <div class="stat-card-premium">
                    <div class="stat-header">
                        <span class="stat-title">STATUS AKUN</span>
                    </div>
                    <div class="stat-value">
                        <i class="bi bi-person-circle"></i>
                    </div>
                    <div class="stat-detail">
                        <span><i class="bi bi-person-check"></i> Admin: <?php echo $_SESSION['admin_username'] ?? 'admin'; ?></span><br>
                        <span><i class="bi bi-clock-history"></i> Login: <?php echo date('H:i:s', $login_time); ?></span>
                    </div>
                </div>
            </div>

            <div class="col-lg-9">
                <!-- WELCOME CARD -->
                <div class="stat-card-premium">
                    <h3>Selamat Datang, <?php echo htmlspecialchars($_SESSION['admin_nama'] ?? 'Admin'); ?>!</h3>
                    <p class="text-secondary">Anda login sebagai Administrator sistem Lost & Found.</p>
                    <hr class="border-secondary">
                    <p class="text-secondary">
                        <i class="bi bi-info-circle"></i> Gunakan menu di samping untuk mengelola data.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL GANTI PASSWORD -->
    <div class="modal fade modal-premium" id="changePasswordModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-shield-lock me-2"></i>Ganti Password
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" id="changePasswordForm">
                        <!-- Password Lama -->
                        <div class="password-input-group">
                            <label for="current_password">Password Lama</label>
                            <div class="input-wrapper">
                                <input type="password" id="current_password" name="current_password" 
                                       placeholder="Masukkan password lama" required>
                                <button type="button" class="toggle-password" onclick="togglePassword('current_password', this)">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Password Baru -->
                        <div class="password-input-group">
                            <label for="new_password">Password Baru</label>
                            <div class="input-wrapper">
                                <input type="password" id="new_password" name="new_password" 
                                       placeholder="Minimal 6 karakter" required>
                                <button type="button" class="toggle-password" onclick="togglePassword('new_password', this)">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            <small class="text-muted">* Minimal 6 karakter</small>
                        </div>

                        <!-- Konfirmasi Password -->
                        <div class="password-input-group">
                            <label for="confirm_password">Konfirmasi Password Baru</label>
                            <div class="input-wrapper">
                                <input type="password" id="confirm_password" name="confirm_password" 
                                       placeholder="Ketik ulang password baru" required>
                                <button type="button" class="toggle-password" onclick="togglePassword('confirm_password', this)">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" name="change_password" class="btn-save-password">
                            <i class="bi bi-check-circle me-2"></i>Simpan Password Baru
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePassword(inputId, button) {
            const input = document.getElementById(inputId);
            const icon = button.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        }

        // Auto hide notification
        setTimeout(() => {
            document.querySelectorAll('.notification-premium').forEach(notif => {
                notif.style.transition = 'opacity 0.5s';
                notif.style.opacity = '0';
                setTimeout(() => notif.remove(), 500);
            });
        }, 5000);

        // Reset form saat modal ditutup
        document.getElementById('changePasswordModal')?.addEventListener('hidden.bs.modal', function() {
            document.getElementById('changePasswordForm')?.reset();
        });

        // Loading state
        document.getElementById('changePasswordForm')?.addEventListener('submit', function(e) {
            const btn = e.submitter;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';
            btn.disabled = true;
        });
    </script>
</body>
</html>