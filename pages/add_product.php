<?php 
include "../includes/header.php";
require_once "../config/db_conn.php";

$suppliers = [];
try {
    $supplierStmt = $conn->prepare("SELECT supplier_name FROM suppliers ORDER BY supplier_name ASC");
    $supplierStmt->execute();
    $supplierResult = $supplierStmt->get_result();

    while ($supplierResult && $supplierRow = $supplierResult->fetch_assoc()) {
        $suppliers[] = $supplierRow['supplier_name'];
    }
} catch (mysqli_sql_exception $e) {
    error_log("add_product.php - Supplier Query Error: " . $e->getMessage());
}
?>
<div class="add-p">
    <div class="add-container">
        <div class="add-box">
            <div class="forms-head">
                <h1>Add Product</h1>
            </div>
            <div class="set-border"></div>

            <?php
            if (isset($_GET['msg']) && $_GET['msg'] == 'error') {
                echo "<div class='alert info'>
                    <span class='data-icon'><i class='fa-solid fa-exclamation'></i></span>
                    <span>Something Went Wrong! Please Try Again!</span>
                </div>";
            } elseif (isset($_GET['msg']) && $_GET['msg'] == 'success') {
                echo "<div class='alert data-success'>
                    <span class='data-icon'><i class='fa-solid fa-check'></i></span>
                    <span>Product saved successfully.</span>
                </div>";
            }
            ?>

            <form action="../config/insert.php" method="POST">
                <div class="form-container">
                    <input type="hidden" name="file" value="add_product">
                    <div class="form-input">
                        <label for="pname">Product Name<span class="star">*</span></label>
                        <input type="text" name="pname" id="pname" placeholder="Enter Product Name" required>
                    </div>
                    <div class="form-input">
                        <label for="category">Category<span class="star">*</span></label>
                        <select name="category" id="category" required>
                            <option value="">Select Category</option>
                            <option value="Electronics">Electronics</option>
                            <option value="Clothing">Clothing</option>
                            <option value="Furniture">Furniture</option>
                        </select>
                    </div>
                    <div class="form-input">
                        <label for="unit">Unit<span class="star">*</span></label>
                        <select name="unit" id="unit" required>
                            <option value="">Select Unit(e.g. Pcs, Kg, Litter)</option>
                            <option value="pcs">Pcs</option>
                            <option value="Kg">Kg</option>
                            <option value="Litter">Litter</option>
                        </select>
                    </div>
                    <div class="form-input">
                        <label for="brand">Brand</label>
                        <input type="text" name="brand" id="brand" placeholder="Enter Brand Name">
                    </div>
                    <div class="form-input">
                        <label for="pprice">Purchase Price (₹)<span class="star">*</span></label>
                        <input type="text" name="pprice" id="pprice" placeholder="0.00" required>
                    </div>
                    <div class="form-input">
                        <label for="sprice">Selling Price (₹)<span class="star">*</span></label>
                        <input type="text" name="sprice" id="sprice" placeholder="0.00" required>
                    </div>
                    <div class="form-input">
                        <label for="supp">Supplier<span class="star">*</span></label>
                        <select name="supplier" id="supp" required>
                            <option value="">Select Supplier</option>
                            <?php
                            if (!empty($suppliers)) {
                                foreach ($suppliers as $supplierName) {
                                    echo '<option value="' . htmlspecialchars($supplierName) . '">' . htmlspecialchars($supplierName) . '</option>';
                                }
                            } else {
                                echo '<option value="supplier1">Supplier 1</option>';
                                echo '<option value="supplier2">Supplier 2</option>';
                                echo '<option value="supplier3">Supplier 3</option>';
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-input">
                        <label for="stock_qty">Initial Stock<span class="star">*</span></label>
                        <input type="number" name="stock_qty" id="stock_qty" placeholder="0" min="0" value="0" required>
                    </div>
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
