<?php include "../includes/header.php" ?>
<?php include "../includes/navbar.php" ?>
<?php include "../includes/sidebar.php" ?>
<?php
require_once "../config/db_conn.php";

$q = isset($_GET['q']) ? trim($_GET['q']) : '';

// Quick stats
$statsStmt = $conn->prepare("SELECT COUNT(*) AS total,
    SUM(purchase_date >= DATE_SUB(NOW(), INTERVAL 1 MONTH)) AS new_this_month,
    SUM(total_amount) AS total_amount,
    SUM(payment_status = 'Pending') AS pending_orders
    FROM purchases");
$statsStmt->execute();
$stats = $statsStmt->get_result()->fetch_assoc();

// Main query
$query = "SELECT pu.*, 
    CONCAT('PUR-', LPAD(pu.purchase_id, 4, '0')) AS purchase_code,
    s.supplier_name, s.email, 
    p.product_name 
    FROM purchases pu 
    LEFT JOIN suppliers s ON pu.supplier_id = s.supplier_id 
    LEFT JOIN products p ON pu.product_id = p.product_id";

if ($q !== "") {
    $query .= " WHERE s.supplier_name LIKE ? OR p.product_name LIKE ?";
}
$query .= " ORDER BY pu.purchase_date DESC";

$stmt = $conn->prepare($query);
if ($q !== "") {
    $like = "%{$q}%";
    $stmt->bind_param("ss", $like, $like);
}
$stmt->execute();
$result = $stmt->get_result();
?>
<div class="purchase">
    <div class="overlay"></div>
    <div class="delete-box">
        <span>Delete Purchase ?</span>
        <p>Are You Sure You Want to Delete This Purchase ?</p>
        <div class="set-border"></div>
        <div class="delete-button">
            <button class="delete-cancel" type="button">Cancel</button>
            <button class="delete-delete" type="submit" form="purchase-delete-form">Delete</button>
        </div>
    </div>
    <div class="container-page">
        <div class="pages-wrapper">
            <div class="pages-head">
                <div class="title">
                    <h1>Purchase</h1>
                    <p>Manage Your Stock Purchases from Suppliers</p>
                </div>
                <div class="action">
                    <form action="purchase.php" method="GET" class="search-bar">
                        <button type="submit"><i class="fa fa-search"></i></button>
                        <input type="search" name="q" value="<?php echo htmlspecialchars($q); ?>" placeholder="Search Purchases...">
                    </form>
                    <a href="./add_purchase.php" class="action-btn">+ Add Purchase</a>
                </div>
            </div>
            <div class="pages-stat">
                <div class="total-purchase">
                    <div class="pages-icon">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                    <div class="pages-content">
                        <p>Total Purchases</p>
                        <span><?php echo intval($stats['total'] ?? 0); ?></span>
                    </div>
                </div>
                <div class="this-month">
                    <div class="pages-icon">
                        <i class="fa-regular fa-calendar"></i>
                    </div>
                    <div class="pages-content">
                        <p>This Month</p>
                        <span><?php echo intval($stats['new_this_month'] ?? 0); ?></span>
                    </div>
                </div>
                <div class="total-amt">
                    <div class="pages-icon">
                        <i class="fa-solid fa-indian-rupee-sign"></i>
                    </div>
                    <div class="pages-content">
                        <p>Total Amount</p>
                        <span>₹<?php echo number_format($stats['total_amount'] ?? 0, 2); ?></span>
                    </div>
                </div>
                <div class="pending-order">
                    <div class="pages-icon">
                        <i class="fa-regular fa-clock"></i>
                    </div>
                    <div class="pages-content">
                        <p>Pending Orders</p>
                        <span><?php echo intval($stats['pending_orders'] ?? 0); ?></span>
                    </div>
                </div>
            </div>

            <?php
            if (isset($_GET['msg'])) {
                if ($_GET['msg'] == 'success') {
                    echo " <div class='alert data-success'>
                    <span class='data-icon'>✔</span>
                    <span>Purchase added successfully</span>
                </div>";
                } else if ($_GET['msg'] == 'deleted') {
                    echo " <div class='alert data-success'>
                    <span class='data-icon'>✔</span>
                    <span>Purchase deleted successfully</span>
                </div>";
                } else if ($_GET['msg'] == 'updated') {
                    echo " <div class='alert data-success'>
                    <span class='data-icon'>✔</span>
                    <span>Purchase updated successfully</span>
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
                <table id="tbl-purchases" data-paginate="8">
                    <thead>
                        <tr>
                            <th>Purchase ID</th>
                            <th>Supplier</th>
                            <th>Products</th>
                            <th>Quantity</th>
                            <th>Total Amount</th>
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
                                    $purchaseId = intval($row['purchase_id']);
                                    $pDate = $row['purchase_date'] ? date('d-M-Y', strtotime($row['purchase_date'])) : '';
                                    
                                    echo "<tr>
                                            <td>" . htmlspecialchars($row['purchase_code']) . "</td>
                                            <td>
                                                <div class='per-detail'>
                                                    <p class='per-name'>" . htmlspecialchars($row['supplier_name'] ?? 'Unknown') . "</p>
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
                                                <div class='pur-status'>
                                                    <span>" . htmlspecialchars($row['payment_status']) . "</span>
                                                </div>
                                            </td>
                                            <td>" . $pDate . "</td>
                                            <td>
                                                <div class='actions'>
                                                    <i class='fa-solid fa-ellipsis-vertical'></i>
                                                    <div class='action-container'>
                                                        <a class='view' href='purchase_detail.php?purchase_id={$purchaseId}'><span><i class='fa-solid fa-eye'></i> View Detail</span></a>
                                                        <a class='edit' href='edit_purchase.php?purchase_id={$purchaseId}'><span><i class='fa-solid fa-pen'></i> Edit</span></a>
                                                        <button type='button' class='delete action-delete' data-purchase-id='" . $purchaseId . "'>
                                                            <span><i class='fa-solid fa-trash-can'></i> Delete</span>
                                                        </button>
                                                    </div>
                                                </div>
                                            </td>
                                          </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='8'>No purchases found.</td></tr>";
                            }
                        } catch (mysqli_sql_exception $e) {
                            error_log("purchase.php - Database Error: " . $e->getMessage());
                            echo "<tr><td colspan='8'>An error occurred.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
                <div class="pagination-bar" id="pg-purchases" data-for="tbl-purchases"></div>
            </div>
        </div>
    </div>
    </div>
    <form id="purchase-delete-form" action="../config/delete.php" method="POST" style="display:none;">
        <input type="hidden" name="action" value="delete_purchase">
        <input type="hidden" name="purchase_id" id="delete-purchase-id">
    </form>
</div>
<?php include "../includes/footer.php" ?>
