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

$stmt = $conn->prepare("SELECT * FROM suppliers WHERE supplier_id = ?");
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
                    <h1>Edit Supplier</h1>
                    <p>Update supplier details.</p>
                </div>
                <div class="action">
                    <a href="supplier.php" class="action-btn">Back to Suppliers</a>
                </div>
            </div>
            <?php if (isset($_GET['msg']) && $_GET['msg'] === 'updated') : ?>
                <div class="alert data-success">
                    <span class="data-icon">✔</span>
                    <span>Supplier updated successfully.</span>
                </div>
            <?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'error') : ?>
                <div class="alert info">
                    <span class="data-icon"><i class="fa-solid fa-exclamation"></i></span>
                    <span>Unable to update supplier. Try again.</span>
                </div>
            <?php endif; ?>
            <div class="pages-table">
                <div class="edit-card">
                    <div class="edit-card-header">
                        <div>
                            <span class="code-badge"><?php echo htmlspecialchars($supplier['supplier_id'] ? 'SUP-' . str_pad($supplier['supplier_id'], 4, '0', STR_PAD_LEFT) : 'SUP-0000'); ?></span>
                            <h2>Edit <?php echo htmlspecialchars($supplier['supplier_name']); ?></h2>
                            <p class="subtext">Refine the supplier details in a clean, modern edit form.</p>
                        </div>
                    </div>

                    <div class="form-note">Fields marked with <span class="star">*</span> are required for the supplier to save successfully.</div>

                    <form action="../config/update.php" method="POST">
                        <input type="hidden" name="action" value="update_supplier">
                        <input type="hidden" name="supplier_id" value="<?php echo intval($supplier['supplier_id']); ?>">
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="sname">Supplier Name <span class="star">*</span></label>
                                <input type="text" id="sname" name="sname" value="<?php echo htmlspecialchars($supplier['supplier_name']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email <span class="star">*</span></label>
                                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($supplier['email']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="phone">Phone <span class="star">*</span></label>
                                <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($supplier['phone']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="cont_person">Contact Person <span class="star">*</span></label>
                                <input type="text" id="cont_person" name="cont_person" value="<?php echo htmlspecialchars($supplier['contact_person']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="city">City <span class="star">*</span></label>
                                <input type="text" id="city" name="city" value="<?php echo htmlspecialchars($supplier['city']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="state">State <span class="star">*</span></label>
                                <input type="text" id="state" name="state" value="<?php echo htmlspecialchars($supplier['state']); ?>" required>
                            </div>
                            <div class="form-group full-width">
                                <label for="address">Address <span class="star">*</span></label>
                                <textarea id="address" name="address" required><?php echo htmlspecialchars($supplier['address']); ?></textarea>
                            </div>
                        </div>

                        <div class="form-actions">
                            <a href="supplier.php" class="btnreset">Cancel</a>
                            <button type="submit" class="action-btn">Update Supplier</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include "../includes/footer.php"; ?>
