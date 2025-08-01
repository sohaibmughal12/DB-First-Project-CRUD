<?php
require "connection.php";
require "header.php";

$uid = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $number = $_POST['number'];

    $sql = "INSERT INTO user_phone (user_id, phone_number) VALUES ($uid, '$number')";
    if ($con->query($sql)) {
        echo "<script>alert('Phone Added');
              window.location.href='ViewPhoneNumbers.php?user_id=$uid';</script>";
    } else {
        echo "<script>alert('Error adding phone number: " . $con->error . "');</script>";
    }
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Phone Number</title>
    <link rel="stylesheet" href="style.css"> <!-- existing style -->
    <style>
        .form-container {
            max-width: 400px;
            margin: 50px auto;
            padding: 25px;
            background-color: #f9f9f9;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        .form-container h2 {
            margin-bottom: 20px;
        }
        .form-container input[type="text"] {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        .form-container input[type="submit"],
        .form-container a button {
            margin-top: 15px;
            padding: 10px 20px;
            background-color: #007bff;
            border: none;
            border-radius: 6px;
            color: white;
            cursor: pointer;
        }
        .form-container input[type="submit"]:hover,
        .form-container a button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>📱 Add Phone Number</h2>
    <form method="post">
        <input type="text" name="number" placeholder="Enter phone number" required><br>
        <input type="submit" value="Add Phone">
    </form>
    <a href='ViewPhoneNumbers.php?user_id=<?php echo $uid; ?>'>
        <button>Back to Phone List</button>
    </a>
</div>

<?php require "footer.php"; ?>
</body>
</html>
