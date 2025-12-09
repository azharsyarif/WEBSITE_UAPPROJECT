<?php
// File: /views/admin/manage_properties.php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
// Otorisasi Admin
if (!isset($_SESSION['UserRole']) || strtolower($_SESSION['UserRole']) !== 'admin') {
    header("Location: ../../Views/login.php"); 
    exit;
}

require_once '../../Controllers/PropertyController.php';
$controller = new PropertyController();

// --- 1. Ambil Data (untuk Tabel) ---
$search = $_GET['search'] ?? '';
$page = (int)($_GET['page'] ?? 1);
if ($page < 1) $page = 1;

$data = $controller->getPropertiesForManagement($search, $page);
$properties = $data['properties'];
$total_properties = $data['total_properties'];
$total_pages = $data['total_pages'];
$current_page = $data['current_page'];

// Ambil Kategori untuk Form Insert/Filter
$categories = $controller->getAllCategories();

// --- 2. Ambil Pesan & Input dari Session (setelah Insert/Delete) ---
$message = $_SESSION['success_message'] ?? $_SESSION['error_message'] ?? null;
$message_class = isset($_SESSION['success_message']) ? 'success' : 'error';
$insert_errors = $_SESSION['validation_errors'] ?? [];
$input_data = $_SESSION['input_data'] ?? [];

unset($_SESSION['success_message'], $_SESSION['error_message'], $_SESSION['validation_errors'], $_SESSION['input_data']);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Properties - Anginbnb</title>
    <style>
        /* ... (Tambahkan style inline untuk tabel dan form di sini jika diperlukan) ... */
        .container { max-width: 1200px; margin: 50px auto; padding: 20px; }
        .success { color: #155724; background-color: #d4edda; border: 1px solid #c3e6cb; padding: 10px; border-radius: 4px; margin-bottom: 20px; text-align: center; }
        .error { color: #721c24; background-color: #f8d7da; border: 1px solid #f5c6cb; padding: 10px; border-radius: 4px; margin-bottom: 20px; text-align: center; }
        .error-inline { color: #dc3545; font-size: 12px; margin-top: 2px; display: block; }
        .form-group input, .form-group select, .form-group textarea { padding: 8px; border: 1px solid #ddd; border-radius: 4px; width: 100%; box-sizing: border-box; margin-top: 5px; }
        .table-action-btn { padding: 5px 10px; margin: 2px; border: none; cursor: pointer; border-radius: 4px; }
        .edit-btn { background-color: #f0ad4e; color: white; }
        .delete-btn { background-color: #d9534f; color: white; }
    </style>
</head>
<body style="margin: 0; padding: 0; font-family: sans-serif; background-color: #f4f4f4;">
    <?php include_once __DIR__ . "/../../Components/navbar.php"; ?>

    <div class="container">
        <h2 style="text-align: center;">Manage Properties</h2>
        <p style="text-align: center; color: #6b7280; margin-bottom: 30px;">Create and manage all property listings</p>

        <?php if ($message): ?>
            <div class="<?php echo $message_class; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <div style="background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 30px;">
            <h3 style="margin-top: 0;">Create New Property</h3>
            <form method="POST" action="../../Controllers/PropertyController.php?action=insert_property" style="display: grid; gap: 15px;">
                
                <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px;">
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" name="name" value="<?php echo htmlspecialchars($input_data['name'] ?? ''); ?>">
                        <?php if (isset($insert_errors['name'])): ?><span class="error-inline"><?php echo $insert_errors['name']; ?></span><?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label>Location</label>
                        <input type="text" name="location" value="<?php echo htmlspecialchars($input_data['location'] ?? ''); ?>">
                        <?php if (isset($insert_errors['location'])): ?><span class="error-inline"><?php echo $insert_errors['location']; ?></span><?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label>Price (minimum 1)</label>
                        <input type="number" name="price" value="<?php echo htmlspecialchars($input_data['price'] ?? ''); ?>">
                        <?php if (isset($insert_errors['price'])): ?><span class="error-inline"><?php echo $insert_errors['price']; ?></span><?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label>Rating (0-10)</label>
                        <input type="number" step="0.01" name="rating" value="<?php echo htmlspecialchars($input_data['rating'] ?? ''); ?>">
                        <?php if (isset($insert_errors['rating'])): ?><span class="error-inline"><?php echo $insert_errors['rating']; ?></span><?php endif; ?>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 3fr; gap: 15px;">
                    <div class="form-group">
                        <label>Category</label>
                        <select name="categoryid" required>
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['categoryid']; ?>" 
                                    <?php echo (isset($input_data['categoryid']) && $input_data['categoryid'] == $cat['categoryid'] ? 'selected' : ''); ?>>
                                    <?php echo htmlspecialchars($cat['categoryname']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($insert_errors['categoryid'])): ?><span class="error-inline"><?php echo $insert_errors['categoryid']; ?></span><?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" rows="3"><?php echo htmlspecialchars($input_data['description'] ?? ''); ?></textarea>
                        <?php if (isset($insert_errors['description'])): ?><span class="error-inline"><?php echo $insert_errors['description']; ?></span><?php endif; ?>
                    </div>
                </div>

                <button type="submit" style="padding: 12px; background: #fb335d; color: white; border: none; border-radius: 8px; font-weight: bold; cursor: pointer;">
                    Create Property
                </button>
            </form>
        </div>


        <div style="background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
            <h3 style="margin-top: 0;">Existing Properties</h3>
            <p style="color: #6b7280; font-size: 14px;"><?php echo $total_properties; ?> total properties found</p>
            
            <form method="GET" action="manage_properties.php" style="display: flex; gap: 10px; margin-bottom: 20px;">
                <input type="text" name="search" placeholder="Search properties..." value="<?php echo htmlspecialchars($search); ?>" style="flex-grow: 1; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                <button type="submit" style="padding: 8px 15px; background: #3b82f6; color: white; border: none; border-radius: 4px; cursor: pointer;">Search</button>
            </form>

            <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px;">
                <thead>
                    <tr style="background-color: #f4f4f4;">
                        <th style="padding: 10px; border-bottom: 2px solid #ddd;">ID</th>
                        <th style="padding: 10px; border-bottom: 2px solid #ddd;">Property Name</th>
                        <th style="padding: 10px; border-bottom: 2px solid #ddd;">Price</th>
                        <th style="padding: 10px; border-bottom: 2px solid #ddd;">Location</th>
                        <th style="padding: 10px; border-bottom: 2px solid #ddd;">Rating</th>
                        <th style="padding: 10px; border-bottom: 2px solid #ddd;">Category</th>
                        <th style="padding: 10px; border-bottom: 2px solid #ddd;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($properties)): ?>
                        <tr><td colspan="7" style="padding: 10px; text-align: center; color: gray;">No properties found.</td></tr>
                    <?php endif; ?>
                    
                    <?php foreach ($properties as $prop): ?>
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 10px;"><?php echo htmlspecialchars($prop['propertyid']); ?></td>
                            <td style="padding: 10px;"><?php echo htmlspecialchars($prop['propertyname']); ?></td>
                            <td style="padding: 10px;">$<?php echo number_format($prop['propertyprice']); ?></td>
                            <td style="padding: 10px;"><?php echo htmlspecialchars($prop['propertylocation']); ?></td>
                            <td style="padding: 10px;"><?php echo htmlspecialchars($prop['propertyrating']); ?></td>
                            <td style="padding: 10px;"><?php echo htmlspecialchars($prop['categoryname']); ?></td>
                            <td style="padding: 10px;">
                                <a href="edit_property.php?id=<?php echo $prop['propertyid']; ?>" class="table-action-btn edit-btn" style="background-color: #f0ad4e; color: white;">Edit</a>
                                
                                <a href="../../Controllers/PropertyController.php?action=delete_property&id=<?php echo $prop['propertyid']; ?>" 
                                   onclick="return confirm('Are you sure you want to delete this property?')"
                                   class="table-action-btn delete-btn" style="background-color: #d9534f; color: white;">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div style="text-align: center; margin-top: 20px;">
                <p style="color: #6b7280; font-size: 14px;">Page <?php echo $current_page; ?> of <?php echo $total_pages; ?></p>
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <a href="manage_properties.php?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>"
                       style="padding: 8px 12px; margin: 0 4px; text-decoration: none; border: 1px solid #ddd; border-radius: 4px; 
                              <?php echo ($i == $current_page ? 'background-color: #fb335d; color: white; border-color: #fb335d;' : 'color: #333;'); ?>">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>
            </div>

        </div>
    </div>

    <?php include_once __DIR__ . "/../../Components/footer.php"; ?>
</body>
</html>