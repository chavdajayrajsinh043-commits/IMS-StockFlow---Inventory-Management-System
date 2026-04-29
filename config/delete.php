<?php
    // Handle Delete operations
    require_once "./db_conn.php";

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $action = $_POST["action"];

        // Delete Product
        if($action == "delete_product"){
            $product_id = $_POST["product_id"];
            
            $stmt = $conn->prepare("DELETE FROM products WHERE product_id = ?");
            $stmt->bind_param("i", $product_id);
            
            try {
                $stmt->execute();
                header("Location: ../pages/product.php?msg=deleted");
                exit();
            } catch (mysqli_sql_exception $e) {
                error_log("delete_product - Database Error: " . $e->getMessage());
                header("Location: ../pages/product.php?msg=error");
                exit();
            }
        }

        // Delete Customer
        elseif($action == "delete_customer"){
            $customer_id = $_POST["customer_id"];
            
            $stmt = $conn->prepare("DELETE FROM customers WHERE customer_id = ?");
            $stmt->bind_param("i", $customer_id);
            
            try {
                $stmt->execute();
                header("Location: ../pages/customer.php?msg=deleted");
                exit();
            } catch (mysqli_sql_exception $e) {
                error_log("delete_customer - Database Error: " . $e->getMessage());
                header("Location: ../pages/customer.php?msg=error");
                exit();
            }
        }

        // Delete Supplier
        elseif($action == "delete_supplier"){
            $supplier_id = $_POST["supplier_id"];
            
            $stmt = $conn->prepare("DELETE FROM suppliers WHERE supplier_id = ?");
            $stmt->bind_param("i", $supplier_id);
            
            try {
                $stmt->execute();
                header("Location: ../pages/supplier.php?msg=deleted");
                exit();
            } catch (mysqli_sql_exception $e) {
                error_log("delete_supplier - Database Error: " . $e->getMessage());
                header("Location: ../pages/supplier.php?msg=error");
                exit();
            }
        }

        // Delete User
        elseif($action == "delete_user"){
            $user_id = $_POST["user_id"];
            
            $stmt = $conn->prepare("DELETE FROM users WHERE user_id = ?");
            $stmt->bind_param("i", $user_id);
            
            try {
                $stmt->execute();
                header("Location: ../pages/setting_users.php?msg=deleted");
                exit();
            } catch (mysqli_sql_exception $e) {
                error_log("delete_user - Database Error: " . $e->getMessage());
                header("Location: ../pages/setting_users.php?msg=error");
                exit();
            }
        }

        // Delete Purchase
        elseif($action == "delete_purchase"){
            $purchase_id = $_POST["purchase_id"];
            
            // First get the purchase info to know product_id and quantity to adjust stock
            $stmt_info = $conn->prepare("SELECT product_id, quantity FROM purchases WHERE purchase_id = ?");
            $stmt_info->bind_param("i", $purchase_id);
            $stmt_info->execute();
            $info_result = $stmt_info->get_result();
            if ($info = $info_result->fetch_assoc()) {
                $pid = $info['product_id'];
                $qty = $info['quantity'];
                
                // Reduce stock
                $stmt_stock = $conn->prepare("UPDATE products SET stock_quantity = stock_quantity - ? WHERE product_id = ?");
                $stmt_stock->bind_param("ii", $qty, $pid);
                $stmt_stock->execute();
            }

            $stmt = $conn->prepare("DELETE FROM purchases WHERE purchase_id = ?");
            $stmt->bind_param("i", $purchase_id);
            
            try {
                $stmt->execute();
                header("Location: ../pages/purchase.php?msg=deleted");
                exit();
            } catch (mysqli_sql_exception $e) {
                error_log("delete_purchase - Database Error: " . $e->getMessage());
                header("Location: ../pages/purchase.php?msg=error");
                exit();
            }
        }

        // Delete Sale
        elseif($action == "delete_sale"){
            $sale_id = $_POST["sale_id"];
            
            // First get the sale info to know product_id and quantity to restore stock
            $stmt_info = $conn->prepare("SELECT product_id, quantity FROM sales WHERE sale_id = ?");
            $stmt_info->bind_param("i", $sale_id);
            $stmt_info->execute();
            $info_result = $stmt_info->get_result();
            if ($info = $info_result->fetch_assoc()) {
                $pid = $info['product_id'];
                $qty = $info['quantity'];
                
                // Restore stock
                $stmt_stock = $conn->prepare("UPDATE products SET stock_quantity = stock_quantity + ? WHERE product_id = ?");
                $stmt_stock->bind_param("ii", $qty, $pid);
                $stmt_stock->execute();
            }

            $stmt = $conn->prepare("DELETE FROM sales WHERE sale_id = ?");
            $stmt->bind_param("i", $sale_id);
            
            try {
                $stmt->execute();
                header("Location: ../pages/sales.php?msg=deleted");
                exit();
            } catch (mysqli_sql_exception $e) {
                error_log("delete_sale - Database Error: " . $e->getMessage());
                header("Location: ../pages/sales.php?msg=error");
                exit();
            }
        }

        else {
            header("Location: ../pages/dashboard.php");
            exit();
        }
    } else {
        header("Location: ../pages/dashboard.php");
        exit();
    }
?>
