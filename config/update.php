<?php
    // Handle Update/Edit operations
    require_once "./db_conn.php";

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $action = $_POST["action"];

        // Update Product
        if($action == "update_product"){
            $product_id = $_POST["product_id"];
            $pname = $_POST["pname"];
            $category = $_POST["category"];
            $unit_type = $_POST["unit"];
            $brand = $_POST["brand"];
            $pprice = $_POST["pprice"];
            $sprice = $_POST["sprice"];
            $supplier = $_POST["supplier"];
            $stock_quantity = isset($_POST["stock_quantity"]) ? intval($_POST["stock_quantity"]) : 0;

            $stmt = $conn->prepare("UPDATE products SET product_name=?, brand=?, category=?, unit_type=?, purchase_price=?, sale_price=?, supplier_name=?, stock_quantity=? WHERE product_id=?");
            $stmt->bind_param("ssssddssi", $pname, $brand, $category, $unit_type, $pprice, $sprice, $supplier, $stock_quantity, $product_id);
            
            try {
                $stmt->execute();
                header("Location: ../pages/edit_product.php?product_id={$product_id}&msg=updated");
                exit();
            } catch (mysqli_sql_exception $e) {
                error_log("update_product - Database Error: " . $e->getMessage());
                header("Location: ../pages/edit_product.php?product_id={$product_id}&msg=error");
                exit();
            }
        }

        // Update Customer
        elseif($action == "update_customer"){
            $customer_id = $_POST["customer_id"];
            $cname = $_POST["cname"];
            $email = $_POST["email"];
            $phone = $_POST["phone"];
            $address = $_POST["address"];
            $city = $_POST["city"];
            $state = $_POST["state"];

            $stmt = $conn->prepare("UPDATE customers SET customer_name=?, email=?, phone=?, address=?, city=?, state=? WHERE customer_id=?");
            $stmt->bind_param("ssssssI", $cname, $email, $phone, $address, $city, $state, $customer_id);
            
            try {
                $stmt->execute();
                header("Location: ../pages/customer.php?msg=updated");
                exit();
            } catch (mysqli_sql_exception $e) {
                error_log("update_customer - Database Error: " . $e->getMessage());
                header("Location: ../pages/customer.php?msg=error");
                exit();
            }
        }

        // Update Supplier
        elseif($action == "update_supplier"){
            $supplier_id = $_POST["supplier_id"];
            $sname = $_POST["sname"];
            $email = $_POST["email"];
            $phone = $_POST["phone"];
            $cont_person = $_POST["cont_person"];
            $address = $_POST["address"];
            $city = $_POST["city"];
            $state = $_POST["state"];

            $stmt = $conn->prepare("UPDATE suppliers SET supplier_name=?, email=?, phone=?, contact_person=?, address=?, city=?, state=? WHERE supplier_id=?");
            $stmt->bind_param("sssssssi", $sname, $email, $phone, $cont_person, $address, $city, $state, $supplier_id);
            
            try {
                $stmt->execute();
                header("Location: ../pages/supplier.php?msg=updated");
                exit();
            } catch (mysqli_sql_exception $e) {
                error_log("update_supplier - Database Error: " . $e->getMessage());
                header("Location: ../pages/supplier.php?msg=error");
                exit();
            }
        }

        // Update User
        elseif($action == "update_user"){
            $user_id = $_POST["user_id"];
            $fname = $_POST["fname"];
            $email = $_POST["email"];
            $uname = $_POST["uname"];
            $phone = isset($_POST["phone"]) ? $_POST["phone"] : null;
            $role = $_POST["role"];
            $pass = $_POST["pass"];
            $cpass = $_POST["cpass"];

            if (!empty($pass)) {
                if ($pass !== $cpass) {
                    header("Location: ../pages/edit_user.php?user_id={$user_id}&msg=mismatch");
                    exit();
                }
                $hashed_pass = password_hash($pass, PASSWORD_BCRYPT);
                $stmt = $conn->prepare("UPDATE users SET full_name=?, email=?, username=?, phone=?, role=?, password=? WHERE user_id=?");
                $stmt->bind_param("ssssssi", $fname, $email, $uname, $phone, $role, $hashed_pass, $user_id);
            } else {
                $stmt = $conn->prepare("UPDATE users SET full_name=?, email=?, username=?, phone=?, role=? WHERE user_id=?");
                $stmt->bind_param("sssssi", $fname, $email, $uname, $phone, $role, $user_id);
            }
            
            try {
                $stmt->execute();
                header("Location: ../pages/setting_users.php?msg=updated");
                exit();
            } catch (mysqli_sql_exception $e) {
                error_log("update_user - Database Error: " . $e->getMessage());
                header("Location: ../pages/setting_users.php?msg=error");
                exit();
            }
        }

        // Update Purchase
        elseif($action == "update_purchase"){
            $purchase_id = $_POST["purchase_id"];
            $supplier_id = $_POST["supplier_id"];
            $product_id = $_POST["product_id"];
            $quantity = $_POST["quantity"];
            $purchase_date = $_POST["purchase_date"];
            $payment_status = $_POST["payment_status"];

            // 1. Get old data for stock reversion
            $old_stmt = $conn->prepare("SELECT product_id, quantity FROM purchases WHERE purchase_id = ?");
            $old_stmt->bind_param("i", $purchase_id);
            $old_stmt->execute();
            $old_res = $old_stmt->get_result();
            $old_purchase = $old_res->fetch_assoc();

            // 2. Revert old stock
            $rev_stmt = $conn->prepare("UPDATE products SET stock_quantity = stock_quantity - ? WHERE product_id = ?");
            $rev_stmt->bind_param("ii", $old_purchase['quantity'], $old_purchase['product_id']);
            $rev_stmt->execute();

            // 3. Get new product price for total calculation
            $stmt_price = $conn->prepare("SELECT purchase_price FROM products WHERE product_id = ?");
            $stmt_price->bind_param("i", $product_id);
            $stmt_price->execute();
            $price_res = $stmt_price->get_result();
            $price_row = $price_res->fetch_assoc();
            $total_amount = $price_row['purchase_price'] * $quantity;

            // 4. Update the purchase record
            $stmt = $conn->prepare("UPDATE purchases SET supplier_id=?, product_id=?, quantity=?, total_amount=?, purchase_date=?, payment_status=? WHERE purchase_id=?");
            $stmt->bind_param("iiidssi", $supplier_id, $product_id, $quantity, $total_amount, $purchase_date, $payment_status, $purchase_id);
            
            try {
                $stmt->execute();

                // 5. Apply new stock
                $app_stmt = $conn->prepare("UPDATE products SET stock_quantity = stock_quantity + ? WHERE product_id = ?");
                $app_stmt->bind_param("ii", $quantity, $product_id);
                $app_stmt->execute();

                header("Location: ../pages/edit_purchase.php?purchase_id={$purchase_id}&msg=updated");
                exit();
            } catch (mysqli_sql_exception $e) {
                error_log("update_purchase - Database Error: " . $e->getMessage());
                header("Location: ../pages/edit_purchase.php?purchase_id={$purchase_id}&msg=error");
                exit();
            }
        }

        // Update Sale
        elseif($action == "update_sale"){
            $sale_id = $_POST["sale_id"];
            $customer_id = $_POST["customer_id"];
            $product_id = $_POST["product_id"];
            $quantity = $_POST["quantity"];
            $sale_date = $_POST["sale_date"];
            $payment_status = $_POST["payment_status"];
            $order_status = $_POST["order_status"];

            // 1. Get old data for stock reversion
            $old_stmt = $conn->prepare("SELECT product_id, quantity FROM sales WHERE sale_id = ?");
            $old_stmt->bind_param("i", $sale_id);
            $old_stmt->execute();
            $old_res = $old_stmt->get_result();
            $old_sale = $old_res->fetch_assoc();

            // 2. Revert old stock
            $rev_stmt = $conn->prepare("UPDATE products SET stock_quantity = stock_quantity + ? WHERE product_id = ?");
            $rev_stmt->bind_param("ii", $old_sale['quantity'], $old_sale['product_id']);
            $rev_stmt->execute();

            // 3. Get new product price for total calculation
            $stmt_price = $conn->prepare("SELECT sale_price FROM products WHERE product_id = ?");
            $stmt_price->bind_param("i", $product_id);
            $stmt_price->execute();
            $price_res = $stmt_price->get_result();
            $price_row = $price_res->fetch_assoc();
            $total_amount = $price_row['sale_price'] * $quantity;

            // 4. Update the sale record
            $stmt = $conn->prepare("UPDATE sales SET customer_id=?, product_id=?, quantity=?, total_amount=?, sale_date=?, payment_status=?, order_status=? WHERE sale_id=?");
            $stmt->bind_param("iiidsssi", $customer_id, $product_id, $quantity, $total_amount, $sale_date, $payment_status, $order_status, $sale_id);
            
            try {
                $stmt->execute();
                
                // 5. Apply new stock
                $app_stmt = $conn->prepare("UPDATE products SET stock_quantity = stock_quantity - ? WHERE product_id = ?");
                $app_stmt->bind_param("ii", $quantity, $product_id);
                $app_stmt->execute();

                header("Location: ../pages/edit_sale.php?sale_id={$sale_id}&msg=updated");
                exit();
            } catch (mysqli_sql_exception $e) {
                error_log("update_sale - Database Error: " . $e->getMessage());
                header("Location: ../pages/edit_sale.php?sale_id={$sale_id}&msg=error");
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
