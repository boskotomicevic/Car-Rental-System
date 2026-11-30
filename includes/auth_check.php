<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Function to restrict access based on role
 * @param string $required_role The role allowed to view the page ('customer' or 'agency')
 */
function restrict_access($required_role) {
    // If not logged in at all
    if (!isset($_SESSION['user_id'])) {
        header("Location: /car_rental/views/login.php?error=login_required");
        exit();
    }

    // If logged in but has the wrong role
    if ($_SESSION['role'] !== $required_role) {
        header("Location: /car_rental/index.php?error=unauthorized");
        exit();
    }
}
?>