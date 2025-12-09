<?php


// 1. Inisialisasi Sesi
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Jalur yang diperbaiki ke Controller
require_once '../../Controllers/AdminController.php';

// 2. Otorisasi Admin
// Pastikan hanya Admin yang bisa mengakses halaman ini
if (!isset($_SESSION['UserRole']) || strtolower($_SESSION['UserRole']) !== 'admin') {
    // Redirect ke halaman login/home jika bukan Admin
    header("Location: ../../Views/login.php"); 
    exit;
}

$controller = new AdminController();

// Ambil User ID dari URL (Manage Users mengarahkan ke sini dengan GET ID)
$user_id = $_GET['id'] ?? null;
$user = null;

// 3. Ambil Data User
if ($user_id) {
    $user = $controller->getUserByID($user_id);
}

if (!$user) {
    $_SESSION['error_message'] = "User not found or ID is invalid.";
    header("Location: manageUser.php");
    exit;
}

// 4. Ambil Pesan dari Session (Success/Error setelah update)
$message = $_SESSION['success_message'] ?? $_SESSION['error_message'] ?? null;
$message_class = isset($_SESSION['success_message']) ? 'success' : 'error';
// Hapus pesan dari session agar tidak muncul lagi setelah refresh
unset($_SESSION['success_message'], $_SESSION['error_message']);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - Anginbnb</title>
    <style>
        .container { max-width: 600px; margin: 50px auto; padding: 30px; border: 1px solid #ddd; border-radius: 8px; background: white; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; }
        .form-group span, .form-group input, .form-group select { padding: 10px; border: 1px solid #ccc; border-radius: 4px; width: 100%; box-sizing: border-box; }
        .read-only-field { background-color: #f7f7f7; color: #333; }
        .btn-update { background-color: #fb335d; color: white; padding: 10px 15px; border: none; border-radius: 8px; cursor: pointer; font-size: 16px; margin-top: 10px; }
        .btn-back { background-color: #6c757d; color: white; padding: 10px 15px; border: none; border-radius: 8px; cursor: pointer; font-size: 16px; margin-top: 10px; }
        .success { color: #155724; background-color: #d4edda; border: 1px solid #c3e6cb; padding: 10px; border-radius: 4px; margin-bottom: 20px; text-align: center; }
        .error { color: #721c24; background-color: #f8d7da; border: 1px solid #f5c6cb; padding: 10px; border-radius: 4px; margin-bottom: 20px; text-align: center; }
    </style>
</head>
<body style="margin: 0; padding: 0; font-family: sans-serif; background-color: #f4f4f4;">
    
    <?php include_once __DIR__ . "/../../Components/navbar.php"; ?>

    <div class="container" style="max-width: 600px; margin: 50px auto; padding: 30px; border: 1px solid #ddd; border-radius: 8px; background: white; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        
        <h2 style="text-align: center; margin-bottom: 5px; color: #333;">User Details</h2>
        <p style="text-align: center; color: #6b7280; margin-bottom: 30px; font-size: 14px;">View and manage user information</p>
        
        <?php if ($message): ?>
            <div 
                style="padding: 10px; border-radius: 4px; margin-bottom: 20px; text-align: center; 
                       <?php if ($message_class === 'success-msg'): ?>
                           color: #155724; background-color: #d4edda; border: 1px solid #c3e6cb;
                       <?php else: ?>
                           color: #721c24; background-color: #f8d7da; border: 1px solid #f5c6cb;
                       <?php endif; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

            <form method="POST" action="../../Controllers/AdminController.php?action=updateUserRole">
                <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($user['userid']); ?>">

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #555;">User ID</label>
                <span style="display: inline-block; padding: 10px; border: 1px solid #ccc; border-radius: 4px; width: 100%; box-sizing: border-box; background-color: #f7f7f7; color: #333;">
                    #<?php echo htmlspecialchars($user['userid']); ?>
                </span>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #555;">Name</label>
                <span style="display: inline-block; padding: 10px; border: 1px solid #ccc; border-radius: 4px; width: 100%; box-sizing: border-box; background-color: #f7f7f7; color: #333;">
                    <?php echo htmlspecialchars($user['username']); ?>
                </span>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #555;">Email</label>
                <span style="display: inline-block; padding: 10px; border: 1px solid #ccc; border-radius: 4px; width: 100%; box-sizing: border-box; background-color: #f7f7f7; color: #333;">
                    <?php echo htmlspecialchars($user['useremail']); ?>
                </span>
            </div>

            <div style="margin-bottom: 20px;">
                <label for="role" style="display: block; margin-bottom: 5px; font-weight: bold; color: #555;">Role</label>
                <select id="role" name="role" required 
                        style="padding: 10px; border: 1px solid #ccc; border-radius: 4px; width: 100%; box-sizing: border-box;">
                    <option value="member" <?php echo (strtolower($user['userrole']) == 'member' ? 'selected' : ''); ?>>Member</option>
                    <option value="admin" <?php echo (strtolower($user['userrole']) == 'admin' ? 'selected' : ''); ?>>Admin</option>
                </select>
            </div>
            
            <button type="submit" 
                    style="width: 100%; background-color: #fb335d; color: white; padding: 10px 15px; border: none; border-radius: 8px; cursor: pointer; font-size: 16px; margin-top: 10px; font-weight: bold;">
                Update Role
            </button>
            
        </form>

        <div style="margin-top: 20px;">
            <a href="manageUser.php" 
               style="display: block; text-align: center; text-decoration: none; 
                      background-color: #6c757d; color: white; padding: 10px 15px; border-radius: 8px; font-size: 16px; font-weight: bold;">
                Back to Users
            </a>
        </div>
    </div>

    <?php include_once __DIR__ . "/../../Components/footer.php"; ?>
</body>
</html>