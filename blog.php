<?php
require_once 'includes/db_connect.php';
$pageTitle = 'Blog & Resources';
include 'includes/header.php';
?>

<div style="background: #f8f9fa; padding: 40px 0; margin-bottom: 40px;">
    <div class="container">
        <h1>Blog & Resources</h1>
        <p style="color: #666;">Expert tips on wood maintenance, furniture trends, and industry news.</p>
    </div>
</div>

<div class="container" style="margin-bottom: 80px;">
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 30px;">

        <?php
        $sql = "SELECT * FROM posts ORDER BY created_at DESC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                ?>
                <div style="border: 1px solid #ddd; border-radius: 8px; overflow: hidden; transition: var(--transition);">
                    <div style="height: 200px; background: #eee; display: flex; align-items: center; justify-content: center;">
                        <?php if ($row['image']): ?>
                            <img src="assets/images/blog/<?php echo $row['image']; ?>"
                                alt="<?php echo htmlspecialchars($row['title']); ?>"
                                style="width:100%; height:100%; object-fit: cover;">
                        <?php else: ?>
                            <i class="fas fa-newspaper" style="font-size: 3rem; color: #ccc;"></i>
                        <?php endif; ?>
                    </div>
                    <div style="padding: 20px;">
                        <span style="font-size: 0.8rem; color: #888;"><i class="far fa-clock"></i>
                            <?php echo date('F j, Y', strtotime($row['created_at'])); ?>
                        </span>
                        <h3 style="margin: 10px 0; font-size: 1.3rem;">
                            <a href="#" style="text-decoration: none;">
                                <?php echo htmlspecialchars($row['title']); ?>
                            </a>
                        </h3>
                        <p style="color: #666; font-size: 0.95rem; margin-bottom: 15px;">
                            <?php echo substr(strip_tags($row['content']), 0, 100) . '...'; ?>
                        </p>
                        <a href="#" style="color: var(--secondary-color); font-weight: 500;">Read More <i
                                class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
                <?php
            }
        } else {
            // Fallback static posts if DB is empty for demo
            ?>
            <div style="border: 1px solid #ddd; border-radius: 8px; overflow: hidden;">
                <div style="height: 200px; background: #eee; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-tree" style="font-size: 3rem; color: #ccc;"></i>
                </div>
                <div style="padding: 20px;">
                    <span style="font-size: 0.8rem; color: #888;">February 1, 2026</span>
                    <h3 style="margin: 10px 0;">How to Care for Your Wooden Furniture</h3>
                    <p style="color: #666; margin-bottom: 15px;">Learn the best practices to keep your wooden furniture
                        looking new for years to come.</p>
                    <a href="#" style="color: var(--secondary-color); font-weight: 500;">Read More <i
                            class="fas fa-arrow-right"></i></a>
                </div>
            </div>

            <div style="border: 1px solid #ddd; border-radius: 8px; overflow: hidden;">
                <div style="height: 200px; background: #eee; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-chair" style="font-size: 3rem; color: #ccc;"></i>
                </div>
                <div style="padding: 20px;">
                    <span style="font-size: 0.8rem; color: #888;">January 25, 2026</span>
                    <h3 style="margin: 10px 0;">Top Furniture Trends for 2026</h3>
                    <p style="color: #666; margin-bottom: 15px;">Discover the latest styles and designs taking the furniture
                        world by storm this year.</p>
                    <a href="#" style="color: var(--secondary-color); font-weight: 500;">Read More <i
                            class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <?php
        }
        ?>

    </div>
</div>

<?php include 'includes/footer.php'; ?>