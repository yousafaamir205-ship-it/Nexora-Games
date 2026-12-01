<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once "../includes/db.php";
require_once "includes/auth.php";

$gamesResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM games");
$categoriesResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM categories");
$usersResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users");
$messagesResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM messages");

$totalGames = mysqli_fetch_assoc($gamesResult)["total"];
$totalCategories = mysqli_fetch_assoc($categoriesResult)["total"];
$totalUsers = mysqli_fetch_assoc($usersResult)["total"];
$totalMessages = mysqli_fetch_assoc($messagesResult)["total"];

require_once "includes/admin_header.php";

?>

<style>
    .dashboard-heading {
        margin-bottom: 30px;
    }

    .dashboard-heading h1 {
        margin-bottom: 8px;
    }

    .dashboard-cards {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin: 25px 0 40px;
    }

    .dashboard-card {
        background: #1b1b29;
        border: 1px solid #333;
        border-radius: 10px;
        padding: 25px;
    }

    .dashboard-card h3 {
        color: #aaa;
        font-size: 15px;
    }

    .dashboard-card p {
        font-size: 32px;
        font-weight: bold;
        margin-bottom: 0;
    }

    .dashboard-management {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        margin-top: 20px;
    }

    @media (max-width: 800px) {
        .dashboard-cards {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 450px) {
        .dashboard-cards {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="dashboard-heading">

    <h1>Admin Dashboard</h1>

    <p>
        Welcome back,
        <?php echo htmlspecialchars($_SESSION["admin_username"]); ?>.
        Manage your gaming website from here.
    </p>

</div>

<div class="dashboard-cards">

    <div class="dashboard-card">
        <h3>Total Games</h3>
        <p><?php echo $totalGames; ?></p>
    </div>

    <div class="dashboard-card">
        <h3>Total Categories</h3>
        <p><?php echo $totalCategories; ?></p>
    </div>

    <div class="dashboard-card">
        <h3>Registered Users</h3>
        <p><?php echo $totalUsers; ?></p>
    </div>

    <div class="dashboard-card">
        <h3>Contact Messages</h3>
        <p><?php echo $totalMessages; ?></p>
    </div>

</div>

<h2>Management</h2>

<div class="dashboard-management">

    <a href="games.php" class="admin-button">Manage Games</a>

    <a href="categories.php" class="admin-button">Manage Categories</a>

    <a href="messages.php" class="admin-button">View Messages</a>

    <a href="users.php" class="admin-button">View Users</a>

</div>

<?php require_once "includes/admin_footer.php"; ?>
