<?php
require "connection.php";
require "header.php";
$userQuery = "select user_id, name from user";
$userResult = $con->query($userQuery);

$adQuery = "select ad_id, title from ad";
$adResult = $con->query($adQuery);

if (isset($_POST['submit'])) {
    $ad_id = $_POST['ad_id'];
    $user_id = $_POST['user_id'];
    $content = $_POST['content'];
    $date = date("Y-m-d H:i:s");

    $insertQuery = "insert into message (ad_id, user_id, content, send_date)
                    values ($ad_id, $user_id, '$content', '$date')";

    if ($con->query($insertQuery)) {
        echo "<script>alert('Message sent!'); window.location.href='DisplayMessages.php';</script>";
    } else {
        echo "<script>alert('Failed to send message: " . $con->error . "');</script>";
    }
}
?>

<link rel="stylesheet" href="style.css">

<h2 class="msg-heading">Send Message</h2>

<form class="msg-form" method="post">
    <label for="user">User:</label>
    <select name="user_id" id="user" required>
        <option value="">-- Select User --</option>
        <?php
        while ($row = $userResult->fetch_assoc()) {
            echo "<option value='{$row['user_id']}'>{$row['name']} (ID: {$row['user_id']})</option>";
        }
        ?>
    </select>

    <label for="ad">Ad:</label>
    <select name="ad_id" id="ad" required>
        <option value="">-- Select Ad --</option>
        <?php
        while ($row = $adResult->fetch_assoc()) {
            echo "<option value='{$row['ad_id']}'>{$row['title']} (ID: {$row['ad_id']})</option>";
        }
        ?>
    </select>

    <label for="content">Content:</label>
    <textarea name="content" id="content" rows="5" required></textarea>

    <input type="submit" name="submit" value="Send Message" class="send-btn">
</form>

<br>
<a href="DisplayMessages.php"><button class="view-msg-btn">View All Messages</button></a>
<?php require "footer.php"?>