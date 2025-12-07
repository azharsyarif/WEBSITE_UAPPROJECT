<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
</head>
<body>
    <?php include_once __DIR__ . "/../../Components/navbar.php"; ?>
    <div style="display: flex; justify-content: center; align-items: center; height: 50vh;padding: 20px; font-family: sans-serif;">
        <div style="background: white; padding: 40px; border-radius: 8px; box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2); width: 100%; max-width: 400px;">
            <h1 style="text-align: center; margin-bottom: 30px; color: #333; margin: 0 0 20 0; padding: 0;">Create Your Account</h1>
            <form method="POST" action="../../Controllers/AuthController.php?action=register">
                <div style="margin-bottom: 20px;">
                    <label for="username" style="display: block; margin-bottom: 8px; color: #555; font-weight: bold;">Fullname</label>
                    <input type="text" id="username" name="username" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; box-sizing: border-box;">
                    <p style="font-size: small; color: gray;">3-50 Characters letters and space only</p>
                </div>
                <div style="margin-bottom: 20px;">
                    <label for="email" style="display: block; margin-bottom: 8px; color: #555; font-weight: bold;">Email</label>
                    <input type="email" id="email" name="email" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; box-sizing: border-box;">
                </div>
                <div style="margin-bottom: 20px;">
                    <label for="password" style="display: block; margin-bottom: 8px; color: #555; font-weight: bold;">Password</label>
                    <input type="password" id="password" name="password" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; box-sizing: border-box;">
                    <p style="font-size: small; color: gray;">At least 8 characters with uppercase, lowercase, number and special characters</p>
                </div>
                <!-- <input type="checkbox" name="remember" id="remember" style="margin-right: 8px;"><span>Remember Me</span> -->
                <button type="submit" style="width: 100%; padding: 10px; background: #fb335d; color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: bold; cursor: pointer; margin-top: 10px;">Login</button>
                <p style="text-align: center; color: gray;">Already have an account? <a href="/Views/guest/login.php" style="color: #fb335d; text-decoration: none;">Sign In</a> </p>
            </form>
        </div>
    </div>
    <?php include_once __DIR__ . "/../../Components/footer.php"; ?>
</body>
</html>
