<?php 
include "../includes/header.php"; 
require_once "../config/db_conn.php";

$customers = $conn->query("SELECT customer_id, customer_name FROM customers ORDER BY customer_name");
$products = $conn->query("SELECT product_id, product_name FROM products ORDER BY product_name");
?>
<div class="add-sale">
    <div class="add-container">
        <div class="add-box">
            <div class="forms-head">
                <h1>Add Sale</h1>
            </div>
            <div class="set-border"></div>
            <?php
            if (isset($_GET['msg']) && $_GET['msg'] == 'out_of_stock') {
                echo "<div class='alert info'>
                    <span class='data-icon'><i class='fa-solid fa-exclamation'></i></span>
                    <span>Insufficient Stock! Please check inventory.</span>
                </div>";
            }
            ?>

            <form action="../config/insert.php" method="POST">
                <div class="form-container">
                    <input type="hidden" name="file" value="add_sale">
                    <div class="form-input">
                       <label for="customer">Customer<span class="star">*</span></label>
                        <select name="customer" id="customer" required>
                            <option value="">Select Customer</option>
                            <?php while ($c = $customers->fetch_assoc()): ?>
                                <option value="<?php echo $c['customer_id']; ?>"><?php echo htmlspecialchars($c['customer_name']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                      <div class="form-input">
                        <label for="sdate">Sale Date<span class="star">*</span></label>
                        <input type="date" name="sdate" id="sdate" required>
                    </div>
                        <div class="form-input">
                        <label for="stat">Payment Status<span class="star">*</span></label>
                        <select name="payment_status" id="stat" required>
                            <option value="">Select Payment Status</option>
                            <option value="Paid">Paid</option>
                            <option value="Unpaid">Unpaid</option>
                            <option value="Refunded">Refunded</option>
                        </select>
                    </div>
                    <div class="form-input">
                        <label for="ostat">Order Status<span class="star">*</span></label>
                        <select name="order_status" id="ostat" required>
                            <option value="">Select Order Status</option>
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
