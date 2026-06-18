<?php
include '../config/database.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid post ID.");
}
$post_id = intval($_GET['id']);

// Fetch the current blog post
$stmt = $conn->prepare("SELECT * FROM blogs WHERE id = ?");
$stmt->bind_param("i", $post_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<p style='text-align:center; font-family:Segoe UI, sans-serif; margin-top:50px; font-size:20px; color:#e74c3c;'>Post not found.</p>";
    echo "<p style='text-align:center;'><a href='admin.php' style='font-size:18px; color:#2980b9; text-decoration:none;'>⬅ Back to Admin Panel</a></p>";
    exit;
}

$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Post</title>
    <link rel="stylesheet" href="../assets/css/form.css"> <!-- Optional external CSS -->
    <style>
        body {
            font-family:'Times New Roman', Times, serif;
            background: #f9f9f9;
            margin: 0;
            padding: 0;
        }

        .form-container {
            max-width: 700px;
            margin: 50px auto;
            background: #fff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
        }

        label {
            display: block;
            margin: 15px 0 5px;
            font-weight: 600;
        }

        input[type="text"],
        textarea,
        input[type="file"] {
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }

        textarea {
            resize: vertical;
        }

        .actions {
            margin-top: 25px;
            text-align: center;
        }

        .actions input[type="submit"],
        .actions .button-link {
            padding: 10px 20px;
            background: #3498db;
            border: none;
            border-radius: 6px;
            color: #fff;
            font-size: 16px;
            text-decoration: none;
            margin: 5px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .actions .button-link:hover,
        .actions input[type="submit"]:hover {
            background: #2980b9;
        }

        .current-image {
            margin-top: 15px;
        }

        .current-image img {
            max-width: 100%;
            height: auto;
            border-radius: 6px;
            margin-top: 10px;
        }

        .message {
            text-align: center;
            color: green;
        }

        .error {
            text-align: center;
            color: red;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h1>Edit Post</h1>
    <form action="edit_post.php?id=<?= $post_id ?>" method="POST" enctype="multipart/form-data">
        <label for="title">Title:</label>
        <input type="text" name="title" value="<?= htmlspecialchars($row['title']) ?>" required>

        <label for="author">Author:</label>
        <input type="text" name="author" value="<?= htmlspecialchars($row['author']) ?>" required>

        <label for="category">Category:</label>
        <input type="text" name="category" value="<?= htmlspecialchars($row['category']) ?>">

        <label for="content">Content:</label>
        <textarea name="content" rows="8" required><?= htmlspecialchars($row['content']) ?></textarea>

        <label for="image">Change Image (optional):</label>
        <input type="file" name="image" accept="image/*">

        <div class="current-image">
            <strong>Current Image:</strong><br>
            <img src="<?= htmlspecialchars($row['image']) ?>" alt="Current Image">
        </div>

        <div class="actions">
            <input type="submit" name="update" value="Update Post">
            <a href="admin.php" class="button-link">Cancel</a>
        </div>
    </form>

    <?php
    // Handle form submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
        $title = htmlspecialchars(trim($_POST['title']));
        $content = htmlspecialchars(trim($_POST['content']));
        $category = htmlspecialchars(trim($_POST['category']));
        $author = htmlspecialchars(trim($_POST['author']));
        $image_path = $row['image']; // Default to existing image

        if (!empty($_FILES['image']['name'])) {
            $target_dir = "../uploads/";
            $filename = basename($_FILES["image"]["name"]);
            $new_image_path = $target_dir . time() . "_" . $filename;

            if (move_uploaded_file($_FILES["image"]["tmp_name"], $new_image_path)) {
                $image_path = $new_image_path;
            } else {
                echo "<p class='error'>❌ Failed to upload new image. Keeping old one.</p>";
            }
        }

        // Update query
        $update = $conn->prepare("UPDATE blogs SET title = ?, content = ?, category = ?, image = ?, author = ? WHERE id = ?");
        $update->bind_param("sssssi", $title, $content, $category, $image_path, $author, $post_id);

        if ($update->execute()) {
    header("Location: admin.php");
    exit;
} else {
    echo "<p class='error'>❌ Error: " . $update->error . "</p>";
}


        $update->close();
    }

    $conn->close();
    ?>
</div>

</body>
</html>
