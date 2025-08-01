<?php
require "connection.php";
require "header.php";

if (!isset($_GET['user_id'])) {
    echo "<script>alert('No User ID provided.'); window.location.href='DisplayRegisterUser.php';</script>";
    exit();
}

$uid = intval($_GET['user_id']);
$query = "SELECT * FROM user WHERE user_id = $uid";
$result = $con->query($query);
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
} else {
    echo "<script>alert('User not found.'); window.location.href='DisplayRegisterUser.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update User</title>
    <link rel="stylesheet" href="style.css"> <!-- existing header/footer styles -->
    <style>
        form {
            max-width: 500px;
            margin: 40px auto;
            padding: 30px;
            background: #f4f4f4;
            border-radius: 10px;
            box-shadow: 0 0 8px rgba(0, 0, 0, 0.15);
        }
        form h1 {
            text-align: center;
            margin-bottom: 25px;
        }
        form input[type="text"],
        form input[type="email"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        form input[type="submit"],
        form button {
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            background-color: #28a745;
            color: white;
            cursor: pointer;
        }
        form input[type="submit"]:hover,
        form button:hover {
            background-color: #218838;
        }
        form a button {
            margin-left: 10px;
        }
    </style>
</head>
<body>

<form action="" method="post">
    <h1>Update User</h1>
    Name : <input type="text" name="user_name" value="<?php echo htmlspecialchars($row['name']); ?>" required><br>
    Email : <input type="email" name="user_email" value="<?php echo htmlspecialchars($row['email']); ?>" required><br>
    City : <input type="text" name="user_city" value="<?php echo htmlspecialchars($row['city']); ?>" required><br>
    Street : <input type="text" name="user_street" value="<?php echo htmlspecialchars($row['street']); ?>" required><br>
    Postal Code : <input type="text" name="user_postal_code" value="<?php echo htmlspecialchars($row['postal_code']); ?>" pattern="[0-9]{5}(-[0-9]{4})?" title="5-digit postal code (e.g. 12345 or 12345-6789)" required><br>
    <input type="submit" name="update" value="Update User">
    <a href="DisplayRegisterUser.php"><button type="button">View Users</button></a>
</form>

<?php
if (isset($_POST['update'])) {
    $uid_post = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;
    if ($uid_post === 0) {
        echo "<script>alert('User ID missing for update.'); window.location.href='DisplayRegisterUser.php';</script>";
        exit();
    }

    $name = $_POST['user_name'];
    $email = $_POST['user_email'];
    $city = $_POST['user_city'];
    $street = $_POST['user_street'];
    $postal_code = $_POST['user_postal_code'];

    if (empty($name) || empty($email) || empty($city) || empty($street) || empty($postal_code)) {
        echo "<script>alert(\"All fields are required.\");</script>";
    } else {
        $sql_check_email = "SELECT user_id FROM user WHERE email = '$email' AND user_id != $uid_post";
        $result_check_email = $con->query($sql_check_email);

        if ($result_check_email->num_rows > 0) {
            echo "<script>alert(\"Email already exists for another user. Please use a different email.\");</script>";
        } else {
            $update = "UPDATE user SET name = '$name', email = '$email', city = '$city', street = '$street', postal_code = '$postal_code' WHERE user_id = $uid_post";

            if ($con->query($update)) {
                echo "<script>alert('User updated successfully!'); window.location.href='DisplayRegisterUser.php';</script>";
            } else {
                echo "<script>alert('Error updating user: " . $con->error . "');</script>";
            }
        }
    }
}
?>

<?php require "footer.php"; ?>
</body>
</html>
