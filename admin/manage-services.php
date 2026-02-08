<?php
require_once '../includes/db_connect.php';
include 'includes/header.php';

$msg = '';
$msgClass = '';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM services WHERE id = $id");
    $msg = "Service deleted successfully.";
    $msgClass = "success";
}

// Handle Add
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $icon = trim($_POST['icon']);
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));

    if (!empty($title)) {
        $stmt = $conn->prepare("INSERT INTO services (title, slug, description, icon) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $title, $slug, $description, $icon);

        if ($stmt->execute()) {
            $msg = "Service added successfully.";
            $msgClass = "success";
        } else {
            $msg = "Error adding service: " . $stmt->error;
            $msgClass = "error";
        }
    }
}
?>

<div class="admin-header">
    <h2 style="margin: 0;">Manage Services</h2>
</div>

<div style="display: flex; gap: 30px; align-items: flex-start;">

    <!-- Add Form -->
    <div class="card" style="flex: 1;">
        <h3 style="margin-top: 0;">Add New Service</h3>
        <?php if ($msg): ?>
            <div
                style="padding: 10px; margin-bottom: 15px; background: <?php echo ($msgClass == 'success') ? '#e8f5e9' : '#ffebee'; ?>; color: <?php echo ($msgClass == 'success') ? '#2e7d32' : '#c62828'; ?>; border-radius: 4px;">
                <?php echo $msg; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <label>Title</label>
            <input type="text" name="title" required>

            <label>Icon (FontAwesome Class)</label>
            <input type="text" name="icon" placeholder="fa-cogs" value="fa-cogs">

            <label>Description</label>
            <textarea name="description" rows="4"></textarea>

            <button type="submit">Add Service</button>
        </form>
    </div>

    <!-- List -->
    <div class="card" style="flex: 2;">
        <h3 style="margin-top: 0;">Existing Services</h3>
        <table>
            <thead>
                <tr>
                    <th>Icon</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM services ORDER BY id DESC";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                            <td><i class='fas " . $row['icon'] . "'></i></td>
                            <td>" . htmlspecialchars($row['title']) . "</td>
                            <td>" . substr(htmlspecialchars($row['description']), 0, 50) . "...</td>
                            <td>
                                <a href='?delete=" . $row['id'] . "' class='action-btn btn-delete delete-confirm' onclick=\"return confirm('Are you sure?');\">Delete</a>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>No services found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

</div>

<?php include 'includes/footer.php'; ?>