<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        .error { 
            color: #721c24; 
            background-color: #f8d7da; 
            border: 1px solid #f5c6cb; 
            padding: 10px; 
            border-radius: 4px; 
            margin-bottom: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
    <?php 
    // Pastikan session dimulai untuk mengambil error message
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    
    $message = '';
    $input_email = '';
    
    if (isset($_SESSION['error_message'])) {
        $message = $_SESSION['error_message'];
        unset($_SESSION['error_message']); 
    }
    if (isset($_SESSION['input_email'])) {
        $input_email = $_SESSION['input_email'];
        unset($_SESSION['input_email']);
    }

    include_once __DIR__ . "../../Components/navbar.php"; 
    ?>
    <div style="display: flex; justify-content: center; align-items: center; height: 50vh;padding: 20px; font-family: sans-serif;">
        <div style="background: white; padding: 40px; border-radius: 8px; box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2); width: 100%; max-width: 400px;">
            <h1 style="text-align: center; margin-bottom: 30px; color: #333; margin: 0; padding: 0;">Welcome Back</h1>
            
            <?php if ($message): ?>
                <div class="error">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="../../Controllers/UserController.php?action=login">
                <div style="margin-bottom: 20px;">
                    <label for="email" style="display: block; margin-bottom: 8px; color: #555; font-weight: bold;">Email</label>
                    <input type="email" id="email" name="email" required 
                           value="<?php echo htmlspecialchars($input_email); ?>"
                           style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; box-sizing: border-box;">
                </div>
                <div style="margin-bottom: 20px;">
                    <label for="password" style="display: block; margin-bottom: 8px; color: #555; font-weight: bold;">Password</label>
                    <input type="password" id="password" name="password" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; box-sizing: border-box;">
                </div>
                <input type="checkbox" name="remember" id="remember" style="margin-right: 8px;"><span>Remember me for 7 days</span> [cite: 98]
                <button type="submit" style="width: 100%; padding: 10px; background: #fb335d; color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: bold; cursor: pointer; margin-top: 10px;">Sign in</button>
                <p style="text-align: center; color: gray;">Don't have an account? <a href="/Views/register.php" style="color: #fb335d; text-decoration: none;">Sign up</a> </p>
            </form>
        </div>
    </div>
    <?php include_once __DIR__ . "../../Components/footer.php"; ?>
</body>
</html>