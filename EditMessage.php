<?php
require "connection.php";
require "header.php";
if (!isset($_GET['id'])) {
    echo "<script>alert('No Message ID provided.'); window.location.href='DisplayMessages.php';</script>";
    exit();
}

$id = intval($_GET['id']);
$sql = "select * from message where message_id = $id";
$result = $con->query($sql);

if ($result->num_rows == 0) {
    echo "<script>alert('Message not found.'); window.location.href='DisplayMessages.php';</script>";
    exit();
}

$row = $result->fetch_assoc();

if (isset($_POST['update'])) {
    $content = $_POST['content'];
    $update_sql = "update message set content = '$content' where message_id = $id";
    if ($con->query($update_sql)) {
        echo "<script>alert('Message Updated!'); window.location.href='DisplayMessages.php';</script>";
    } else {
        echo "<script>alert('Failed to update message: " . $con->error . "');</script>";
    }
}
?>

<link rel="stylesheet" href="style.css">

<div class="form-container">
    <h2 class="form-heading">Edit Message</h2>
    <form method="post">
        <label for="content">Content:</label><br>
        <textarea name="content" id="content" rows="6" cols="50" required class="textarea-box"><?php echo htmlspecialchars($row['content']); ?></textarea><br><br>
        <input type="submit" name="update" value="Update Message" class="submit-btn">
    </form>
    <br>
    <a href="DisplayMessages.php"><button class="back-btn">Back to Messages</button></a>
</div>
<?php require "footer.php"?>