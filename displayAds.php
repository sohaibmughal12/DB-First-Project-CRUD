<?php
require "connection.php";
require "header.php";
?>

<link rel="stylesheet" href="style.css">

<h2 class="ads-heading">All Ads</h2>

<?php
$sql = "select a.ad_id, u.name as user_name, c.name as category_name, a.title, a.description, a.price, a.posted_date
        from ad a
        left join user u on a.user_id = u.user_id
        left join category c on a.category_id = c.category_id
        order by a.posted_date desc";
$result = $con->query($sql);

if ($result->num_rows > 0) {
    echo "<table class='ads-table'>
            <tr>
                <th>Ad ID</th>
                <th>User Name</th>
                <th>Category Name</th>
                <th>Title</th>
                <th>Description</th>
                <th>Price</th>
                <th>Posted Date</th>
                <th>Actions</th>
            </tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['ad_id']}</td>
                <td>" . ($row['user_name'] ?? 'N/A') . "</td>
                <td>" . ($row['category_name'] ?? 'N/A') . "</td>
                <td>{$row['title']}</td>
                <td>{$row['description']}</td>
                <td>{$row['price']}</td>
                <td>{$row['posted_date']}</td>
                <td>
                    <a href='updateAd.php?ad_id={$row['ad_id']}'><button class='action-btn edit-btn'>Edit</button></a>
                    <a href='deleteAd.php?ad_id={$row['ad_id']}' onclick=\"return confirm('Are you sure you want to delete this ad?');\"><button class='action-btn delete-btn'>Delete</button></a>
                    <a href='AddMessage.php?ad_id={$row['ad_id']}'><button class='action-btn message-btn'>Message User</button></a>
                </td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "<p class='no-ads-text'>No ads found.</p>";
}
?>

<br>
<a href="addAd.php"><button class="add-ad-btn">Add New Ad</button></a>