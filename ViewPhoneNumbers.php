<?php
require "connection.php";
require "header.php";

$uid = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;

if ($uid === 0) {
    echo "<div class='container'><p class='error'>Invalid User ID provided.</p>
          <a href='DisplayRegisterUser.php'><button class='btn'>Back to Users</button></a></div>";
    require "footer.php";
    exit();
}

$query = "SELECT phone_id, phone_number FROM user_phone WHERE user_id = $uid";
$result = $con->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Phone Numbers</title>
    <link rel="stylesheet" href="style.css"> <!-- existing header/footer styles -->
    <style>
        .container {
            max-width: 800px;
            margin: 40px auto;
            padding: 20px;
            background: #f7f7f7;
            border-radius: 10px;
            box-shadow: 0 0 8px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #aaa;
        }
        th, td {
            padding: 12px;
            text-align: center;
        }
        th {
            background-color: #343a40;
            color: white;
        }
        .btn {
            margin: 10px;
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        .btn:hover {
            background-color: #0056b3;
        }
        .error {
            color: red;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>📞 Phone Numbers for User ID: <?php echo $uid; ?></h2>

    <?php
    if ($result->num_rows > 0) {
        echo "<table>
                <tr>
                    <th>Phone ID</th>
                    <th>Phone Number</th>
                    <th>Action</th>
                </tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>" . $row['phone_id'] . "</td>
                    <td>" . htmlspecialchars($row['phone_number']) . "</td>
                    <td><a href='DeletePhoneNumber.php?phone_id=" . $row['phone_id'] . "&user_id=" . $uid . "' onclick=\"return confirm('Are you sure you want to delete this phone number?');\">
                        <button class='btn'>Delete</button></a>
                    </td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No phone numbers found for this user.</p>";
    }
    ?>

    <br>
    <a href='AddPhoneNumber.php?user_id=<?php echo $uid; ?>'><button class='btn'>Add New Phone Number</button></a>
    <a href='DisplayRegisterUser.php'><button class='btn'>Back to Users</button></a>
</div>

<?php require "footer.php"; ?>
</body>
</html>
