<?php
include "../config/database.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Delete Post Status</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            background: linear-gradient(135deg, #c9d6ff, #e2e2e2);
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .message-box {
            background-color: rgba(255, 255, 255, 0.95);
            color: #0e0373ff;
            padding: 60px 80px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
            max-width: 600px;
        }
        .message-box h1 {
            font-size: 42px;
            margin-bottom: 20px;
        }
        .message-box h1.success {
            color: #0e0373ff;
        }
        .message-box h1.error, .message-box h1.notfound {
            color: #e74c3c;
        }
        .message-box p {
            font-size: 22px;
            margin-bottom: 30px;
        }
        .message-box a {
            display: inline-block;
            padding: 15px 30px;
            font-size: 18px;
            background-color: #0e0373ff;
            color: #fff;
            border-radius: 8px;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }
        .message-box a:hover {
            background-color: #0e0373ff;
        }
    </style>
</head>
<body>
    <div class="message-box">
    <?php
    if (isset($_GET['id']) && is_numeric($_GET['id'])) {
        $post_id = (int)$_GET['id'];

        $sql = "DELETE FROM blogs WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $post_id);

        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                echo "<h1 class='success'>Success!</h1>";
                echo "<p>Post deleted successfully!</p>";
            } else {
                echo "<h1 class='notfound'>Not Found!</h1>";
                echo "<p>Post not found or already deleted.</p>";
            }
        } else {
            echo "<h1 class='error'>Error!</h1>";
            echo "<p>Error: " . $stmt->error . "</p>";
        }

        $stmt->close();
    } else {
        echo "<h1 class='error'>Invalid Request</h1>";
        echo "<p>No valid post ID provided.</p>";
    }

    $conn->close();
    ?>
    <a href="admin.php">⬅ Back to Admin Panel</a>
    </div>
</body>
</html>
