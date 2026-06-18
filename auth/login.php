<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            background: #f4f6f8;
            margin: 0;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        .container {
            background: white;
            max-width: 400px;
            width: 100%;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
        }

        label {
            display: block;
            text-align: left;
            font-weight: 600;
            margin: 15px 0 5px;
            color: #333;
        }

        input {
            width: 100%;
            padding: 12px 15px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 16px;
        }

        input:focus {
            border-color: #17191b;
            outline: none;
            box-shadow: 0 0 5px rgba(0, 124, 186, 0.3);
        }

        button {
            width: 100%;
            padding: 12px;
            background:#17191b;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease;
            margin-top: 20px;
        }

        button:hover {
            background: #11303fff;
        }

        .error {
            color: red;
            margin: 10px 0;
        }

        .success {
            color: green;
            margin: 10px 0;
        }

        p {
            margin-top: 20px;
            font-size: 14px;
            color: #666;
        }

        p a {
            color: #17191b;
            text-decoration: none;
            font-weight: bold;
        }

        p a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Login to Your Account</h2>

        <?php 
        if (isset($_GET['error'])) {
            echo "<div class='error'>" . htmlspecialchars($_GET["error"]) . "</div>";
        }
        if (isset($_GET["success"])) {
            echo "<div class='success'>" . htmlspecialchars($_GET["success"]) . "</div>";
        }
        ?>

        <form action="authenticate.php" method="POST">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="Enter your username" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter your password" required>

            <button type="submit">Login</button>
        </form>



        <p>
            <a href="../index.php">Back to Home</a> | 
            <a href="register.php">Create Account</a>
        </p>
    </div>
</body>
</html>
