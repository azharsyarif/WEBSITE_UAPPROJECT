<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 2. Siapkan variabel pesan dan error per field
$message = '';
$message_class = '';
$errors = [];
$input = [];

// Ambil error dari session
if (isset($_SESSION['success_message'])) {
    $message = $_SESSION['success_message'];
    $message_class = 'success';
    unset($_SESSION['success_message']); 
} elseif (isset($_SESSION['error_message'])) {
    $message = $_SESSION['error_message'];
    $message_class = 'error';
    unset($_SESSION['error_message']); 
    
    // Ambil detail error per field
    if (isset($_SESSION['validation_errors'])) {
        $errors = $_SESSION['validation_errors'];
        unset($_SESSION['validation_errors']);
    }
    // Ambil data input sebelumnya
    if (isset($_SESSION['input_data'])) {
        $input = $_SESSION['input_data'];
        unset($_SESSION['input_data']);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <style>
        /* ... (style code) ... */
        .error-inline {
            color: #dc3545; /* Merah */
            font-size: 12px;
            margin-top: 5px;
            display: block;
        }
        .input-error {
            border-color: #dc3545 !important;
        }
    </style>
</head>
<body>
    <?php include_once __DIR__ . "../../Components/navbar.php"; ?> 

    <div style="display: flex; justify-content: center; align-items: center; min-height: 80vh; padding: 20px; font-family: sans-serif;">
        <div class="container" style="background: white; padding: 40px; border-radius: 8px; box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2); width: 100%; max-width: 400px;">
            
            <h1 style="text-align: center; color: #333; margin: 0 0 25px 0; padding: 0;">Create Your Account</h1>

            <?php if ($message): ?>
                <div class="<?php echo $message_class; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="../../Controllers/UserController.php?action=register">
                
                <div style="margin-bottom: 20px;">
                    <label for="username" style="display: block; margin-bottom: 8px; color: #555; font-weight: bold;">Fullname</label>
                    <input type="text" id="username" name="username" required 
                           value="<?php echo htmlspecialchars($input['username'] ?? ''); ?>" 
                           class="<?php echo isset($errors['username']) ? 'input-error' : ''; ?>"
                           style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; box-sizing: border-box;">
                    <p style="font-size: small; color: gray;">3-50 Characters letters and space only</p>
                    <?php if (isset($errors['username'])): ?>
                        <span class="error-inline"><?php echo htmlspecialchars($errors['username']); ?></span>
                    <?php endif; ?>
                </div>
                
                <div style="margin-bottom: 20px;">
                    <label for="email" style="display: block; margin-bottom: 8px; color: #555; font-weight: bold;">Email</label>
                    <input type="email" id="email" name="email" required 
                           value="<?php echo htmlspecialchars($input['email'] ?? ''); ?>"
                           class="<?php echo isset($errors['email']) ? 'input-error' : ''; ?>"
                           style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; box-sizing: border-box;">
                    <?php if (isset($errors['email'])): ?>
                        <span class="error-inline"><?php echo htmlspecialchars($errors['email']); ?></span>
                    <?php endif; ?>
                </div>
                
                <div style="margin-bottom: 20px;">
                    <label for="password" style="display: block; margin-bottom: 8px; color: #555; font-weight: bold;">Password</label>
                    <input type="password" id="password" name="password" required 
                           class="<?php echo isset($errors['password']) ? 'input-error' : ''; ?>"
                           style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; box-sizing: border-box;">
                    <p style="font-size: small; color: gray;">At least 8 characters with uppercase, lowercase, number and special characters</p>
                    <?php if (isset($errors['password'])): ?>
                        <span class="error-inline"><?php echo htmlspecialchars($errors['password']); ?></span>
                    <?php endif; ?>
                </div>
                
                <button type="submit" style="width: 100%; padding: 10px; background: #fb335d; color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: bold; cursor: pointer; margin-top: 10px;">Create Account</button> 
                
                <p style="text-align: center; color: gray; margin-top: 15px;">Already have an account? <a href="/Views/login.php" style="color: #fb335d; text-decoration: none;">Sign In</a> </p>
            </form>
        </div>
    </div>
    
    <?php include_once __DIR__ . "../../Components/footer.php"; ?>
</body>
</html>