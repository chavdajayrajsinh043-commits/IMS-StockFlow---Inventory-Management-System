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

$stmt = $conn->prepare("SELECT * FROM purchases WHERE purchase_id = ?");
$stmt->bind_param("i", $purchase_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    header('Location: purchase.php?msg=error');
    exit();
}

$purchase = $result->fetch_assoc();

// Fetch suppliers
$suppliers = $conn->query("SELECT supplier_id, supplier_name FROM suppliers ORDER BY supplier_name");
// Fetch products
$products = $conn->query("SELECT product_id, product_name, purchase_price FROM products ORDER BY product_name");
?>
<div class="product">
    <div class="container-page">
        <div class="pages-wrapper">
            <div class="pages-head">
                <div class="title">
                    <h1>Edit Purchase</h1>
                    <p>Update purchase details.</p>
                </div>
                <div class="action">
                    <a href="purchase.php" class="action-btn">Back to Purchases</a>
                </div>
            </div>
            <?php if (isset($_GET['msg']) && $_GET['msg'] === 'updated') : ?>
                <div class="alert data-success">
                    <span class="data-icon">✔</span>
                    <span>Purchase updated successfully.</span>
                </div>
            <?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'error') : ?>
                <div class="alert info">
                    <span class="data-icon"><i class="fa-solid fa-exclamation"></i></span>
                    <span>Unable to update purchase. Try again.</span>
                </div>
            <?php endif; ?>
            <div class="pages-table">
                <div class="edit-card">
                    <div class="edit-card-header">
                        <div>
                            <span class="code-badge">PUR-<?php echo str_pad($purchase['purchase_id'], 4, '0', STR_PAD_LEFT); ?></span>
                            <h2>Edit Purchase Record</h2>
                            <p class="subtext">Update supplier, product, quantity or payment status.</p>
                        </div>
                    </div>

                    <div class="form-note">Fields marked with <span class="star">*</span> are required. Note: Updating quantity will recalculate the total amount but will NOT auto-update product stock levels in this basic version.</div>

                    <form action="../config/update.php" method="POST">
                        <input type="hidden" name="action" value="update_purchase">
                        <input type="hidden" name="purchase_id" value="<?php echo intval($purchase['purchase_id']); ?>">
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="supplier">Supplier <span class="star">*</span></label>
                                <select id="supplier" name="supplier_id" required>
                                    <option value="">Select Supplier</option>
                                    <?php while ($s = $suppliers->fetch_assoc()): ?>
                                        <option value="<?php echo $s['supplier_id']; ?>" <?php echo $s['supplier_id'] == $purchase['supplier_id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($s['supplier_name']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="product">Product <span class="star">*</span></label>
                                <select id="product" name="product_id" required>
                                    <option value="">Select Product</option>
                                    <?php while ($p = $products->fetch_assoc()): ?>
                                        <option value="<?php echo $p['product_id']; ?>" data-price="<?php echo $p['purchase_price']; ?>" <?php echo $p['product_id'] == $purchase['product_id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($p['product_name']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="quantity">Quantity <span class="star">*</span></label>
                                <input type="number" id="quantity" name="quantity" value="<?php echo intval($purchase['quantity']); ?>" required min="1">
                            </div>
                            <div class="form-group">
                                <label for="pdate">Purchase Date <span class="star">*</span></label>
                                <input type="date" id="pdate" name="purchase_date" value="<?php echo htmlspecialchars($purchase['purchase_date']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="stat">Payment Status <span class="star">*</span></label>
                                <select name="payment_status" id="stat" required>
                                    <option value="Completed" <?php echo $purchase['payment_status'] == 'Completed' ? 'selected' : ''; ?>>Completed</option>
                                    <option value="Pending" <?php echo $purchase['payment_status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="Cancelled" <?php echo $purchase['payment_status'] == 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-actions">
                            <a href="purchase.php" class="btnreset">Cancel</a>
                            <button type="submit" class="action-btn">Update Purchase</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include "../includes/footer.php"; ?>
