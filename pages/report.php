<?php include "../includes/header.php" ?>
<?php include "../includes/navbar.php" ?>
<?php include "../includes/sidebar.php" ?>
<div class="report">
    <div class="container-page">
        <div class="pages-wrapper">
            <div class="pages-head">
                <div class="title">
                    <h1>Purchase</h1>
                    <p>Manage Your Stock Purchases from Suppliers</p>
                </div>
                <div class="action">
                    <form action="" class="search-bar">
                        <button type="submit"><i class="fa fa-search"></i></button>
                        <input type="search" name="q" placeholder="Search Purchases...">
                    </form>
                    <a href="" class="action-btn">+ Add Purchase</a>
                </div>
            </div>
            <div class="pages-stat">
                <div class="total-purchase">
                    <div class="pages-icon">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                    <div class="pages-content">
                        <p>Total Purchases</p>
                        <span>120</span>
                    </div>
                </div>
                <div class="this-month">
                    <div class="pages-icon">
                        <i class="fa-regular fa-calendar"></i>
                    </div>
                    <div class="pages-content">
                        <p>This Month</p>
                        <span>15</span>
                    </div>
                </div>
                <div class="total-amt">
                    <div class="pages-icon">
                        <i class="fa-solid fa-indian-rupee-sign"></i>
                    </div>
                    <div class="pages-content">
                        <p>Total Amount</p>
                        <span>₹2,50,000</span>
                    </div>
                </div>
                <div class="pending-order">
                    <div class="pages-icon">
                        <i class="fa-regular fa-clock"></i>
                    </div>
                    <div class="pages-content">
                        <p>Pending Orders</p>
                        <span>05</span>
                    </div>
                </div>
            </div>

            <div class="pages-table">
                <table>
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
                        <tr>
                            <td>PUR-1020</td>
                            <td>
                                <div class="per-detail">
                                    <p class="per-name">
                                        Rahul Traders
                                    </p>
                                    <a href="mailto:rahul@email.com">rahul@email.com</a>
                                </div>
                            </td>
                            <td>
                                <div class="pro-detail">
                                    <p>3 Items</p><a href="">View Details</a>
                                </div>
                            </td>
                            <td>25 Units</td>
                            <td>₹50,000</td>
                            <td>
                                <div class="pur-status">
                                    <span>Completed</span>
                                </div>
                            </td>
                            <td>21-March-2026</td>
                            <td><i class="fa-solid fa-ellipsis-vertical"></i></td>
                        </tr>
                        <tr>
                            <td>PUR-1028</td>
                            <td>
                                <div class="per-detail">
                                    <p class="per-name">
                                        Tech Supplier
                                    </p>
                                    <a href="mailto:rahul@email.com">info@techsupplier.com</a>
                                </div>
                            </td>
                            <td>
                                <div class="pro-detail">
                                    <p>5 Items</p><a href="">View Details</a>
                                </div>
                            </td>
                            <td>15 Units</td>
                            <td>₹30,000</td>
                            <td>
                                <div class="pur-status">
                                    <span>Pending</span>
                                </div>
                            </td>
                            <td>19-March-2026</td>
                            <td><i class="fa-solid fa-ellipsis-vertical"></i></td>
                        </tr>
                        <tr>
                            <td>PUR-1025</td>
                            <td>
                                <div class="per-detail">
                                    <p class="per-name">
                                        ABC Pvt Ltd
                                    </p>
                                    <a href="mailto:rahul@email.com">conatct@abc.com</a>
                                </div>
                            </td>
                            <td>
                                <div class="pro-detail">
                                    <p>5 Items</p><a href="">View Details</a>
                                </div>
                            </td>
                            <td>12 Units</td>
                            <td>₹10,000</td>
                            <td>
                                <div class="pur-status">
                                    <span>Cancelled</span>
                                </div>
                            </td>
                            <td>15-March-2026</td>
                            <td><i class="fa-solid fa-ellipsis-vertical"></i></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php include "../includes/footer.php" ?>
