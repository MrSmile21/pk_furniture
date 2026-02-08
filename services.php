<?php
require_once 'includes/db_connect.php';
$pageTitle = 'Our Services';
include 'includes/header.php';
?>

<div style="background: #f8f9fa; padding: 40px 0; margin-bottom: 40px;">
    <div class="container">
        <h1>Our Services</h1>
        <p style="color: #666;">Comprehensive Woodworking & Furniture Solutions</p>
    </div>
</div>

<div class="container" style="margin-bottom: 80px;">
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 40px;">

        <?php
        $sql = "SELECT * FROM services";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                ?>
                <div
                    style="display: flex; gap: 20px; align-items: flex-start; padding: 20px; border: 1px solid #eee; border-radius: 8px;">
                    <div
                        style="background: var(--primary-color); color: white; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <i class="fas <?php echo htmlspecialchars($row['icon']); ?>" style="font-size: 1.5rem;"></i>
                    </div>
                    <div>
                        <h3 style="margin-bottom: 10px;">
                            <?php echo htmlspecialchars($row['title']); ?>
                        </h3>
                        <p style="color: #666; font-size: 0.95rem;">
                            <?php echo nl2br(htmlspecialchars($row['description'])); ?>
                        </p>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<p>Services content is being updated.</p>";
        }
        ?>

    </div>
</div>

<div style="background: var(--gradient-main); padding: 60px 0; color: white;">
    <div class="container" style="text-align: center;">
        <h2>Industries We Serve</h2>
        <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 30px; margin-top: 40px;">
            <div style="text-align: center; max-width: 200px;">
                <i class="fas fa-building" style="font-size: 2.5rem; margin-bottom: 15px; opacity: 0.9;"></i>
                <h4>Corporate Offices</h4>
            </div>
            <div style="text-align: center; max-width: 200px;">
                <i class="fas fa-hotel" style="font-size: 2.5rem; margin-bottom: 15px; opacity: 0.9;"></i>
                <h4>Hotels & Resorts</h4>
            </div>
            <div style="text-align: center; max-width: 200px;">
                <i class="fas fa-university" style="font-size: 2.5rem; margin-bottom: 15px; opacity: 0.9;"></i>
                <h4>Schools & Institutions</h4>
            </div>
            <div style="text-align: center; max-width: 200px;">
                <i class="fas fa-home" style="font-size: 2.5rem; margin-bottom: 15px; opacity: 0.9;"></i>
                <h4>Residential</h4>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>