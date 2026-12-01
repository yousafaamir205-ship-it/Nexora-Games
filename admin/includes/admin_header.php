
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Panel | Nexora Games</title>

    <link rel="stylesheet" href="/nexora-games/css/style.css">
    <link rel="stylesheet" href="/nexora-games/css/responsive.css">

    <style>
        body {
            background: #101018;
            color: white;
            font-family: Arial, sans-serif;
            margin: 0;
        }

        .admin-navbar {
            background: #1b1b29;
            padding: 18px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            border-bottom: 1px solid #333;
        }

        .admin-logo {
            color: white;
            font-size: 22px;
            font-weight: bold;
            text-decoration: none;
        }

        .admin-logo span {
            color: #8b65ff;
        }

        .admin-nav {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
        }

        .admin-nav a {
            color: #ddd;
            text-decoration: none;
        }

        .admin-nav a:hover {
            color: #a78bfa;
        }

        .admin-container {
            max-width: 1100px;
            margin: 35px auto;
            padding: 20px;
        }

        .admin-button {
            display: inline-block;
            background: #7048e8;
            color: white;
            padding: 10px 16px;
            border-radius: 6px;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }

        .admin-button:hover {
            background: #5835c5;
        }
    </style>

</head>

<body>

<header class="admin-navbar">

    <a href="/nexora-games/admin/dashboard.php" class="admin-logo">
        NEXORA<span> ADMIN</span>
    </a>

    <nav class="admin-nav">

        <a href="/nexora-games/admin/dashboard.php">Dashboard</a>

        <a href="/nexora-games/admin/games.php">Games</a>

        <a href="/nexora-games/admin/categories.php">Categories</a>

        <a href="/nexora-games/admin/messages.php">Messages</a>

        <a href="/nexora-games/admin/users.php">Users</a>

        <a href="/nexora-games/admin/logout.php">Logout</a>

    </nav>

</header>

<main class="admin-container">
