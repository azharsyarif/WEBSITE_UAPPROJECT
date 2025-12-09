<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
// Otorisasi Admin
if (!isset($_SESSION['UserRole']) || strtolower($_SESSION['UserRole']) !== 'admin') {
    header("Location: ../../Views/login.php"); 
    exit;
}

require_once '../../Controllers/CategoryController.php';
$controller = new CategoryController();

// --- 1. Ambil Data (untuk Tabel) ---
$categories = $controller->getAllCategories(); // Fungsi ini sudah ada di Controller

// --- 2. Ambil Pesan dari Session (setelah Insert/Delete) ---
$message = $_SESSION['success_message'] ?? $_SESSION['error_message'] ?? null;
$message_class = isset($_SESSION['success_message']) ? 'success-msg' : 'error-msg';

unset($_SESSION['success_message'], $_SESSION['error_message']);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Categories - Anginbnb</title>
</head>
<body style="margin: 0; padding: 0; font-family: sans-serif; background-color: #f4f4f4;">
    <?php include_once __DIR__ . "/../../Components/navbar.php"; ?>

    <div style="max-width: 800px; margin: 50px auto; padding: 20px;">
        <h2 style="text-align: center;">Categories Management</h2>
        <p style="text-align: center; color: #6b7280; margin-bottom: 30px;">Manage all property categories</p>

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

        <div style="background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 30px;">
            <h3 style="margin-top: 0;">Create New Category</h3>
            <p style="color: #6b7280; font-size: 14px;"><?php echo count($categories); ?> categories in system</p>

            <form method="POST" action="../../Controllers/CategoryController.php?action=insert_category" style="display: flex; gap: 10px;">
                <input type="text" name="name" placeholder="Enter category name..." required 
                       style="flex-grow: 1; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                <button type="submit" style="padding: 10px 20px; background: #fb335d; color: white; border: none; border-radius: 4px; font-weight: bold; cursor: pointer;">
                    Create
                </button>
            </form>
        </div>

        <div style="background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
            <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px;">
                <thead>
                    <tr style="background-color: #f4f4f4;">
                        <th style="padding: 10px; border-bottom: 2px solid #ddd;">ID</th>
                        <th style="padding: 10px; border-bottom: 2px solid #ddd;">Category Name</th>
                        <th style="padding: 10px; border-bottom: 2px solid #ddd; text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($categories)): ?>
                        <tr><td colspan="3" style="padding: 10px; text-align: center; color: gray;">No categories found.</td></tr>
                    <?php endif; ?>
                    
                    <?php foreach ($categories as $cat): ?>
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 10px;"><?php echo htmlspecialchars($cat['categoryid']); ?></td>
                            <td style="padding: 10px;"><?php echo htmlspecialchars($cat['categoryname']); ?></td>
                            <td style="padding: 10px; text-align: right;">
                                <a href="../../Controllers/CategoryController.php?action=delete_category&id=<?php echo $cat['categoryid']; ?>" 
                                   onclick="return confirm('Are you sure you want to delete this category?')"
                                   style="padding: 6px 12px; background-color: #d9534f; color: white; border: none; border-radius: 4px; text-decoration: none; font-weight: bold;">
                                    Delete
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php include_once __DIR__ . "/../../Components/footer.php"; ?>
</body>
</html>