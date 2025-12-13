<?php
session_start();
require "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST["username"];
    $password = $_POST["password"];

    // Fetch  from database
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login</title>

    <style>
:root {
    --default-font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto,
        Ubuntu, "Helvetica Neue", Helvetica, Arial, "PingFang SC",
        "Hiragino Sans GB", "Microsoft Yahei UI", "Microsoft Yahei",
        "Source Han Sans CN", sans-serif;
}

body {
    font-family: Amaranth, var(--default-font-family);
    background: #0d0d0d;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 90vh;
    margin: 0;
    padding: 20px;
    
}

.login-container {
    background: #1a1a1a;
    padding: 40px 5%;
    border-radius: 40px;
    border: 1px solid #e0e0e0;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
    width: 350px;
    max-width: 95%; 
    
}

h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #e0e0e0;
    font-size: 30px !important;
}

input[type=text],
input[type=password] {
    width: 100%;
    padding: 4%;
    margin: 2% 0;
    border-radius: 10px;
    border: 1px solid #ccc;
    font-size: 16px;
    background: linear-gradient(145deg, #e0e0e0, #fff);
    box-shadow: inset 2px 2px 5px rgba(0,0,0,0.1);
    transition: box-shadow 0.3s ease, border 0.3s ease;
}

input:focus {
    box-shadow: 0 0 0 3px rgba(181, 42, 54, 0.3);
}

button {
    flex: 1;
    padding: 14px;
    border: none;
    border-radius: 25px;
    background: linear-gradient(45deg, #b52a36, #e74c4c);
    color: white;
    font-size: 18px !important;
    cursor: pointer;
    font-weight: bold;
    transition: background 0.3s ease, transform 0.2s ease;
}

button:hover {
    background: linear-gradient(45deg, #e74c4c, #b52a36);
    transform: scale(1.02);
}

.error {
    color: red;
    text-align: center;
}

#errorMessage {
    opacity: 1;
    transition: opacity 0.8s ease, transform 0.8s ease;
}

img {
    display: block;
    margin: 15px auto;
    width: 30%;
    max-width: 100px;
}

.buttons {
    display: flex;
    flex-direction: row;
    gap: 5%;
    margin-top: 10px;
}

input[type=text],
input[type=password] {
width: 92%;
}


@media (max-width: 768px) {
    body {
        padding: 10px;
    }

    .login-container {
        width: 100%;
        padding: 20px;
        margin: 20px;
        border-radius: 35px;
    }

    img {
        width: 40%;
        max-width: 110px;
    }

    .buttons {
        flex-direction: row;
        gap: 10px;
    }

    button {
        width: 100%;
        font-size: 16px !important;
        padding: 12px;
    }
}

    </style>
</head>

<body>
    <div class="login-container">
        <img src="assets\icons\profile (1).png" alt="">
        <h2>Admin Login</h2>
        <form method="POST" action="">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <div class="buttons">
                <button type="submit">Login</button>
                <button type="submit" onclick="window.location.href='AboutUs.html'">Cancel</button>
            </div>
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