<?php
require "connection.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Ensure it's an integer
    $sql = "delete from message where message_id = $id";

    if ($con->query($sql)) {
        echo "<script>alert('Message Deleted');
        window.location.href='DisplayMessages.php';</script>";
    } else {
        echo "<script>alert('Delete Failed: " . $con->error . "'); window.location.href='DisplayMessages.php';</script>";
    }
} else {
    echo "<script>alert('Invalid Message ID provided.'); window.location.href='DisplayMessages.php';</script>";
}
?>