<?php include "../includes/header.php" ?>
<?php include "../includes/navbar.php" ?>
<?php include "../includes/sidebar.php" ?>
<?php
require_once "../config/db_conn.php";

$q = isset($_GET['q']) ? trim($_GET['q']) : '';

$statsStmt = $conn->prepare("SELECT COUNT(*) AS total,
    SUM(stock_quantity > 10) AS in_stock,
    SUM(stock_quantity BETWEEN 1 AND 10) AS low_stock,
    SUM(stock_quantity = 0) AS out_stock
    FROM products");
$statsStmt->execute();
$statsResult = $statsStmt->get_result();
$stats = $statsResult->fetch_assoc();

$query = "SELECT product_id, CONCAT('PRO-', LPAD(product_id, 4, '0')) AS product_code, product_name, category, sale_price, stock_quantity FROM products";
if ($q !== "") {
    $query .= " WHERE product_name LIKE ? OR brand LIKE ? OR category LIKE ?";
}
$query .= " ORDER BY created_at DESC";
$stmt = $conn->prepare($query);
if ($q !== "") {
    $like = "%{$q}%";
    $stmt->bind_param("sss", $like, $like, $like);
}
$stmt->execute();
$result = $stmt->get_result();
?>
<div class="product">
    <div class="overlay"></div>
    <div class="delete-box">
        <span>Delete Product ?</span>
        <p>Are You Sure You Want to Delete This Product ?</p>
        <div class="set-border"></div>
        <div class="delete-button">
            <button class="delete-cancel" type="button">Cancel</button>
            <button class="delete-delete" type="submit" form="product-delete-form">Delete</button>
        </div>
    </div>
    <div class="container-page">
        <div class="pages-wrapper">
            <div class="pages-head">
                <div class="title">
                    <h1>Products</h1>
                    <p>Manage Your Inventory Items</p>
                </div>
                <div class="action">
                    <form action="product.php" class="search-bar" method="GET">
                        <button type="submit"><i class="fa fa-search"></i></button>
                        <input type="search" name="q" value="<?php echo htmlspecialchars($q); ?>" placeholder="Search Products...">
                    </form>
                    <a href="./add_product.php" class="action-btn">+ Add Product</a>
                </div>
            </div>
            <div class="pages-stat">
                <div class="total-product">
                    <div class="pages-icon">
                        <i class="fa-solid fa-box"></i>
                    </div>
                    <div class="pages-content">
                        <p>Total Products</p>
                        <span><?php echo intval($stats['total'] ?? 0); ?></span>
                    </div>
                </div>
                <div class="in-stock">
                    <div class="pages-icon">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <div class="pages-content">
                        <p>In Stocks</p>
                        <span><?php echo intval($stats['in_stock'] ?? 0); ?></span>
                    </div>
                </div>
                <div class="low-stock">
                    <div class="pages-icon">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>
                    <div class="pages-content">
                        <p>Low Stocks</p>
                        <span><?php echo intval($stats['low_stock'] ?? 0); ?></span>
                    </div>
                </div>
                <div class="out-stock">
                    <div class="pages-icon">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>
                    <div class="pages-content">
                        <p>Out of Stocks</p>
                        <span><?php echo intval($stats['out_stock'] ?? 0); ?></span>
                    </div>
                </div>
            </div>
            <?php
            if (isset($_GET['msg'])) {
                if ($_GET['msg'] == 'success') {
                    echo " <div class='alert data-success'>
                    <span class='data-icon'>✔</span>
                    <span>Product added successfully</span>
                </div>";
                } else if ($_GET['msg'] == 'deleted') {
                    echo " <div class='alert data-success'>
                    <span class='data-icon'>✔</span>
                    <span>Product deleted successfully</span>
                </div>";
                } else if ($_GET['msg'] == 'error') {
                    echo "<div class='alert info'>
                    <span class='data-icon'><i class='fa-solid fa-exclamation'></i></span>
                    <span>Something Went Wrong!</span>
                </div>";
                }
            }
            ?>

            <div class="pages-table">
                <table id="tbl-products" data-paginate="8">
                    <thead>
                        <tr>
                            <th>Product Code</th>
                            <th>Product</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        try {
                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    $status = $row['stock_quantity'] > 10 ? 'In Stock' : ($row['stock_quantity'] > 0 ? 'Low Stock' : 'Out of Stock');
                                    $productId = intval($row['product_id']);
                                    echo "<tr>
                                             <td>" . htmlspecialchars($row['product_code']) . "</td>
                                             <td>" . htmlspecialchars($row['product_name']) . "</td>
                                             <td><div class='category-color'><span>" . htmlspecialchars($row['category']) . "</span></div></td>
                                             <td>₹" . number_format($row['sale_price'], 2) . "</td>
                                             <td>" . intval($row['stock_quantity']) . "</td>
                                             <td>
                                                 <div class='stock-color'>
                                                     <span>" . $status . "</span>
                                                 </div>
                                             </td>
                                             <td>
                                                 <div class='actions'>
                                                     <i class='fa-solid fa-ellipsis-vertical'></i>
                                                     <div class='action-container'>
                                                         <a class='view' href='product_detail.php?product_id={$productId}'><span><i class='fa-solid fa-eye'></i> View Detail</span></a>
                                                         <a class='edit' href='edit_product.php?product_id={$productId}'><span><i class='fa-solid fa-pen'></i> Edit</span></a>
                                                         <button type='button' class='delete action-delete' data-product-id='" . $productId . "'>
                                                             <span><i class='fa-solid fa-trash-can'></i> Delete</span>
                                                         </button>
                                                     </div>
                                                 </div>
                                             </td>
                                             </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='7'>No products found.</td></tr>";
                            }
                        } catch (mysqli_sql_exception $e) {
                            error_log("product.php - Database Error: " . $e->getMessage());
                            header("Location: ./product.php?msg=error");
                            exit();
                        }
                        ?>
                    </tbody>
                </table>
                <div class="pagination-bar" id="pg-products" data-for="tbl-products"></div>
            </div>
        </div>
    </div>    <form id="product-delete-form" action="../config/delete.php" method="POST" style="display:none;">
        <input type="hidden" name="action" value="delete_product">
        <input type="hidden" name="product_id" id="delete-product-id">
    </form></div>
<?php include "../includes/footer.php" ?>
