<?php 
include "../includes/header.php"; 
require_once "../config/db_conn.php";

$suppliers = $conn->query("SELECT supplier_id, supplier_name FROM suppliers ORDER BY supplier_name");
$products = $conn->query("SELECT product_id, product_name FROM products ORDER BY product_name");
?>
<div class="add-purchase">
    <div class="add-container">
        <div class="add-box">
            <div class="forms-head">
                <h1>Add Purchase</h1>
            </div>
            <div class="set-border"></div>

            <form action="../config/insert.php" method="POST">
                <div class="form-container">
                    <input type="hidden" name="file" value="add_purchase">
                    <div class="form-input">
                       <label for="supp">Supplier<span class="star">*</span></label>
                        <select name="supplier" id="supp" required>
                            <option value="">Select Supplier</option>
                            <?php while ($s = $suppliers->fetch_assoc()): ?>
                                <option value="<?php echo $s['supplier_id']; ?>"><?php echo htmlspecialchars($s['supplier_name']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                      <div class="form-input">
                        <label for="pdate">Purchase Date<span class="star">*</span></label>
                        <input type="date" name="pdate" id="pdate" required>
                    </div>
                        <div class="form-input">
                        <label for="stat">Payment Status<span class="star">*</span></label>
                        <select name="payment_status" id="stat" required>
                            <option value="">Select Payment Status</option>
                            <option value="Completed">Completed</option>
                            <option value="Pending">Pending</option>
                            <option value="Cancelled">Cancelled</option>
                        </select>
                    </div>
                     <div class="form-input">
                        <label for="pro">Product Name<span class="star">*</span></label>
                        <select name="product" id="pro" required>
                            <option value="">Select Product</option>
                            <?php while ($p = $products->fetch_assoc()): ?>
                                <option value="<?php echo $p['product_id']; ?>"><?php echo htmlspecialchars($p['product_name']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                  
                    <div class="form-input">
                        <label for="quantity">Quantity<span class="star">*</span></label>
                        <input type="number" name="quantity" id="quantity" placeholder="Enter Quantity" required>
                    </div>
                    
                <div class="set-border"></div>
                <div class="set-button">
                    <button type="submit" class="btnsave">Save</button>
                    <button type="reset" class="btnreset">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="../assets/js/script.js"></script>
</body>

</html>
