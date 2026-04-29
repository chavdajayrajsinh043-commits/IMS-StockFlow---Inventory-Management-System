<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Checks if the user is logged in.
 * If not, redirects to the login page.
 */
function check_auth() {
    // List of pages that DON'T require authentication
    $public_pages = ['login.php'];
    $current_page = basename($_SERVER['PHP_SELF']);

    if (!isset($_SESSION['user_id']) && !in_array($current_page, $public_pages)) {
        header("Location: login.php");
        exit();
    }

    // If logged in and trying to access login page, redirect to dashboard
    if (isset($_SESSION['user_id']) && $current_page === 'login.php') {
        header("Location: dashboard.php");
        exit();
    }
}

/**
 * Checks if the user has a specific role.
 */
function has_role($role) {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === $role;
}

/**
 * Requires a specific role or redirects to dashboard.
 */
function require_role($role) {
    if (!has_role($role)) {
        header("Location: dashboard.php?msg=unauthorized");
        exit();
    }
}
?>
