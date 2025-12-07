<?php
if (!isset($_SESSION)) {
    session_start();
}
?>

<nav style="padding: 16px 24px; background: #ffffff; border-bottom: 1px solid #e5e7eb; display: flex; justify-content: space-between; align-items: center; font-family: sans-serif;">
    <div style="display: flex; gap: 24px; align-items: center;">
        <a href="/project/index.php" style="color: #fb335d; font-weight: 600; text-decoration: none; font-size: 18px; font-family: sans-serif;">
            Ayingbnb
        </a>
    </div>
    <div style="display: flex; gap: 24px; align-items: center;">
        <a href="/project/views/user/home.php" style="color: #6b7280; text-decoration: none; font-size: 14px; transition: color 0.3s;">
            Home
        </a>
        <a href="/project/views/user/home.php" style="color: #6b7280; text-decoration: none; font-size: 14px; transition: color 0.3s;">
            Properties
        </a>
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'user'): ?>
            <a href="/project/views/user/home.php" style="color: #6b7280; text-decoration: none; font-size: 14px; transition: color 0.3s;">
                MyBookings
            </a>
            <a href="/project/views/user/home.php" style="color: #6b7280; text-decoration: none; font-size: 14px; transition: color 0.3s;">
                Profle
            </a>
            <a href="/project/logout.php" style="color: #6b7280; text-decoration: none; font-size: 14px; transition: color 0.3s;">
                Logout
            </a>
        <?php endif; ?>

        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <a href="/project/views/admin/home.php" style="color: #6b7280; text-decoration: none; font-size: 14px; transition: color 0.3s;">
                Admin
            </a>
            <a href="/project/logout.php" style="color: #6b7280; text-decoration: none; font-size: 14px; transition: color 0.3s;">
                Logout
            </a>
        <?php endif; ?>
    </div>

    <div style="display: flex; gap: 12px; align-items: center;">
        <?php if (!isset($_SESSION['role'])): ?>
            <a href="../Views/guest/login.php" style="color: #6b7280; text-decoration: none; font-size: 14px;">
                Login
            </a>
            <a href="/project/views/guest/register.php" style="padding: 8px 16px; background: #3b82f6; color: white; text-decoration: none; border-radius: 6px; font-size: 14px;">
                Register
            </a>

        <?php else: ?>
            <span style="color: #6b7280; font-size: 14px;">
                Hello, <?php echo htmlspecialchars($_SESSION['email']); ?>
            </span>
        <?php endif; ?>
    </div>

</nav>
