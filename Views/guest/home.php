<?php

require_once __DIR__ . ('../../../Controllers/PropertyController.php');

$controller = new PropertyController();
$data = $controller->getAllProperties();

// Mengamankan data dari Controller
$properties = $data['properties'] ?? [];
$total_properties = $data['total_properties'] ?? 0;
$total_pages = $data['total_pages'] ?? 1;
$current_page = $data['current_page'] ?? 1;

$categories = $controller->getAllCategories();

// Fungsi bantuan untuk menformat harga (asumsi harga adalah angka)
function format_price($price) {
    // Sesuaikan format mata uang, saya ganti ke Rupiah (Rp) agar lebih kontekstual
    return 'Rp' . number_format($price, 0, ',', '.');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Home - Temukan Properti Impian Anda</title>
    <style>
        .property-card {
            transition: transform 0.3s ease;
            cursor: pointer; /* Menambah indikasi bahwa kartu bisa diklik */
        }
        .property-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
<?php include_once __DIR__ . "/../../Components/navbar.php"; ?>

    <section class="banner" style="background:#fb335d; padding: 80px 20px; text-align: center; color: white; border: none; border-radius: 12px; margin: 20px;">
        <h1 style="font-family: sans-serif; margin-bottom: 10px;">Selamat Datang di Platform Kami</h1>
        <p style="font-family: sans-serif; font-size: 1.2em;">Temukan Properti Sempurna Anda Hari Ini!</p>
    </section>

    <section class="category" style="padding: 40px 20px; font-family: sans-serif;">
        <h2>Eksplorasi Berdasarkan Kategori</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-top: 20px;">
        <?php if (!empty($categories)): ?>
            <?php foreach ($categories as $category): ?>
                <a href="properties.php?category=<?php echo htmlspecialchars($category['categoryid'] ?? ''); ?>" 
                style="text-decoration: none; color: inherit;">
                    <div class="category-card" style="border: 1px solid #ddd; padding: 20px; text-align: center; border-radius: 8px; background: white;">
                        <h3 style="margin-top: 0; color: #fb335d;">
                            <?php echo htmlspecialchars($category['categoryname'] ?? 'Nama Kategori Belum Ditetapkan'); ?>
                        </h3>
                    </div>
                </a>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="grid-column: 1 / -1;">Saat ini belum ada kategori yang tersedia.</p>
        <?php endif; ?>
        </div>
    </section>

    <section class="featured-properties" style="padding: 40px 20px; background-color: #f9f9f9; font-family: sans-serif;">
        <h2>Properti Unggulan (<?php echo htmlspecialchars($total_properties); ?> tersedia)</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; margin-top: 20px;">
            
            <?php 
            // Pengecekan data untuk memastikan loop berjalan hanya jika ada properti
            if (!empty($properties)): 
            ?>
                <?php foreach ($properties as $prop): ?>
                    <a href="property_detail.php?id=<?php echo htmlspecialchars($prop['property_id'] ?? ''); ?>" 
                       style="text-decoration: none; color: inherit;">
                        <div class="property-card" style="border: 1px solid #ddd; border-radius: 8px; overflow: hidden; background: white; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                            
                            <div style="padding: 15px;">
                                <h3 style="margin-top: 0; color: #333;"><?php echo htmlspecialchars($prop['propertyname'] ?? 'Nama Properti'); ?></h3>
                                <p style="color: #777;">📍 Lokasi: <?php echo htmlspecialchars($prop['propertylocation'] ?? 'Lokasi Tidak Diketahui'); ?></p>
                                
                                <p style="color: #27ae60; font-weight: bold; font-size: 18px; margin: 10px 0;">
                                    <?php echo format_price($prop['propertyprice'] ?? 0); ?>
                                </p>
                                
                                <button style="background-color: #fb335d; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-weight: bold;">
                                    Lihat Detail
                                </button>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="grid-column: 1 / -1; text-align: center; color: #e74c3c; padding: 30px;">
                    Maaf, saat ini **belum ada properti** yang tersedia di database.
                </p>
            <?php endif; ?>
        </div>
    </section>

    <?php 
    // Menggunakan satu blok paginasi yang benar
    if ($total_pages > 1): 
    ?>
        <section class="pagination" style="text-align: center; padding: 20px;">
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="index.php?page=<?php echo $i; ?>" 
                    style="padding: 8px 15px; margin: 0 5px; text-decoration: none; border: 1px solid #ddd; border-radius: 4px; 
                            background-color: <?php echo ($i == $current_page) ? '#fb335d' : '#fff'; ?>; 
                            color: <?php echo ($i == $current_page) ? 'white' : '#333'; ?>;">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>
        </section>
    <?php endif; ?>

    <?php include_once __DIR__ . "/../../Components/footer.php"; ?>
</body>
</html>