<?php
require 'connection.php';
require 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register User</title>
    <link rel="stylesheet" href="style.css">
    <style>
        
        form {
            max-width: 500px;
            margin: 40px auto;
            padding: 30px;
            background: #f9f9f9;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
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
            background-color: #007bff;
            color: white;
            cursor: pointer;
        }
        form input[type="submit"]:hover,
        form button:hover {
            background-color: #0056b3;
        }
        form a button {
            margin-left: 10px;
        }
        
    </style>
</head>
<body >

<form action="" method="post">
    <h1>Register User</h1>
    Name : <input type="text" name="user_name" required><br>
    Email : <input type="email" name="user_email" required><br>
    City : <input type="text" name="user_city" required><br>
    Street : <input type="text" name="user_street" required><br>
    Postal Code : <input type="text" name="user_postal_code" pattern="[0-9]{5}(-[0-9]{4})?" title="5-digit postal code (e.g. 12345 or 12345-6789)" required><br>
    
    <input type="submit" name="register" value="Register User">
    <a href="DisplayRegisterUser.php"><button type="button">View Users</button></a>
</form>

<?php
if (isset($_POST['register'])) {

    $name = $_POST['user_name'];
    $email = $_POST['user_email'];
    $city = $_POST['user_city'];
    $street = $_POST['user_street'];
    $postal_code = $_POST['user_postal_code'];

    if (empty($name) || empty($email) || empty($city) || empty($street) || empty($postal_code)) {
        echo "<script>alert(\"All fields are required.\");</script>";
    } else {
        $sql = "SELECT user_id FROM user WHERE email = '$email'";
        $result = $con->query($sql);

        if ($result->num_rows > 0) {
            echo "<script>alert(\"Email already exists. Please use a different email.\");</script>";
        } else {
            $query = "INSERT INTO user (name, email, city, street, postal_code) 
                      VALUES ('$name', '$email', '$city', '$street', '$postal_code')";

            if ($con->query($query) === true) {
                echo "<script>alert('User registered successfully!'); 
                      window.location.href='DisplayRegisterUser.php';</script>";
            } else {
                echo "<script>alert('Error registering user: " . $con->error . "');</script>";
            }
        }
    }
}

?>



</body>
</html>
