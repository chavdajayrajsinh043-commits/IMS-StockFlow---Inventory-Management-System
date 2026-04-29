<?php
/**
 * Fetch Suppliers for Dropdowns
 * Usage: In add_purchase.php and add_product.php
 */
function getSuppliers($conn) {
    $query = "SELECT supplier_id, supplier_name FROM suppliers ORDER BY supplier_name ASC";
    $result = $conn->query($query);
    return $result;
}

/**
 * Fetch Customers for Dropdowns
 * Usage: In add_sale.php
 */
function getCustomers($conn) {
    $query = "SELECT customer_id, customer_name FROM customers ORDER BY customer_name ASC";
    $result = $conn->query($query);
    return $result;
}

/**
 * Fetch Products for Dropdowns
 * Usage: In add_purchase.php and add_sale.php
 */
function getProducts($conn) {
    $query = "SELECT product_id, product_name FROM products ORDER BY product_name ASC";
    $result = $conn->query($query);
    return $result;
}

/**
 * Get all Products with Full Details
 * Usage: In product.php for display
 */
function getAllProducts($conn) {
    $query = "SELECT * FROM products ORDER BY created_at DESC";
    $result = $conn->query($query);
    return $result;
}

/**
 * Get all Customers with Details
 * Usage: In customer.php for display
 */
function getAllCustomers($conn) {
    $query = "SELECT * FROM customers ORDER BY created_at DESC";
    $result = $conn->query($query);
    return $result;
}

/**
 * Get all Suppliers with Details
 * Usage: In supplier.php for display
 */
function getAllSuppliers($conn) {
    $query = "SELECT * FROM suppliers ORDER BY created_at DESC";
    $result = $conn->query($query);
    return $result;
}

/**
 * Get all Users with Details
 * Usage: In setting_users.php for display
 */
function getAllUsers($conn) {
    $query = "SELECT user_id, full_name, email, username, role, created_at FROM users ORDER BY created_at DESC";
    $result = $conn->query($query);
    return $result;
}

/**
 * Get all Purchases with Details
 * Usage: In purchase.php for display
 */
function getAllPurchases($conn) {
    $query = "SELECT p.*, s.supplier_name, pr.product_name, pr.purchase_price 
              FROM purchases p
              JOIN suppliers s ON p.supplier_id = s.supplier_id
              JOIN products pr ON p.product_id = pr.product_id
              ORDER BY p.created_at DESC";
    $result = $conn->query($query);
    return $result;
}

/**
 * Get all Sales with Details
 * Usage: In sales.php for display
 */
function getAllSales($conn) {
    $query = "SELECT s.*, c.customer_name, pr.product_name, pr.sale_price 
              FROM sales s
              JOIN customers c ON s.customer_id = c.customer_id
              JOIN products pr ON s.product_id = pr.product_id
              ORDER BY s.created_at DESC";
    $result = $conn->query($query);
    return $result;
}

/**
 * Dashboard Statistics
 */
function getDashboardStats($conn) {
    $stats = [];
    
    // Total Products
    $result = $conn->query("SELECT COUNT(*) as total FROM products");
    $stats['total_products'] = $result->fetch_assoc()['total'];
    
    // Total Customers
    $result = $conn->query("SELECT COUNT(*) as total FROM customers");
    $stats['total_customers'] = $result->fetch_assoc()['total'];
    
    // Total Suppliers
    $result = $conn->query("SELECT COUNT(*) as total FROM suppliers");
    $stats['total_suppliers'] = $result->fetch_assoc()['total'];
    
    // Total Sales
    $result = $conn->query("SELECT COUNT(*) as total FROM sales");
    $stats['total_sales'] = $result->fetch_assoc()['total'];
    
    // Today's Sales
    $result = $conn->query("SELECT COUNT(*) as total FROM sales WHERE DATE(sale_date) = CURDATE()");
    $stats['today_sales'] = $result->fetch_assoc()['total'];
    
    // Total Revenue
    $result = $conn->query("SELECT SUM(total_amount) as revenue FROM sales");
    $stats['total_revenue'] = $result->fetch_assoc()['revenue'] ?? 0;
    
    // Low Stock Items
    $result = $conn->query("SELECT COUNT(*) as total FROM products WHERE stock_quantity < 10");
    $stats['low_stock'] = $result->fetch_assoc()['total'];
    
    // In Stock Items
    $result = $conn->query("SELECT COUNT(*) as total FROM products WHERE stock_quantity > 0");
    $stats['in_stock'] = $result->fetch_assoc()['total'];
    
    return $stats;
}

/**
 * Search Products
 * Usage: In product.php with search functionality
 */
function searchProducts($conn, $query) {
    $search = "%".$query."%";
    $stmt = $conn->prepare("SELECT * FROM products WHERE product_name LIKE ? OR brand LIKE ? OR category LIKE ? ORDER BY created_at DESC");
    $stmt->bind_param("sss", $search, $search, $search);
    $stmt->execute();
    return $stmt->get_result();
}

/**
 * Delete Product
 */
function deleteProduct($conn, $product_id) {
    $stmt = $conn->prepare("DELETE FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $product_id);
    return $stmt->execute();
}

/**
 * Delete Customer
 */
function deleteCustomer($conn, $customer_id) {
    $stmt = $conn->prepare("DELETE FROM customers WHERE customer_id = ?");
    $stmt->bind_param("i", $customer_id);
    return $stmt->execute();
}

/**
 * Delete Supplier
 */
function deleteSupplier($conn, $supplier_id) {
    $stmt = $conn->prepare("DELETE FROM suppliers WHERE supplier_id = ?");
    $stmt->bind_param("i", $supplier_id);
    return $stmt->execute();
}

/**
 * Delete User
 */
function deleteUser($conn, $user_id) {
    $stmt = $conn->prepare("DELETE FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    return $stmt->execute();
}

/**
 * Update Product
 */
function updateProduct($conn, $product_id, $data) {
    $stmt = $conn->prepare("UPDATE products SET product_name=?, brand=?, category=?, unit_type=?, purchase_price=?, sale_price=?, supplier_name=? WHERE product_id=?");
    $stmt->bind_param("ssssddsi", 
        $data['product_name'], 
        $data['brand'], 
        $data['category'], 
        $data['unit_type'], 
        $data['purchase_price'], 
        $data['sale_price'], 
        $data['supplier_name'],
        $product_id
    );
    return $stmt->execute();
}

/**
 * Get Product by ID
 */
function getProductById($conn, $product_id) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

/**
 * Get Customer by ID
 */
function getCustomerById($conn, $customer_id) {
    $stmt = $conn->prepare("SELECT * FROM customers WHERE customer_id = ?");
    $stmt->bind_param("i", $customer_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

/**
 * Get Supplier by ID
 */
function getSupplierById($conn, $supplier_id) {
    $stmt = $conn->prepare("SELECT * FROM suppliers WHERE supplier_id = ?");
    $stmt->bind_param("i", $supplier_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}
?>
