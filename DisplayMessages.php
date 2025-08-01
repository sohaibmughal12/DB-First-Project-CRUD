<?php
require "connection.php";
require "header.php";
$sql = "select m.message_id, a.title as ad_title, u.name as user_name, m.content, m.send_date
        from message m
        left join ad a on m.ad_id = a.ad_id
        left join user u on m.user_id = u.user_id
        order by m.send_date desc"; 
$result = $con->query($sql);
?>

<link rel="stylesheet" href="style.css">

<h2 class="table-heading">All Messages</h2>

<?php
if ($result->num_rows > 0) {
    echo "<table class='custom-table'>
            <tr>
                <th>Message ID</th>
                <th>Ad Title</th>
                <th>User Name</th>
                <th>Content</th>
                <th>Send Date</th>
                <th>Actions</th>
            </tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['message_id']}</td>
                <td>" . ($row['ad_title'] ?? 'N/A') . "</td>
                <td>" . ($row['user_name'] ?? 'N/A') . "</td>
                <td>{$row['content']}</td>
                <td>{$row['send_date']}</td>
                <td>
                    <a href='EditMessage.php?id={$row['message_id']}'><button class='edit-btn'>Edit</button></a>
                    <a href='DeleteMessage.php?id={$row['message_id']}' onclick=\"return confirm('Are you sure you want to delete this message?');\"><button class='delete-btn'>Delete</button></a>
                </td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "<p class='no-record-msg'>No messages found.</p>";
}
?>

<br>
<a href="AddMessage.php"><button class="add-btn">Send New Message</button></a>
<?php require "footer.php"?>