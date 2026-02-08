<?php
// Define current page to highlight nav
$page = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PK Furniture | <?php echo isset($pageTitle) ? $pageTitle : 'Home'; ?></title>
    <meta name="description"
        content="Pushpa Kumara Furniture - Wholesale & Retail of Wood, Furniture Manufacturing in Embilipitiya.">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap"
        rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <!-- Top Bar (Optional specific contact info) -->
    <div style="background: #1a1a1a; color: white; padding: 5px 0; font-size: 0.9rem;">
        <div class="container" style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <i class="fas fa-phone-alt"></i> +94 45 2260 248 &nbsp;|&nbsp;
                <i class="fab fa-whatsapp"></i> +94 77 955 2230
            </div>
            <div>
                <i class="fas fa-map-marker-alt"></i> New Town, Kolonna, Embilipitiya
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <header class="main-header">
        <div class="container">
            <nav class="navbar">
                <a href="index.php" class="logo">PK <span>Furniture</span></a>

                <div class="mobile-menu-btn">
                    <i class="fas fa-bars"></i>
                </div>

                <ul class="nav-links">
                    <li><a href="index.php" class="<?php echo ($page == 'index') ? 'active' : ''; ?>">Home</a></li>
                    <li><a href="about.php" class="<?php echo ($page == 'about') ? 'active' : ''; ?>">About Us</a></li>
                    <li><a href="products.php"
                            class="<?php echo ($page == 'products' || $page == 'product-detail') ? 'active' : ''; ?>">Products</a>
                    </li>
                    <li><a href="services.php" class="<?php echo ($page == 'services') ? 'active' : ''; ?>">Services</a>
                    </li>
                    <li><a href="blog.php" class="<?php echo ($page == 'blog') ? 'active' : ''; ?>">Blog</a></li>
                    <li><a href="contact.php" class="<?php echo ($page == 'contact') ? 'active' : ''; ?>">Contact</a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>