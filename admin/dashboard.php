<?php
require_once '../includes/db_connect.php';
include 'includes/header.php';

// Get counts
$prod_count = $conn->query("SELECT COUNT(*) as count FROM products")->fetch_assoc()['count'];
$cat_count = $conn->query("SELECT COUNT(*) as count FROM categories")->fetch_assoc()['count'];
$msg_count = $conn->query("SELECT COUNT(*) as count FROM inquiries WHERE status='new'")->fetch_assoc()['count'];
?>

<div class="dashboard-stats"
    style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">

    <div class="card" style="border-left: 5px solid #1a237e;">
        <h3 style="margin: 0; font-size: 2rem; color: #1a237e;">
            <?php echo $prod_count; ?>
        </h3>
        <p style="color: #666; margin: 5px 0 0;">Total Products</p>
    </div>

    <div class="card" style="border-left: 5px solid #2e7d32;">
        <h3 style="margin: 0; font-size: 2rem; color: #2e7d32;">
            <?php echo $cat_count; ?>
        </h3>
        <p style="color: #666; margin: 5px 0 0;">Categories</p>
    </div>

    <div class="card" style="border-left: 5px solid #ff9800;">
        <h3 style="margin: 0; font-size: 2rem; color: #ff9800;">
            <?php echo $msg_count; ?>
        </h3>
        <p style="color: #666; margin: 5px 0 0;">New Inquiries</p>
    </div>

</div>

<div class="card" style="margin-top: 30px;">
    <h3>Recent Inquiries</h3>
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Name</th>
                <th>Subject</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT * FROM inquiries ORDER BY created_at DESC LIMIT 5";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                        <td>" . date('Y-m-d', strtotime($row['created_at'])) . "</td>
                        <td>" . htmlspecialchars($row['name']) . "</td>
                        <td>" . htmlspecialchars($row['subject']) . "</td>
                        <td>" . ucfirst($row['status']) . "</td>
                        <td><a href='inquiries.php' class='action-btn btn-edit'>View</a></td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No recent inquiries</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>