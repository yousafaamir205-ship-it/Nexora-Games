
<?php

require_once "../includes/db.php";
require_once "includes/auth.php";

$error = "";
$success = "";

$game_id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

if ($game_id <= 0) {
    header("Location: games.php");
    exit();
}

$stmt = mysqli_prepare($conn, "SELECT * FROM games WHERE game_id = ?");
mysqli_stmt_bind_param($stmt, "i", $game_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$game = mysqli_fetch_assoc($result);

if (!$game) {
    header("Location: games.php");
    exit();
}

$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY name ASC");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
        admin_verify_csrf();
    $title = trim($_POST["title"] ?? "");
    $category_id = (int)($_POST["category_id"] ?? 0);
    $description = trim($_POST["description"] ?? "");
    $developer = trim($_POST["developer"] ?? "");
    $platform = trim($_POST["platform"] ?? "");
    $release_date = $_POST["release_date"] ?? "";
    $price = (float)($_POST["price"] ?? 0);
    $cover_image = trim($_POST["cover_image"] ?? "");
    $status = $_POST["status"] ?? "";
    $is_featured = isset($_POST["is_featured"]) ? 1 : 0;

    if (
        $title === "" ||
        $category_id <= 0 ||
        $description === "" ||
        $developer === "" ||
        $platform === "" ||
        $release_date === "" ||
        $price < 0 ||
        $cover_image === ""
    ) {
        $error = "Please fill in all required fields correctly.";
    } elseif (!in_array($status, ["upcoming", "released"], true)) {
        $error = "Invalid game status.";
    } else {

        $check = mysqli_prepare(
            $conn,
            "SELECT category_id FROM categories WHERE category_id = ?"
        );

        mysqli_stmt_bind_param($check, "i", $category_id);
        mysqli_stmt_execute($check);
        $categoryResult = mysqli_stmt_get_result($check);

        if (mysqli_num_rows($categoryResult) === 0) {

            $error = "Please select a valid category.";

        } else {

            $query = "UPDATE games SET
                category_id = ?,
                title = ?,
                description = ?,
                developer = ?,
                platform = ?,
                release_date = ?,
                price = ?,
                cover_image = ?,
                status = ?,
                is_featured = ?
                WHERE game_id = ?";

            $update = mysqli_prepare($conn, $query);

            mysqli_stmt_bind_param(
                $update,
                "isssssdssii",
                $category_id,
                $title,
                $description,
                $developer,
                $platform,
                $release_date,
                $price,
                $cover_image,
                $status,
                $is_featured,
                $game_id
            );

            if (mysqli_stmt_execute($update)) {

                $success = "Game updated successfully!";

                $stmt = mysqli_prepare(
                    $conn,
                    "SELECT * FROM games WHERE game_id = ?"
                );

                mysqli_stmt_bind_param($stmt, "i", $game_id);
                mysqli_stmt_execute($stmt);

                $result = mysqli_stmt_get_result($stmt);
                $game = mysqli_fetch_assoc($result);

            } else {
                $error = "Unable to update game.";
            }
        }
    }
}

require_once "includes/admin_header.php";

?>

<style>
.form-box {
    max-width: 750px;
    background: #1b1b29;
    padding: 30px;
    border-radius: 10px;
    border: 1px solid #333;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    color: #ddd;
}

.form-group input,
.form-group textarea,
.form-group select {
    width: 100%;
    padding: 12px;
    background: #101018;
    border: 1px solid #444;
    border-radius: 6px;
    color: white;
    box-sizing: border-box;
}

.form-group textarea {
    min-height: 120px;
    resize: vertical;
}

.form-check {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 20px;
}

.form-check input {
    width: auto;
}

.form-message {
    padding: 12px;
    border-radius: 6px;
    margin-bottom: 20px;
}

.form-error {
    background: #451b1b;
    color: #ffaaaa;
}

.form-success {
    background: #163c2a;
    color: #9af0bd;
}
</style>

<h1>Edit Game</h1>
<p>Update the information of this game.</p>

<div class="form-box">

    <?php if ($error !== ""): ?>
        <div class="form-message form-error">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <?php if ($success !== ""): ?>
        <div class="form-message form-success">
            <?php echo htmlspecialchars($success); ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <input type="hidden" name="csrf_token"
        value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>">

        <div class="form-group">
            <label>Game Title</label>
            <input type="text" name="title"
                value="<?php echo htmlspecialchars($game["title"]); ?>" required>
        </div>

        <div class="form-group">
            <label>Category</label>
            <select name="category_id" required>

                <?php while ($category = mysqli_fetch_assoc($categories)): ?>
                    <option value="<?php echo $category["category_id"]; ?>"
                        <?php echo ($category["category_id"] == $game["category_id"]) ? "selected" : ""; ?>>
                        <?php echo htmlspecialchars($category["name"]); ?>
                    </option>
                <?php endwhile; ?>

            </select>
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" required><?php echo htmlspecialchars($game["description"]); ?></textarea>
        </div>

        <div class="form-group">
            <label>Developer</label>
            <input type="text" name="developer"
                value="<?php echo htmlspecialchars($game["developer"]); ?>" required>
        </div>

        <div class="form-group">
            <label>Platform</label>
            <input type="text" name="platform"
                value="<?php echo htmlspecialchars($game["platform"]); ?>" required>
        </div>

        <div class="form-group">
            <label>Release Date</label>
            <input type="date" name="release_date"
                value="<?php echo htmlspecialchars($game["release_date"]); ?>" required>
        </div>

        <div class="form-group">
            <label>Price ($)</label>
            <input type="number" name="price" min="0" step="0.01"
                value="<?php echo htmlspecialchars($game["price"]); ?>" required>
        </div>

        <div class="form-group">
            <label>Cover Image Filename</label>
            <input type="text" name="cover_image"
                value="<?php echo htmlspecialchars($game["cover_image"]); ?>" required>
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="status" required>
                <option value="upcoming" <?php echo ($game["status"] === "upcoming") ? "selected" : ""; ?>>
                    Upcoming
                </option>

                <option value="released" <?php echo ($game["status"] === "released") ? "selected" : ""; ?>>
                    Released
                </option>
            </select>
        </div>

        <div class="form-check">
            <input type="checkbox" name="is_featured" id="featured"
                <?php echo $game["is_featured"] ? "checked" : ""; ?>>
            <label for="featured">Featured Game</label>
        </div>

        <button type="submit" class="admin-button">
            Update Game
        </button>

        <a href="games.php" class="admin-button">
            Back to Games
        </a>

    </form>

</div>

<?php require_once "includes/admin_footer.php"; ?>
