<?php include "../includes/header.php" ?>
<?php include "../includes/navbar.php" ?>
<?php include "../includes/sidebar.php" ?>
<?php
require_once "../config/db_conn.php";

$q = isset($_GET['q']) ? trim($_GET['q']) : '';

// Quick stats
$statsStmt = $conn->prepare("SELECT COUNT(*) AS total,
    SUM(created_at >= DATE_SUB(NOW(), INTERVAL 1 MONTH)) AS new_this_month
    FROM customers");
$statsStmt->execute();
$stats = $statsStmt->get_result()->fetch_assoc();

// Main query with sales stats
$query = "SELECT c.*, 
    CONCAT('CUS-', LPAD(c.customer_id, 4, '0')) AS customer_code,
    COUNT(s.sale_id) AS total_orders, 
    SUM(s.total_amount) AS total_spent, 
    MAX(s.sale_date) AS last_order 
    FROM customers c 
    LEFT JOIN sales s ON c.customer_id = s.customer_id";

if ($q !== "") {
    $query .= " WHERE c.customer_name LIKE ? OR c.email LIKE ? OR c.phone LIKE ?";
}
$query .= " GROUP BY c.customer_id ORDER BY c.created_at DESC";

$stmt = $conn->prepare($query);
if ($q !== "") {
    $like = "%{$q}%";
    $stmt->bind_param("sss", $like, $like, $like);
}
$stmt->execute();
$result = $stmt->get_result();
?>
<div class="customer">
    <div class="overlay"></div>
    <div class="delete-box">
        <span>Delete Customer ?</span>
        <p>Are You Sure You Want to Delete This Customer ?</p>
        <div class="set-border"></div>
        <div class="delete-button">
            <button class="delete-cancel" type="button">Cancel</button>
            <button class="delete-delete" type="submit" form="customer-delete-form">Delete</button>
        </div>
    </div>
    <div class="container-page">
        <div class="pages-wrapper">
            <div class="pages-head">
                <div class="title">
                    <h1>Customers</h1>
                    <p>Manage Your Customer Details.</p>
                </div>
                <div class="action">
                    <form action="customer.php" method="GET" class="search-bar">
                        <button type="submit"><i class="fa fa-search"></i></button>
                        <input type="search" name="q" value="<?php echo htmlspecialchars($q); ?>" placeholder="Search Customers...">
                    </form>
                    <a href="./add_customer.php" class="action-btn">+ Add Customer</a>
                </div>
            </div>
            <div class="pages-stat">
                <div class="total-customer">
                    <div class="pages-icon">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <div class="pages-content">
                        <p>Total Customers</p>
                        <span><?php echo intval($stats['total'] ?? 0); ?></span>
                    </div>
                </div>
                <div class="regular">
                    <div class="pages-icon">
                        <i class="fa-solid fa-user-group"></i>
                    </div>
                    <div class="pages-content">
                        <p>Regular Customers</p>
                        <span>--</span>
                    </div>
                </div>
                <div class="new-customer">
                    <div class="pages-icon">
                        <i class="fa-solid fa-user-plus"></i>
                    </div>
                    <div class="pages-content">
                        <p>New This Month</p>
                        <span><?php echo intval($stats['new_this_month'] ?? 0); ?></span>
                    </div>
                </div>
                <div class="top-customers">
                    <div class="pages-icon">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <div class="pages-content">
                        <p>Top Buyers</p>
                        <span>--</span>
                    </div>
                </div>
            </div>

            <?php
            if (isset($_GET['msg'])) {
                if ($_GET['msg'] == 'success') {
                    echo " <div class='alert data-success'>
                    <span class='data-icon'>✔</span>
                    <span>Customer added successfully</span>
                </div>";
                } else if ($_GET['msg'] == 'deleted') {
                    echo " <div class='alert data-success'>
                    <span class='data-icon'>✔</span>
                    <span>Customer deleted successfully</span>
                </div>";
                } else if ($_GET['msg'] == 'updated') {
                    echo " <div class='alert data-success'>
                    <span class='data-icon'>✔</span>
                    <span>Customer updated successfully</span>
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
                <table id="tbl-customers" data-paginate="8">
                    <thead>
                        <tr>
                            <th>Customer ID</th>
                            <th>Customer</th>
                            <th>Contacts</th>
                            <th>Orders</th>
                            <th>Total Spent</th>
                            <th>Regularities</th>
                            <th>Last Order</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        try {
                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    $customerId = intval($row['customer_id']);
                                    $lastOrder = $row['last_order'] ? date('d-M-Y', strtotime($row['last_order'])) : 'No Orders';
                                    
                                    echo "<tr>
                                            <td>" . htmlspecialchars($row['customer_code']) . "</td>
                                            <td>" . htmlspecialchars($row['customer_name']) . "</td>
                                            <td>
                                                <div class='contacts'>
                                                    <a href='mailto:" . htmlspecialchars($row['email']) . "'>" . htmlspecialchars($row['email']) . "</a>
                                                    <a href='tel:" . htmlspecialchars($row['phone']) . "'>" . htmlspecialchars($row['phone']) . "</a>
                                                </div>
                                            </td>
                                            <td>" . intval($row['total_orders']) . " Orders</td>
                                            <td>₹" . number_format($row['total_spent'] ?? 0, 2) . "</td>
                                            <td>" . ($row['total_orders'] > 3 ? 'Regular' : 'Normal') . "</td>
                                            <td>" . $lastOrder . "</td>
                                            <td>
                                                <div class='actions'>
                                                    <i class='fa-solid fa-ellipsis-vertical'></i>
                                                    <div class='action-container'>
                                                        <a class='view' href='customer_detail.php?customer_id={$customerId}'><span><i class='fa-solid fa-eye'></i> View Detail</span></a>
                                                        <a class='edit' href='edit_customer.php?customer_id={$customerId}'><span><i class='fa-solid fa-pen'></i> Edit</span></a>
                                                        <button type='button' class='delete action-delete' data-customer-id='" . $customerId . "'>
                                                            <span><i class='fa-solid fa-trash-can'></i> Delete</span>
                                                        </button>
                                                    </div>
                                                </div>
                                            </td>
                                          </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='8'>No customers found.</td></tr>";
                            }
                        } catch (mysqli_sql_exception $e) {
                            error_log("customer.php - Database Error: " . $e->getMessage());
                            echo "<tr><td colspan='8'>An error occurred.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
                <div class="pagination-bar" id="pg-customers" data-for="tbl-customers"></div>
            </div>
        </div>
    </div>
    </div>
    <form id="customer-delete-form" action="../config/delete.php" method="POST" style="display:none;">
        <input type="hidden" name="action" value="delete_customer">
        <input type="hidden" name="customer_id" id="delete-customer-id">
    </form>
</div>
<?php include "../includes/footer.php" ?>
