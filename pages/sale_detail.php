<?php
include "../includes/header.php";
include "../includes/navbar.php";
include "../includes/sidebar.php";
require_once "../config/db_conn.php";

$sale_id = isset($_GET['sale_id']) ? intval($_GET['sale_id']) : 0;
if ($sale_id <= 0) {
    header('Location: sales.php?msg=error');
    exit();
}

$stmt = $conn->prepare("SELECT s.*, 
    CONCAT('ORD-', LPAD(s.sale_id, 4, '0')) AS order_code,
    c.customer_name, c.email, c.phone, c.address, c.city,
    p.product_name, p.category, p.brand
    FROM sales s 
    LEFT JOIN customers c ON s.customer_id = c.customer_id 
    LEFT JOIN products p ON s.product_id = p.product_id
    WHERE s.sale_id = ?");
$stmt->bind_param("i", $sale_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    header('Location: sales.php?msg=error');
    exit();
}

$sale = $result->fetch_assoc();
?>
<div class="product">
    <div class="container-page">
        <div class="pages-wrapper">
            <div class="pages-head">
                <div class="title">
                    <h1>Sale Detail</h1>
                    <p>View the full record for this sale.</p>
                </div>
                <div class="action">
                    <a href="sales.php" class="action-btn">Back to Sales</a>
                    <a href="edit_sale.php?sale_id=<?php echo $sale['sale_id']; ?>" class="action-btn">Edit Sale</a>
                </div>
            </div>
            <div class="pages-table">
                <div class="product-detail-card">
                    <div class="detail-header">
                        <div>
                            <span class="code-badge"><?php echo htmlspecialchars($sale['order_code']); ?></span>
                            <h2><?php echo htmlspecialchars($sale['product_name']); ?></h2>
                            <p class="subtext">A complete view of this sales record.</p>
                            <div class="detail-tags">
                                <span class="tag"><?php echo htmlspecialchars($sale['order_status']); ?></span>
                                <span class="tag"><?php echo htmlspecialchars($sale['payment_status']); ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="detail-metrics">
                        <div class="metric">
                            <span>Quantity</span>
                            <strong><?php echo intval($sale['quantity']); ?> Units</strong>
                        </div>
                        <div class="metric">
                            <span>Total Amount</span>
                            <strong>₹<?php echo number_format($sale['total_amount'] ?? 0, 2); ?></strong>
                        </div>
                    </div>

                    <div class="detail-grid">
                        <div class="detail-item full-width">
                            <label>Order Code</label>
                            <p><?php echo htmlspecialchars($sale['order_code']); ?></p>
                        </div>
                        <div class="detail-item">
                            <label>Customer</label>
                            <p><?php echo htmlspecialchars($sale['customer_name'] ?? 'N/A'); ?></p>
                        </div>
                        <div class="detail-item">
                            <label>Customer Email</label>
                            <p><?php echo htmlspecialchars($sale['email'] ?? 'N/A'); ?></p>
                        </div>
                        <div class="detail-item">
                            <label>Product</label>
                            <p><?php echo htmlspecialchars($sale['product_name'] ?? 'N/A'); ?></p>
                        </div>
                        <div class="detail-item">
                            <label>Brand / Category</label>
                            <p><?php echo htmlspecialchars($sale['brand'] ?? ''); ?> / <?php echo htmlspecialchars($sale['category'] ?? ''); ?></p>
                        </div>
                        <div class="detail-item">
                            <label>Sale Date</label>
                            <p><?php echo htmlspecialchars($sale['sale_date']); ?></p>
                        </div>
                        <div class="detail-item">
                            <label>Payment Status</label>
                            <p><?php echo htmlspecialchars($sale['payment_status']); ?></p>
                        </div>
                        <div class="detail-item">
                            <label>Order Status</label>
                            <p><?php echo htmlspecialchars($sale['order_status']); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include "../includes/footer.php"; ?>
