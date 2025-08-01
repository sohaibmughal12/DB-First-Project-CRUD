<?php
require "connection.php";

if (isset($_GET['user_id'])) {
    $uid = intval($_GET['user_id']); // Ensure it's an integer
    $sql = "delete from user where user_id = $uid";

    if ($con->query($sql)) {
        echo "<script>alert('User Deleted'); window.location.href='DisplayRegisterUser.php';</script>";
    } else {
        echo "<script>alert('Error deleting user: " . $con->error . "'); window.location.href='DisplayRegisterUser.php';</script>";
    }
} else {
    echo "<script>alert('Invalid User ID provided.'); window.location.href='DisplayRegisterUser.php';</script>";
}
?>