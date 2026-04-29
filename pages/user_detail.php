<?php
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
                    <h1>User Detail</h1>
                    <p>View the full record for this user.</p>
                </div>
                <div class="action">
                    <a href="setting_users.php" class="action-btn">Back to Users</a>
                    <a href="edit_user.php?user_id=<?php echo $user['user_id']; ?>" class="action-btn">Edit User</a>
                </div>
            </div>
            <div class="pages-table">
                <div class="product-detail-card">
                    <div class="detail-header">
                        <div>
                            <span class="code-badge">USR-<?php echo str_pad($user['user_id'], 4, '0', STR_PAD_LEFT); ?></span>
                            <h2><?php echo htmlspecialchars($user['full_name']); ?></h2>
                            <p class="subtext">A complete view of system user information.</p>
                            <div class="detail-tags">
                                <span class="tag"><?php echo htmlspecialchars($user['role']); ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="detail-grid">
                        <div class="detail-item full-width">
                            <label>User Code</label>
                            <p>USR-<?php echo str_pad($user['user_id'], 4, '0', STR_PAD_LEFT); ?></p>
                        </div>
                        <div class="detail-item">
                            <label>Full Name</label>
                            <p><?php echo htmlspecialchars($user['full_name']); ?></p>
                        </div>
                        <div class="detail-item">
                            <label>Username</label>
                            <p><?php echo htmlspecialchars($user['username']); ?></p>
                        </div>
                        <div class="detail-item">
                            <label>Email</label>
                            <p><?php echo htmlspecialchars($user['email']); ?></p>
                        </div>
                        <div class="detail-item">
                            <label>Phone</label>
                            <p><?php echo htmlspecialchars($user['phone'] ?? 'N/A'); ?></p>
                        </div>
                        <div class="detail-item">
                            <label>Role</label>
                            <p><?php echo htmlspecialchars($user['role']); ?></p>
                        </div>
                        <div class="detail-item">
                            <label>Created At</label>
                            <p><?php echo htmlspecialchars($user['created_at']); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include "../includes/footer.php"; ?>
