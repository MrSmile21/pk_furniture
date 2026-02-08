<?php
require_once '../includes/db_connect.php';
include 'includes/header.php';

$msg = '';
$msgClass = '';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    // Get image to delete file
    $img_res = $conn->query("SELECT image FROM products WHERE id=$id");
    if ($img_res->num_rows > 0) {
        $img_row = $img_res->fetch_assoc();
        if ($img_row['image'] && file_exists("../assets/images/products/" . $img_row['image'])) {
            unlink("../assets/images/products/" . $img_row['image']);
        }
    }

    $conn->query("DELETE FROM products WHERE id = $id");
    $msg = "Product deleted successfully.";
    $msgClass = "success";
}

// Handle Add
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $category_id = intval($_POST['category_id']);
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
    $image_name = "";

    // File Upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../assets/images/products/";
        $file_ext = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
        $new_filename = time() . "_" . rand(1000, 9999) . "." . $file_ext;
        $target_file = $target_dir . $new_filename;

        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        if (in_array($file_ext, $allowed)) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $image_name = $new_filename;
            } else {
                $msg = "Error uploading image.";
                $msgClass = "error";
            }
        } else {
            $msg = "Invalid file type. Only JPG, PNG, WEBP allowed.";
            $msgClass = "error";
        }
    }

    if (!empty($name) && ($msgClass != "error")) {
        $stmt = $conn->prepare("INSERT INTO products (category_id, name, slug, description, price, image) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issdss", $category_id, $name, $slug, $description, $price, $image_name);

        if ($stmt->execute()) {
            $msg = "Product added successfully.";
            $msgClass = "success";
        } else {
            $msg = "Error adding product: " . $stmt->error;
            $msgClass = "error";
        }
    }
}
?>

<div class="admin-header">
    <h2 style="margin: 0;">Manage Products</h2>
</div>

<div style="display: flex; gap: 30px; align-items: flex-start; flex-direction: column;">

    <!-- Add Form -->
    <div class="card" style="width: 100%; box-sizing: border-box;">
        <h3 style="margin-top: 0;">Add New Product</h3>
        <?php if ($msg): ?>
            <div
                style="padding: 10px; margin-bottom: 15px; background: <?php echo ($msgClass == 'success') ? '#e8f5e9' : '#ffebee'; ?>; color: <?php echo ($msgClass == 'success') ? '#2e7d32' : '#c62828'; ?>; border-radius: 4px;">
                <?php echo $msg; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="" enctype="multipart/form-data"
            style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div>
                <label>Product Name</label>
                <input type="text" name="name" required>

                <label>Category</label>
                <select name="category_id" required>
                    <?php
                    $cats = $conn->query("SELECT * FROM categories");
                    while ($c = $cats->fetch_assoc()) {
                        echo "<option value='" . $c['id'] . "'>" . $c['name'] . "</option>";
                    }
                    ?>
                </select>

                <label>Price (Rs.) (0 for Call for Price)</label>
                <input type="number" name="price" step="0.01" value="0">
            </div>

            <div>
                <label>Description</label>
                <textarea name="description" rows="5" style="height: 120px;"></textarea>

                <label>Product Image</label>
                <input type="file" name="image" accept="image/*">
            </div>

            <div style="grid-column: 1 / -1; text-align: right;">
                <button type="submit">Add Product</button>
            </div>
        </form>
    </div>

    <!-- List -->
    <div class="card" style="width: 100%; box-sizing: border-box;">
        <h3 style="margin-top: 0;">Existing Products</h3>
        <table>
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $img_path = $row['image'] ? "../assets/images/products/" . $row['image'] : "";
                        $img_html = $img_path ? "<img src='$img_path' style='width:50px; height:50px; object-fit:cover;'>" : "No Image";

                        echo "<tr>
                            <td>$img_html</td>
                            <td>" . htmlspecialchars($row['name']) . "</td>
                            <td>" . htmlspecialchars($row['category_name']) . "</td>
                            <td>" . ($row['price'] > 0 ? 'Rs. ' . number_format($row['price'], 2) : 'Request') . "</td>
                            <td>
                                <a href='?delete=" . $row['id'] . "' class='action-btn btn-delete delete-confirm' onclick=\"return confirm('Are you sure?');\">Delete</a>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>No products found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

</div>

<?php include 'includes/footer.php'; ?>