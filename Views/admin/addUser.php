<?php
// File: /views/admin/addUser.php

// 1. Otorisasi dan Inisialisasi
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['UserRole']) || strtolower($_SESSION['UserRole']) !== 'admin') {
    header("Location: ../../index.php"); // Redirect jika bukan Admin
    exit;
}

// Ambil pesan dari session
$message = $_SESSION['success_message'] ?? $_SESSION['error_message'] ?? null;
$message_class = isset($_SESSION['success_message']) ? 'success' : 'error';
unset($_SESSION['success_message'], $_SESSION['error_message']);

// Ambil data POST lama (untuk mempertahankan input jika ada error)
$old_input = $_SESSION['old_input'] ?? [];
unset($_SESSION['old_input']);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New User - Admin</title>
    <style>
        .error { color: #721c24; background-color: #f8d7da; border: 1px solid #f5c6cb; padding: 10px; border-radius: 4px; margin-bottom: 20px; }
        .success { color: #155724; background-color: #d4edda; border: 1px solid #c3e6cb; padding: 10px; border-radius: 4px; margin-bottom: 20px; }
        input[type="text"], input[type="email"], input[type="password"], select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .submit-btn { background-color: #fb335d; color: white; padding: 12px 20px; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-size: 16px; }
        .back-btn { display: inline-block; margin-bottom: 20px; text-decoration: none; color: #333; border: 1px solid #ccc; padding: 8px 15px; border-radius: 4px; }
    </style>
</head>
<body style="font-family: sans-serif;">
    <?php include_once __DIR__ . "/../../Components/navbar.php"; ?>

    <div style="max-width: 600px; margin: 50px auto; padding: 20px; background: #fff; border: 1px solid #eee; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
        
        <a href="manage_users.php" class="back-btn">&larr; Back to User Management</a>

        <h2 style="text-align: center; margin-bottom: 30px;">Add New User</h2>
        
        <?php if ($message): ?>
            <div class="<?php echo $message_class; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="../../Controllers/AdminController.php?action=insert_new_user">
            
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($old_input['username'] ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label for="useremail">Email:</label>
                <input type="email" id="useremail" name="useremail" value="<?php echo htmlspecialchars($old_input['useremail'] ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label for="userpassword">Password:</label>
                <input type="password" id="userpassword" name="userpassword" required>
            </div>
            
            <div class="form-group">
                <label for="userrole">Role:</label>
                <select id="userrole" name="userrole" required>
                    <option value="member" <?php echo (isset($old_input['userrole']) && $old_input['userrole'] == 'member') ? 'selected' : ''; ?>>Member</option>
                    <option value="admin" <?php echo (isset($old_input['userrole']) && $old_input['userrole'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
                </select>
            </div>

            <button type="submit" class="submit-btn">Add User</button>
        </form>
    </div>

    <?php include_once __DIR__ . "/../../Components/footer.php"; ?>
</body>
</html>