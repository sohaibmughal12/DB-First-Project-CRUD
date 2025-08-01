<?php
require "connection.php";
require "header.php";

if (isset($_POST['add'])) {
    $name = $_POST['name'];

    $sql = "INSERT INTO category (name) VALUES ('$name')";

    if ($con->query($sql) === true) {
        echo "<script>alert('Category added successfully'); window.location.href='viewCategory.php';</script>";
    } else {
        echo "<script>alert('Error adding category: " . $con->error . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Category</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .form-container {
            max-width: 500px;
            margin: 50px auto;
            padding: 30px;
            background-color: #f9f9f9;
            border-radius: 10px;
            box-shadow: 0 0 8px rgba(0,0,0,0.1);
            text-align: center;
        }
        .form-container input[type="text"] {
            width: 90%;
            padding: 10px;
            margin: 15px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        .form-container button {
            padding: 10px 25px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        .form-container button:hover {
            background-color: #0056b3;
        }
        .form-container a button {
            margin-top: 15px;
            background-color: #6c757d;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>➕ Add Category</h2>
    <form method="post">
        <input type="text" name="name" placeholder="Enter category name" required><br>
        <button type="submit" name="add">Add Category</button>
    </form>
    <a href="viewCategory.php"><button type="button">Back to Categories</button></a>
</div>

<?php require "footer.php"; ?>
</body>
</html>
