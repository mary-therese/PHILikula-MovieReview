<?php
session_start();
require "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST["username"];
    $password = $_POST["password"];

    // Fetch admin from database
    $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ? AND password = ? LIMIT 1");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $_SESSION["admin_logged_in"] = true;
        $_SESSION["admin_username"] = $username;

        header("Location: admin.php");
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <style>
        body {
            font-family: Helvetica, sans-serif;
            background: #000000ff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-container {
            background: #1b1b1b;
            padding: 30px;
            padding-left: 40px;
            padding-right: 40px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
            width: 350px;

        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #f3f3e0;
            font-size: 30px !important;
        }

        input[type=text],
        input[type=password] {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            width: 96%;
            padding: 10px;
            border: none;
            border-radius: 5px;
            background: #dc3545;
            color: white;
            font-size: 16px;
            cursor: pointer;
            margin-top: 20px;
            margin-bottom: 40px;
            font-weight: bold;
        }

        button:hover {
            background: #b52a36;
        }

        .error {
            color: red;
            text-align: center;
        }

        #errorMessage {
            opacity: 1;
            transition: opacity 0.8s ease, transform 0.8s ease;
        }

    </style>
</head>

<body>
    <div class="login-container">
        <h2>Admin Login</h2>
        <form method="POST" action="">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <?php if ($error): ?>
            <p class="error" id="errorMessage"><?= $error ?></p>
        <?php endif; ?>

    </div>

    <script>
        const err = document.getElementById("errorMessage");
        if (err) {
            setTimeout(() => {
                err.classList.add("fade-out");
                setTimeout(() => err.remove(), 1000);
            }, 1000);
        }
    </script>

</body>

</html>