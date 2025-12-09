<?php
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    // Otorisasi Admin
    if (!isset($_SESSION['UserRole']) || strtolower($_SESSION['UserRole']) !== 'admin') {
        header("Location: ../../Views/login.php"); 
        exit;
    }

    require_once '../../Controllers/PaymentController.php';
    $controller = new PaymentController();

    $payment_types = $controller->getAllPaymentTypes(); 

    $message = $_SESSION['success_message'] ?? $_SESSION['error_message'] ?? null;
    $message_class = isset($_SESSION['success_message']) ? 'success-msg' : 'error-msg';

    unset($_SESSION['success_message'], $_SESSION['error_message']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Payment Types - Anginbnb</title>
</head>
<body style="margin: 0; padding: 0; font-family: sans-serif; background-color: #f4f4f4;">
    <?php 
    include_once __DIR__ . "/../../Components/navbar.php"; 
    ?>

    <div style="max-width: 800px; margin: 50px auto; padding: 20px;">
        <h2 style="text-align: center;">Payment Types Management</h2>
        <p style="text-align: center; color: #6b7280; margin-bottom: 30px;">Manage all available payment methods</p>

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
            <h3 style="margin-top: 0;">Create New Payment Type</h3>
            <p style="color: #6b7280; font-size: 14px;"><?php echo count($payment_types); ?> payment types in system</p>

            <form method="POST" action="../../Controllers/PaymentController.php?action=insert_payment_type" style="display: flex; gap: 10px;">
                <input type="text" name="name" placeholder="Enter payment type name..." required 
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
                        <th style="padding: 10px; border-bottom: 2px solid #ddd;">Payment Type</th>
                        <th style="padding: 10px; border-bottom: 2px solid #ddd; text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($payment_types)): ?>
                        <tr><td colspan="3" style="padding: 10px; text-align: center; color: gray;">No payment types found.</td></tr>
                    <?php endif; ?>
                    
                    <?php foreach ($payment_types as $ptype): ?>
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 10px;"><?php echo htmlspecialchars($ptype['paymenttypeid']); ?></td>
                            <td style="padding: 10px;"><?php echo htmlspecialchars($ptype['paymenttypename']); ?></td>
                            <td style="padding: 10px; text-align: right;">
                                <a href="../../Controllers/PaymentController.php?action=delete_payment_type&id=<?php echo $ptype['paymenttypeid']; ?>" 
                                   onclick="return confirm('Are you sure you want to delete this payment type?')"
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