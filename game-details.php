
<?php
require_once "includes/db.php";
require_once "includes/header.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$query = "
    SELECT games.*, categories.name AS category_name
    FROM games
    INNER JOIN categories
    ON games.category_id = categories.category_id
    WHERE games.game_id = ?
";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$game = mysqli_fetch_assoc($result);
?>

<section class="container game-details">

    <?php if ($game): ?>

        <div class="game-details-card">

            <div class="game-details-image">
                <img
                    src="/nexora-games/images/games/<?php echo htmlspecialchars($game['cover_image']); ?>"
                    alt="<?php echo htmlspecialchars($game['title']); ?>"
                >
            </div>

            <div class="game-details-info">

                <span class="game-category">
                    <?php echo htmlspecialchars($game['category_name']); ?>
                </span>

                <h1>
                    <?php echo htmlspecialchars($game['title']); ?>
                </h1>

                <p>
                    <?php echo htmlspecialchars($game['description']); ?>
                </p>

                <p><strong>Developer:</strong>
                    <?php echo htmlspecialchars($game['developer']); ?>
                </p>

                <p><strong>Platform:</strong>
                    <?php echo htmlspecialchars($game['platform']); ?>
                </p>

                <p><strong>Release Date:</strong>
                    <?php echo htmlspecialchars($game['release_date']); ?>
                </p>

                <p><strong>Price:</strong>
                    $<?php echo htmlspecialchars($game['price']); ?>
                </p>

                <p><strong>Status:</strong>
                    <?php echo htmlspecialchars(ucfirst($game['status'])); ?>
                </p>

                <a href="games.php" class="register-btn">
                    Back to Games
                </a>

            </div>

        </div>

    <?php else: ?>

        <h2>Game not found.</h2>
        <a href="games.php" class="register-btn">Back to Games</a>

    <?php endif; ?>

</section>

<?php
mysqli_stmt_close($stmt);
require_once "includes/footer.php";
?>
