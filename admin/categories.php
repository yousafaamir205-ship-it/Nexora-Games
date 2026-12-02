
<?php

require_once "../includes/db.php";
require_once "includes/auth.php";

$query = "
    SELECT categories.*, COUNT(games.game_id) AS total_games
    FROM categories
    LEFT JOIN games
    ON categories.category_id = games.category_id
    GROUP BY categories.category_id
    ORDER BY categories.category_id DESC
";

$result = mysqli_query($conn, $query);

require_once "includes/admin_header.php";

?>

<style>
.categories-heading {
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
}

.admin-table th,
.admin-table td {
    padding: 15px;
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

.table-wrapper {
    overflow-x: auto;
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
    border: none;
    cursor: pointer;
}
</style>

<div class="categories-heading">

    <div>
        <h1>Manage Categories</h1>
        <p>View and manage your game categories.</p>
    </div>

    <a href="add-category.php" class="admin-button">
        + Add Category
    </a>

</div>

<?php if (isset($_GET["deleted"])): ?>
    <p style="color:#86efac;">Category deleted successfully!</p>
<?php endif; ?>

<?php if (isset($_GET["error"]) && $_GET["error"] === "has_games"): ?>
    <p style="color:#fca5a5;">Cannot delete this category because games are assigned to it.</p>
<?php elseif (isset($_GET["error"])): ?>
    <p style="color:#fca5a5;">Unable to delete category.</p>
<?php endif; ?>

<div class="table-wrapper">

<table class="admin-table">

    <thead>
        <tr>
            <th>ID</th>
            <th>Category Name</th>
            <th>Description</th>
            <th>Total Games</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>

    <?php if ($result && mysqli_num_rows($result) > 0): ?>

        <?php while ($category = mysqli_fetch_assoc($result)): ?>

            <tr>

                <td><?php echo $category["category_id"]; ?></td>

                <td><?php echo htmlspecialchars($category["name"]); ?></td>

                <td><?php echo htmlspecialchars($category["description"]); ?></td>

                <td><?php echo $category["total_games"]; ?></td>

                <td>

                    <a href="edit-category.php?id=<?php echo $category["category_id"]; ?>"
                       class="edit-button">
                        Edit
                    </a>

                    <form method="POST" action="delete-category.php"
                        onsubmit="return confirm('Are you sure you want to delete this category?');"
                        style="display:inline;">

                        <input type="hidden" name="csrf_token"
                            value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>">

                        <input type="hidden" name="category_id"
                            value="<?php echo $category["category_id"]; ?>">

                        <button type="submit" class="delete-button">
                            Delete
                        </button>

                    </form>

                </td>

            </tr>

        <?php endwhile; ?>

    <?php else: ?>

        <tr>
            <td colspan="5">No categories found.</td>
        </tr>

    <?php endif; ?>

    </tbody>

</table>

</div>

<?php require_once "includes/admin_footer.php"; ?>
