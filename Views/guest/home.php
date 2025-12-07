<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Home - Guest</title>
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

    <!-- Sitemap Section -->
    <footer style="background-color: #1a1a1a; color: #ffffff; padding: 60px 20px 30px; margin-top: 40px; font-family: sans-serif;">
        <div style="max-width: 1200px; margin: 0 auto;">
            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 40px; margin-bottom: 40px;">
                <div>
                    <h4 style="font-size: 14px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 20px; color: #ffffff;">About</h4>
                    <ul style="list-style: none; padding: 0; margin: 0;">
                        <li style="margin-bottom: 12px;"><a href="#" style="text-decoration: none; color: #b0b0b0; font-size: 14px; transition: color 0.3s;">About Us</a></li>
                        <li style="margin-bottom: 12px;"><a href="#" style="text-decoration: none; color: #b0b0b0; font-size: 14px; transition: color 0.3s;">Our Team</a></li>
                        <li><a href="#" style="text-decoration: none; color: #b0b0b0; font-size: 14px; transition: color 0.3s;">Careers</a></li>
                    </ul>
                </div>
                <div>
                    <h4 style="font-size: 14px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 20px; color: #ffffff;">Properties</h4>
                    <ul style="list-style: none; padding: 0; margin: 0;">
                        <li style="margin-bottom: 12px;"><a href="#" style="text-decoration: none; color: #b0b0b0; font-size: 14px; transition: color 0.3s;">Buy</a></li>
                        <li style="margin-bottom: 12px;"><a href="#" style="text-decoration: none; color: #b0b0b0; font-size: 14px; transition: color 0.3s;">Rent</a></li>
                        <li><a href="#" style="text-decoration: none; color: #b0b0b0; font-size: 14px; transition: color 0.3s;">Sell</a></li>
                    </ul>
                </div>
                <div>
                    <h4 style="font-size: 14px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 20px; color: #ffffff;">Support</h4>
                    <ul style="list-style: none; padding: 0; margin: 0;">
                        <li style="margin-bottom: 12px;"><a href="#" style="text-decoration: none; color: #b0b0b0; font-size: 14px; transition: color 0.3s;">Contact</a></li>
                        <li style="margin-bottom: 12px;"><a href="#" style="text-decoration: none; color: #b0b0b0; font-size: 14px; transition: color 0.3s;">FAQ</a></li>
                        <li><a href="#" style="text-decoration: none; color: #b0b0b0; font-size: 14px; transition: color 0.3s;">Help</a></li>
                    </ul>
                </div>
                <div>
                    <h4 style="font-size: 14px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 20px; color: #ffffff;">Legal</h4>
                    <ul style="list-style: none; padding: 0; margin: 0;">
                        <li style="margin-bottom: 12px;"><a href="#" style="text-decoration: none; color: #b0b0b0; font-size: 14px; transition: color 0.3s;">Privacy Policy</a></li>
                        <li style="margin-bottom: 12px;"><a href="#" style="text-decoration: none; color: #b0b0b0; font-size: 14px; transition: color 0.3s;">Terms of Service</a></li>
                        <li><a href="#" style="text-decoration: none; color: #b0b0b0; font-size: 14px; transition: color 0.3s;">Cookies</a></li>
                    </ul>
                </div>
            </div>
            <div style="border-top: 1px solid #333333; padding-top: 30px; text-align: center;">
                <p style="margin: 0 0 15px 0; color: #808080; font-size: 14px;">&copy; 2024 Ayingbnb. All rights reserved.</p>
                <p style="margin: 0; color: #808080; font-size: 14px;">Follow us: <a href="#" style="color: #ffffff; text-decoration: none; margin: 0 12px;">Facebook</a> | <a href="#" style="color: #ffffff; text-decoration: none; margin: 0 12px;">Twitter</a> | <a href="#" style="color: #ffffff; text-decoration: none; margin: 0 12px;">Instagram</a></p>
            </div>
        </div>
    </footer>
        <?php include_once __DIR__ . "/../../Components/footer.php"; ?>
</body>
</html>