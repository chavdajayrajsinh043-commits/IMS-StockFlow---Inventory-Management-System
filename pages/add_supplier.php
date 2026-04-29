<?php include "../includes/header.php"; ?>
<div class="add-supplier">
    <div class="add-container">
        <div class="add-box">
            <div class="forms-head">
                <h1>Add Supplier</h1>
            </div>
            <div class="set-border"></div>

            <form action="../config/insert.php" method="POST">
                <div class="form-container">
                    <input type="hidden" name="file" value="add_supplier">
                    <div class="form-input">
                        <label for="sname">Supplier Name<span class="star">*</span></label>
                        <input type="text" name="sname" id="sname" placeholder="Enter Supplier Name" required>
                    </div>
                      <div class="form-input">
                        <label for="mail">Email<span class="star">*</span></label>
                        <input type="email" name="email" id="mail" placeholder="Enter Email Address" required>
                    </div>
                     <div class="form-input">
                        <label for="phone">Phone<span class="star">*</span></label>
                        <input type="tel" name="phone" id="phone" placeholder="Enter Phone Number" required>
                    </div>
                      <div class="form-input">
                        <label for="cont-person">Contact Person<span class="star">*</span></label>
                        <input type="text" name="cont_person" id="cont-person" placeholder="Enter Contact Person Name" required>
                    </div>
                    <div class="form-input">
                        <label for="address">Address<span class="star">*</span></label>
                        <textarea name="address" id="address" placeholder="Enter Detailed Address" required></textarea>
                    </div>
                    <div class="form-input">
                        <label for="city">City<span class="star">*</span></label>
                        <select name="city" id="city" required>
                            <option value="">Select City</option>
                            <option value="Mumbai">Mumbai</option>
                            <option value="Delhi">Delhi</option>
                            <option value="Bangalore">Bangalore</option>
                            <option value="Ahmedabad">Ahmedabad</option>
                            <option value="Chennai">Chennai</option>
                            <option value="Kolkata">Kolkata</option>
                        </select>
                    </div>
                    <div class="form-input">
                        <label for="State">State<span class="star">*</span></label>
                        <select name="state" id="State" required>
                            <option value="">Select State</option>
                            <option value="Maharashtra">Maharashtra</option>
                            <option value="Delhi">Delhi</option>
                            <option value="Karnataka">Karnataka</option>
                            <option value="Gujarat">Gujarat</option>
                            <option value="Tamil Nadu">Tamil Nadu</option>
                            <option value="West Bengal">West Bengal</option>
                        </select>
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
