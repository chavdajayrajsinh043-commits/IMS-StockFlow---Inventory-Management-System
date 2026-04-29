<?php include "../includes/header.php" ?>
<?php include "../includes/navbar.php" ?>
<?php include "../includes/sidebar.php" ?>
<?php include "../includes/setting_head.php" ?>
<div class="setting-content">
    <div class="set-head">
        <span>Bussiness Information</span>
    </div>
    <div class="set-body">
        <form action="">
            <div class="set-input">
                <label for="comp">Company Name</label>
                <input type="text" name="" id="comp">
            </div>
            <div class="set-input">
                <label for="btype">Bussiness Type</label>
                <select name="" id="btype">
                    <option value="">Retail</option>
                    <option value="">Medical</option>
                </select>
            </div>
            <div class="set-input">
                <label for=" mail">Email Address</label>
                <input type="email" name="" id="mail">
            </div>
            <div class="set-input">
                <label for="phone">Mobile No</label>
                <input type="tel" name="" id="phone">
            </div>
            <div class="set-input">
                <label for="web">Website</label>
                <input type="url" name="" id="web">
            </div>
            <div class="set-input">
                <label for="add">Address</label>
                <input type="text" name="" id="add">
            </div>
            <div class="set-input">
                <label for="logo">Company Logo</label>
                <input type="file" name="" id="logo" placeholder="Select Logo">
            </div>
            <div class="set-button">
                <button type="submit" class="btnsave">Save Changes</button>
                <button type="reset" class="btnreset">Cancel</button>
            </div>
        </form>
    </div>
    <?php include "../includes/setting_foot.php" ?>
    <?php include "../includes/footer.php" ?>
