<?php
include "../includes/header.php";
include "../includes/navbar.php";
include "../includes/sidebar.php";
require_once "../config/db_conn.php";

$product_id = isset($_GET['product_id']) ? intval($_GET['product_id']) : 0;
if ($product_id <= 0) {
    header('Location: product.php?msg=error');
    exit();
}

$stmt = $conn->prepare("SELECT product_id,
    CONCAT('PRO-', LPAD(product_id, 4, '0')) AS product_code,
    product_name,
    brand,
    category,
    unit_type,
    purchase_price,
    sale_price,
    supplier_name,
    stock_quantity,
    created_at,
    updated_at
    FROM products
    WHERE product_id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    header('Location: product.php?msg=error');
    exit();
}

$product = $result->fetch_assoc();
$status = $product['stock_quantity'] > 10 ? 'In Stock' : ($product['stock_quantity'] > 0 ? 'Low Stock' : 'Out of Stock');
$statusClass = $product['stock_quantity'] > 10 ? 'in-stock' : ($product['stock_quantity'] > 0 ? 'low-stock' : 'out-stock');
?>
<div class="product">
    <div class="container-page">
        <div class="pages-wrapper">
            <div class="pages-head">
                <div class="title">
                    <h1>Product Detail</h1>
                    <p>View the full inventory record for this product.</p>
                </div>
                <div class="action">
                    <a href="product.php" class="action-btn">Back to Products</a>
                    <a href="edit_product.php?product_id=<?php echo $product['product_id']; ?>" class="action-btn">Edit Product</a>
                </div>
            </div>
            <div class="pages-table">
                <div class="product-detail-card">
                    <div class="detail-header">
                        <div>
                            <span class="code-badge"><?php echo htmlspecialchars($product['product_code']); ?></span>
                            <h2><?php echo htmlspecialchars($product['product_name']); ?></h2>
                            <p class="subtext">A complete view of pricing, supplier information, and current stock status.</p>
                            <div class="detail-tags">
                                <span class="tag"><?php echo htmlspecialchars($product['brand']); ?></span>
                                <span class="tag"><?php echo htmlspecialchars($product['category']); ?></span>
                                <span class="tag"><?php echo htmlspecialchars($product['unit_type']); ?></span>
                            </div>
                        </div>
                        <div class="detail-status <?php echo $statusClass; ?>"><?php echo $status; ?></div>
                    </div>

                    <div class="detail-metrics">
                        <div class="metric">
                            <span>Purchase Price</span>
                            <strong>₹<?php echo number_format($product['purchase_price'], 2); ?></strong>
                        </div>
                        <div class="metric">
                            <span>Sale Price</span>
                            <strong>₹<?php echo number_format($product['sale_price'], 2); ?></strong>
                        </div>
                        <div class="metric">
                            <span>Stock Quantity</span>
                            <strong><?php echo intval($product['stock_quantity']); ?></strong>
                        </div>
                        <div class="metric">
                            <span>Supplier</span>
                            <strong><?php echo htmlspecialchars($product['supplier_name']); ?></strong>
                        </div>
                    </div>

                    <div class="detail-grid">
                        <div class="detail-item full-width">
                            <label>Product Code</label>
                            <p><?php echo htmlspecialchars($product['product_code']); ?></p>
                        </div>
                        <div class="detail-item">
                            <label>Name</label>
                            <p><?php echo htmlspecialchars($product['product_name']); ?></p>
                        </div>
                        <div class="detail-item">
                            <label>Brand</label>
                            <p><?php echo htmlspecialchars($product['brand']); ?></p>
                        </div>
                        <div class="detail-item">
                            <label>Category</label>
                            <p><?php echo htmlspecialchars($product['category']); ?></p>
                        </div>
                        <div class="detail-item">
                            <label>Unit Type</label>
                            <p><?php echo htmlspecialchars($product['unit_type']); ?></p>
                        </div>
                        <div class="detail-item">
                            <label>Created At</label>
                            <p><?php echo htmlspecialchars($product['created_at']); ?></p>
                        </div>
                        <div class="detail-item">
                            <label>Last Updated</label>
                            <p><?php echo htmlspecialchars($product['updated_at'] ?: $product['created_at']); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include "../includes/footer.php"; ?>
