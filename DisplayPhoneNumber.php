<?php
require "connection.php";
$uid = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;

if ($uid === 0) {
    echo "<p>Invalid User ID provided.</p>";
    echo "<a href='DisplayRegisterUser.php'><button>Back to Users</button></a>";
    exit();
}

$query = "select phone_id, phone_number from user_phone where user_id = $uid";
$result = $con->query($query);

echo "<h2>Phone Numbers for User ID: {$uid}</h2>";

if ($result->num_rows > 0) {
    echo "<table border='1'>
            <tr><th>Phone ID</th><th>Phone Number</th><th>Action</th></tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . $row['phone_id'] . "</td>
                <td>" . $row['phone_number'] . "</td>
                <td><a href='DeletePhoneNumber.php?phone_id=" . $row['phone_id'] . "&user_id=" . $uid . "' onclick=\"return confirm('Are you sure you want to delete this phone number?');\"><button>Delete</button></a></td>
              </tr>";
    }

    echo "</table>";
} else {
    echo "<p>No phone numbers found for this user.</p>";
}
?>
<br>
<a href='AddPhoneNumber.php?user_id=<?php echo $uid; ?>'><button>Add New Phone Number</button></a>
<a href='DisplayRegisterUser.php'><button>Back to Users</button></a>