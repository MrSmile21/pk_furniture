<?php
require_once 'includes/db_connect.php';
$pageTitle = 'Home';
include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero"
    style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('assets/images/hero-bg.jpg'); background-size: cover; background-position: center; color: white; padding: 100px 0; text-align: center;">
    <div class="container">
        <h1 style="font-size: 3.5rem; color: white; margin-bottom: 20px;">Quality Crafted Furniture</h1>
        <p style="font-size: 1.2rem; margin-bottom: 30px; max-width: 700px; margin-left: auto; margin-right: auto;">
            Experience the finest craftsmanship with PK Furniture. We specialize in wholesale wood, furniture
            manufacturing, and custom joinery services.
        </p>
        <a href="products.php" class="btn btn-primary" style="font-size: 1.1rem;">Explore Our Collection</a>
        <a href="contact.php" class="btn btn-outline"
            style="color: white; border-color: white; margin-left: 10px; font-size: 1.1rem;">Contact Us</a>
    </div>
</section>

<!-- Introduction -->
<section class="section" style="padding: 80px 0; text-align: center;">
    <div class="container">
        <h2 style="color: var(--primary-color);">Welcome to PK Furniture</h2>
        <div style="width: 60px; height: 3px; background: var(--secondary-color); margin: 0 auto 30px;"></div>
        <p style="max-width: 800px; margin: 0 auto; color: #555;">
            Located in Embilipitiya, PK Furniture is a trusted name in the wood and furniture industry.
            We serve corporate clients, government institutions, hotels, and individual homeowners with premium quality
            timber and expertly crafted furniture.
        </p>
    </div>
</section>

<!-- Featured Categories -->
<section style="background: #f0f2f5; padding: 80px 0;">
    <div class="container">
        <div style="text-align: center; margin-bottom: 50px;">
            <h2>Our Collections</h2>
            <p>Browse our wide range of furniture categories</p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px;">
            <?php
            $sql = "SELECT * FROM categories LIMIT 4"; // Show top 4 categories
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    ?>
                    <div
                        style="background: white; border-radius: 10px; overflow: hidden; box-shadow: var(--shadow-sm); transition: var(--transition);">
                        <div
                            style="height: 200px; background: #ddd; display: flex; align-items: center; justify-content: center;">
                            <!-- Placeholder for category image -->
                            <i class="fas fa-couch" style="font-size: 3rem; color: #ccc;"></i>
                        </div>
                        <div style="padding: 20px; text-align: center;">
                            <h3 style="font-size: 1.3rem; margin-bottom: 10px;">
                                <?php echo htmlspecialchars($row['name']); ?>
                            </h3>
                            <p style="font-size: 0.9rem; color: #777; margin-bottom: 15px;">
                                <?php echo htmlspecialchars($row['description']); ?>
                            </p>
                            <a href="products.php?category=<?php echo $row['id']; ?>" class="btn btn-outline"
                                style="font-size: 0.9rem;">View Products</a>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo "<p>No categories found.</p>";
            }
            ?>
        </div>

        <div style="text-align: center; margin-top: 40px;">
            <a href="products.php" class="btn btn-primary">View All Categories</a>
        </div>
    </div>
</section>

<!-- Services Highlight -->
<section style="padding: 80px 0;">
    <div class="container">
        <div style="text-align: center; margin-bottom: 50px;">
            <h2>Why Choose Us?</h2>
            <p>We provide comprehensive wood working solutions</p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
            <div style="text-align: center; padding: 30px; border: 1px solid #eee; border-radius: 10px;">
                <i class="fas fa-tools"
                    style="font-size: 2.5rem; color: var(--primary-color); margin-bottom: 20px;"></i>
                <h3>Custom Manufacturing</h3>
                <p>We design and build furniture exactly to your specifications and space requirements.</p>
            </div>

            <div style="text-align: center; padding: 30px; border: 1px solid #eee; border-radius: 10px;">
                <i class="fas fa-truck-loading"
                    style="font-size: 2.5rem; color: var(--primary-color); margin-bottom: 20px;"></i>
                <h3>Wholesale Supply</h3>
                <p>Reliable bulk supply of high-quality wood and furniture for large projects.</p>
            </div>

            <div style="text-align: center; padding: 30px; border: 1px solid #eee; border-radius: 10px;">
                <i class="fas fa-medal"
                    style="font-size: 2.5rem; color: var(--primary-color); margin-bottom: 20px;"></i>
                <h3>Premium Quality</h3>
                <p>We use only the finest treated timber to ensure durability and elegance.</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section style="background: var(--primary-color); color: white; padding: 60px 0; text-align: center;">
    <div class="container">
        <h2 style="color: white; margin-bottom: 20px;">Need a Custom Quote?</h2>
        <p style="margin-bottom: 30px; font-size: 1.1rem;">Contact us today to discuss your furniture needs for home or
            business.</p>
        <a href="https://wa.me/94779552230" class="btn" style="background: #25d366; color: white;"><i
                class="fab fa-whatsapp"></i> Chat on WhatsApp</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>