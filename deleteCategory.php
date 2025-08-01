<?php
require "connection.php";

if (isset($_GET['category_id']) && !empty($_GET['category_id'])) {
    $id = intval($_GET['category_id']); // Ensure it's an integer

    $sql = "delete from category where category_id = $id";

    if ($con->query($sql) === true) {
        echo "<script>alert('Category deleted successfully'); window.location.href='viewCategory.php';</script>";
    } else {
        echo "<script>alert('Error deleting category: " . $con->error . "'); window.location.href='viewCategory.php';</script>";
    }
} else {
    echo "<script>alert('Invalid category ID.'); window.location.href='viewCategory.php';</script>";
}
?>