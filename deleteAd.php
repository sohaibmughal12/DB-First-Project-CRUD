<?php
require "connection.php";

if (isset($_GET['ad_id'])) {
    $ad_id = intval($_GET['ad_id']); // Ensure it's an integer
    $sql = "delete from ad where ad_id = $ad_id";

    if ($con->query($sql)) {
        echo "<script>alert('Ad deleted successfully!'); window.location.href='displayAds.php';</script>";
    } else {
        echo "<script>alert('Failed to delete ad: " . $con->error . "'); window.location.href='displayAds.php';</script>";
    }
} else {
    echo "<script>alert('Invalid Ad ID provided.'); window.location.href='displayAds.php';</script>";
}
?>