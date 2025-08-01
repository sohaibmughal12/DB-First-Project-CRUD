<?php
    require "connection.php";
    require "header.php";

    $query = "SELECT * FROM user";
    $result = $con->query($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registered Users</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
         
            padding: 0;
        
        }

        h2 {
            text-align: center;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
            background-color: white;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 12px 15px;
            border: 1px solid #ddd;
            text-align: center;
        }

        th {
            background-color: #333;
            color: white;
        }

        td {
            color: #333;
        }

        button {
            padding: 8px 14px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background-color: #0056b3;
        }

        .register-btn {
            display: block;
            margin: 30px auto;
            padding: 10px 20px;
            font-size: 16px;
            background-color: #28a745;
            border-radius: 8px;
        }

        .register-btn:hover {
            background-color: #1e7e34;
        }

        a {
            text-decoration: none;
        }

        p {
            text-align: center;
            color: #555;
        }
    </style>
</head>
<body>

    <h2>Registered Users</h2>

    <?php
    if ($result->num_rows > 0) {
        echo "<table>
                <tr>
                    <th>User ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>City</th>
                    <th>Street</th>
                    <th>Postal Code</th>
                    <th colspan='5'>Actions</th>
                </tr>";
        while($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>".$row["user_id"]."</td>
                    <td>".$row["name"]."</td>
                    <td>".$row["email"]."</td>
                    <td>".$row["city"]."</td>
                    <td>".$row["street"]."</td>
                    <td>".$row["postal_code"]."</td>
                    <td><a href='UpdateUser.php?user_id=".$row['user_id']."'><button>Edit</button></a></td>
                    <td ><a  href='DeleteUser.php?user_id=".$row['user_id']."' onclick=\"return confirm('Are you sure you want to delete this user? This will also delete associated phones, ads, and messages!');\"><button style='background-color:red;'>Delete</button></a></td>
                    <td><a href='ViewPhoneNumbers.php?user_id=".$row['user_id']."'><button>View/Add Phones</button></a></td>
                    <td><a href='addCategory.php?user_id=".$row['user_id']."'><button>Add Category</button></a></td>
                    <td><a href='addAd.php?user_id=".$row['user_id']."'><button>Create Ad</button></a></td>
                </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No users found.</p>";
    }
    ?>

    <a href='RegisterUser.php'>
        <button class="register-btn">➕ Register New User</button>
    </a>
   
    <?php require "footer.php"?>
</body>
</html>
