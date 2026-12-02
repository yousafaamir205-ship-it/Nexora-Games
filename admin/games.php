
<?php

require_once "../includes/db.php";
require_once "includes/auth.php";

$query = "
    SELECT games.*, categories.name AS category_name
    FROM games
    INNER JOIN categories
    ON games.category_id = categories.category_id
    ORDER BY games.game_id DESC
";

$result = mysqli_query($conn, $query);

require_once "includes/admin_header.php";

?>

<style>
.games-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 25px;
}

.admin-table {
    width: 100%;
    border-collapse: collapse;
    background: #1b1b29;
    border-radius: 10px;
    overflow: hidden;
}

.admin-table th,
.admin-table td {
    padding: 14px;
    text-align: left;
    border-bottom: 1px solid #333;
}

.admin-table th {
    background: #252538;
    color: #a78bfa;
}

.admin-table td {
    color: #ddd;
}

.game-thumbnail {
    width: 65px;
    height: 55px;
    object-fit: cover;
    border-radius: 6px;
}

.edit-button {
    background: #2563eb;
    color: white;
    padding: 7px 12px;
    border-radius: 5px;
    text-decoration: none;
}

.delete-button {
    background: #dc2626;
    color: white;
    padding: 7px 12px;
    border-radius: 5px;
    text-decoration: none;
    border: none;
    cursor: pointer;
}

.status {
    padding: 5px 9px;
    border-radius: 5px;
    background: #303044;
}

.table-wrapper {
    overflow-x: auto;
}
</style>

<div class="games-heading">
    <div>
        <h1>Manage Games</h1>
        <p>View and manage all games in your database.</p>
    </div>

    <a href="add-game.php" class="admin-button">
        + Add New Game
    </a>
</div>

<?php if (isset($_GET["deleted"])): ?>
    <p style="color:#86efac;">Game deleted successfully!</p>
<?php endif; ?>

<?php if (isset($_GET["error"])): ?>
    <p style="color:#fca5a5;">Unable to delete this game.</p>
<?php endif; ?>

<div class="table-wrapper">

<table class="admin-table">

    <thead>
        <tr>
            <th>ID</th>
            <th>Cover</th>
            <th>Title</th>
            <th>Category</th>
            <th>Price</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>

    <?php if ($result && mysqli_num_rows($result) > 0): ?>

        <?php while ($game = mysqli_fetch_assoc($result)): ?>

            <tr>

                <td><?php echo $game["game_id"]; ?></td>

                <td>
                    <img
                        class="game-thumbnail"
                        src="/nexora-games/images/games/<?php echo htmlspecialchars($game["cover_image"]); ?>"
                        alt="Game cover"
                    >
                </td>

                <td><?php echo htmlspecialchars($game["title"]); ?></td>

                <td><?php echo htmlspecialchars($game["category_name"]); ?></td>

                <td>$<?php echo number_format((float)$game["price"], 2); ?></td>

                <td>
                    <span class="status">
                        <?php echo htmlspecialchars(ucfirst($game["status"])); ?>
                    </span>
                </td>

                <td>
                    <a
                        href="edit-game.php?id=<?php echo $game["game_id"]; ?>"
                        class="edit-button"
                    >
                        Edit
                    </a>

                    <form method="POST" action="delete-game.php"
                        onsubmit="return confirm('Are you sure you want to delete this game?');"
                        style="display:inline;">

                        <input type="hidden" name="csrf_token"
                            value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>">

                        <input type="hidden" name="game_id"
                            value="<?php echo $game["game_id"]; ?>">

                        <button type="submit" class="delete-button">
                            Delete
                        </button>

                    </form>
                </td>

            </tr>

        <?php endwhile; ?>

    <?php else: ?>

        <tr>
            <td colspan="7">No games found.</td>
        </tr>

    <?php endif; ?>

    </tbody>

</table>

</div>

<?php require_once "includes/admin_footer.php"; ?>
