<?php
require "connection.php";
require "header.php";
?>

<link rel="stylesheet" href="style.css">

<h2 class="add-ad-heading">Add Ad</h2>
<form class="add-ad-form" action="addAd.php" method="post">
    <label style="display:flex; justify-content: space-between;" for="user">User:<?php echo " <a style='color:black;'  href='RegisterUser.php'>Add User</a>";?></label>
    
    <select name="user_id" id="user" required>
        <option value="">Select User</option>
        <?php
        $userQuery = "select * from user";
        $userResult = $con->query($userQuery);
        while ($row = $userResult->fetch_assoc()) {
            echo "<option value='" . $row['user_id'] . "'>" . $row['name'] . " (ID: " . $row['user_id'] . ")</option>";
        }
        
        ?>
    </select>

    <label style="display:flex; justify-content: space-between;" for="category">Category:<?php echo " <a style='color:black;' href='addCategory.php'>Add Category</a>";?></label>
    <select name="category_id" id="category">
        <option value="">Select Category</option>
        <?php
        $categoryQuery = "select * from category";
        $categoryResult = $con->query($categoryQuery);
        while ($row = $categoryResult->fetch_assoc()) {
            echo "<option value='" . $row['category_id'] . "'>" . $row['name'] . "</option>";
        }
        ?>
    </select>
        
    <label for="title">Title:</label>
    <input type="text" name="title" id="title" required>

    <label for="description">Description:</label>
    <textarea name="description" id="description" required></textarea>

    <label for="price">Price:</label>
    <input type="number" step="0.01" name="price" id="price" required>

    <input type="submit" name="submit" value="Add Ad" class="submit-ad-btn">
   
</form>

<?php
if (isset($_POST['submit'])) {
    $user_id = $_POST['user_id'];
    $category_id = !empty($_POST['category_id']) ? $_POST['category_id'] : 'NULL';
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $date = date("Y-m-d H:i:s");

    $insertQuery = "insert into ad (user_id, category_id, title, description, price, posted_date)
                    values ($user_id, $category_id, '$title', '$desc', $price, '$date')";

    if ($con->query($insertQuery)) {
        echo "<script>alert('Ad added successfully'); window.location.href='displayAds.php';</script>";
    } else {
        echo "<script>alert('Failed to add ad: " . $con->error . "');</script>";
    }
}
require "footer.php";   
?>
