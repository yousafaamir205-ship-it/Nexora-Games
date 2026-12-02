
<?php

require_once "../includes/db.php";
require_once "includes/auth.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: games.php");
    exit();
}

admin_verify_csrf();

$game_id = (int)($_POST["game_id"] ?? 0);

if ($game_id <= 0) {
    header("Location: games.php");
    exit();
}

$query = "DELETE FROM games WHERE game_id = ?";
$stmt = mysqli_prepare($conn, $query);

mysqli_stmt_bind_param($stmt, "i", $game_id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: games.php?deleted=1");
    exit();
}

header("Location: games.php?error=delete");
exit();

?>
