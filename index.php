<?php
$con = mysqli_connect("localhost", "root", "") or die("Server not connected: " . mysqli_connect_error());

$db_check = "SHOW DATABASES LIKE 'olx'";
$result = $con->query($db_check);

if ($result->num_rows == 0) {
    $create_db = "CREATE DATABASE olx";
    if ($con->query($create_db) === TRUE) {
        require "create.php"; 
        echo "<script>window.location.href='index.php';</script>";
        exit();
    } else {
        die("Error creating database: " . $con->error);
    }
}

$con->select_db("olx") or die("Failed to select database: " . $con->error);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>OLX Pakistan</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
        integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>
    <?php require "header.php"; ?>
    <section class="section1">
        <div class="left_Categories">
            <div class="left_Categories_header">
                <h1>Categories
                    <div>
                        <a title="Add Category" href="addCategory.php">
                            <i class="fa-solid fa-plus"></i></a>
                    </div>
                </h1>
            </div>

            <ul>
                <?php
                $id = $_GET['category_id'] ?? null;
                $sql = "SELECT * FROM category";
                $result = $con->query($sql);
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<div class='categoryDUD'><a id='cateGoryDel' href='viewCategory.php?category_id={$row['category_id']}'>{$row['name']}</a>
                                <div>
                                <a id='updateDellCategory' href='updateCategory.php?category_id={$row['category_id']}'><i class='fas fa-edit'></i></a>
                                <a id='updateDellCategory' href='deleteCategory.php?category_id={$row['category_id']}' onclick=\"return confirm('Are you sure you want to delete this category?');\"><i class='fa-solid fa-trash'></i></a>
                                </div>
                            </div>";
                    }
                } else {
                    echo "<li>No categories found.</li>";
                }
                ?>
            </ul>
        </div>

        <div class="right">
            <?php
            $sql = "SELECT a.ad_id, a.title, a.description, a.price, a.posted_date, 
                                u.user_id, u.name as user_name, 
                                c.name as category_name 
                            FROM ad a
                            LEFT JOIN user u ON a.user_id = u.user_id
                            LEFT JOIN category c ON a.category_id = c.category_id";

            $result = $con->query($sql);
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<a href='SendMessage.php?user_id={$row['user_id']}&user_name={$row['user_name']}&category_name={$row['category_name']}&ad_id={$row['ad_id']}' class='card'>
                                <h1>{$row['title']}</h1>
                                <h3>Rs. {$row['price']}</h3>
                                <p>{$row['description']}</p>
                                <p><small>Posted on: {$row['posted_date']}</small></p>
                              </a>";
                }
            } else {
                echo "<p>No ads found. <a href='RegisterUser.php'>Register User</a></p>";
            }
            ?>
        </div>
    </section>
    <?php require "footer.php"; ?>
</body>

</html>