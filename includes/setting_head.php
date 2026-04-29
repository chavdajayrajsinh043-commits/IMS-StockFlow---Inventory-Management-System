<div class="setting">
    <div class="container-page">
        <div class="pages-wrapper">
            <div class="pages-head">
                <div class="title">
                    <h1>Setting</h1>
                    <p>Manage System Preferences and Configuration</p>
                </div>
            </div>
            <div class="setting-wrapper">
                <div class="setting-sidebar">
                    <ul>
                        <li><a href="./setting.php" class="<?php echo basename($_SERVER['PHP_SELF'])=='setting.php'?'set-active':''; ?>">General</a></li>
                        <li><a href="./setting_info.php" class="<?php echo basename($_SERVER['PHP_SELF'])=='setting_info.php'?'set-active':''; ?>">Business Info</a></li>
                        <li><a href="./setting_users.php" class="<?php echo basename($_SERVER['PHP_SELF'])=='setting_users.php'?'set-active':''; ?>">Users & Roles</a></li>
                        <li><a href="./setting_noti.php" class="<?php echo basename($_SERVER['PHP_SELF'])=='setting_noti.php'?'set-active':''; ?>">Notifications</a></li>
                        <li><a href="./setting_security.php" class="<?php echo basename($_SERVER['PHP_SELF'])=='setting_security.php'?'set-active':''; ?>">Security</a></li>
                        <li><a href="./setting_sys.php" class="<?php echo basename($_SERVER['PHP_SELF'])=='setting_sys.php'?'set-active':''; ?>">System</a></li>
                    </ul>
                </div>
