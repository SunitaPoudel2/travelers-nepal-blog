<?php
include "../config/database.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="admin-container">
    <aside class="sidebar">
        <h2> Travels</h2>
        <ul>
          <li><a href="dashboard.php"> Dashboard</a></li>
          <li><a href="add_post.php"> Add New Blog</a></li>
            <li><a href="admin.php"> Manage Blogs</a></li>
            <li><a href="manage_user.php"> Manage Users</a></li>
            <li><a href="registeradmin.php"> Register New User</a></li>
            <li><a href="../auth/logout.php"> Logout</a></li>
        </ul>
    </aside>



        
        <table>
            <tr>
                <th>ID</th>
                <th>Title</th>
                 <th>Author</th>
                <th>Content</th>
                <th>Image</th>
                 <th>Category</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
            <?php
 

$sql = "SELECT id, title, author, content, image, category, created_at FROM blogs ORDER BY created_at DESC";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row["id"] . "</td>";
        echo "<td>" . htmlspecialchars($row["title"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["author"] ?? 'Anonymous') . "</td>";
        echo "<td>" . htmlspecialchars(substr(strip_tags($row["content"]), 0, 50)) . "...</td>";
        echo "<td>";
        if (!empty($row["image"])) {
            echo "<img src='../uploads/" . htmlspecialchars($row["image"]) . "' alt='Blog Image' style='height:60px; border-radius:4px;'>";
        } else {
            echo "No Image";
        }
        echo "</td>";
        echo "<td>" . htmlspecialchars($row["category"] ?? 'Uncategorized') . "</td>";
        echo "<td>" . date('M j, Y', strtotime($row["created_at"])) . "</td>";
        echo "<td>";
        echo "<a href='edit_post.php?id=" . $row["id"] . "'>Edit</a> | ";
        echo "<a href='delete_post.php?id=" . $row["id"] . "' onclick='return confirm(\"Delete this post?\")'>Delete</a>";
        echo "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='8'>No posts found</td></tr>";
}
?>


    </main>
</div>
</body>
</html>
