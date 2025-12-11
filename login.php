<?php
session_start();

// Hardcoded credentials
$admin_user = "admin";
$admin_pass = "admin123";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    if ($username === $admin_user && $password === $admin_pass) {
        $_SESSION["admin_logged_in"] = true;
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
            padding-left: 40px ;
            padding-right: 40px ;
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
        <?php if ($error)
            echo "<p class='error'>$error</p>"; ?>
    </div>
</body>

</html>