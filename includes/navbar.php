<div class="navbar">
    <div class="container">
        <div class="nav-container">
            <div class="nav-start">
                <img src="../assets/images/sflogo5.png" alt="sf logo">
                <div class="ver-line"></div>

                <form action="" class="search-box">
                    <button type="submit"><i class="fa fa-search"></i></button>
                    <input type="search" name="q" placeholder="Search Inventory...">
                </form>
            </div>
            <div class="nav-end">
                <a href="./add_product.php" class="add-product">+ Add Product</a>
                <a href=""><i class="fa-solid fa-bell"></i></a>
                <p><?php echo isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : 'User'; ?></p>
            </div>
        </div>
    </div>
</div>
