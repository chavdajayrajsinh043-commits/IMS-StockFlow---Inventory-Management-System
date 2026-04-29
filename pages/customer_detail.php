<?php
include "../includes/header.php";
include "../includes/navbar.php";
include "../includes/sidebar.php";
require_once "../config/db_conn.php";

$customer_id = isset($_GET['customer_id']) ? intval($_GET['customer_id']) : 0;
if ($customer_id <= 0) {
    header('Location: customer.php?msg=error');
    exit();
}

$stmt = $conn->prepare("SELECT c.*, 
    CONCAT('CUS-', LPAD(c.customer_id, 4, '0')) AS customer_code,
    COUNT(s.sale_id) AS total_orders, 
    SUM(s.total_amount) AS total_spent 
    FROM customers c 
    LEFT JOIN sales s ON c.customer_id = s.customer_id 
    WHERE c.customer_id = ?
    GROUP BY c.customer_id");
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    header('Location: customer.php?msg=error');
    exit();
}

$customer = $result->fetch_assoc();
?>
<div class="product">
    <div class="container-page">
        <div class="pages-wrapper">
            <div class="pages-head">
                <div class="title">
                    <h1>Customer Detail</h1>
                    <p>View the full record for this customer.</p>
                </div>
                <div class="action">
                    <a href="customer.php" class="action-btn">Back to Customers</a>
                    <a href="edit_customer.php?customer_id=<?php echo $customer['customer_id']; ?>" class="action-btn">Edit Customer</a>
                </div>
            </div>
            <div class="pages-table">
                <div class="product-detail-card">
                    <div class="detail-header">
                        <div>
                            <span class="code-badge"><?php echo htmlspecialchars($customer['customer_code']); ?></span>
                            <h2><?php echo htmlspecialchars($customer['customer_name']); ?></h2>
                            <p class="subtext">A complete view of contact information and sales history.</p>
                            <div class="detail-tags">
                                <span class="tag"><?php echo htmlspecialchars($customer['city']); ?></span>
                                <span class="tag"><?php echo htmlspecialchars($customer['state']); ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="detail-metrics">
                        <div class="metric">
                            <span>Total Orders</span>
                            <strong><?php echo intval($customer['total_orders']); ?></strong>
                        </div>
                        <div class="metric">
                            <span>Total Spent</span>
                            <strong>₹<?php echo number_format($customer['total_spent'] ?? 0, 2); ?></strong>
                        </div>
                    </div>

                    <div class="detail-grid">
                        <div class="detail-item full-width">
                            <label>Customer Code</label>
                            <p><?php echo htmlspecialchars($customer['customer_code']); ?></p>
                        </div>
                        <div class="detail-item">
                            <label>Name</label>
                            <p><?php echo htmlspecialchars($customer['customer_name']); ?></p>
                        </div>
                        <div class="detail-item">
                            <label>Email</label>
                            <p><?php echo htmlspecialchars($customer['email']); ?></p>
                        </div>
                        <div class="detail-item">
                            <label>Phone</label>
                            <p><?php echo htmlspecialchars($customer['phone']); ?></p>
                        </div>
                        <div class="detail-item full-width">
                            <label>Address</label>
                            <p><?php echo htmlspecialchars($customer['address']); ?></p>
                        </div>
                        <div class="detail-item">
                            <label>City</label>
                            <p><?php echo htmlspecialchars($customer['city']); ?></p>
                        </div>
                        <div class="detail-item">
                            <label>State</label>
                            <p><?php echo htmlspecialchars($customer['state']); ?></p>
                        </div>
                        <div class="detail-item">
                            <label>Created At</label>
                            <p><?php echo htmlspecialchars($customer['created_at']); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include "../includes/footer.php"; ?>
