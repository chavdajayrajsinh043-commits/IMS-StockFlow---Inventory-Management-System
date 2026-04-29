<?php include "../includes/header.php" ?>
<?php include "../includes/navbar.php" ?>
<?php include "../includes/sidebar.php" ?>
<?php
require_once "../config/db_conn.php";

$q = isset($_GET['q']) ? trim($_GET['q']) : '';

// Quick stats
$statsStmt = $conn->prepare("SELECT COUNT(*) AS total,
    SUM(DATE(sale_date) = CURDATE()) AS today_sales,
    SUM(total_amount) AS total_revenue,
    SUM(order_status = 'Cancelled') AS cancelled_orders
    FROM sales");
$statsStmt->execute();
$stats = $statsStmt->get_result()->fetch_assoc();

// Main query
$query = "SELECT s.*, 
    CONCAT('ORD-', LPAD(s.sale_id, 4, '0')) AS order_code,
    c.customer_name, c.email, 
    p.product_name 
    FROM sales s 
    LEFT JOIN customers c ON s.customer_id = c.customer_id 
    LEFT JOIN products p ON s.product_id = p.product_id";

if ($q !== "") {
    $query .= " WHERE c.customer_name LIKE ? OR p.product_name LIKE ?";
}
$query .= " ORDER BY s.sale_date DESC";

$stmt = $conn->prepare($query);
if ($q !== "") {
    $like = "%{$q}%";
    $stmt->bind_param("ss", $like, $like);
}
$stmt->execute();
$result = $stmt->get_result();
?>
<div class="sales">
    <div class="overlay"></div>
    <div class="delete-box">
        <span>Delete Sale ?</span>
        <p>Are You Sure You Want to Delete This Sale Record?</p>
        <div class="set-border"></div>
        <div class="delete-button">
            <button class="delete-cancel" type="button">Cancel</button>
            <button class="delete-delete" type="submit" form="sale-delete-form">Delete</button>
        </div>
    </div>
    <div class="container-page">
        <div class="pages-wrapper">
            <div class="pages-head">
                <div class="title">
                    <h1>Sales</h1>
                    <p>Manage Products Sales and Customers Orders</p>
                </div>
                <div class="action">
                    <form action="sales.php" method="GET" class="search-bar">
                        <button type="submit"><i class="fa fa-search"></i></button>
                        <input type="search" name="q" value="<?php echo htmlspecialchars($q); ?>" placeholder="Search Sales...">
                    </form>
                    <a href="./add_sale.php" class="action-btn">+ Add Sales</a>
                </div>
            </div>
            <div class="pages-stat">
                <div class="total-sales">
                    <div class="pages-icon">
                        <i class="fa-solid fa-cart-shopping"></i>
                    </div>
                    <div class="pages-content">
                        <p>Total Sales</p>
                        <span><?php echo intval($stats['total'] ?? 0); ?></span>
                    </div>
                </div>
                <div class="today-sales">
                    <div class="pages-icon">
                        <i class="fa-solid fa-calendar-days"></i>
                    </div>
                    <div class="pages-content">
                        <p>Today Sales</p>
                        <span><?php echo intval($stats['today_sales'] ?? 0); ?></span>
                    </div>
                </div>
                <div class="total-rev">
                    <div class="pages-icon">
                        <i class="fa-solid fa-indian-rupee-sign"></i>
                    </div>
                    <div class="pages-content">
                        <p>Total Revenue</p>
                        <span>₹<?php echo number_format($stats['total_revenue'] ?? 0, 2); ?></span>
                    </div>
                </div>
                <div class="can-order">
                    <div class="pages-icon">
                        <i class="fa-solid fa-circle-xmark"></i>
                    </div>
                    <div class="pages-content">
                        <p>Cancelled Orders</p>
                        <span><?php echo intval($stats['cancelled_orders'] ?? 0); ?></span>
                    </div>
                </div>
            </div>

            <?php
            if (isset($_GET['msg'])) {
                if ($_GET['msg'] == 'success') {
                    echo " <div class='alert data-success'>
                    <span class='data-icon'>✔</span>
                    <span>Sale added successfully</span>
                </div>";
                } else if ($_GET['msg'] == 'deleted') {
                    echo " <div class='alert data-success'>
                    <span class='data-icon'>✔</span>
                    <span>Sale deleted successfully</span>
                </div>";
                } else if ($_GET['msg'] == 'updated') {
                    echo " <div class='alert data-success'>
                    <span class='data-icon'>✔</span>
                    <span>Sale updated successfully</span>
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
                <table id="tbl-sales" data-paginate="8">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Products</th>
                            <th>Quantity</th>
                            <th>Total</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        try {
                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    $saleId = intval($row['sale_id']);
                                    $sDate = $row['sale_date'] ? date('d-M-Y', strtotime($row['sale_date'])) : '';
                                    
                                    echo "<tr>
                                            <td>" . htmlspecialchars($row['order_code']) . "</td>
                                            <td>
                                                <div class='per-detail'>
                                                    <p class='per-name'>" . htmlspecialchars($row['customer_name'] ?? 'Unknown') . "</p>
                                                    <a href='mailto:" . htmlspecialchars($row['email'] ?? '') . "'>" . htmlspecialchars($row['email'] ?? '') . "</a>
                                                </div>
                                            </td>
                                            <td>
                                                <div class='pro-detail'>
                                                    <p>" . htmlspecialchars($row['product_name'] ?? 'Unknown Product') . "</p>
                                                </div>
                                            </td>
                                            <td>" . intval($row['quantity']) . " Units</td>
                                            <td>₹" . number_format($row['total_amount'] ?? 0, 2) . "</td>
                                            <td>
                                                <div class='pay-status'><span>" . htmlspecialchars($row['payment_status']) . "</span></div>
                                            </td>
                                            <td>
                                                <div class='pur-status'>
                                                    <span>" . htmlspecialchars($row['order_status']) . "</span>
                                                </div>
                                            </td>
                                            <td>" . $sDate . "</td>
                                            <td>
                                                <div class='actions'>
                                                    <i class='fa-solid fa-ellipsis-vertical'></i>
                                                    <div class='action-container'>
                                                        <a class='view' href='sale_detail.php?sale_id={$saleId}'><span><i class='fa-solid fa-eye'></i> View Detail</span></a>
                                                        <a class='edit' href='edit_sale.php?sale_id={$saleId}'><span><i class='fa-solid fa-pen'></i> Edit</span></a>
                                                        <button type='button' class='delete action-delete' data-sale-id='" . $saleId . "'>
                                                            <span><i class='fa-solid fa-trash-can'></i> Delete</span>
                                                        </button>
                                                    </div>
                                                </div>
                                            </td>
                                          </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='9'>No sales found.</td></tr>";
                            }
                        } catch (mysqli_sql_exception $e) {
                            error_log("sales.php - Database Error: " . $e->getMessage());
                            echo "<tr><td colspan='9'>An error occurred.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
                <div class="pagination-bar" id="pg-sales" data-for="tbl-sales"></div>
            </div>
        </div>
    </div>
    </div>
    <form id="sale-delete-form" action="../config/delete.php" method="POST" style="display:none;">
        <input type="hidden" name="action" value="delete_sale">
        <input type="hidden" name="sale_id" id="delete-sale-id">
    </form>
</div>
<?php include "../includes/footer.php" ?>
