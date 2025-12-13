<?php
// File: /views/admin/manage_users.php

// 1. Otorisasi dan Inisialisasi
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['UserRole']) || strtolower($_SESSION['UserRole']) !== 'admin') {
    header("Location: ../../index.php"); // Redirect jika bukan Admin
    exit;
}

require_once __DIR__ . '/../../controllers/AdminController.php';
$controller = new AdminController();

// Ambil parameter untuk pencarian dan pagination
$search = $_GET['search'] ?? '';
$page = (int)($_GET['page'] ?? 1);
if ($page < 1) $page = 1;

// Ambil data dari Controller
$data = $controller->getUsers($search, $page);
$users = $data['users'];
$total_users = $data['total_users'];
$total_pages = $data['total_pages'];
$current_page = $data['current_page'];
$current_user_id = $_SESSION['UserID'];

// Ambil pesan dari session (success/error)
$message = $_SESSION['success_message'] ?? $_SESSION['error_message'] ?? null;
$message_class = isset($_SESSION['success_message']) ? 'success' : 'error';
unset($_SESSION['success_message'], $_SESSION['error_message']);

?>  

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - Anginbnb</title>
    <style>
        .error { color: #721c24; background-color: #f8d7da; border: 1px solid #f5c6cb; padding: 10px; border-radius: 4px; margin-bottom: 20px; }
        .success { color: #155724; background-color: #d4edda; border: 1px solid #c3e6cb; padding: 10px; border-radius: 4px; margin-bottom: 20px; }
        .table-action-btn { padding: 5px 10px; margin: 2px; border: none; cursor: pointer; border-radius: 4px; }
        .edit-btn { background-color: #f0ad4e; color: white; }
        .delete-btn { background-color: #d9534f; color: white; }
        .pagination a { padding: 8px 12px; margin: 0 4px; text-decoration: none; border: 1px solid #ddd; border-radius: 4px; }
        .pagination strong { padding: 8px 12px; margin: 0 4px; background-color: #fb335d; color: white; border-radius: 4px; }
    </style>
</head>
<body style="font-family: sans-serif;">
    <?php include_once __DIR__ . "/../../Components/navbar.php"; ?>

    <div style="max-width: 1000px; margin: 50px auto; padding: 20px;">
        
        <h2 style="text-align: center;">User Management</h2>
        <p style="text-align: center; color: #6b7280;">Manage and monitor all registered users</p>

        <!-- <?php if ($message): ?>
            <div class="<?php echo $message_class; ?>" style="margin-bottom: 20px;">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?> -->
        <div style="display: flex; justify-content: flex-end; margin-bottom: 15px;">
            <a href="addUser.php" style="text-decoration: none; padding: 10px 15px; background: #28a745; color: white; border-radius: 4px; font-weight: bold;">
                + Add New User
            </a>
        </div>

        <div style="margin-bottom: 30px; padding: 15px; border: 1px solid #eee; border-radius: 8px;">
            <h3>Search Users</h3>
            <p style="color: #6b7280; margin-bottom: 10px;"><?php echo $total_users;?> total users found</p>
            
            <p style="color: #6b7280; font-size: 14px;">Page <?php echo $current_page; ?> of <?php echo $total_pages;?></p>
            
            <form method="GET" action="../../Controllers/AdminController" style="display: flex; gap: 10px;">
                <input type="text" name="search" placeholder="Search by username..." value="<?php echo htmlspecialchars($search); ?>" style="flex-grow: 1; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                <button type="submit" style="padding: 10px 20px; background: #fb335d; color: white; border: none; border-radius: 4px; cursor: pointer;">Search</button>
            </form>
        </div>

        <table style="width: 100%; border-collapse: collapse; text-align: center; background: white; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
            <thead>
                <tr style="background-color: #f4f4f4;">
                    <th style="padding: 12px; border-bottom: 1px solid #ddd;">ID</th>
                    <th style="padding: 12px; border-bottom: 1px solid #ddd;">User Details</th>
                    <th style="padding: 12px; border-bottom: 1px solid #ddd;">Role</th>
                    <th style="padding: 12px; border-bottom: 1px solid #ddd;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($users)): ?>
                    <tr><td colspan="4" style="padding: 12px; text-align: center; color: gray;">No users found.</td></tr>
                <?php endif; ?>
                
                <?php foreach ($users as $user): ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 12px;"><?php echo htmlspecialchars($user['userid']); ?></td>
                        <td style="padding: 12px;">
                            <strong><?php echo htmlspecialchars($user['username']); ?></strong><br>
                            <span style="color: gray; font-size: 12px;"><?php echo htmlspecialchars($user['useremail']); ?></span>
                        </td>
                        <td style="padding: 12px;">
                            <span style="text-transform: capitalize; color: <?php echo ($user['userrole'] === 'admin' ? '#d9534f' : '#3b82f6'); ?>">
                                <?php echo htmlspecialchars($user['userrole']); ?>
                                <?php if ($user['userid'] == $current_user_id): ?>
                                    (You)
                                <?php endif; ?>
                            </span>
                        </td>
                        <td style="padding: 12px; ">
                            <a style="text-decoration: none;" href="editUser.php?id=<?php echo $user['userid']; ?>" class="table-action-btn edit-btn">Edit</a>
                            
                            <?php if ($user['userid'] != $current_user_id): ?>
                                <a style="text-decoration: none;" href="../../Controllers/AdminController.php?action=delete_user&id=<?php echo $user['userid']; ?>" 
                                   onclick="return confirm('Are you sure you want to delete this user?')"
                                   class="table-action-btn delete-btn">Delete</a>
                            <?php else: ?>
                                <button disabled class="table-action-btn delete-btn" style="opacity: 0.5; cursor: not-allowed;">Delete</button>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="pagination" style="text-align: center; margin-top: 30px;">
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <?php if ($i == $current_page): ?>
                    <strong><?php echo $i; ?></strong>
                <?php else: ?>
                    <a href="manage_users.php?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>"><?php echo $i; ?></a>
                <?php endif; ?>
            <?php endfor; ?>
        </div>
        
    </div>

    <?php include_once __DIR__ . "/../../Components/footer.php"; ?>
</body>
</html>