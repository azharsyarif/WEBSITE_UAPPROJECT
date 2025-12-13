<?php
// File: /views/member/my_bookings.php

// 1. Otorisasi dan Inisialisasi
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Otorisasi: Hanya user yang sudah login (Member) yang boleh akses
if (!isset($_SESSION['UserID'])) {
    header("Location: ../guest/login.php"); // Redirect ke login jika belum login
    exit;
}

require_once __DIR__ . '/../../Controllers/BookingController.php'; // Sesuaikan path controller
$controller = new BookingController();

$user_id = $_SESSION['UserID'];

// Ambil data pemesanan
$bookings = $controller->getUserBookings($user_id);

// Fungsi untuk format harga
function format_price($price) {
    return 'Rp' . number_format($price, 0, ',', '.');
}

// Fungsi untuk menentukan style status
function get_status_style($status) {
    $status = strtolower($status);
    if ($status === 'confirmed') return 'background-color: #d4edda; color: #155724;';
    if ($status === 'pending') return 'background-color: #fff3cd; color: #856404;';
    if ($status === 'completed') return 'background-color: #cce5ff; color: #004085;';
    if ($status === 'cancelled') return 'background-color: #f8d7da; color: #721c24;';
    return 'background-color: #f0f0f0; color: #333;';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings - Daftar Pemesanan Saya</title>
    <link rel="stylesheet" href="../styles.css"> 
    <style>
        .booking-container {
            max-width: 1000px;
            margin: 50px auto;
            padding: 20px;
        }
        .booking-card {
            border: 1px solid #ddd;
            border-radius: 8px;
            margin-bottom: 20px;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        .status-badge {
            padding: 5px 10px;
            border-radius: 4px;
            font-weight: bold;
            text-transform: capitalize;
            font-size: 0.9em;
        }
        .detail-btn {
            background-color: #fb335d;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 4px;
            text-decoration: none;
            cursor: pointer;
        }
    </style>
</head>
<body style="font-family: sans-serif; background-color: #f4f4f4;">
    <?php include_once __DIR__ . "/../../Components/navbar.php"; ?>

    <div class="booking-container">
        
        <h1 style="text-align: center; margin-bottom: 40px; color: #333;">Daftar Pemesanan Saya</h1>

        <?php if (empty($bookings)): ?>
            <div style="text-align: center; padding: 50px; background-color: #fff; border-radius: 8px; border: 1px solid #ddd;">
                <p style="font-size: 1.2em; color: #6b7280;">Anda belum memiliki pemesanan saat ini.</p>
                <a href="properties.php" style="display: inline-block; margin-top: 20px; color: #fb335d; text-decoration: none; font-weight: bold;">
                    &larr; Mulai Jelajahi Properti
                </a>
            </div>
        <?php else: ?>
            
            <?php foreach ($bookings as $booking): ?>
                <div class="booking-card">
                    
                    <div>
                        <h3 style="margin-top: 0; color: #fb335d;"><?php echo htmlspecialchars($booking['propertyname'] ?? 'N/A'); ?></h3>
                        <p style="margin: 5px 0; color: #555;">📍 <?php echo htmlspecialchars($booking['propertylocation'] ?? 'Lokasi Tidak Diketahui'); ?></p>
                        
                        <p style="margin: 5px 0; font-size: 0.9em; color: #777;">
                            Tanggal: 
                            <strong><?php echo htmlspecialchars($booking['checkindate'] ?? 'N/A'); ?></strong> hingga 
                            <strong><?php echo htmlspecialchars($booking['checkoutdate'] ?? 'N/A'); ?></strong>
                        </p>
                        <p style="margin: 5px 0; font-size: 0.9em; color: #777;">
                            ID Transaksi: #<?php echo htmlspecialchars($booking['transactionid'] ?? 'N/A'); ?>
                        </p>
                    </div>

                    <div style="text-align: right;">
                        <p style="font-size: 1.5em; font-weight: bold; color: #27ae60; margin: 0 0 10px 0;">
                            <?php echo format_price($booking['totalprice'] ?? 0); ?>
                        </p>
                        
                        <span class="status-badge" style="<?php echo get_status_style($booking['status_booking'] ?? 'Unknown'); ?>">
                            <?php echo htmlspecialchars($booking['status_booking'] ?? 'N/A'); ?>
                        </span>
                        
                        <a href="booking_detail.php?id=<?php echo htmlspecialchars($booking['transactionid'] ?? ''); ?>" class="detail-btn" style="display: block; margin-top: 15px;">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
            
        <?php endif; ?>

    </div>

    <?php include_once __DIR__ . "/../../Components/footer.php"; ?>
</body>
</html>