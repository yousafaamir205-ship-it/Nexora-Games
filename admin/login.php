
<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once "../includes/db.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION["admin_id"])) {
    header("Location: dashboard.php");
    exit();
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === "" || $password === "") {

        $error = "Please enter your username and password.";

    } else {

        $query = "SELECT admin_id, username, password
                  FROM admins
                  WHERE username = ?";

        $stmt = mysqli_prepare($conn, $query);

        if ($stmt) {

            mysqli_stmt_bind_param($stmt, "s", $username);
            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_get_result($stmt);
            $admin = mysqli_fetch_assoc($result);

            if ($admin && password_verify($password, $admin["password"])) {

                session_regenerate_id(true);

                $_SESSION["admin_id"] = $admin["admin_id"];
                $_SESSION["admin_username"] = $admin["username"];

                header("Location: dashboard.php");
                exit();

            } else {

                $error = "Invalid username or password.";

            }

            mysqli_stmt_close($stmt);

        } else {

            $error = "Database query failed.";

        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login | Nexora Games</title>

    <link rel="stylesheet" href="/nexora-games/css/style.css">

    <style>
        body {
            background: #101018;
            color: white;
            font-family: Arial, sans-serif;
        }

        .admin-login {
            width: 90%;
            max-width: 420px;
            margin: 100px auto;
            padding: 35px;
            background: #1b1b29;
            border: 1px solid #333;
            border-radius: 12px;
        }

        .admin-login h1 {
            text-align: center;
            margin-bottom: 10px;
        }

        .admin-login p {
            text-align: center;
            color: #aaa;
        }

        .admin-login label {
            display: block;
            margin: 18px 0 8px;
        }

        .admin-login input {
            width: 100%;
            padding: 13px;
            box-sizing: border-box;
            background: #101018;
            color: white;
            border: 1px solid #444;
            border-radius: 6px;
        }

        .admin-login button {
            width: 100%;
            padding: 13px;
            margin-top: 25px;
            background: #7048e8;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .error-message {
            color: #ff7777 !important;
            margin-top: 15px;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #a78bfa;
        }
    </style>

</head>

<body>

<div class="admin-login">

    <h1>NEXORA ADMIN</h1>

    <p>Sign in to manage your gaming website.</p>

    <?php if ($error !== ""): ?>
        <p class="error-message">
            <?php echo htmlspecialchars($error); ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <label>Username</label>

        <input
            type="text"
            name="username"
            required
        >

        <label>Password</label>

        <input
            type="password"
            name="password"
            required
        >

        <button type="submit">Login to Dashboard</button>

    </form>

    <a href="/nexora-games/index.php" class="back-link">
        Return to Website
    </a>

</div>

</body>
</html>
