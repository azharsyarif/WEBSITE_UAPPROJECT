<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$property_id = (int)($_GET['id'] ?? 0);

$isLoggedIn = isset($_SESSION['UserID']); 

$booking_link = $isLoggedIn 
    ? "../../Controllers/BookingController.php?action=start_booking&property_id=" . $property_id 
    : "../../Views/guest/login.php";


require_once __DIR__ . ('../../../Controllers/PropertyController.php');

$controller = new PropertyController();

// 2. Ambil Data Properti
$property = $controller->getPropertyByID($property_id);

// 3. Handle jika Properti tidak ditemukan
if (!$property) {
    $error_message = "Error: Properti tidak ditemukan atau ID tidak valid.";
}

// Fungsi bantuan untuk menformat harga (dari home.php)
function format_price($price) {
    return 'Rp' . number_format($price, 0, ',', '.');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $property ? htmlspecialchars($property['propertyname']) : 'Properti Tidak Ditemukan'; ?> - Detail</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* ... (CSS Styles Anda di sini) ... */
        .detail-container {
            max-width: 1000px;
            margin: 50px auto;
            padding: 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }
        .main-image {
            width: 100%;
            height: 450px;
            background-color: #eee;
            margin-bottom: 20px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5em;
            color: #888;
        }
        .info-box {
            background-color: #f9f9f9;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
        }
        .price {
            font-size: 2.5em;
            color: #fb335d;
            font-weight: bold;
            margin-bottom: 20px;
        }
        /* Style untuk tombol Booking */
        .booking-button {
            background-color: #fb335d;
            color: white;
            padding: 10px 5px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            width: 100%;
            font-size: 1.2em;
            font-weight: bold;
            text-align: center;
            text-decoration: none;
            display: inline-block;
        }
        /* Style untuk tombol Guest/Login */
        .login-button {
            background-color: #3498db; /* Warna biru untuk tombol login */
        }
    </style>
</head>
<body style="font-family: sans-serif; background-color: #f4f4f4;">
    <?php include_once __DIR__ . "/../../Components/navbar.php"; ?>

    <div class="detail-container">

        <a href="properties.php" style="text-decoration: none; color: #333; margin-bottom: 20px; display: inline-block;">
            &larr; Kembali ke Daftar Properti
        </a>

        <?php if (isset($error_message)): ?>
            <div style="text-align: center; padding: 50px; color: #e74c3c; border: 1px solid #f5c6cb; background: #f8d7da; border-radius: 8px;">
                <h2><?php echo htmlspecialchars($error_message); ?></h2>
                <p>Silakan periksa kembali tautan properti Anda.</p>
            </div>
        <?php else: ?>
            
            <h1 style="border-bottom: 1px solid #ddd; padding-bottom: 10px;"><?php echo htmlspecialchars($property['propertyname']); ?></h1>
            <p style="color: #6b7280; font-size: 1.1em;">📍 <?php echo htmlspecialchars($property['propertylocation']); ?></p>
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
                <div>
                    <div style="margin-top: 30px;">
                        <h2>Detail Tambahan</h2>
                        <div class="info-box">
                            <p><strong>Kategori:</strong> <span style="color: #fb335d; font-weight: bold;"><?php echo htmlspecialchars($property['categoryname'] ?? 'N/A'); ?></span></p>
                            
                            <p><strong>ID Properti:</strong> <?php echo htmlspecialchars($property['propertyid'] ?? 'N/A'); ?></p> 
                            
                            <p><strong>Rating:</strong> <?php echo htmlspecialchars($property['propertyrating'] ?? 'N/A'); ?></p> 
                            
                            <p><strong>Status:</strong> Tersedia</p>
                        </div>
                    </div>
                </div>

                <div style="border-left: 1px solid #eee; padding-left: 30px;">
                    
                    <h2 style="margin-top: 0;">Harga Sewa</h2>
                    <div class="price">
                        <?php echo format_price($property['propertyprice'] ?? 0); ?>
                    </div>

                    <?php if ($isLoggedIn): ?>
                        <a href="<?php echo htmlspecialchars($booking_link); ?>" class="booking-button">
                            Booking Sekarang
                        </a>
                        <?php else: ?>
                        <a href="<?php echo htmlspecialchars($booking_link); ?>" class="booking-button login-button" style="background-color: #3498db;">
                            Login untuk Booking
                        </a>
                        <div style="margin-top: 20px; text-align: center; color: #721c24; font-size: 0.9em; background-color: #f8d7da; padding: 8px; border-radius: 4px;">
                            Perlu login untuk melakukan pemesanan.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
        <?php endif; ?>
    </div>

    <?php include_once __DIR__ . "/../../Components/footer.php"; ?>
</body>
</html>