
<?php

require_once "../includes/db.php";
require_once "includes/auth.php";

$query = "
    SELECT user_id, name, email, created_at
    FROM users
    ORDER BY created_at DESC
";

$result = mysqli_query($conn, $query);

require_once "includes/admin_header.php";

?>

<style>
.users-heading {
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

.user-count {
    background: #252538;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
}
</style>

<div class="users-heading">
    <h1>Registered Users</h1>
    <p>View the users who have registered on Nexora Games.</p>
</div>

<div class="user-count">

    <?php
    $countQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users");
    $countData = mysqli_fetch_assoc($countQuery);
    ?>

    Total Registered Users:
    <strong><?php echo (int)$countData["total"]; ?></strong>

</div>

<div class="table-wrapper">

<table class="admin-table">

    <thead>
        <tr>
            <th>User ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Registration Date</th>
        </tr>
    </thead>

    <tbody>

    <?php if ($result && mysqli_num_rows($result) > 0): ?>

        <?php while ($user = mysqli_fetch_assoc($result)): ?>

            <tr>

                <td>
                    <?php echo (int)$user["user_id"]; ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($user["name"]); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($user["email"]); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($user["created_at"]); ?>
                </td>

            </tr>

        <?php endwhile; ?>

    <?php else: ?>

        <tr>
            <td colspan="4">No registered users found.</td>
        </tr>

    <?php endif; ?>

    </tbody>

</table>

</div>

<?php require_once "includes/admin_footer.php"; ?>
