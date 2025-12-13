<?php
// Pastikan session sudah dimulai.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Definisikan variabel untuk akses mudah
$is_logged_in = isset($_SESSION['UserID']);
$user_role = $is_logged_in ? strtolower($_SESSION['UserRole']) : 'guest';
$user_name = $_SESSION['UserName'] ?? '';
?>

<nav style="position: sticky; padding: 16px 24px; background: #ffffff; border-bottom: 1px solid #e5e7eb; display: flex; justify-content: space-between; align-items: center; font-family: sans-serif;">
    
    <div style="display: flex; gap: 24px; align-items: center;">
        <a href="../guest/home.php" style="color: #fb335d; font-weight: 600; text-decoration: none; font-size: 18px; font-family: sans-serif;">
            Ayingbnb
        </a>
    </div>

    <div style="display: flex; gap: 24px; align-items: center;">
        
        <a href="/Views/guest/home.php" style="color: #6b7280; text-decoration: none; font-size: 14px; transition: color 0.3s;">
            Home
        </a>
        <?php if ($user_role !== 'admin'): ?>
            <a href="../guest/properties.php" style="color: #6b7280; text-decoration: none; font-size: 14px; transition: color 0.3s;">
                Properties
            </a>
        <?php endif; ?>
        
        <?php if ($user_role === 'member'): ?>  
            <a href="/Views/guest/myBookings.php" style="color: #6b7280; text-decoration: none; font-size: 14px; transition: color 0.3s;">
                My Bookings
            </a>
            <a href="/Views/guest/profile.php" style="color: #6b7280; text-decoration: none; font-size: 14px; transition: color 0.3s;">
                Profile
            </a>
            <a href="/Controllers/UserController.php?action=logout" style="color: #6b7280; text-decoration: none; font-size: 14px; transition: color 0.3s;">
                Logout
            </a>

        <?php elseif ($user_role === 'admin'): ?>
            <a href="/Views/admin/manageUser.php" style="color: #6b7280; text-decoration: none; font-size: 14px; transition: color 0.3s;">
                Manage Users
            </a>
            <a href="/Views/admin/managePropertie.php" style="color: #6b7280; text-decoration: none; font-size: 14px; transition: color 0.3s;">
                Manage Properties
            </a>
            <a href="/Views/admin/managePayment.php" style="color: #6b7280; text-decoration: none; font-size: 14px; transition: color 0.3s;">
                Payment Types
            </a>
            <a href="/Views/admin/manageCategory.php" style="color: #6b7280; text-decoration: none; font-size: 14px; transition: color 0.3s;">
                Categories
            </a>
            <a href="/Views/guest/profile.php" style="color: #6b7280; text-decoration: none; font-size: 14px; transition: color 0.3s;">
                Profile
            </a>
            <a href="/Controllers/UserController.php?action=logout" style="color: #6b7280; text-decoration: none; font-size: 14px; transition: color 0.3s;">
                Logout
            </a>
        <?php endif; ?>
    </div>

    <div style="display: flex; gap: 12px; align-items: center;">
        <?php if (!$is_logged_in): ?>
            <a href="/Views/login.php" style="color: #6b7280; text-decoration: none; font-size: 14px;">
                Login
            </a>
            <a href="/Views/register.php" style="padding: 8px 16px; background: #fb335d; color: white; text-decoration: none; border-radius: 6px; font-size: 14px;">
                Sign up
            </a>
        <?php else: ?>
            <span style="color: #6b7280; font-size: 14px;">
                Welcome, <?php echo htmlspecialchars($user_name); ?>
            </span>
        <?php endif; ?>
    </div>

</nav>