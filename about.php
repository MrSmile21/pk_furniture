<?php
$pageTitle = 'About Us';
include 'includes/header.php';
?>

<div style="background: #f8f9fa; padding: 40px 0; margin-bottom: 40px;">
    <div class="container">
        <h1>About PK Furniture</h1>
        <p style="color: #666;">Crafting Excellence in Wood Since [Year]</p>
    </div>
</div>

<div class="container" style="margin-bottom: 80px;">
    <div
        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 50px; align-items: center;">
        <div>
            <h2 style="color: var(--primary-color);">Our Story</h2>
            <p style="margin-bottom: 20px;">
                Pushpa Kumara Furniture (PK Furniture) has been a cornerstone of the furniture industry in Embilipitiya,
                serving clients across Sri Lanka. What started as a small workshop has grown into a full-scale
                manufacturing facility known for quality and reliability.
            </p>
            <p style="margin-bottom: 20px;">
                We specialize in both wholesale and retail of wood, providing raw materials to builders and finished
                masterpieces to homeowners. Our passion for woodworking is evident in every piece we create.
            </p>

            <div style="margin-top: 30px;">
                <h3 style="font-size: 1.2rem;">Our Mission</h3>
                <p
                    style="color: #555; background: #eef2f7; padding: 15px; border-left: 4px solid var(--primary-color);">
                    To provide durable, stylish, and affordable furniture solutions while maintaining the highest
                    standards of craftsmanship and customer service.
                </p>
            </div>
        </div>

        <div>
            <!-- Placeholder for About Image -->
            <div
                style="width: 100%; height: 400px; background: #ddd; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                <span style="color: #888;">Company Image / Workshop Photo</span>
            </div>
        </div>
    </div>
</div>

<div style="background: #fff; padding: 80px 0;">
    <div class="container">
        <h2 style="text-align: center; margin-bottom: 50px;">Our Core Values</h2>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px;">
            <div style="padding: 20px; box-shadow: var(--shadow-sm); border-radius: 8px;">
                <h3 style="color: var(--secondary-color);">Quality</h3>
                <p>We never compromise on the quality of wood or materials we use.</p>
            </div>

            <div style="padding: 20px; box-shadow: var(--shadow-sm); border-radius: 8px;">
                <h3 style="color: var(--secondary-color);">Integrity</h3>
                <p>Honest pricing and transparent dealings with all our customers.</p>
            </div>

            <div style="padding: 20px; box-shadow: var(--shadow-sm); border-radius: 8px;">
                <h3 style="color: var(--secondary-color);">Innovation</h3>
                <p>Blending traditional woodworking skills with modern designs.</p>
            </div>

            <div style="padding: 20px; box-shadow: var(--shadow-sm); border-radius: 8px;">
                <h3 style="color: var(--secondary-color);">Service</h3>
                <p>Dedicated after-sales support and maintenance services.</p>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>