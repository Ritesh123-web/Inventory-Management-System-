<?php
session_start();
include "config/db.php";

// check if user logged in //
if (isset($_SESSION['name'])) {

    $name = $_SESSION['name'];

    // ===== AUTO LOGOUT ACTIVITY LOG ===== //
    mysqli_query($conn, "
        INSERT INTO activity_log (user, action, status)
        VALUES ('$name', 'Logout', 'Success')
    ");
}

// destroy session
session_destroy();

// redirect to login page
header("Location: login.php");
exit;
?>
