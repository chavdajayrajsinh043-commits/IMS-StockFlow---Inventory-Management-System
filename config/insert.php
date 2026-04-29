<?php
    require_once "./db_conn.php";

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $file = $_POST["file"];

        // ============================================
        // 1. ADD PRODUCT
        // ============================================
        if($file == "add_product"){
            $pname = $_POST["pname"];
            $category = $_POST["category"];
            $unit_type = $_POST["unit"];
            $brand = $_POST["brand"];
            $pprice = $_POST["pprice"];
            $sprice = $_POST["sprice"];
            $supplier = $_POST["supplier"];
            $stock_qty = isset($_POST["stock_qty"]) ? $_POST["stock_qty"] : 0;

            $stmt = $conn->prepare("INSERT INTO products (product_name, brand, category, unit_type, purchase_price, sale_price, supplier_name, stock_quantity) VALUES(?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssddsi", $pname, $brand, $category, $unit_type, $pprice, $sprice, $supplier, $stock_qty);
            
            try {
                $stmt->execute();
                header("Location: ../pages/product.php?msg=success");
                exit();
            } catch (mysqli_sql_exception $e) {
                error_log("add_product.php - Database Error: " . $e->getMessage());
                header("Location: ../pages/add_product.php?msg=error");
                exit();
            }
        }

        // ============================================
        // 2. ADD CUSTOMER
        // ============================================
        elseif($file == "add_customer"){
            $cname = $_POST["cname"];
            $email = $_POST["email"];
            $phone = $_POST["phone"];
            $address = $_POST["address"];
            $city = $_POST["city"];
            $state = $_POST["state"];

            $stmt = $conn->prepare("INSERT INTO customers (customer_name, email, phone, address, city, state) VALUES(?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $cname, $email, $phone, $address, $city, $state);
            
            try {
                $stmt->execute();
                header("Location: ../pages/customer.php?msg=success");
                exit();
            } catch (mysqli_sql_exception $e) {
                error_log("add_customer.php - Database Error: " . $e->getMessage());
                header("Location: ../pages/add_customer.php?msg=error");
                exit();
            }
        }

        // ============================================
        // 3. ADD SUPPLIER
        // ============================================
        elseif($file == "add_supplier"){
            $sname = $_POST["sname"];
            $email = $_POST["email"];
            $phone = $_POST["phone"];
            $cont_person = $_POST["cont_person"];
            $address = $_POST["address"];
            $city = $_POST["city"];
            $state = $_POST["state"];

            $stmt = $conn->prepare("INSERT INTO suppliers (supplier_name, email, phone, contact_person, address, city, state) VALUES(?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssss", $sname, $email, $phone, $cont_person, $address, $city, $state);
            
            try {
                $stmt->execute();
                header("Location: ../pages/supplier.php?msg=success");
                exit();
            } catch (mysqli_sql_exception $e) {
                error_log("add_supplier.php - Database Error: " . $e->getMessage());
                header("Location: ../pages/add_supplier.php?msg=error");
                exit();
            }
        }

        // ============================================
        // 4. ADD USER
        // ============================================
        elseif($file == "add_user"){
            $fname = $_POST["fname"];
            $email = $_POST["email"];
            $uname = $_POST["uname"];
            $phone = isset($_POST["phone"]) ? $_POST["phone"] : null;
            $role = $_POST["role"];
            $pass = $_POST["pass"];
            $cpass = $_POST["cpass"];

            // Validate password match
            if($pass !== $cpass){
                header("Location: ../pages/add_user.php?msg=mismatch");
                exit();
            }

            // Hash password
            $hashed_pass = password_hash($pass, PASSWORD_BCRYPT);

            $stmt = $conn->prepare("INSERT INTO users (full_name, email, username, phone, role, password) VALUES(?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $fname, $email, $uname, $phone, $role, $hashed_pass);
            
            try {
                $stmt->execute();
                header("Location: ../pages/setting_users.php?msg=success");
                exit();
            } catch (mysqli_sql_exception $e) {
                error_log("add_user.php - Database Error: " . $e->getMessage());
                header("Location: ../pages/add_user.php?msg=error");
                exit();
            }
        }

        // ============================================
        // 5. ADD PURCHASE
        // ============================================
        elseif($file == "add_purchase"){
            $supplier_id = $_POST["supplier"];
            $pdate = $_POST["pdate"];
            $payment_status = $_POST["payment_status"];
            $product_id = $_POST["product"];
            $quantity = $_POST["quantity"];

            // Get product price for total calculation
            $price_query = $conn->prepare("SELECT purchase_price FROM products WHERE product_id = ?");
            $price_query->bind_param("i", $product_id);
            $price_query->execute();
            $result = $price_query->get_result();
            $product = $result->fetch_assoc();
            $total_amount = $product['purchase_price'] * $quantity;

            $stmt = $conn->prepare("INSERT INTO purchases (supplier_id, purchase_date, payment_status, product_id, quantity, total_amount) VALUES(?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("issiid", $supplier_id, $pdate, $payment_status, $product_id, $quantity, $total_amount);
            
            try {
                $stmt->execute();
                
                // Update stock after purchase
                $update_stock = $conn->prepare("UPDATE products SET stock_quantity = stock_quantity + ? WHERE product_id = ?");
                $update_stock->bind_param("ii", $quantity, $product_id);
                $update_stock->execute();

                header("Location: ../pages/purchase.php?msg=success");
                exit();
            } catch (mysqli_sql_exception $e) {
                error_log("add_purchase.php - Database Error: " . $e->getMessage());
                header("Location: ../pages/add_purchase.php?msg=error");
                exit();
            }
        }

        // ============================================
        // 6. ADD SALE
        // ============================================
        elseif($file == "add_sale"){
            $customer_id = $_POST["customer"];
            $sdate = $_POST["sdate"];
            $payment_status = $_POST["payment_status"];
            $order_status = $_POST["order_status"];
            $product_id = $_POST["product"];
            $quantity = $_POST["quantity"];

            // Get product price for total calculation
            $price_query = $conn->prepare("SELECT sale_price FROM products WHERE product_id = ?");
            $price_query->bind_param("i", $product_id);
            $price_query->execute();
            $result = $price_query->get_result();
            $product = $result->fetch_assoc();
            $total_amount = $product['sale_price'] * $quantity;

            // Check if enough stock
            $stock_check = $conn->prepare("SELECT stock_quantity FROM products WHERE product_id = ?");
            $stock_check->bind_param("i", $product_id);
            $stock_check->execute();
            $stock_result = $stock_check->get_result();
            $stock_data = $stock_result->fetch_assoc();

            if ($stock_data['stock_quantity'] < $quantity) {
                header("Location: ../pages/add_sale.php?msg=out_of_stock");
                exit();
            }

            $stmt = $conn->prepare("INSERT INTO sales (customer_id, sale_date, payment_status, order_status, product_id, quantity, total_amount) VALUES(?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("isssiid", $customer_id, $sdate, $payment_status, $order_status, $product_id, $quantity, $total_amount);
            
            try {
                $stmt->execute();
                // Update stock after sale
                $update_stock = $conn->prepare("UPDATE products SET stock_quantity = stock_quantity - ? WHERE product_id = ?");
                $update_stock->bind_param("ii", $quantity, $product_id);
                $update_stock->execute();

                header("Location: ../pages/sales.php?msg=success");
                exit();
            } catch (mysqli_sql_exception $e) {
                error_log("add_sale.php - Database Error: " . $e->getMessage());
                header("Location: ../pages/add_sale.php?msg=error");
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
