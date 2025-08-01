<?php
require "connection.php";
require "header.php";
echo "<link rel='stylesheet' href='style.css'>";

if (!isset($_GET['ad_id'])) {
    echo "<script>alert('No ad selected.'); window.location.href='index.php';</script>";
    exit();
}

$ad_id = $_GET['ad_id'];

$query = "
    SELECT a.ad_id, a.title, u.user_id, u.name as user_name, c.name as category_name
    FROM ad a
    LEFT JOIN user u ON a.user_id = u.user_id
    LEFT JOIN category c ON a.category_id = c.category_id
    WHERE a.ad_id = $ad_id
";

$result = $con->query($query);
if ($result->num_rows == 0) {
    echo "<script>alert('Ad not found.'); window.location.href='index.php';</script>";
    exit();
}
$row = $result->fetch_assoc();

if (isset($_POST['submit'])) {
    $content = $con->real_escape_string($_POST['content']);
    $date = date("Y-m-d H:i:s");

    $insertQuery = "INSERT INTO message (ad_id, user_id, content, send_date)
                    VALUES ({$row['ad_id']}, {$row['user_id']}, '$content', '$date')";

    if ($con->query($insertQuery)) {
        echo "<script>alert('Message sent!'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Failed to send message: {$con->error}');</script>";
    }
}
?>

<style>
.send-msg-container {
    width: 60%;
    margin: 30px auto;
    padding: 20px;
    border: 1px solid #ccc;
    border-radius: 12px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    font-family: Arial, sans-serif;
    background-color: #f9f9f9;
}
.send-msg-container h2 {
    text-align: center;
    color: #333;
}
.send-msg-container .info {
    margin-bottom: 15px;
    font-weight: bold;
}
.send-msg-container textarea {
    width: 100%;
    padding: 10px;
    font-size: 14px;
    border-radius: 6px;
    border: 1px solid #ccc;
}
.send-msg-container input[type="submit"] {
    padding: 10px 20px;
    background-color: #007bff;
    border: none;
    color: white;
    border-radius: 6px;
    cursor: pointer;
    margin-top: 10px;
}
.send-msg-container input[type="submit"]:hover {
    background-color: #0056b3;
}
</style>

<div class="send-msg-container">
    <h2>Send Message</h2>

    <div class="info">To: <?= htmlspecialchars($row['user_name']) ?></div>
    <div class="info">Category: <?= htmlspecialchars($row['category_name']) ?></div>

    <form method="post">
        <label for="content">Message:</label><br>
        <textarea name="content" id="content" rows="5" required></textarea><br>
        <input type="submit" name="submit" value="Send">
    </form>
</div>

<?php require "footer.php"; ?>
