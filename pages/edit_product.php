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

$productStmt = $conn->prepare("SELECT product_id, product_name, brand, category, unit_type, purchase_price, sale_price, supplier_name, stock_quantity FROM products WHERE product_id = ?");
$productStmt->bind_param("i", $product_id);
$productStmt->execute();
$productResult = $productStmt->get_result();

if ($productResult->num_rows !== 1) {
    header('Location: product.php?msg=error');
    exit();
}

$product = $productResult->fetch_assoc();
$status = $product['stock_quantity'] > 10 ? 'In Stock' : ($product['stock_quantity'] > 0 ? 'Low Stock' : 'Out of Stock');
$statusClass = $product['stock_quantity'] > 10 ? 'in-stock' : ($product['stock_quantity'] > 0 ? 'low-stock' : 'out-stock');

$supplierStmt = $conn->prepare("SELECT supplier_name FROM suppliers ORDER BY supplier_name ASC");
$supplierStmt->execute();
$supplierResult = $supplierStmt->get_result();
?>
<div class="product">
    <div class="container-page">
        <div class="pages-wrapper">
            <div class="pages-head">
                <div class="title">
                    <h1>Edit Product</h1>
                    <p>Update product details in your inventory.</p>
                </div>
                <div class="action">
                    <a href="product.php" class="action-btn">Back to Products</a>
                </div>
            </div>
            <?php if (isset($_GET['msg']) && $_GET['msg'] === 'updated') : ?>
                <div class="alert data-success">
                    <span class="data-icon">✔</span>
                    <span>Product updated successfully.</span>
                </div>
            <?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'error') : ?>
                <div class="alert info">
                    <span class="data-icon"><i class="fa-solid fa-exclamation"></i></span>
                    <span>Unable to update product. Try again.</span>
                </div>
            <?php endif; ?>
            <div class="pages-table">
                <div class="edit-card">
                    <div class="edit-card-header">
                        <div>
                            <span class="code-badge"><?php echo htmlspecialchars($product['product_id'] ? 'PRO-' . str_pad($product['product_id'], 4, '0', STR_PAD_LEFT) : 'PRO-0000'); ?></span>
                            <h2>Edit <?php echo htmlspecialchars($product['product_name']); ?></h2>
                            <p class="subtext">Refine the product details, pricing, and stock information in a clean, modern edit form.</p>
                        </div>
                        <div class="detail-status <?php echo $statusClass; ?>"><?php echo $status; ?></div>
                    </div>

                    <div class="form-note">Fields marked with <span class="star">*</span> are required for the product to save successfully.</div>

                    <form action="../config/update.php" method="POST">
                        <input type="hidden" name="action" value="update_product">
                        <input type="hidden" name="product_id" value="<?php echo intval($product['product_id']); ?>">
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="pname">Product Name <span class="star">*</span></label>
                                <input type="text" id="pname" name="pname" value="<?php echo htmlspecialchars($product['product_name']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="brand">Brand</label>
                                <input type="text" id="brand" name="brand" value="<?php echo htmlspecialchars($product['brand']); ?>">
                            </div>
                            <div class="form-group">
                                <label for="category">Category <span class="star">*</span></label>
                                <input type="text" id="category" name="category" value="<?php echo htmlspecialchars($product['category']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="unit">Unit Type <span class="star">*</span></label>
                                <input type="text" id="unit" name="unit" value="<?php echo htmlspecialchars($product['unit_type']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="pprice">Purchase Price (₹) <span class="star">*</span></label>
                                <input type="number" step="0.01" id="pprice" name="pprice" value="<?php echo htmlspecialchars($product['purchase_price']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="sprice">Sale Price (₹) <span class="star">*</span></label>
                                <input type="number" step="0.01" id="sprice" name="sprice" value="<?php echo htmlspecialchars($product['sale_price']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="stock_quantity">Stock Quantity <span class="star">*</span></label>
                                <input type="number" id="stock_quantity" name="stock_quantity" value="<?php echo intval($product['stock_quantity']); ?>" required>
                            </div>
                            <div class="form-group full-width">
                                <label for="supplier">Supplier <span class="star">*</span></label>
                                <select id="supplier" name="supplier" required>
                                    <option value="">Select Supplier</option>
                                    <?php while ($supplier = $supplierResult->fetch_assoc()) : ?>
                                        <option value="<?php echo htmlspecialchars($supplier['supplier_name']); ?>" <?php echo $supplier['supplier_name'] === $product['supplier_name'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($supplier['supplier_name']); ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-actions">
                            <a href="product.php" class="btnreset">Cancel</a>
                            <button type="submit" class="action-btn">Update Product</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include "../includes/footer.php"; ?>
