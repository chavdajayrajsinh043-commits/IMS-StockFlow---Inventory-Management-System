<?php include "../includes/header.php" ?>
<?php include "../includes/navbar.php" ?>
<?php include "../includes/sidebar.php" ?>
<?php 
require_once "../config/auth_helper.php";
require_role('Admin');
include "../includes/setting_head.php" ?>
<div class="setting-content">
    <div class="set-head">
        <span>General Setting</span>
    </div>
    <div class="set-body">
        <form action="">
            <div class="set-input">
                <label for="sysname">System Name</label>
                <input type="text" name="" id="sysname">
            </div>
            <div class="set-input">
                <label for="curr">Default Currency</label>
                <select name="" id="curr">
                    <option value="">INR ₹</option>
                    <option value="">USD ₹</option>
                </select>
            </div>
            <div class="set-input">
                <label for="time">Timezone</label>
                <select name="" id="time">
                    <option value="">Asia/Kolkata</option>
                    <option value="">Asia/Delhi</option>
                </select>
            </div>
            <div class="set-button">
                <button type="submit" class="btnsave">Save Changes</button>
                <button type="reset" class="btnreset">Cancel</button>
            </div>
        </form>
    </div>
    <?php include "../includes/setting_foot.php" ?>
    <?php include "../includes/footer.php" ?>
