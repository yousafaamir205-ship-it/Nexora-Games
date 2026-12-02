
<?php

require_once "../includes/db.php";
require_once "includes/auth.php";

$error = "";
$success = "";

$category_id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

if ($category_id <= 0) {
    header("Location: categories.php");
    exit();
}

$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM categories WHERE category_id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $category_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$category = mysqli_fetch_assoc($result);

if (!$category) {
    header("Location: categories.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    admin_verify_csrf();

    $name = trim($_POST["name"] ?? "");
    $description = trim($_POST["description"] ?? "");

    if ($name === "" || $description === "") {

        $error = "Please fill in all fields.";

    } else {

        $check = mysqli_prepare(
            $conn,
            "SELECT category_id FROM categories
             WHERE name = ? AND category_id != ?"
        );

        mysqli_stmt_bind_param($check, "si", $name, $category_id);
        mysqli_stmt_execute($check);

        $checkResult = mysqli_stmt_get_result($check);

        if (mysqli_num_rows($checkResult) > 0) {

            $error = "Another category already uses this name.";

        } else {

            $query = "UPDATE categories
                      SET name = ?, description = ?
                      WHERE category_id = ?";

            $update = mysqli_prepare($conn, $query);

            mysqli_stmt_bind_param(
                $update,
                "ssi",
                $name,
                $description,
                $category_id
            );

            if (mysqli_stmt_execute($update)) {

                $success = "Category updated successfully!";

                $category["name"] = $name;
                $category["description"] = $description;

            } else {

                $error = "Unable to update category.";

            }
        }
    }
}

require_once "includes/admin_header.php";

?>

<style>
.category-form {
    max-width: 650px;
    background: #1b1b29;
    padding: 30px;
    border: 1px solid #333;
    border-radius: 10px;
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
.form-group textarea {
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

<h1>Edit Category</h1>
<p>Update the category information below.</p>

<div class="category-form">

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
            <label>Category Name</label>

            <input
                type="text"
                name="name"
                value="<?php echo htmlspecialchars($category["name"]); ?>"
                required
            >
        </div>

        <div class="form-group">
            <label>Description</label>

            <textarea name="description" required><?php echo htmlspecialchars($category["description"]); ?></textarea>
        </div>

        <button type="submit" class="admin-button">
            Update Category
        </button>

        <a href="categories.php" class="admin-button">
            Back to Categories
        </a>

    </form>

</div>

<?php require_once "includes/admin_footer.php"; ?>
