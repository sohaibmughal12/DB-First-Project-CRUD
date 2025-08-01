<?php
require "connection.php";
require "header.php";

if (!isset($_GET['ad_id'])) {
    echo "<script>alert('No Ad ID provided.'); window.location.href='displayAds.php';</script>";
    exit();
}

$ad_id = intval($_GET['ad_id']);
$sql = "select * from ad where ad_id = $ad_id";
$result = $con->query($sql);

if ($result->num_rows == 0) {
    echo "<script>alert('Ad not found.'); window.location.href='displayAds.php';</script>";
    exit();
}

$row = $result->fetch_assoc();

$userQuery = "select user_id, name from user";
$userResult = $con->query($userQuery);

$categoryQuery = "select category_id, name from category";
$categoryResult = $con->query($categoryQuery);

if (isset($_POST['update'])) {
    $user_id = $_POST['user_id'];
    $category_id = !empty($_POST['category_id']) ? $_POST['category_id'] : 'NULL';
    $title = $_POST['title'];
    $description = $_POST['description'];
    $price = $_POST['price'];

    $update = "update ad set user_id=$user_id, category_id=$category_id, title='$title',
               description='$description', price=$price where ad_id = $ad_id";

    if ($con->query($update)) {
        echo "<script>alert('Ad updated'); window.location.href='displayAds.php';</script>";
    } else {
        echo "<script>alert('Failed to update ad: " . $con->error . "');</script>";
    }
}
?>

<link rel="stylesheet" href="style.css">

<div class="form-container">
    <h2>Edit Ad</h2>
    <form method="post">
        <label>User:</label>
        <select name="user_id" required>
            <?php
            $userResult->data_seek(0);
            while ($u = $userResult->fetch_assoc()) {
                $selected = ($u['user_id'] == $row['user_id']) ? "selected" : "";
                echo "<option value='{$u['user_id']}' $selected>{$u['name']} (ID: {$u['user_id']})</option>";
            }
            ?>
        </select>

        <label>Category:</label>
        <select name="category_id">
            <option value="">Select Category</option>
            <?php
            $categoryResult->data_seek(0);
            while ($c = $categoryResult->fetch_assoc()) {
                $selected = ($c['category_id'] == $row['category_id']) ? "selected" : "";
                echo "<option value='{$c['category_id']}' $selected>{$c['name']}</option>";
            }
            ?>
        </select>

        <label>Title:</label>
        <input type="text" name="title" value="<?= htmlspecialchars($row['title']) ?>" required>

        <label>Description:</label>
        <textarea name="description" required><?= htmlspecialchars($row['description']) ?></textarea>

        <label>Price:</label>
        <input type="number" step="0.01" name="price" value="<?= htmlspecialchars($row['price']) ?>" required>

        <button type="submit" name="update">Update Ad</button>
    </form>
    <a href="displayAds.php"><button class="back-btn">Back to Ads</button></a>
</div>

<?php require "footer.php"; ?>
