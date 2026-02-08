<?php
require_once '../includes/db_connect.php';
include 'includes/header.php';

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM inquiries WHERE id = $id");
    header("Location: inquiries.php");
    exit;
}

if (isset($_GET['mark_read'])) {
    $id = intval($_GET['mark_read']);
    $conn->query("UPDATE inquiries SET status = 'read' WHERE id = $id");
    header("Location: inquiries.php");
    exit;
}
?>

<div class="admin-header">
    <h2 style="margin: 0;">Customer Inquiries</h2>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Name / Email</th>
                <th>Subject</th>
                <th>Message</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT * FROM inquiries ORDER BY created_at DESC";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $status_style = ($row['status'] == 'new') ? "font-weight:bold; color:var(--admin-secondary);" : "color:#666;";
                    echo "<tr style='$status_style'>
                        <td style='white-space:nowrap;'>" . date('m-d H:i', strtotime($row['created_at'])) . "</td>
                        <td>
                            " . htmlspecialchars($row['name']) . "<br>
                            <small>" . htmlspecialchars($row['email']) . "</small><br>
                            <small>" . htmlspecialchars($row['phone']) . "</small>
                        </td>
                        <td>" . htmlspecialchars($row['subject']) . "</td>
                        <td>" . substr(htmlspecialchars($row['message']), 0, 80) . "...</td>
                        <td>" . ucfirst($row['status']) . "</td>
                        <td style='white-space:nowrap;'>
                            " . ($row['status'] == 'new' ? "<a href='?mark_read=" . $row['id'] . "' class='action-btn btn-edit'>Mark Read</a>" : "") . "
                            <a href='?delete=" . $row['id'] . "' class='action-btn btn-delete delete-confirm' onclick=\"return confirm('Are you sure?');\">Delete</a>
                        </td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='6'>No inquiries found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>