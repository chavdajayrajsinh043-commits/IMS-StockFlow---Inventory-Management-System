<?php
require_once "../config/auth_helper.php";
check_auth();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php
$current_page = basename($_SERVER['PHP_SELF']);
$page_titles = [
    'dashboard.php' => 'Dashboard',
    'product.php' => 'Products',
    'add_product.php' => 'Add Product',
    'edit_product.php' => 'Edit Product',
    'product_detail.php' => 'Product Details',
    'purchase.php' => 'Purchases',
    'add_purchase.php' => 'Add Purchase',
    'edit_purchase.php' => 'Edit Purchase',
    'purchase_detail.php' => 'Purchase Details',
    'sales.php' => 'Sales',
    'add_sale.php' => 'Add Sale',
    'edit_sale.php' => 'Edit Sale',
    'sale_detail.php' => 'Sale Details',
    'customer.php' => 'Customers',
    'add_customer.php' => 'Add Customer',
    'edit_customer.php' => 'Edit Customer',
    'customer_detail.php' => 'Customer Details',
    'supplier.php' => 'Suppliers',
    'add_supplier.php' => 'Add Supplier',
    'edit_supplier.php' => 'Edit Supplier',
    'supplier_detail.php' => 'Supplier Details',
    'report.php' => 'Reports',
    'setting.php' => 'Settings',
    'setting_users.php' => 'Users & Roles',
    'add_user.php' => 'Add User',
    'edit_user.php' => 'Edit User',
    'login.php' => 'Login'
];
$title = $page_titles[$current_page] ?? 'IMS';
?>
    <title>Stock Flow | <?php echo $title; ?></title>
    <link rel="stylesheet" href="../assets/css/reset.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
</head>
<body>
