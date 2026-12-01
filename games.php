
<?php
require_once "includes/db.php";
require_once "includes/header.php";
$search = trim($_GET['search'] ?? '');
$category = $_GET['category'] ?? '';
$status = $_GET['status'] ?? '';
$categoryQuery = "SELECT * FROM categories ORDER BY name ASC";
$categories = mysqli_query($conn, $categoryQuery);
$sql = "
    SELECT games.*, categories.name AS category_name
    FROM games
    INNER JOIN categories
    ON games.category_id = categories.category_id
    WHERE 1=1
";

$params = [];
$types = "";
if ($search !== "") {
    $sql .= " AND (games.title LIKE ? OR games.developer LIKE ?)";
    $searchTerm = "%" . $search . "%";

    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $types .= "ss";
}
if ($category !== "" && ctype_digit($category)) {
    $sql .= " AND games.category_id = ?";
    $params[] = (int)$category;
    $types .= "i";
}
if (in_array($status, ["released", "upcoming"], true)) {
    $sql .= " AND games.status = ?";
    $params[] = $status;
    $types .= "s";
}

$sql .= " ORDER BY games.created_at DESC";

$stmt = mysqli_prepare($conn, $sql);
if (!empty($params)) {
    $bindParams = [$stmt, $types];

    foreach ($params as $key => $value) {
        $bindParams[] = &$params[$key];
    }

    call_user_func_array("mysqli_stmt_bind_param", $bindParams);
}

mysqli_stmt_execute($stmt);
$games = mysqli_stmt_get_result($stmt);
?>

<section class="games-page container">

    <div class="games-page-heading">
        <p class="section-tag">EXPLORE OUR COLLECTION</p>
        <h1>Discover <span>Games</span></h1>
        <p>Find your next adventure in the world of Nexora Games.</p>
    </div>

    <!-- Search and Filters -->
    <form method="GET" action="games.php" class="game-filters">

        <input
            type="text"
            name="search"
            placeholder="Search games or developers..."
            value="<?php echo htmlspecialchars($search); ?>"
        >

        <select name="category">
            <option value="">All Categories</option>

            <?php if ($categories): ?>
                <?php while ($cat = mysqli_fetch_assoc($categories)): ?>
                    <option
                        value="<?php echo (int)$cat['category_id']; ?>"
                        <?php echo ($category == $cat['category_id']) ? 'selected' : ''; ?>
                    >
                        <?php echo htmlspecialchars($cat['name']); ?>
                    </option>
                <?php endwhile; ?>
            <?php endif; ?>

        </select>

        <select name="status">
            <option value="">All Statuses</option>
            <option value="released" <?php echo ($status === 'released') ? 'selected' : ''; ?>>
                Released
            </option>
            <option value="upcoming" <?php echo ($status === 'upcoming') ? 'selected' : ''; ?>>
                Upcoming
            </option>
        </select>

        <button type="submit" class="register-btn">Search</button>

        <a href="games.php" class="reset-filter">Reset</a>

    </form>

    <!-- Games Grid -->
    <div class="games-grid catalogue-grid">

        <?php if ($games && mysqli_num_rows($games) > 0): ?>

            <?php while ($game = mysqli_fetch_assoc($games)): ?>

                <div class="game-card">

                    <div class="game-image">

                        <?php if (!empty($game['cover_image'])): ?>

                            <img
                                src="/nexora-games/images/games/<?php echo htmlspecialchars($game['cover_image']); ?>"
                                alt="<?php echo htmlspecialchars($game['title']); ?>"
                            >

                        <?php else: ?>

                            <div class="game-placeholder">
                                NEXORA GAMES
                            </div>

                        <?php endif; ?>

                    </div>

                    <div class="game-info">

                        <span class="game-category">
                            <?php echo htmlspecialchars($game['category_name']); ?>
                        </span>

                        <h3>
                            <?php echo htmlspecialchars($game['title']); ?>
                        </h3>

                        <p>
                            <?php echo htmlspecialchars($game['developer']); ?>
                        </p>

                        <div class="game-bottom">

                            <span>
                                <?php echo htmlspecialchars(ucfirst($game['status'])); ?>
                            </span>

                            <a href="game-details.php?id=<?php echo (int)$game['game_id']; ?>">
                                Details →
                            </a>

                        </div>

                    </div>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <div class="no-games">
                <h3>No games found</h3>
                <p>Try another search or change your filters.</p>
                <a href="games.php" class="register-btn">Show All Games</a>
            </div>

        <?php endif; ?>

    </div>

</section>

<?php
mysqli_stmt_close($stmt);
require_once "includes/footer.php";
?>
