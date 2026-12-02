
<?php

require_once "../includes/db.php";
require_once "includes/auth.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    admin_verify_csrf();

    $name = trim($_POST["name"] ?? "");
    $description = trim($_POST["description"] ?? "");

    if ($name === "" || $description === "") {

        $error = "Please fill in all fields.";

    } else {

        $check = mysqli_prepare(
            $conn,
            "SELECT category_id FROM categories WHERE name = ?"
        );

        mysqli_stmt_bind_param($check, "s", $name);
        mysqli_stmt_execute($check);

        $checkResult = mysqli_stmt_get_result($check);

        if (mysqli_num_rows($checkResult) > 0) {

            $error = "This category already exists.";

        } else {

            $query = "INSERT INTO categories (name, description) VALUES (?, ?)";

            $stmt = mysqli_prepare($conn, $query);

            mysqli_stmt_bind_param($stmt, "ss", $name, $description);

            if (mysqli_stmt_execute($stmt)) {

                $success = "Category added successfully!";

            } else {

                $error = "Unable to add category.";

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

<h1>Add New Category</h1>
<p>Create a new category for your games.</p>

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
                placeholder="Enter category name"
                required
            >
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea
                name="description"
                placeholder="Enter category description"
                required
            ></textarea>
        </div>

        <button type="submit" class="admin-button">
            Add Category
        </button>

        <a href="categories.php" class="admin-button">
            Back to Categories
        </a>

    </form>

</div>

<?php require_once "includes/admin_footer.php"; ?>
