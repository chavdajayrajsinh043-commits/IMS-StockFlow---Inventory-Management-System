<div class="sidebar">
    <div class="container">
        <ul class="sidebar-container">
            <li class="<?php echo basename($_SERVER['PHP_SELF'])=='dashboard.php'?'side-active':'';?>"><a href="./dashboard.php"><i class="fa-solid fa-house"></i>&nbsp;&nbsp;&nbsp;Dashboard</a></li>
            <li class="<?php echo basename($_SERVER['PHP_SELF'])=='product.php'?'side-active':'';?>"><a href="./product.php"><i class="fa-solid fa-box-open"></i>&nbsp;&nbsp;&nbsp;Products</a></li>
            <li class="<?php echo basename($_SERVER['PHP_SELF'])=='purchase.php'?'side-active':'';?>"><a href="./purchase.php"><i class="fa-solid fa-basket-shopping"></i>&nbsp;&nbsp;&nbsp;Purchase</a></li>
            <li class="<?php echo basename($_SERVER['PHP_SELF'])=='sales.php'?'side-active':'';?>"><a href="./sales.php"><i class="fa-solid fa-cart-shopping"></i>&nbsp;&nbsp;&nbsp;Sales</a><div class="dash-border"></div></li>
            <li class="<?php echo basename($_SERVER['PHP_SELF'])=='supplier.php'?'side-active':'';?>"><a href="./supplier.php"><i class="fa-solid fa-users"></i>&nbsp;&nbsp;&nbsp;Suppliers</a></li>
            <li class="<?php echo basename($_SERVER['PHP_SELF'])=='customer.php'?'side-active':'';?>"><a href="./customer.php"><i class="fa-solid fa-user"></i>&nbsp;&nbsp;&nbsp;Customers</a><div class="dash-border"></div></li>
            <li class="<?php echo basename($_SERVER['PHP_SELF'])=='report.php'?'side-active':'';?>"><a href="./report.php"><i class="fa-solid fa-chart-pie"></i>&nbsp;&nbsp;&nbsp;Reports</a></li>
            <?php if (has_role('Admin')): ?>
            <li class="<?php echo str_contains(($_SERVER['PHP_SELF']),'setting')?'side-active':'';?>"><a href="./setting.php"><i class="fa-solid fa-gear"></i>&nbsp;&nbsp;&nbsp;Setting</a><div class="dash-border"></div></li>
            <?php endif; ?>
            <li><a href="./logout.php"><i class="fa-solid fa-power-off"></i>&nbsp;&nbsp;&nbsp;Log out</a></li>
        </ul>
    </div>
</div>
