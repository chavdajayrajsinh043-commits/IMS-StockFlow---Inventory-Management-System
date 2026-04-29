<?php 
require_once "../config/auth_helper.php";
require_role('Admin');
include "../includes/header.php"; ?>
<div class="add-user">
    <div class="add-container">
        <div class="add-box">
            <div class="forms-head">
                <h1>Add User</h1>
            </div>
            <div class="set-border"></div>

            <form action="../config/insert.php" method="POST">
                <div class="form-container">
                    <input type="hidden" name="file" value="add_user">
                    <div class="form-input">
                        <label for="fname">Full Name<span class="star">*</span></label>
                        <input type="text" name="fname" id="fname" placeholder="Enter Full Name" required>
                    </div>
                    <div class="form-input">
                        <label for="mail">Email <span class="star">*</span></label>
                        <input type="email" name="email" id="mail" placeholder="Enter Email Address" required>
                    </div>
                    <div class="form-input">
                        <label for="uname">User Name<span class="star">*</span></label>
                        <input type="text" name="uname" id="uname" placeholder="Enter User Name" required>
                    </div>
                    <div class="form-input">
                        <label for="phone">Phone</label>
                        <input type="tel" name="phone" id="phone" placeholder="Enter Phone Number">
                    </div>
                    <div class="form-input">
                        <label for="role">Role<span class="star">*</span></label>
                        <select name="role" id="role" required>
                            <option value="">Select Role</option>
                            <option value="Admin">Admin</option>
                            <option value="Manager">Manager</option>
                            <option value="Staff">Staff</option>
                        </select>
                    </div>
                    <div class="form-input">
                        <label for="pass">Password<span class="star">*</span></label>
                        <div class="pass-toggle">
                            <input type="password" name="pass" id="pass" placeholder="Enter Password" required>
                            <i class="fa-regular fa-eye-slash"></i>
                        </div>
                    </div>
                    <div class="form-input">
                        <label for="cpass">Confirm Password<span class="star">*</span></label>
                        <div class="pass-toggle">
                            <input type="password" name="cpass" id="cpass" placeholder="Re-Enter Password" required>
                            <i class="fa-regular fa-eye-slash"></i>
                        </div>
                    </div>
                </div>
                <div class="set-border"></div>
                <div class="set-button">
                    <button type="submit" class="btnsave">Save</button>
                    <button type="reset" class="btnreset">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="../assets/js/script.js"></script>
</body>

</html>
