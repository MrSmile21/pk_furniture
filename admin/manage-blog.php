<?php
require_once '../includes/db_connect.php';
include 'includes/header.php';

$msg = '';
$msgClass = '';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    // Delete image if exists
    $img_res = $conn->query("SELECT image FROM posts WHERE id=$id");
    if ($img_res->num_rows > 0) {
        $img_row = $img_res->fetch_assoc();
        if ($img_row['image'] && file_exists("../assets/images/blog/" . $img_row['image'])) {
            unlink("../assets/images/blog/" . $img_row['image']);
        }
    }

    $conn->query("DELETE FROM posts WHERE id = $id");
    $msg = "Post deleted successfully.";
    $msgClass = "success";
}

// Handle Add
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
    $image_name = "";

    // File Upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../assets/images/blog/";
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
        }
    }

    if (!empty($title) && ($msgClass != "error")) {
        $stmt = $conn->prepare("INSERT INTO posts (title, slug, content, image) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $title, $slug, $content, $image_name);

        if ($stmt->execute()) {
            $msg = "Post added successfully.";
            $msgClass = "success";
        } else {
            $msg = "Error adding post: " . $stmt->error;
            $msgClass = "error";
        }
    }
}
?>

<div class="admin-header">
    <h2 style="margin: 0;">Manage Blog Posts</h2>
</div>

<div style="display: flex; gap: 30px; align-items: flex-start; flex-direction: column;">

    <!-- Add Form -->
    <div class="card" style="width: 100%; box-sizing: border-box;">
        <h3 style="margin-top: 0;">Add New Post</h3>
        <?php if ($msg): ?>
            <div
                style="padding: 10px; margin-bottom: 15px; background: <?php echo ($msgClass == 'success') ? '#e8f5e9' : '#ffebee'; ?>; color: <?php echo ($msgClass == 'success') ? '#2e7d32' : '#c62828'; ?>; border-radius: 4px;">
                <?php echo $msg; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="" enctype="multipart/form-data">
            <label>Title</label>
            <input type="text" name="title" required>

            <label>Image</label>
            <input type="file" name="image" accept="image/*">

            <label>Content</label>
            <textarea name="content" rows="6"></textarea>

            <button type="submit">Publish Post</button>
        </form>
    </div>

    <!-- List -->
    <div class="card" style="width: 100%; box-sizing: border-box;">
        <h3 style="margin-top: 0;">Existing Posts</h3>
        <table>
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM posts ORDER BY created_at DESC";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $img_path = $row['image'] ? "../assets/images/blog/" . $row['image'] : "";
                        $img_html = $img_path ? "<img src='$img_path' style='width:50px; height:50px; object-fit:cover;'>" : "No Image";

                        echo "<tr>
                            <td>$img_html</td>
                            <td>" . htmlspecialchars($row['title']) . "</td>
                            <td>" . date('Y-m-d', strtotime($row['created_at'])) . "</td>
                            <td>
                                <a href='?delete=" . $row['id'] . "' class='action-btn btn-delete delete-confirm' onclick=\"return confirm('Are you sure?');\">Delete</a>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>No posts found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

</div>

<?php include 'includes/footer.php'; ?>