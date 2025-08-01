<?php
require "connection.php";
require "header.php";

$result = $con->query("SELECT * FROM category");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Categories</title>
    <link rel="stylesheet" href="style.css"> <!-- header/footer CSS -->
    <style>
        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 25px;
            background: #f8f9fa;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #ccc;
        }
        th {
            background-color: #343a40;
            color: white;
            padding: 10px;
        }
        td {
            padding: 10px;
        }
        .btn {
            padding: 8px 16px;
            margin: 4px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
        }
        .btn:hover {
            background-color: #0056b3;
        }
        .btn-danger {
            background-color: #dc3545;
        }
        .btn-danger:hover {
            background-color: #b02a37;
        }
        .btn-success {
            background-color: #28a745;
        }
        .btn-success:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>📂 All Categories</h2>

    <?php
    if ($result->num_rows > 0) {
        echo "<table>
                <tr>
                    <th>Category ID</th>
                    <th>Name</th>
                    <th>Actions</th>
                </tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>" . $row['category_id'] . "</td>
                    <td>" . htmlspecialchars($row['name']) . "</td>
                    <td>
                        <a href='updateCategory.php?category_id=" . $row['category_id'] . "'><button class='btn btn-success'>Edit</button></a>
                        <a href='deleteCategory.php?category_id=" . $row['category_id'] . "' onclick=\"return confirm('Are you sure you want to delete this category?');\"><button class='btn btn-danger'>Delete</button></a>
                    </td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No categories found.</p>";
    }
    ?>

    <br>
    <a href="addCategory.php"><button class="btn">Add New Category</button></a>
</div>

<?php require "footer.php"; ?>
</body>
</html>
