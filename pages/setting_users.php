<?php 
require_once "../config/auth_helper.php";
require_role('Admin');
include "../includes/header.php";
include "../includes/navbar.php";
include "../includes/sidebar.php";
include "../includes/setting_head.php";
require_once "../config/db_conn.php";

$q = isset($_GET['q']) ? trim($_GET['q']) : '';

$query = "SELECT * FROM users";
if ($q !== "") {
    $query .= " WHERE full_name LIKE ? OR username LIKE ? OR email LIKE ?";
}
$query .= " ORDER BY created_at DESC";

$stmt = $conn->prepare($query);
if ($q !== "") {
    $like = "%{$q}%";
    $stmt->bind_param("sss", $like, $like, $like);
}
$stmt->execute();
$result = $stmt->get_result();
?>
<div class="setting-content set-diff">
    <div class="overlay"></div>
    <div class="delete-box">
        <span>Delete User ?</span>
        <p>Are You Sure You Want to Delete This User ?</p>
        <div class="set-border"></div>
        <div class="delete-button">
            <button class="delete-cancel" type="button">Cancel</button>
            <button class="delete-delete" type="submit" form="user-delete-form">Delete</button>
        </div>
    </div>
    <div class="set-user">
        <div class="pages-head">
            <div class="title">
                <h2>Users & Roles</h2>
                <p>Manages Systems Users, Roles and Permissions. </p>
            </div>
            <div class="action">
                <form action="setting_users.php" method="GET" class="search-bar">
                    <button type="submit"><i class="fa fa-search"></i></button>
                    <input type="search" name="q" value="<?php echo htmlspecialchars($q); ?>" placeholder="Search Users...">
                </form>
                <a href="./add_user.php" class="action-btn">+ Add User</a>
            </div>
        </div>
        <div class="set-border"></div>
        <div class="set-title">
            <h3>System Users</h3>
        </div>
        
        <?php
        if (isset($_GET['msg'])) {
            if ($_GET['msg'] == 'success') {
                echo " <div class='alert data-success'>
                <span class='data-icon'>✔</span>
                <span>User added successfully</span>
            </div>";
            } else if ($_GET['msg'] == 'deleted') {
                echo " <div class='alert data-success'>
                <span class='data-icon'>✔</span>
                <span>User deleted successfully</span>
            </div>";
            } else if ($_GET['msg'] == 'updated') {
                echo " <div class='alert data-success'>
                <span class='data-icon'>✔</span>
                <span>User updated successfully</span>
            </div>";
            } else if ($_GET['msg'] == 'error') {
                echo "<div class='alert info'>
                <span class='data-icon'><i class='fa-solid fa-exclamation'></i></span>
                <span>Something Went Wrong!</span>
            </div>";
            }
        }
        ?>
        <table id="tbl-users" data-paginate="8">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Role</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Last Login</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                try {
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $userId = intval($row['user_id']);
                            
                            echo "<tr>
                                    <td>
                                        <div class='user-name'>
                                            <p>" . htmlspecialchars($row['full_name']) . "</p><span>" . htmlspecialchars($row['username']) . "</span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class='user-role'>" . htmlspecialchars($row['role']) . "</span>
                                    </td>
                                    <td>" . htmlspecialchars($row['email']) . "</td>
                                    <td>
                                        <span class='user-status'><i class='fa-solid fa-circle'></i> Active</span>
                                    </td>
                                    <td>" . htmlspecialchars($row['created_at']) . "</td>
                                    <td>
                                        <div class='actions'>
                                            <i class='fa-solid fa-ellipsis-vertical'></i>
                                            <div class='action-container'>
                                                <a class='view' href='user_detail.php?user_id={$userId}'><span><i class='fa-solid fa-eye'></i> View Detail</span></a>
                                                <a class='edit' href='edit_user.php?user_id={$userId}'><span><i class='fa-solid fa-pen'></i> Edit</span></a>
                                                <button type='button' class='delete action-delete' data-user-id='" . $userId . "'>
                                                    <span><i class='fa-solid fa-trash-can'></i> Delete</span>
                                                </button>
                                            </div>
                                        </div>
                                    </td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6'>No users found.</td></tr>";
                    }
                } catch (mysqli_sql_exception $e) {
                    error_log("setting_users.php - Database Error: " . $e->getMessage());
                    echo "<tr><td colspan='6'>An error occurred.</td></tr>";
                }
                ?>
            </tbody>
        </table>
        <div class="pagination-bar" id="pg-users" data-for="tbl-users"></div>
    </div>

    <form id="user-delete-form" action="../config/delete.php" method="POST" style="display:none;">
        <input type="hidden" name="action" value="delete_user">
        <input type="hidden" name="user_id" id="delete-user-id">
    </form>

    <?php include "../includes/setting_foot.php" ?>
    <?php include "../includes/footer.php" ?>
