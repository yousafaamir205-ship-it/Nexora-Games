
<?php

require_once "../includes/db.php";
require_once "includes/auth.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: categories.php");
    exit();
}

admin_verify_csrf();

$category_id = (int)($_POST["category_id"] ?? 0);

if ($category_id <= 0) {
    header("Location: categories.php");
    exit();
}

$check = mysqli_prepare(
    $conn,
    "SELECT COUNT(*) AS total FROM games WHERE category_id = ?"
);

mysqli_stmt_bind_param($check, "i", $category_id);
mysqli_stmt_execute($check);

$result = mysqli_stmt_get_result($check);
$data = mysqli_fetch_assoc($result);

if ($data["total"] > 0) {
    header("Location: categories.php?error=has_games");
    exit();
}

$query = "DELETE FROM categories WHERE category_id = ?";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $category_id);

if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) === 1) {
    header("Location: categories.php?deleted=1");
    exit();
}

header("Location: categories.php?error=delete");
exit();

?>
