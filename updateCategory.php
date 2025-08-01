<?php
require "connection.php";
require "header.php";

if (!isset($_GET['category_id'])) {
    echo "<script>alert('No Category ID provided.'); window.location.href='viewCategory.php';</script>";
    exit();
}

$id = intval($_GET['category_id']);

// Fetch the existing category data
$result = $con->query("SELECT * FROM category WHERE category_id = $id");
if ($result->num_rows == 0) {
    echo "<script>alert('Category not found.'); window.location.href='viewCategory.php';</script>";
    exit();
}
$row = $result->fetch_assoc();

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $sql = "UPDATE category SET name='$name' WHERE category_id=$id";
    if ($con->query($sql) === true) {
        echo "<script>alert('Category updated successfully'); window.location.href='viewCategory.php';</script>";
    } else {
        echo "<script>alert('Error updating category: " . $con->error . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Category</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="edit-category-body">

<div class="edit-category-container">
    <h2 class="edit-category-heading">Edit Category</h2>

    <form method="post" class="edit-category-form">
        <label>Category Name:</label>
        <input type="text" name="name" value="<?= htmlspecialchars($row['name']) ?>" required class="edit-category-input">
        <br><br>
        <button type="submit" name="update" class="edit-category-button">Update Category</button>
        <a href="viewCategory.php"><button type="button" class="edit-category-button-back">Back to Categories</button></a>
    </form>
</div>

<?php require "footer.php"; ?>
</body>
</html>
