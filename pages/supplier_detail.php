<?php
include "../includes/header.php";
include "../includes/navbar.php";
include "../includes/sidebar.php";
require_once "../config/db_conn.php";

$supplier_id = isset($_GET['supplier_id']) ? intval($_GET['supplier_id']) : 0;
if ($supplier_id <= 0) {
    header('Location: supplier.php?msg=error');
    exit();
}

$stmt = $conn->prepare("SELECT s.*, 
    CONCAT('SUP-', LPAD(s.supplier_id, 4, '0')) AS supplier_code,
    COUNT(DISTINCT p.product_id) AS total_products, 
    COUNT(DISTINCT pu.purchase_id) AS total_orders, 
    SUM(pu.total_amount) AS total_spending 
    FROM suppliers s 
    LEFT JOIN products p ON s.supplier_name = p.supplier_name
    LEFT JOIN purchases pu ON s.supplier_id = pu.supplier_id 
    WHERE s.supplier_id = ?
    GROUP BY s.supplier_id");
$stmt->bind_param("i", $supplier_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    header('Location: supplier.php?msg=error');
    exit();
}

$supplier = $result->fetch_assoc();
?>
<div class="product">
    <div class="container-page">
        <div class="pages-wrapper">
            <div class="pages-head">
                <div class="title">
                    <h1>Supplier Detail</h1>
                    <p>View the full record for this supplier.</p>
                </div>
                <div class="action">
                    <a href="supplier.php" class="action-btn">Back to Suppliers</a>
                    <a href="edit_supplier.php?supplier_id=<?php echo $supplier['supplier_id']; ?>" class="action-btn">Edit Supplier</a>
                </div>
            </div>
            <div class="pages-table">
                <div class="product-detail-card">
                    <div class="detail-header">
                        <div>
                            <span class="code-badge"><?php echo htmlspecialchars($supplier['supplier_code']); ?></span>
                            <h2><?php echo htmlspecialchars($supplier['supplier_name']); ?></h2>
                            <p class="subtext">A complete view of contact information and purchase history.</p>
                            <div class="detail-tags">
                                <span class="tag"><?php echo htmlspecialchars($supplier['city']); ?></span>
                                <span class="tag"><?php echo htmlspecialchars($supplier['state']); ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="detail-metrics">
                        <div class="metric">
                            <span>Supplied Products</span>
                            <strong><?php echo intval($supplier['total_products']); ?></strong>
                        </div>
                        <div class="metric">
                            <span>Total Orders</span>
                            <strong><?php echo intval($supplier['total_orders']); ?></strong>
                        </div>
                        <div class="metric">
                            <span>Total Spending</span>
                            <strong>₹<?php echo number_format($supplier['total_spending'] ?? 0, 2); ?></strong>
                        </div>
                    </div>

                    <div class="detail-grid">
                        <div class="detail-item full-width">
                            <label>Supplier Code</label>
                            <p><?php echo htmlspecialchars($supplier['supplier_code']); ?></p>
                        </div>
                        <div class="detail-item">
                            <label>Name</label>
                            <p><?php echo htmlspecialchars($supplier['supplier_name']); ?></p>
                        </div>
                        <div class="detail-item">
                            <label>Contact Person</label>
                            <p><?php echo htmlspecialchars($supplier['contact_person']); ?></p>
                        </div>
                        <div class="detail-item">
                            <label>Email</label>
                            <p><?php echo htmlspecialchars($supplier['email']); ?></p>
                        </div>
                        <div class="detail-item">
                            <label>Phone</label>
                            <p><?php echo htmlspecialchars($supplier['phone']); ?></p>
                        </div>
                        <div class="detail-item full-width">
                            <label>Address</label>
                            <p><?php echo htmlspecialchars($supplier['address']); ?></p>
                        </div>
                        <div class="detail-item">
                            <label>City</label>
                            <p><?php echo htmlspecialchars($supplier['city']); ?></p>
                        </div>
                        <div class="detail-item">
                            <label>State</label>
                            <p><?php echo htmlspecialchars($supplier['state']); ?></p>
                        </div>
                        <div class="detail-item">
                            <label>Created At</label>
                            <p><?php echo htmlspecialchars($supplier['created_at']); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include "../includes/footer.php"; ?>
