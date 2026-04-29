<?php include "../includes/header.php" ?>
<?php include "../includes/navbar.php" ?>
<?php include "../includes/sidebar.php" ?>
<?php
require_once "../config/db_conn.php";

$q = isset($_GET['q']) ? trim($_GET['q']) : '';

// Quick stats
$statsStmt = $conn->prepare("SELECT COUNT(*) AS total,
    SUM(created_at >= DATE_SUB(NOW(), INTERVAL 1 MONTH)) AS new_this_month
    FROM suppliers");
$statsStmt->execute();
$stats = $statsStmt->get_result()->fetch_assoc();

// Main query with products and purchases stats
$query = "SELECT s.*, 
    CONCAT('SUP-', LPAD(s.supplier_id, 4, '0')) AS supplier_code,
    COUNT(DISTINCT p.product_id) AS total_products, 
    COUNT(DISTINCT pu.purchase_id) AS total_orders, 
    SUM(pu.total_amount) AS total_spending, 
    MAX(pu.purchase_date) AS last_supply 
    FROM suppliers s 
    LEFT JOIN products p ON s.supplier_name = p.supplier_name
    LEFT JOIN purchases pu ON s.supplier_id = pu.supplier_id";

if ($q !== "") {
    $query .= " WHERE s.supplier_name LIKE ? OR s.email LIKE ? OR s.phone LIKE ?";
}
$query .= " GROUP BY s.supplier_id ORDER BY s.created_at DESC";

$stmt = $conn->prepare($query);
if ($q !== "") {
    $like = "%{$q}%";
    $stmt->bind_param("sss", $like, $like, $like);
}
$stmt->execute();
$result = $stmt->get_result();
?>
<div class="supplier">
    <div class="overlay"></div>
    <div class="delete-box">
        <span>Delete Supplier ?</span>
        <p>Are You Sure You Want to Delete This Supplier ?</p>
        <div class="set-border"></div>
        <div class="delete-button">
            <button class="delete-cancel" type="button">Cancel</button>
            <button class="delete-delete" type="submit" form="supplier-delete-form">Delete</button>
        </div>
    </div>
    <div class="container-page">
        <div class="pages-wrapper">
            <div class="pages-head">
                <div class="title">
                    <h1>Suppliers</h1>
                    <p>Manage Suppliers and Vendor Information.</p>
                </div>
                <div class="action">
                    <form action="supplier.php" method="GET" class="search-bar">
                        <button type="submit"><i class="fa fa-search"></i></button>
                        <input type="search" name="q" value="<?php echo htmlspecialchars($q); ?>" placeholder="Search Suppliers...">
                    </form>
                    <a href="./add_supplier.php" class="action-btn">+ Add Supplier</a>
                </div>
            </div>
            <div class="pages-stat">
                <div class="total-supplier">
                    <div class="pages-icon">
                        <i class="fa-solid fa-truck-fast"></i>
                    </div>
                    <div class="pages-content">
                        <p>Total Suppliers</p>
                        <span><?php echo intval($stats['total'] ?? 0); ?></span>
                    </div>
                </div>
                <div class="top-supplier">
                    <div class="pages-icon">
                        <i class="fa-solid fa-dolly"></i>
                    </div>
                    <div class="pages-content">
                        <p>Top Suppliers</p>
                        <span>--</span>
                    </div>
                </div>
                <div class="new-supplier">
                    <div class="pages-icon">
                        <i class="fa-solid fa-people-carry-box"></i>
                    </div>
                    <div class="pages-content">
                        <p>New This Month</p>
                        <span><?php echo intval($stats['new_this_month'] ?? 0); ?></span>
                    </div>
                </div>
                <div class="best-supplier">
                    <div class="pages-icon">
                        <i class="fa-solid fa-user-tie"></i>
                    </div>
                    <div class="pages-content">
                        <p>Best Supplier</p>
                        <span>--</span>
                    </div>
                </div>
            </div>

            <?php
            if (isset($_GET['msg'])) {
                if ($_GET['msg'] == 'success') {
                    echo " <div class='alert data-success'>
                    <span class='data-icon'>✔</span>
                    <span>Supplier added successfully</span>
                </div>";
                } else if ($_GET['msg'] == 'deleted') {
                    echo " <div class='alert data-success'>
                    <span class='data-icon'>✔</span>
                    <span>Supplier deleted successfully</span>
                </div>";
                } else if ($_GET['msg'] == 'updated') {
                    echo " <div class='alert data-success'>
                    <span class='data-icon'>✔</span>
                    <span>Supplier updated successfully</span>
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
                <table id="tbl-suppliers" data-paginate="8">
                    <thead>
                        <tr>
                            <th>Supplier ID</th>
                            <th>Supplier</th>
                            <th>Contacts</th>
                            <th>Products</th>
                            <th>Orders</th>
                            <th>Spending</th>
                            <th>Last Supply</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        try {
                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    $supplierId = intval($row['supplier_id']);
                                    $lastSupply = $row['last_supply'] ? date('d-M-Y', strtotime($row['last_supply'])) : 'No Supply';
                                    
                                    echo "<tr>
                                            <td>" . htmlspecialchars($row['supplier_code']) . "</td>
                                            <td>" . htmlspecialchars($row['supplier_name']) . "</td>
                                            <td>
                                                <div class='contacts'>
                                                    <a href='mailto:" . htmlspecialchars($row['email']) . "'>" . htmlspecialchars($row['email']) . "</a>
                                                    <a href='tel:" . htmlspecialchars($row['phone']) . "'>" . htmlspecialchars($row['phone']) . "</a>
                                                </div>
                                            </td>
                                            <td>" . intval($row['total_products']) . " Products</td>
                                            <td>" . intval($row['total_orders']) . " Orders</td>
                                            <td>₹" . number_format($row['total_spending'] ?? 0, 2) . "</td>
                                            <td>" . $lastSupply . "</td>
                                            <td>
                                                <div class='actions'>
                                                    <i class='fa-solid fa-ellipsis-vertical'></i>
                                                    <div class='action-container'>
                                                        <a class='view' href='supplier_detail.php?supplier_id={$supplierId}'><span><i class='fa-solid fa-eye'></i> View Detail</span></a>
                                                        <a class='edit' href='edit_supplier.php?supplier_id={$supplierId}'><span><i class='fa-solid fa-pen'></i> Edit</span></a>
                                                        <button type='button' class='delete action-delete' data-supplier-id='" . $supplierId . "'>
                                                            <span><i class='fa-solid fa-trash-can'></i> Delete</span>
                                                        </button>
                                                    </div>
                                                </div>
                                            </td>
                                          </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='8'>No suppliers found.</td></tr>";
                            }
                        } catch (mysqli_sql_exception $e) {
                            error_log("supplier.php - Database Error: " . $e->getMessage());
                            echo "<tr><td colspan='8'>An error occurred.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
                <div class="pagination-bar" id="pg-suppliers" data-for="tbl-suppliers"></div>
            </div>
        </div>
    </div>
    </div>
    <form id="supplier-delete-form" action="../config/delete.php" method="POST" style="display:none;">
        <input type="hidden" name="action" value="delete_supplier">
        <input type="hidden" name="supplier_id" id="delete-supplier-id">
    </form>
</div>
<?php include "../includes/footer.php" ?>
