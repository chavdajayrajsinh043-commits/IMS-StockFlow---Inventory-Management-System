<?php
include "../includes/header.php";
include "../includes/navbar.php";
include "../includes/sidebar.php";
require_once "../config/db_conn.php";

$purchase_id = isset($_GET['purchase_id']) ? intval($_GET['purchase_id']) : 0;
if ($purchase_id <= 0) {
    header('Location: purchase.php?msg=error');
    exit();
}

$stmt = $conn->prepare("SELECT pu.*, 
    CONCAT('PUR-', LPAD(pu.purchase_id, 4, '0')) AS purchase_code,
    s.supplier_name, s.email, s.phone,
    p.product_name, p.category, p.brand
    FROM purchases pu 
    LEFT JOIN suppliers s ON pu.supplier_id = s.supplier_id 
    LEFT JOIN products p ON pu.product_id = p.product_id
    WHERE pu.purchase_id = ?");
$stmt->bind_param("i", $purchase_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    header('Location: purchase.php?msg=error');
    exit();
}

$purchase = $result->fetch_assoc();
?>
<div class="product">
    <div class="container-page">
        <div class="pages-wrapper">
            <div class="pages-head">
                <div class="title">
                    <h1>Purchase Detail</h1>
                    <p>View the full record for this purchase.</p>
                </div>
                <div class="action">
                    <a href="purchase.php" class="action-btn">Back to Purchases</a>
                    <a href="edit_purchase.php?purchase_id=<?php echo $purchase['purchase_id']; ?>" class="action-btn">Edit Purchase</a>
                </div>
            </div>
            <div class="pages-table">
                <div class="product-detail-card">
                    <div class="detail-header">
                        <div>
                            <span class="code-badge"><?php echo htmlspecialchars($purchase['purchase_code']); ?></span>
                            <h2><?php echo htmlspecialchars($purchase['product_name']); ?></h2>
                            <p class="subtext">A complete view of this purchase record.</p>
                            <div class="detail-tags">
                                <span class="tag"><?php echo htmlspecialchars($purchase['payment_status']); ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="detail-metrics">
                        <div class="metric">
                            <span>Quantity</span>
                            <strong><?php echo intval($purchase['quantity']); ?> Units</strong>
                        </div>
                        <div class="metric">
                            <span>Total Amount</span>
                            <strong>₹<?php echo number_format($purchase['total_amount'] ?? 0, 2); ?></strong>
                        </div>
                    </div>

                    <div class="detail-grid">
                        <div class="detail-item full-width">
                            <label>Purchase Code</label>
                            <p><?php echo htmlspecialchars($purchase['purchase_code']); ?></p>
                        </div>
                        <div class="detail-item">
                            <label>Supplier</label>
                            <p><?php echo htmlspecialchars($purchase['supplier_name'] ?? 'N/A'); ?></p>
                        </div>
                        <div class="detail-item">
                            <label>Supplier Email</label>
                            <p><?php echo htmlspecialchars($purchase['email'] ?? 'N/A'); ?></p>
                        </div>
                        <div class="detail-item">
                            <label>Product</label>
                            <p><?php echo htmlspecialchars($purchase['product_name'] ?? 'N/A'); ?></p>
                        </div>
                        <div class="detail-item">
                            <label>Brand / Category</label>
                            <p><?php echo htmlspecialchars($purchase['brand'] ?? ''); ?> / <?php echo htmlspecialchars($purchase['category'] ?? ''); ?></p>
                        </div>
                        <div class="detail-item">
                            <label>Purchase Date</label>
                            <p><?php echo htmlspecialchars($purchase['purchase_date']); ?></p>
                        </div>
                        <div class="detail-item">
                            <label>Payment Status</label>
                            <p><?php echo htmlspecialchars($purchase['payment_status']); ?></p>
                        </div>
                        <div class="detail-item">
                            <label>Created At</label>
                            <p><?php echo htmlspecialchars($purchase['created_at']); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include "../includes/footer.php"; ?>
