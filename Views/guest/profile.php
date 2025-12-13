<?php
// File: /views/member/profile.php

// 1. Otorisasi dan Inisialisasi
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['UserID'])) {
    header("Location: ../guest/login.php");
    exit;
}

require_once __DIR__ . '/../../Controllers/UserController.php'; // Sesuaikan path controller
$controller = new UserController();

$user_id = $_SESSION['UserID'];

// DEBUGGING SEMENTARA
if (!is_numeric($user_id) || $user_id <= 0) {
    die("DEBUG ERROR: User ID not found or invalid in session. User ID: " . htmlspecialchars($user_id));
}
// Ambil data profil
$profile = $controller->getUserProfile($user_id);

if (!$profile) {
    $error_message = "Error: Profil pengguna tidak ditemukan."; 
    // Kita biarkan form di bawah menampilkan error jika terjadi kegagalan fetching
}

// Ambil pesan dari session (success/error)
$message = $_SESSION['success_message'] ?? $_SESSION['error_message'] ?? null;
$message_class = isset($_SESSION['success_message']) ? 'success' : 'error';
unset($_SESSION['success_message'], $_SESSION['error_message']);

// --- Logika untuk menangani POST (Update Profil) ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'update_profile') {
    
    // *****************************************************************
    // *** PERBAIKAN KRITIS: Ambil SEMUA field yang diperlukan Controller ***
    // *****************************************************************
    $data_to_update = [
        'username' => $_POST['username'] ?? '',
        'useremail' => $_POST['useremail'] ?? '',
    ];
    
    // Pastikan ID pengguna yang di-update adalah yang sedang login
    $result = $controller->updateProfile($user_id, $data_to_update);
    
    if ($result['success']) {
        $_SESSION['success_message'] = $result['message'];
        // Jika berhasil, data profil baru akan dimuat otomatis saat redirect
    } else {
        $_SESSION['error_message'] = $result['message'];
        // Jika gagal, simpan data yang baru di-input ke session agar form tidak kosong
        $_SESSION['old_input'] = $data_to_update;
    }
    
    // Redirect untuk menghindari form resubmission dan memuat data baru
    header("Location: profile.php");
    exit;
}

// --- Logika Menampilkan Data di Form ---
// Jika ada error POST sebelumnya, gunakan data input lama ($_SESSION['old_input'])
$display_profile = $profile;
if (isset($_SESSION['old_input'])) {
    $display_profile = array_merge($profile, $_SESSION['old_input']);
    unset($_SESSION['old_input']);
}
// JIKA PROFIL KOSONG, TAMPILKAN ERROR FATAL
if (!$profile && !isset($error_message)) {
    $error_message = "Error: Data profil gagal dimuat dari database.";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - <?php echo htmlspecialchars($profile['username'] ?? 'User'); ?></title>
    <link rel="stylesheet" href="../styles.css"> 
    <style>
        /* ... (Style tetap sama) ... */
        .profile-container {
            max-width: 700px;
            margin: 50px auto;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: bold; color: #555; }
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 1em;
        }
        .submit-btn {
            background-color: #fb335d;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 1.1em;
            width: 100%;
            transition: background-color 0.3s;
        }
        .submit-btn:hover { background-color: #d92d4c; }
        .error { color: #721c24; background-color: #f8d7da; border: 1px solid #f5c6cb; padding: 10px; border-radius: 4px; margin-bottom: 20px; }
        .success { color: #155724; background-color: #d4edda; border: 1px solid #c3e6cb; padding: 10px; border-radius: 4px; margin-bottom: 20px; }
    </style>
</head>
<body style="font-family: sans-serif; background-color: #f4f4f4;">
    <?php include_once __DIR__ . "/../../Components/navbar.php"; ?>

    <div class="profile-container">
        
        <?php if (isset($error_message) && $profile === false): ?>
            <div class="error" style="text-align: center;">
                <h2>Gagal Memuat Profil</h2>
                <p><?php echo htmlspecialchars($error_message); ?></p>
            </div>
        <?php else: ?>
            
            <h2 style="text-align: center; color: #333; margin-bottom: 30px;">
                👤 Edit Profil Saya
            </h2>
            
            <?php if ($message): ?>
                <div class="<?php echo $message_class; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

        <form method="POST" action="../../Controllers/UserController.php?action=update_profile">
            <input type="hidden" name="action" value="update_profile">

                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($display_profile['username'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label for="useremail">Email</label>
                    <input type="email" id="useremail" name="useremail" value="<?php echo htmlspecialchars($display_profile['useremail'] ?? ''); ?>" required>
                </div>
                <div style="margin-top: 30px; padding: 15px; border-top: 1px solid #eee; font-size: 0.9em; color: #777;">
                    <p><strong>Status Akun:</strong> <span style="text-transform: capitalize;"><?php echo htmlspecialchars($display_profile['userrole'] ?? 'member'); ?></span></p>
                    <p><strong>Terdaftar Sejak:</strong> <?php echo date('d M Y', strtotime($display_profile['created_at'] ?? 'now')); ?></p>
                </div>
                
                <button type="submit" class="submit-btn">Simpan Perubahan</button>
            </form>

            <div style="text-align: center; margin-top: 20px;">
                <a href="change_password.php" style="color: #3498db; text-decoration: none;">Ubah Password</a>
            </div>
            
        <?php endif; ?>
    </div>

    <?php include_once __DIR__ . "/../../Components/footer.php"; ?>
</body>
</html>