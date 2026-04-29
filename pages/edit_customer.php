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

$stmt = $conn->prepare("SELECT * FROM customers WHERE customer_id = ?");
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
                    <h1>Edit Customer</h1>
                    <p>Update customer details.</p>
                </div>
                <div class="action">
                    <a href="customer.php" class="action-btn">Back to Customers</a>
                </div>
            </div>
            <?php if (isset($_GET['msg']) && $_GET['msg'] === 'updated') : ?>
                <div class="alert data-success">
                    <span class="data-icon">✔</span>
                    <span>Customer updated successfully.</span>
                </div>
            <?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'error') : ?>
                <div class="alert info">
                    <span class="data-icon"><i class="fa-solid fa-exclamation"></i></span>
                    <span>Unable to update customer. Try again.</span>
                </div>
            <?php endif; ?>
            <div class="pages-table">
                <div class="edit-card">
                    <div class="edit-card-header">
                        <div>
                            <span class="code-badge"><?php echo htmlspecialchars($customer['customer_id'] ? 'CUS-' . str_pad($customer['customer_id'], 4, '0', STR_PAD_LEFT) : 'CUS-0000'); ?></span>
                            <h2>Edit <?php echo htmlspecialchars($customer['customer_name']); ?></h2>
                            <p class="subtext">Refine the customer details in a clean, modern edit form.</p>
                        </div>
                    </div>

                    <div class="form-note">Fields marked with <span class="star">*</span> are required for the customer to save successfully.</div>

                    <form action="../config/update.php" method="POST">
                        <input type="hidden" name="action" value="update_customer">
                        <input type="hidden" name="customer_id" value="<?php echo intval($customer['customer_id']); ?>">
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="cname">Customer Name <span class="star">*</span></label>
                                <input type="text" id="cname" name="cname" value="<?php echo htmlspecialchars($customer['customer_name']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($customer['email']); ?>">
                            </div>
                            <div class="form-group">
                                <label for="phone">Phone <span class="star">*</span></label>
                                <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($customer['phone']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="city">City <span class="star">*</span></label>
                                <input type="text" id="city" name="city" value="<?php echo htmlspecialchars($customer['city']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="state">State <span class="star">*</span></label>
                                <input type="text" id="state" name="state" value="<?php echo htmlspecialchars($customer['state']); ?>" required>
                            </div>
                            <div class="form-group full-width">
                                <label for="address">Address <span class="star">*</span></label>
                                <textarea id="address" name="address" required><?php echo htmlspecialchars($customer['address']); ?></textarea>
                            </div>
                        </div>

                        <div class="form-actions">
                            <a href="customer.php" class="btnreset">Cancel</a>
                            <button type="submit" class="action-btn">Update Customer</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include "../includes/footer.php"; ?>
