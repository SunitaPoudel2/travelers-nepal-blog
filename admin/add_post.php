<?php
include "../config/database.php";
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Blog Post</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            background: linear-gradient(135deg, #c9d6ff, #e2e2e2);
            margin: 0;
            padding: 2em;
        }

        .container {
            max-width: 800px;
            margin: auto;
            background: #fff;
            padding: 2em;
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            color: #333;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 1em;
        }

        label {
            font-weight: bold;
            color: #444;
        }

        input[type="text"],
        textarea,
        input[type="file"] {
            padding: 0.8em;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 1em;
        }

        textarea {
            resize: vertical;
            min-height: 120px;
        }

        input[type="submit"] {
            background-color: #2c3e50;
            color: white;
            border: none;
            padding: 1em;
            border-radius: 8px;
            font-size: 1em;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #1a242f;
        }

        .message {
            text-align: center;
            margin-top: 1em;
            font-size: 1.1em;
            color: green;
        }

        .error {
            color: red;
        }
        footer {
    text-align: center;
    margin: 5px 0 5px;
    font-size: 15px;
    color: #666;
}

footer a {
    color: #0077cc;
    text-decoration: none;
    transition: color 0.3s ease;
}

footer a:hover {
    color: #005999;
}

    </style>
</head>
<body>
<div class="container">
    <h1>Add New Blog Post</h1>
    <form action="add_post.php" method="POST" enctype="multipart/form-data">
        <label for="title">Title:</label>
        <input type="text" name="title" required>
    <label for="author">Author:</label>
<input type="text" name="author" id="author" required>

        <label for="content">Content:</label>
        <textarea name="content" required></textarea>
        <label for="category">Category:</label>
<input type="text" name="category" placeholder="e.g., Travel, Culture, Nature">


        <label for="image">Upload Image:</label>
        <input type="file" name="image" accept="image/*">

        <input type="submit" value="Add Post">
<footer>      <p><a href="admin.php"> Back To admin</a></p></footer>
         
    </form>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = htmlspecialchars(trim($_POST['title']));
    $content = htmlspecialchars(trim($_POST['content']));
    $user_id = $_SESSION['user_id'] ?? 1; // fallback to user_id 1 if not set
    $category = htmlspecialchars(trim($_POST['category']));
 $author = htmlspecialchars(trim($_POST['author']));




    // Handle image upload
    $image_path = null;
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "../uploads/";
        $filename = basename($_FILES["image"]["name"]);
        $image_path = $target_dir . time() . "_" . $filename;

        if (!move_uploaded_file($_FILES["image"]["tmp_name"], $image_path)) {
            echo "<p class='error'>❌ Failed to upload image.</p>";
            $image_path = null;
        }
    }

$sql = "INSERT INTO blogs (title, content, user_id, image, category, author) VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssisss", $title, $content, $user_id, $image_path, $category, $author);



    if ($stmt->execute()) {
        echo "<p class='message'>✅ Blog post added successfully!</p>";
    } else {
        echo "<p class='error'>❌ Error: " . $stmt->error . "</p>";
    }

    $stmt->close();
}
$conn->close();
?>
</div>
</body>
</html>
