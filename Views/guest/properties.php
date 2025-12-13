<?php
// File: /views/guest/properties.php

require_once __DIR__ . ('../../../Controllers/PropertyController.php');

$controller = new PropertyController();

// 1. Ambil Filter dan Paginasi dari URL
$category_id = (int)($_GET['category'] ?? null);
$search = $_GET['search'] ?? '';
$page = (int)($_GET['page'] ?? 1);
if ($page < 1) $page = 1;

// 2. Ambil Data
$data = $controller->getPropertiesByCategory($category_id, $search, $page);
$properties = $data['properties'];
$total_properties = $data['total_properties'];
$total_pages = $data['total_pages'];
$current_page = $data['current_page'];

$categories = $controller->getAllCategories(); // Untuk navigasi kategori

// Fungsi bantuan untuk menformat harga (dari home.php)
function format_price($price) {
    return 'Rp' . number_format($price, 0, ',', '.');
}

// Cari nama kategori yang sedang aktif untuk judul
$current_category_name = 'Semua Properti';
if ($category_id) { 
    foreach ($categories as $cat) {
        if (($cat['categoryid'] ?? null) == $category_id) {
            $current_category_name = htmlspecialchars($cat['categoryname']);
            break;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $current_category_name; ?> - Daftar Properti</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .property-card {
            transition: transform 0.3s ease;
            cursor: pointer;
        }
        .property-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.15);
        }
        .category-filter a {
            padding: 8px 15px;
            margin-right: 10px;
            text-decoration: none;
            color: #333;
            border: 1px solid #ddd;
            border-radius: 20px;
            display: inline-block;
            margin-bottom: 10px;
        }
        .category-filter a.active {
            background-color: #fb335d;
            color: white;
            border-color: #fb335d;
            font-weight: bold;
        }
        .pagination a, .pagination strong {
            padding: 8px 12px;
            margin: 0 4px;
            text-decoration: none;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .pagination strong {
            background-color: #fb335d;
            color: white;
        }
    </style>
</head>
<body style="font-family: sans-serif;">
    <?php include_once __DIR__ . "/../../Components/navbar.php"; ?>

    <div style="max-width: 1200px; margin: 50px auto; padding: 20px;">
        
        <h1 style="text-align: center; margin-bottom: 30px; border-bottom: 2px solid #eee; padding-bottom: 15px;">Daftar Properti: <?php echo $current_category_name; ?></h1>

        <form method="GET" action="properties.php" style="margin-bottom: 30px; display: flex; gap: 10px;">
            <input type="hidden" name="category" value="<?php echo htmlspecialchars($category_id); ?>">
            <input type="text" name="search" placeholder="Cari berdasarkan nama atau lokasi..." value="<?php echo htmlspecialchars($search); ?>" style="flex-grow: 1; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
            <button type="submit" style="padding: 10px 20px; background: #fb335d; color: white; border: none; border-radius: 4px; cursor: pointer;">Cari</button>
        </form>

        <div class="category-filter" style="margin-bottom: 30px; text-align: center;">
            <a href="properties.php" class="<?php echo ($category_id == null) ? 'active' : ''; ?>">Semua</a>
            <?php foreach ($categories as $cat): ?>
                <a href="properties.php?category=<?php echo htmlspecialchars($cat['categoryid']); ?>&search=<?php echo urlencode($search); ?>" 
                   class="<?php echo ($category_id == ($cat['categoryid'] ?? null)) ? 'active' : ''; ?>">
                    <?php echo htmlspecialchars($cat['categoryname'] ?? 'N/A'); ?>
                </a>
            <?php endforeach; ?>
        </div>

        <p style="text-align: center; margin-bottom: 20px; color: #6b7280; font-weight: bold;"><?php echo $total_properties; ?> Properti Ditemukan</p>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
            <?php if (!empty($properties)): ?>
                <?php foreach ($properties as $prop): ?>
                    <a href="detailProperties.php?id=<?php echo htmlspecialchars($prop['propertyid'] ?? ''); ?>"
                       style="text-decoration: none; color: inherit;">
                        <div class="property-card" style="border: 1px solid #ddd; border-radius: 8px; overflow: hidden; background: white;">
                            <div style="padding: 15px;">
                                <h3 style="margin-top: 0; color: #333;"><?php echo htmlspecialchars($prop['propertyname'] ?? 'Nama Properti'); ?></h3>
                                <p style="color: #777; font-size: 0.9em;">
                                    Kategori: <span style="color: #fb335d; font-weight: bold;"><?php echo htmlspecialchars($prop['categoryname'] ?? 'Unknown'); ?></span>
                                </p>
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
                <p style="grid-column: 1 / -1; text-align: center; color: #e74c3c; padding: 50px;">
                    Maaf, tidak ada properti yang cocok dengan kriteria pencarian atau kategori ini.
                </p>
            <?php endif; ?>
        </div>

        <div class="pagination" style="text-align: center; margin-top: 40px;">
            <?php 
            if ($total_pages > 1):
                // Logika untuk mempertahankan parameter kategori dan pencarian saat paginasi
                $base_url = 'properties.php?';
                if ($category_id) { $base_url .= 'category=' . $category_id . '&'; }
                if ($search) { $base_url .= 'search=' . urlencode($search) . '&'; }

                for ($i = 1; $i <= $total_pages; $i++):
            ?>
                    <?php if ($i == $current_page): ?>
                        <strong><?php echo $i; ?></strong>
                    <?php else: ?>
                        <a href="<?php echo $base_url; ?>page=<?php echo $i; ?>"><?php echo $i; ?></a>
                    <?php endif; ?>
                <?php endfor; ?>
            <?php endif; ?>
        </div>

    </div>

    <?php include_once __DIR__ . "/../../Components/footer.php"; ?>
</body>
</html>