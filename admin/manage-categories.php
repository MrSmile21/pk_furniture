<?php
require_once '../includes/db_connect.php';
include 'includes/header.php';

$msg = '';
$msgClass = '';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    // Check if products exist in this category
    $check = $conn->query("SELECT id FROM products WHERE category_id = $id");
    if ($check->num_rows > 0) {
        $msg = "Cannot delete category with existing products. Please delete products first.";
        $msgClass = "error";
    } else {
        $conn->query("DELETE FROM categories WHERE id = $id");
        $msg = "Category deleted successfully.";
        $msgClass = "success";
    }
}

// Handle Add
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));

    if (!empty($name)) {
        $stmt = $conn->prepare("INSERT INTO categories (name, slug, description) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $slug, $description);

        if ($stmt->execute()) {
            $msg = "Category added successfully.";
            $msgClass = "success";
        } else {
            $msg = "Error adding category: " . $stmt->error;
            $msgClass = "error";
        }
        $stmt->close();
    }
}
?>

<div class="admin-header">
    <h2 style="margin: 0;">Manage Categories</h2>
</div>

<div style="display: flex; gap: 30px; align-items: flex-start;">

    <!-- Add Form -->
    <div class="card" style="flex: 1;">
        <h3 style="margin-top: 0;">Add New Category</h3>
        <?php if ($msg): ?>
            <div
                style="padding: 10px; margin-bottom: 15px; background: <?php echo ($msgClass == 'success') ? '#e8f5e9' : '#ffebee'; ?>; color: <?php echo ($msgClass == 'success') ? '#2e7d32' : '#c62828'; ?>; border-radius: 4px;">
                <?php echo $msg; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <label>Category Name</label>
            <input type="text" name="name" required placeholder="e.g. Office Furniture">

            <label>Description</label>
            <textarea name="description" rows="3" placeholder="Short description..."></textarea>

            <button type="submit">Add Category</button>
        </form>
    </div>

    <!-- List -->
    <div class="card" style="flex: 2;">
        <h3 style="margin-top: 0;">Existing Categories</h3>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Slug</th>
                    <th>Count</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id) as prod_count FROM categories c ORDER BY c.id DESC";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                            <td>" . $row['id'] . "</td>
                            <td>" . htmlspecialchars($row['name']) . "</td>
                            <td>" . htmlspecialchars($row['slug']) . "</td>
                            <td><span style='background:#eee; padding:2px 6px; border-radius:10px; font-size:0.8rem;'>" . $row['prod_count'] . "</span></td>
                            <td>
                                <a href='?delete=" . $row['id'] . "' class='action-btn btn-delete delete-confirm' onclick=\"return confirm('Are you sure?');\">Delete</a>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>No categories found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

</div>

<?php include 'includes/footer.php'; ?>