<?php
require "connection.php";

if (isset($_GET['phone_id']) && isset($_GET['user_id'])) {
    $phone_id = intval($_GET['phone_id']);
    $uid = intval($_GET['user_id']);

    $sql = "delete from user_phone where phone_id = $phone_id";
    if ($con->query($sql)) {
        echo "<script>
            alert('Number deleted');
            window.location.href='ViewPhoneNumbers.php?user_id=$uid';
        </script>";
    } else {
        echo "<script>alert('Error deleting: " . $con->error . "'); window.location.href='ViewPhoneNumbers.php?user_id=$uid';</script>";
    }
} else {
    echo "<script>alert('Invalid Phone ID or User ID provided.'); window.location.href='DisplayRegisterUser.php';</script>";
}
?>