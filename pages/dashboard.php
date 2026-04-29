<?php include "../includes/header.php"; ?>
<?php include "../includes/navbar.php"; ?>
<?php include "../includes/sidebar.php"; ?>
<?php
require_once "../config/db_conn.php";

// ============================================
// STAT CARDS
// ============================================
$totalProducts   = $conn->query("SELECT COUNT(*) AS c FROM products")->fetch_assoc()['c'];
$totalCategories = $conn->query("SELECT COUNT(DISTINCT category) AS c FROM products")->fetch_assoc()['c'];
$totalSuppliers  = $conn->query("SELECT COUNT(*) AS c FROM suppliers")->fetch_assoc()['c'];
$monthlyOrders   = $conn->query("SELECT COUNT(*) AS c FROM sales WHERE MONTH(sale_date)=MONTH(CURDATE()) AND YEAR(sale_date)=YEAR(CURDATE())")->fetch_assoc()['c'];
$lowStockCount   = $conn->query("SELECT COUNT(*) AS c FROM products WHERE stock_quantity <= 10")->fetch_assoc()['c'];
$todayBuys       = $conn->query("SELECT COALESCE(SUM(total_amount),0) AS c FROM purchases WHERE purchase_date=CURDATE()")->fetch_assoc()['c'];
$todaySales      = $conn->query("SELECT COALESCE(SUM(total_amount),0) AS c FROM sales WHERE sale_date=CURDATE() AND order_status='Completed'")->fetch_assoc()['c'];
$todayProfit     = $conn->query("SELECT COALESCE(SUM((p.sale_price - p.purchase_price) * s.quantity),0) AS c FROM sales s JOIN products p ON s.product_id = p.product_id WHERE s.sale_date=CURDATE() AND s.order_status='Completed'")->fetch_assoc()['c'];
$monthlyRevenue  = $conn->query("SELECT COALESCE(SUM(total_amount),0) AS c FROM sales WHERE MONTH(sale_date)=MONTH(CURDATE()) AND YEAR(sale_date)=YEAR(CURDATE()) AND order_status='Completed'")->fetch_assoc()['c'];
$monthlyPurchase = $conn->query("SELECT COALESCE(SUM(total_amount),0) AS c FROM purchases WHERE MONTH(purchase_date)=MONTH(CURDATE()) AND YEAR(purchase_date)=YEAR(CURDATE())")->fetch_assoc()['c'];
$monthlyProfit   = $conn->query("SELECT COALESCE(SUM((p.sale_price - p.purchase_price) * s.quantity),0) AS c FROM sales s JOIN products p ON s.product_id = p.product_id WHERE MONTH(s.sale_date)=MONTH(CURDATE()) AND YEAR(s.sale_date)=YEAR(CURDATE()) AND s.order_status='Completed'")->fetch_assoc()['c'];
$outOfStockCount = $conn->query("SELECT COUNT(*) AS c FROM products WHERE stock_quantity = 0")->fetch_assoc()['c'];
$pendingOrders   = $conn->query("SELECT COUNT(*) AS c FROM sales WHERE order_status = 'Pending'")->fetch_assoc()['c'];

// ============================================
// RECENT ORDERS TABLE (Sales)
// ============================================
// Fetch all rows into PHP arrays (no LIMIT — pagination done in JS)
$recentOrders = [];
$res = $conn->query("
    SELECT s.sale_id, CONCAT('ORD-', LPAD(s.sale_id,4,'0')) AS order_code,
           p.product_name, c.customer_name, s.quantity, s.total_amount,
           s.order_status, s.sale_date
    FROM sales s
    LEFT JOIN products p ON s.product_id = p.product_id
    LEFT JOIN customers c ON s.customer_id = c.customer_id
    ORDER BY s.created_at DESC
");
while ($r = $res->fetch_assoc()) $recentOrders[] = $r;

$lowStockItems = [];
$res = $conn->query("
    SELECT product_name, category, stock_quantity, supplier_name
    FROM products
    WHERE stock_quantity <= 10
    ORDER BY stock_quantity ASC
");
while ($r = $res->fetch_assoc()) $lowStockItems[] = $r;

$topSelling = [];
$res = $conn->query("
    SELECT p.product_name, p.category,
           SUM(s.quantity) AS units_sold,
           SUM(s.total_amount) AS revenue,
           p.stock_quantity
    FROM sales s
    JOIN products p ON s.product_id = p.product_id
    GROUP BY s.product_id
    ORDER BY units_sold DESC
");
while ($r = $res->fetch_assoc()) $topSelling[] = $r;

$recentPurchases = [];
$res = $conn->query("
    SELECT CONCAT('PUR-', LPAD(pu.purchase_id,4,'0')) AS purchase_code,
           s.supplier_name, p.product_name, pu.quantity, pu.total_amount, pu.purchase_date
    FROM purchases pu
    LEFT JOIN suppliers s ON pu.supplier_id = s.supplier_id
    LEFT JOIN products p ON pu.product_id = p.product_id
    ORDER BY pu.created_at DESC
");
while ($r = $res->fetch_assoc()) $recentPurchases[] = $r;

// ============================================
// RECENT ACTIVITY FEED (Unified)
// ============================================
$activityFeed = $conn->query("
    SELECT 'sale' AS type, CONCAT('New sale ORD-', LPAD(sale_id,4,'0'), ' created') AS msg,
           created_at FROM sales
    UNION ALL
    SELECT 'purchase' AS type, CONCAT('Purchase PUR-', LPAD(purchase_id,4,'0'), ' recorded') AS msg,
           created_at FROM purchases
    UNION ALL
    SELECT 'product' AS type, CONCAT('Product \"', product_name, '\" added') AS msg,
           created_at FROM products
    ORDER BY created_at DESC LIMIT 6
");

// ============================================
// CHART DATA: Sales vs Purchases (Last 6 Months)
// ============================================
$chartMonths = []; $chartSales = []; $chartPurchases = [];
for ($i = 5; $i >= 0; $i--) {
    $month      = date('Y-m', strtotime("-$i months"));
    $label      = date('M', strtotime("-$i months"));
    $chartMonths[] = $label;
    $sRow = $conn->query("SELECT COALESCE(SUM(total_amount),0) AS t FROM sales WHERE DATE_FORMAT(sale_date,'%Y-%m')='$month' AND order_status='Completed'")->fetch_assoc();
    $pRow = $conn->query("SELECT COALESCE(SUM(total_amount),0) AS t FROM purchases WHERE DATE_FORMAT(purchase_date,'%Y-%m')='$month'")->fetch_assoc();
    $chartSales[]     = (float)$sRow['t'];
    $chartPurchases[] = (float)$pRow['t'];
}

// ============================================
// CHART DATA: Top Products by Units Sold
// ============================================
$barLabels = []; $barData = [];
$barRes = $conn->query("
    SELECT p.product_name, SUM(s.quantity) AS units
    FROM sales s JOIN products p ON s.product_id=p.product_id
    GROUP BY s.product_id ORDER BY units DESC LIMIT 5
");
while ($r = $barRes->fetch_assoc()) {
    $barLabels[] = $r['product_name'];
    $barData[]   = (int)$r['units'];
}
if (empty($barLabels)) { $barLabels = ['No Sales Yet']; $barData = [0]; }

// ============================================
// CHART DATA: Stock by Category (Pie)
// ============================================
$pieLabels = []; $pieData = [];
$pieRes = $conn->query("SELECT category, SUM(stock_quantity) AS qty FROM products GROUP BY category ORDER BY qty DESC");
while ($r = $pieRes->fetch_assoc()) {
    $pieLabels[] = $r['category'];
    $pieData[]   = (int)$r['qty'];
}
if (empty($pieLabels)) { $pieLabels = ['No Products']; $pieData = [1]; }

// ============================================
// CHART DATA: Revenue vs Profit (Last 5 Months)
// ============================================
$compMonths = []; $compRevenue = []; $compProfit = [];
for ($i = 4; $i >= 0; $i--) {
    $month = date('Y-m', strtotime("-$i months"));
    $label = date('M', strtotime("-$i months"));
    $compMonths[] = $label;
    $rev = (float)$conn->query("SELECT COALESCE(SUM(total_amount),0) AS t FROM sales WHERE DATE_FORMAT(sale_date,'%Y-%m')='$month' AND order_status='Completed'")->fetch_assoc()['t'];
    $prof = (float)$conn->query("SELECT COALESCE(SUM((p.sale_price - p.purchase_price) * s.quantity),0) AS t FROM sales s JOIN products p ON s.product_id = p.product_id WHERE DATE_FORMAT(s.sale_date,'%Y-%m')='$month' AND s.order_status='Completed'")->fetch_assoc()['t'];
    $compRevenue[] = $rev;
    $compProfit[]  = $prof;
}
?>
<div class="dashboard">
    <div class="container-page">
        <div class="pages-wrapper">
            <h1>Dashboard</h1>

            <?php if (isset($_GET['msg']) && $_GET['msg'] === 'unauthorized') : ?>
                <div class="alert info" style="background: #fee2e2; color: #dc2626; margin-bottom: 20px;">
                    <span class="data-icon"><i class="fa-solid fa-circle-exclamation"></i></span>
                    <span>You are not authorized to access that page.</span>
                </div>
            <?php endif; ?>
            <div class="stat-cards">
                <div class="tot-pro">
                    <div class="box-title">
                        <i class="fa-solid fa-box-open"></i>
                        <span><?php echo $totalProducts; ?></span>
                    </div>
                    <h3><?php echo $totalProducts; ?><br>Products</h3>
                    <p>Total in inventory</p>
                </div>
                <div class="tot-cat">
                    <div class="box-title">
                        <i class="fa-solid fa-folder"></i>
                        <span><?php echo $totalCategories; ?></span>
                    </div>
                    <h3><?php echo $totalCategories; ?><br>Categories</h3>
                    <p>Distinct categories</p>
                </div>
                <div class="tot-sup">
                    <div class="box-title">
                        <i class="fa-solid fa-truck-fast"></i>
                        <span><?php echo $totalSuppliers; ?></span>
                    </div>
                    <h3><?php echo $totalSuppliers; ?><br>Suppliers</h3>
                    <p>Registered suppliers</p>
                </div>
                <div class="tot-order">
                    <div class="box-title">
                        <i class="fa-regular fa-file-lines"></i>
                        <span><?php echo $pendingOrders; ?> Pend</span>
                    </div>
                    <h3><?php echo $monthlyOrders; ?><br>Orders This Month</h3>
                    <p><?php echo $pendingOrders; ?> orders are pending</p>
                </div>
                <div class="low-stock">
                    <div class="box-title">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        <span><?php echo $outOfStockCount; ?> Out</span>
                    </div>
                    <h3><?php echo $lowStockCount; ?><br>Low Stock</h3>
                    <p><?php echo $outOfStockCount; ?> products out of stock</p>
                </div>
                <div class="buy-stock">
                    <div class="box-title">
                        <i class="fa-solid fa-cart-shopping"></i>
                        <span>₹<?php echo number_format($todayBuys / 1000, 1); ?>K</span>
                    </div>
                    <h3>₹<?php echo number_format($todayBuys, 2); ?><br>Today Buys</h3>
                    <p>Today's purchases total</p>
                </div>
                <div class="today-sale">
                    <div class="box-title">
                        <i class="fa-solid fa-coins"></i>
                        <span>₹<?php echo number_format($todaySales / 1000, 1); ?>K</span>
                    </div>
                    <h3>₹<?php echo number_format($todaySales, 2); ?><br>Today Sales</h3>
                    <p>Today's revenue</p>
                </div>
                <div class="tot-profit">
                    <div class="box-title">
                        <i class="fa-solid fa-sack-dollar"></i>
                        <span>₹<?php echo number_format($todayProfit / 1000, 1); ?>K</span>
                    </div>
                    <h3>₹<?php echo number_format($todayProfit, 2); ?><br>Today Profit</h3>
                    <p>Margin from today's sales</p>
                </div>
                <div class="month-rev">
                    <div class="box-title">
                        <i class="fa-solid fa-coins"></i>
                        <span>₹<?php echo number_format($monthlyRevenue / 1000, 1); ?>K</span>
                    </div>
                    <h3>₹<?php echo number_format($monthlyRevenue, 2); ?><br>Monthly Revenue</h3>
                    <p>This month's sales</p>
                </div>
                <div class="month-profit">
                    <div class="box-title">
                        <i class="fa-solid fa-sack-dollar"></i>
                        <span>₹<?php echo number_format($monthlyProfit / 1000, 1); ?>K</span>
                    </div>
                    <h3>₹<?php echo number_format($monthlyProfit, 2); ?><br>Net Profit</h3>
                    <p>Total margin this month</p>
                </div>
            </div>

            <div class="charts">
                <div class="sale-purchase">
                    <h3>Sales Vs Purchase Trend</h3>
                    <canvas id="lines-chart" style="width:100%;height:90%;margin:auto;"></canvas>
                </div>
                <div class="top-products">
                    <h3>Top Selling Products</h3>
                    <canvas id="bar-chart" style="width:100%;height:90%;margin:auto;"></canvas>
                </div>
                <div class="categories">
                    <h3>Stock Distribution by Categories</h3>
                    <canvas id="pie-chart" style="width:100%;height:90%;margin:auto;"></canvas>
                </div>
                <div class="revenue-profit">
                    <h3>Revenue Vs Profit</h3>
                    <canvas id="comp-chart" style="width:100%;height:90%;margin:auto;"></canvas>
                </div>
            </div>

            <div class="tables">
                <div class="recent-order">
                    <h3>Recent Orders</h3>
                    <table id="tbl-orders" data-paginate="5">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Product</th>
                                <th>Customer</th>
                                <th>Quantity</th>
                                <th>Total Price</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($recentOrders)): ?>
                            <?php foreach ($recentOrders as $row): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['order_code']); ?></td>
                                    <td><?php echo htmlspecialchars($row['product_name'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($row['customer_name'] ?? 'N/A'); ?></td>
                                    <td><?php echo intval($row['quantity']); ?></td>
                                    <td>₹<?php echo number_format($row['total_amount'], 2); ?></td>
                                    <td><div class="status"><?php echo htmlspecialchars($row['order_status']); ?></div></td>
                                    <td><?php echo date('d-M-Y', strtotime($row['sale_date'])); ?></td>
                                </tr>
                            <?php endforeach; else: ?>
                                <tr><td colspan="7" style="text-align:center;">No orders yet.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    <div class="pagination-bar" id="pg-orders" data-for="tbl-orders"></div>
                </div>

                <div class="low-table">
                    <h3>Low Stock Products</h3>
                    <table id="tbl-lowstock" data-paginate="5">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Category</th>
                                <th>Stock Left</th>
                                <th>Min Stock</th>
                                <th>Supplier</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($lowStockItems)): ?>
                            <?php foreach ($lowStockItems as $row): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['product_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['category']); ?></td>
                                    <td style="color:#EF4444;font-weight:600;"><?php echo intval($row['stock_quantity']); ?></td>
                                    <td>10</td>
                                    <td><?php echo htmlspecialchars($row['supplier_name']); ?></td>
                                    <td><a href="add_purchase.php" style="color:#3B82F6;text-decoration:none;font-weight:600;">Restock</a></td>
                                </tr>
                            <?php endforeach; else: ?>
                                <tr><td colspan="6" style="text-align:center;color:#22C55E;">All products are well stocked!</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    <div class="pagination-bar" id="pg-lowstock" data-for="tbl-lowstock"></div>
                </div>

                <div class="top-sale">
                    <h3>Top Selling Products</h3>
                    <table id="tbl-topsale" data-paginate="5">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Category</th>
                                <th>Unit Sold</th>
                                <th>Revenue</th>
                                <th>Stock Remaining</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($topSelling)): ?>
                            <?php foreach ($topSelling as $row): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['product_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['category']); ?></td>
                                    <td><?php echo intval($row['units_sold']); ?></td>
                                    <td>₹<?php echo number_format($row['revenue'], 2); ?></td>
                                    <td><?php echo intval($row['stock_quantity']); ?></td>
                                </tr>
                            <?php endforeach; else: ?>
                                <tr><td colspan="5" style="text-align:center;">No sales data yet.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    <div class="pagination-bar" id="pg-topsale" data-for="tbl-topsale"></div>
                </div>

                <div class="recent-purchase">
                    <h3>Recent Purchases</h3>
                    <table id="tbl-purchases" data-paginate="5">
                        <thead>
                            <tr>
                                <th>Purchase ID</th>
                                <th>Supplier</th>
                                <th>Product</th>
                                <th>Quantity</th>
                                <th>Cost</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($recentPurchases)): ?>
                            <?php foreach ($recentPurchases as $row): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['purchase_code']); ?></td>
                                    <td><?php echo htmlspecialchars($row['supplier_name'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($row['product_name'] ?? 'N/A'); ?></td>
                                    <td><?php echo intval($row['quantity']); ?></td>
                                    <td>₹<?php echo number_format($row['total_amount'], 2); ?></td>
                                    <td><?php echo date('d-M-Y', strtotime($row['purchase_date'])); ?></td>
                                </tr>
                            <?php endforeach; else: ?>
                                <tr><td colspan="6" style="text-align:center;">No purchases yet.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    <div class="pagination-bar" id="pg-purchases" data-for="tbl-purchases"></div>
                </div>
            </div>

            <div class="recent-activity">
                <div class="activity-header">
                    <h3>Recent Activity</h3>
                    <span class="view-all">Live Feed</span>
                </div>
                <div class="activity-list">
                    <?php
                    $iconMap = [
                        'sale'     => ['icon' => '🛒', 'class' => 'info'],
                        'purchase' => ['icon' => '📦', 'class' => 'success'],
                        'product'  => ['icon' => '+',  'class' => 'success'],
                    ];
                    if ($activityFeed && $activityFeed->num_rows > 0):
                        while ($row = $activityFeed->fetch_assoc()):
                            $type   = $row['type'];
                            $icon   = $iconMap[$type]['icon'];
                            $cls    = $iconMap[$type]['class'];
                            $time   = date('d M, h:i A', strtotime($row['created_at']));
                    ?>
                    <div class="activity-item">
                        <div class="icon <?php echo $cls; ?>"><?php echo $icon; ?></div>
                        <div class="content">
                            <p><?php echo htmlspecialchars($row['msg']); ?></p>
                            <span><?php echo $time; ?></span>
                        </div>
                    </div>
                    <?php endwhile; else: ?>
                    <div class="activity-item">
                        <div class="icon info">i</div>
                        <div class="content"><p>No recent activity yet.</p></div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    "use strict";

    const lines = document.getElementById("lines-chart").getContext("2d");
    const bars  = document.getElementById("bar-chart");
    const pie   = document.getElementById("pie-chart");
    const comp  = document.getElementById("comp-chart");

    // --- PHP-injected live data ---
    const xValues       = <?php echo json_encode($chartMonths); ?>;
    const salesData     = <?php echo json_encode($chartSales); ?>;
    const purchasesData = <?php echo json_encode($chartPurchases); ?>;
    const barLabels     = <?php echo json_encode($barLabels); ?>;
    const barDataset    = <?php echo json_encode($barData); ?>;
    const pieLabels     = <?php echo json_encode($pieLabels); ?>;
    const pieDataset    = <?php echo json_encode($pieData); ?>;
    const compMonths    = <?php echo json_encode($compMonths); ?>;
    const revenueData   = <?php echo json_encode($compRevenue); ?>;
    const profitData    = <?php echo json_encode($compProfit); ?>;

    const gradient1 = lines.createLinearGradient(0, 0, 0, 300);
    gradient1.addColorStop(0, "rgba(16,185,129,0.4)");
    gradient1.addColorStop(1, "rgba(16,185,129,0)");

    const gradient2 = lines.createLinearGradient(0, 0, 0, 300);
    gradient2.addColorStop(0, "rgba(59,130,246,0.4)");
    gradient2.addColorStop(1, "rgba(59,130,246,0)");

    new Chart(lines, {
        type: "line",
        data: {
            labels: xValues,
            datasets: [
                { label: "Sales", data: salesData, borderColor: "#10B981", backgroundColor: gradient1, fill: true, tension: 0.4, pointRadius: 5 },
                { label: "Purchases", data: purchasesData, borderColor: "#3B82F6", backgroundColor: gradient2, fill: true, tension: 0.4, pointRadius: 5 }
            ]
        },
        options: {
            plugins: { legend: { position: "top" } },
            scales: { x: { grid: { display: false } }, y: { grid: { color: "#f1f5f9" } } }
        }
    });

    new Chart(bars, {
        type: "bar",
        data: {
            labels: barLabels,
            datasets: [{ label: "Units Sold", data: barDataset, backgroundColor: ["#6366F1","#3B82F6","#10B981","#F59E0B","#EC4899"], borderRadius: 10 }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: { x: { grid: { display: false } }, y: { grid: { color: "#f1f5f9" } } }
        }
    });

    new Chart(pie, {
        type: "doughnut",
        data: {
            labels: pieLabels,
            datasets: [{ data: pieDataset, backgroundColor: ["#3B82F6","#10B981","#F59E0B","#8B5CF6","#EC4899","#EF4444"], borderWidth: 0 }]
        },
        options: {
            cutout: "55%",
            plugins: { legend: { position: "right" } }
        }
    });

    new Chart(comp, {
        type: "bar",
        data: {
            labels: compMonths,
            datasets: [
                { label: "Revenue", data: revenueData, backgroundColor: "#8B5CF6", borderRadius: 10 },
                { label: "Profit",  data: profitData,  backgroundColor: "#EC4899", borderRadius: 10 }
            ]
        },
        options: {
            plugins: { legend: { position: "top" } },
            scales: { x: { grid: { display: false } }, y: { grid: { color: "#f1f5f9" } } }
        }
    });

    // Pagination is now handled globally by script.js auto-init
</script>

<style>
.pagination-bar {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-top: 12px;
    flex-wrap: wrap;
}
.pg-btn {
    padding: 5px 12px;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    background: #fff;
    color: #374151;
    font-size: 13px;
    cursor: pointer;
    transition: all .2s;
}
.pg-btn:hover:not(:disabled) {
    background: #3B82F6;
    color: #fff;
    border-color: #3B82F6;
}
.pg-btn.pg-active {
    background: #3B82F6;
    color: #fff;
    border-color: #3B82F6;
    font-weight: 600;
}
.pg-btn.pg-disabled, .pg-btn:disabled {
    opacity: 0.4;
    cursor: not-allowed;
}
.pg-info {
    margin-left: 8px;
    font-size: 12px;
    color: #6B7280;
}
</style>
<?php include "../includes/footer.php"; ?>
