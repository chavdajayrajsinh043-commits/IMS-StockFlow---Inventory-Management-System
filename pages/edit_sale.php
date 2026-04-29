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

$stmt = $conn->prepare("SELECT * FROM sales WHERE sale_id = ?");
$stmt->bind_param("i", $sale_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    header('Location: sales.php?msg=error');
    exit();
}

$sale = $result->fetch_assoc();

// Fetch customers
$customers = $conn->query("SELECT customer_id, customer_name FROM customers ORDER BY customer_name");
// Fetch products
$products = $conn->query("SELECT product_id, product_name, sale_price FROM products ORDER BY product_name");
?>
<div class="product">
    <div class="container-page">
        <div class="pages-wrapper">
            <div class="pages-head">
                <div class="title">
                    <h1>Edit Sale</h1>
                    <p>Update sales details.</p>
                </div>
                <div class="action">
                    <a href="sales.php" class="action-btn">Back to Sales</a>
                </div>
            </div>
            <?php if (isset($_GET['msg']) && $_GET['msg'] === 'updated') : ?>
                <div class="alert data-success">
                    <span class="data-icon">✔</span>
                    <span>Sale updated successfully.</span>
                </div>
            <?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'error') : ?>
                <div class="alert info">
                    <span class="data-icon"><i class="fa-solid fa-exclamation"></i></span>
                    <span>Unable to update sale. Try again.</span>
                </div>
            <?php endif; ?>
            <div class="pages-table">
                <div class="edit-card">
                    <div class="edit-card-header">
                        <div>
                            <span class="code-badge">ORD-<?php echo str_pad($sale['sale_id'], 4, '0', STR_PAD_LEFT); ?></span>
                            <h2>Edit Sale Record</h2>
                            <p class="subtext">Update customer, product, quantity or payment status.</p>
                        </div>
                    </div>

                    <div class="form-note">Fields marked with <span class="star">*</span> are required. Note: Updating quantity will recalculate the total amount but will NOT auto-update product stock levels in this basic version.</div>

                    <form action="../config/update.php" method="POST">
                        <input type="hidden" name="action" value="update_sale">
                        <input type="hidden" name="sale_id" value="<?php echo intval($sale['sale_id']); ?>">
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="customer">Customer <span class="star">*</span></label>
                                <select id="customer" name="customer_id" required>
                                    <option value="">Select Customer</option>
                                    <?php while ($c = $customers->fetch_assoc()): ?>
                                        <option value="<?php echo $c['customer_id']; ?>" <?php echo $c['customer_id'] == $sale['customer_id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($c['customer_name']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="product">Product <span class="star">*</span></label>
                                <select id="product" name="product_id" required>
                                    <option value="">Select Product</option>
                                    <?php while ($p = $products->fetch_assoc()): ?>
                                        <option value="<?php echo $p['product_id']; ?>" data-price="<?php echo $p['sale_price']; ?>" <?php echo $p['product_id'] == $sale['product_id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($p['product_name']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="quantity">Quantity <span class="star">*</span></label>
                                <input type="number" id="quantity" name="quantity" value="<?php echo intval($sale['quantity']); ?>" required min="1">
                            </div>
                            <div class="form-group">
                                <label for="sdate">Sale Date <span class="star">*</span></label>
                                <input type="date" id="sdate" name="sale_date" value="<?php echo htmlspecialchars($sale['sale_date']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="stat">Payment Status <span class="star">*</span></label>
                                <select name="payment_status" id="stat" required>
                                    <option value="Paid" <?php echo $sale['payment_status'] == 'Paid' ? 'selected' : ''; ?>>Paid</option>
                                    <option value="Unpaid" <?php echo $sale['payment_status'] == 'Unpaid' ? 'selected' : ''; ?>>Unpaid</option>
                                    <option value="Refunded" <?php echo $sale['payment_status'] == 'Refunded' ? 'selected' : ''; ?>>Refunded</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="ostat">Order Status <span class="star">*</span></label>
                                <select name="order_status" id="ostat" required>
                                    <option value="Completed" <?php echo $sale['order_status'] == 'Completed' ? 'selected' : ''; ?>>Completed</option>
                                    <option value="Pending" <?php echo $sale['order_status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="Cancelled" <?php echo $sale['order_status'] == 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-actions">
                            <a href="sales.php" class="btnreset">Cancel</a>
                            <button type="submit" class="action-btn">Update Sale</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include "../includes/footer.php"; ?>
