
<?php
require_once "includes/db.php";
require_once "includes/header.php";
?>

<section class="hero container">

    <div class="hero-content">

        <p class="hero-tag">WELCOME TO NEXT LEVEL</p>

        <h1>
            ENTER WORLD OF <span>EPIC GAMING</span>
        </h1>

        <p class="hero-description">
            Discover exciting adventures and explore incredible gaming worlds.
        </p>

        <div class="hero-buttons">
            <a href="games.php" class="register-btn">Explore</a>
            <a href="register.php" class="login-btn">Join</a>
        </div>

    </div>

</section>


<?php

$featuredQuery = "
    SELECT games.*, categories.name AS category_name
    FROM games
    INNER JOIN categories
    ON games.category_id = categories.category_id
    WHERE games.is_featured = 1
    ORDER BY games.created_at DESC
    LIMIT 4
";

$featuredGames = mysqli_query($conn, $featuredQuery);

?>


<!-- Featured Games Section -->

<section class="featured-section container">

    <div class="section-heading">

        <div>
            <p class="section-tag">OUR COLLECTION</p>
            <h2>Featured <span>Games</span></h2>
        </div>

        <a href="games.php" class="view-all">
            View All Games
        </a>

    </div>


    <div class="games-grid">

        <?php if ($featuredGames && mysqli_num_rows($featuredGames) > 0): ?>

            <?php while ($game = mysqli_fetch_assoc($featuredGames)): ?>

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

            <p>No featured games available right now.</p>

        <?php endif; ?>

    </div>

</section>


<?php
require_once "includes/footer.php";
?>
