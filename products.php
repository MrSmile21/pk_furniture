<?php
require_once 'includes/db_connect.php';
$pageTitle = 'Our Products';

$category_id = isset($_GET['category']) ? intval($_GET['category']) : 0;
include 'includes/header.php';
?>

<div style="background: #f8f9fa; padding: 40px 0; margin-bottom: 40px;">
    <div class="container">
        <h1>Product Catalog</h1>
        <p style="color: #666;">Explore our extensive collection of high-quality furniture.</p>
    </div>
</div>

<div class="container" style="margin-bottom: 80px;">
    <div style="display: flex; flex-direction: column; md:flex-row; gap: 30px;">

        <!-- Sidebar Filters -->
        <div style="flex: 0 0 250px;">
            <div style="background: white; padding: 20px; border: 1px solid #eee; border-radius: 8px;">
                <h3
                    style="font-size: 1.2rem; margin-bottom: 15px; border-bottom: 1px solid #eee; padding-bottom: 10px;">
                    Categories</h3>
                <ul style="list-style: none;">
                    <li style="margin-bottom: 10px;">
                        <a href="products.php"
                            style="color: <?php echo ($category_id == 0) ? 'var(--secondary-color)' : '#666'; ?>; font-weight: <?php echo ($category_id == 0) ? '600' : '400'; ?>;">All
                            Products</a>
                    </li>
                    <?php
                    $cat_sql = "SELECT * FROM categories";
                    $cat_result = $conn->query($cat_sql);
                    if ($cat_result->num_rows > 0) {
                        while ($cat = $cat_result->fetch_assoc()) {
                            $active = ($category_id == $cat['id']) ? 'color: var(--secondary-color); font-weight: 600;' : 'color: #666;';
                            echo '<li style="margin-bottom: 10px;"><a href="products.php?category=' . $cat['id'] . '" style="' . $active . '">' . htmlspecialchars($cat['name']) . '</a></li>';
                        }
                    }
                    ?>
                </ul>
            </div>
        </div>

        <!-- Product Grid -->
        <div style="flex: 1;">

            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px;">
                <?php
                if ($category_id > 0) {
                    $sql = "SELECT * FROM products WHERE category_id = ?";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("i", $category_id);
                    $stmt->execute();
                    $result = $stmt->get_result();
                } else {
                    $sql = "SELECT * FROM products";
                    $result = $conn->query($sql);
                }

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        ?>
                        <div
                            style="background: white; border: 1px solid #eee; border-radius: 8px; overflow: hidden; transition: var(--transition);">
                            <div
                                style="height: 200px; background: #f9f9f9; display: flex; align-items: center; justify-content: center; position: relative;">
                                <?php if ($row['image']): ?>
                                    <img src="assets/images/products/<?php echo $row['image']; ?>"
                                        alt="<?php echo htmlspecialchars($row['name']); ?>"
                                        style="width:100%; height:100%; object-fit: contain;">
                                <?php else: ?>
                                    <i class="fas fa-couch" style="font-size: 3rem; color: #ddd;"></i>
                                <?php endif; ?>
                            </div>
                            <div style="padding: 15px; text-align: center;">
                                <h3 style="font-size: 1.1rem; margin-bottom: 5px;">
                                    <?php echo htmlspecialchars($row['name']); ?>
                                </h3>
                                <p style="font-size: 0.9rem; color: #888; margin-bottom: 10px;">
                                    <?php echo substr($row['description'], 0, 50) . '...'; ?>
                                </p>
                                <div style="display: flex; justify-content: center; gap: 10px;">
                                    <a href="product-detail.php?id=<?php echo $row['id']; ?>" class="btn btn-primary"
                                        style="padding: 0.5rem 1rem; font-size: 0.85rem;">View Details</a>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo '<div style="grid-column: 1/-1; padding: 40px; text-align: center; background: #fff; border-radius: 8px;">
                        <i class="fas fa-box-open" style="font-size: 3rem; color: #ddd; margin-bottom: 15px;"></i>
                        <p>No products found in this category yet. Please check back later.</p>
                   </div>';
                }
                ?>
            </div>

        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>