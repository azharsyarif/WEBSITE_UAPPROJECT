<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Home</title>
</head>
<body>
<?php include_once __DIR__ . "/../../Components/navbar.php"; ?>
    <!-- Banner Section -->
    <section class="banner" style=" background:#fb335d; padding: 80px 20px; text-align: center; color: white; border: none; border-radius: 12px;">
        <h1 style="font-family: sans-serif;">Welcome to Our Platform</h1>
        <p style="font-family: sans-serif;">Find your perfect property today</p>
        <!-- <input type="text" placeholder="Search properties..." style="padding: 10px; width: 300px; margin-top: 20px;"> -->
    </section>

    <!-- Category Section -->
    <section class="category" style="padding: 40px 20px; font-family: sans-serif;">
        <h2>Explore Category</h2>
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-top: 20px;">
            <div style="border: 1px solid #ddd; padding: 20px; text-align: center; border-radius: 8px;">
                <h3>Hotel</h3>
                <p>Discover amazing hotel rentals</p>
            </div>
            <div style="border: 1px solid #ddd; padding: 20px; text-align: center; border-radius: 8px;">
                <h3>Apartment</h3>
                <p>Discover amazing apartement rentals</p>
            </div>
            <div style="border: 1px solid #ddd; padding: 20px; text-align: center; border-radius: 8px;">
                <h3>Villa</h3>
                <p>Discover amazing villa rentals</p>
            </div>
            <div style="border: 1px solid #ddd; padding: 20px; text-align: center; border-radius: 8px;">
                <h3>Resort</h3>
                <p>Discover amazing resort rentals</p>
            </div>
        </div>
    </section>

    <!-- Featured Properties Section -->
    <section class="featured-properties" style="padding: 40px 20px; background-color: #f9f9f9; font-family: sans-serif;">
        <h2>Featured Properties</h2>
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-top: 20px;">
            <div style="border: 1px solid #ddd; border-radius: 8px; overflow: hidden; background: white;">
                <div style="padding: 15px;">
                    <h3>Modern House</h3>
                    <p>📍 Location: Downtown</p>
                    <p style="color: #27ae60; font-weight: bold; font-size: 18px;">$250,000</p>
                    <button style="background-color: #3498db; color: white; padding: 8px 15px; border: none; border-radius: 4px; cursor: pointer;">View Details</button>
                </div>
            </div>
            <div style="border: 1px solid #ddd; border-radius: 8px; overflow: hidden; background: white;">
                <div style="padding: 15px;">
                    <h3>Cozy Apartment</h3>
                    <p>📍 Location: Midtown</p>
                    <p style="color: #27ae60; font-weight: bold; font-size: 18px;">$180,000</p>
                    <button style="background-color: #3498db; color: white; padding: 8px 15px; border: none; border-radius: 4px; cursor: pointer;">View Details</button>
                </div>
            </div>
            <div style="border: 1px solid #ddd; border-radius: 8px; overflow: hidden; background: white;">
                <div style="padding: 15px;">
                    <h3>Luxury Villa</h3>
                    <p>📍 Location: Uptown</p>
                    <p style="color: #27ae60; font-weight: bold; font-size: 18px;">$450,000</p>
                    <button style="background-color: #3498db; color: white; padding: 8px 15px; border: none; border-radius: 4px; cursor: pointer;">View Details</button>
                </div>
            </div>
        </div>
    </section>

        <?php include_once __DIR__ . "/../../Components/footer.php"; ?>
</body>
</html>