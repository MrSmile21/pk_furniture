<?php
require_once 'includes/db_connect.php';

$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$product = null;

if ($product_id > 0) {
    $sql = "SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
    }
}

// Redirect if invalid ID
if (!$product) {
    header("Location: products.php");
    exit;
}

$pageTitle = $product['name'];
include 'includes/header.php';
?>

<div style="padding: 60px 0; margin-bottom: 40px;">
    <div class="container">
        <a href="products.php" style="color: #666; margin-bottom: 20px; display: inline-block;">
            <i class="fas fa-arrow-left"></i> Back to Products
        </a>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 50px;">

            <!-- Image Sider -->
            <div
                style="background: #f8f9fa; border-radius: 10px; height: 400px; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                <?php if ($product['image']): ?>
                    <img src="assets/images/products/<?php echo $product['image']; ?>"
                        alt="<?php echo htmlspecialchars($product['name']); ?>" style="max-width:100%; max-height:100%;">
                <?php else: ?>
                    <i class="fas fa-couch" style="font-size: 5rem; color: #ddd;"></i>
                <?php endif; ?>
            </div>

            <!-- Product Info -->
            <div>
                <span
                    style="background: var(--primary-color); color: white; padding: 5px 10px; border-radius: 20px; font-size: 0.8rem; margin-bottom: 15px; display: inline-block;">
                    <?php echo htmlspecialchars($product['category_name']); ?>
                </span>

                <h1 style="margin-bottom: 15px; font-size: 2.2rem;">
                    <?php echo htmlspecialchars($product['name']); ?>
                </h1>

                <?php if ($product['price'] > 0): ?>
                    <h2 style="color: var(--secondary-color); margin-bottom: 20px;">Rs.
                        <?php echo number_format($product['price'], 2); ?>
                    </h2>
                <?php else: ?>
                    <h2 style="color: var(--secondary-color); margin-bottom: 20px;">Price on Request</h2>
                <?php endif; ?>

                <div style="margin-bottom: 30px; font-size: 1.05rem; color: #555;">
                    <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                </div>

                <!-- CTA Actions -->
                <div style="border-top: 1px solid #eee; padding-top: 20px;">
                    <p style="margin-bottom: 15px; font-weight: 500;">Interested in this product?</p>
                    <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                        <a href="https://wa.me/94779552230?text=Hi, I am interested in <?php echo urlencode($product['name']); ?>"
                            target="_blank" class="btn" style="background: #25d366; color: white;">
                            <i class="fab fa-whatsapp"></i> Inquire on WhatsApp
                        </a>
                        <a href="contact.php?subject=Inquiry for <?php echo urlencode($product['name']); ?>"
                            class="btn btn-outline">
                            <i class="fas fa-envelope"></i> Send Email
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>