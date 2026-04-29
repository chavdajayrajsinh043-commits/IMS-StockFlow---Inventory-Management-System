<?php
require_once "../config/auth_helper.php";
require_role('Admin');
include "../includes/header.php";
include "../includes/navbar.php";
include "../includes/sidebar.php";
require_once "../config/db_conn.php";

$user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;
if ($user_id <= 0) {
    header('Location: setting_users.php?msg=error');
    exit();
}

$stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    header('Location: setting_users.php?msg=error');
    exit();
}

$user = $result->fetch_assoc();
?>
<div class="product">
    <div class="container-page">
        <div class="pages-wrapper">
            <div class="pages-head">
                <div class="title">
                    <h1>Edit User</h1>
                    <p>Update user roles and details.</p>
                </div>
                <div class="action">
                    <a href="setting_users.php" class="action-btn">Back to Users</a>
                </div>
            </div>
            <?php if (isset($_GET['msg']) && $_GET['msg'] === 'updated') : ?>
                <div class="alert data-success">
                    <span class="data-icon">✔</span>
                    <span>User updated successfully.</span>
                </div>
            <?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'mismatch') : ?>
                <div class="alert info" style="background: #fee2e2; color: #dc2626;">
                    <span class="data-icon"><i class="fa-solid fa-exclamation"></i></span>
                    <span>Passwords do not match.</span>
                </div>
            <?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'error') : ?>
                <div class="alert info">
                    <span class="data-icon"><i class="fa-solid fa-exclamation"></i></span>
                    <span>Unable to update user. Try again.</span>
                </div>
            <?php endif; ?>
            <div class="pages-table">
                <div class="edit-card">
                    <div class="edit-card-header">
                        <div>
                            <span class="code-badge">USR-<?php echo str_pad($user['user_id'], 4, '0', STR_PAD_LEFT); ?></span>
                            <h2>Edit <?php echo htmlspecialchars($user['full_name']); ?></h2>
                            <p class="subtext">Refine the user details and access role.</p>
                        </div>
                    </div>

                    <div class="form-note">Fields marked with <span class="star">*</span> are required. Leave passwords blank to keep current password.</div>

                    <form action="../config/update.php" method="POST">
                        <input type="hidden" name="action" value="update_user">
                        <input type="hidden" name="user_id" value="<?php echo intval($user['user_id']); ?>">
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="fname">Full Name <span class="star">*</span></label>
                                <input type="text" id="fname" name="fname" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email <span class="star">*</span></label>
                                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="uname">Username <span class="star">*</span></label>
                                <input type="text" id="uname" name="uname" value="<?php echo htmlspecialchars($user['username']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="phone">Phone</label>
                                <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                            </div>
                            <div class="form-group">
                                <label for="role">Role <span class="star">*</span></label>
                                <select id="role" name="role" required>
                                    <option value="Admin" <?php echo $user['role'] == 'Admin' ? 'selected' : ''; ?>>Admin</option>
                                    <option value="Manager" <?php echo $user['role'] == 'Manager' ? 'selected' : ''; ?>>Manager</option>
                                    <option value="Staff" <?php echo $user['role'] == 'Staff' ? 'selected' : ''; ?>>Staff</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="pass">New Password</label>
                                <input type="password" id="pass" name="pass" placeholder="Leave blank to keep current">
                            </div>
                            <div class="form-group">
                                <label for="cpass">Confirm Password</label>
                                <input type="password" id="cpass" name="cpass" placeholder="Leave blank to keep current">
                            </div>
                        </div>

                        <div class="form-actions">
                            <a href="setting_users.php" class="btnreset">Cancel</a>
                            <button type="submit" class="action-btn">Update User</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include "../includes/footer.php"; ?>
