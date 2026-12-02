
<?php

require_once "../includes/db.php";
require_once "includes/auth.php";

$query = "
    SELECT *
    FROM messages
    ORDER BY created_at DESC
";

$result = mysqli_query($conn, $query);

require_once "includes/admin_header.php";

?>

<style>
.messages-heading {
    margin-bottom: 25px;
}

.admin-table {
    width: 100%;
    border-collapse: collapse;
    background: #1b1b29;
}

.admin-table th,
.admin-table td {
    padding: 14px;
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

.message-content {
    min-width: 220px;
    max-width: 350px;
    white-space: normal;
    overflow-wrap: anywhere;
}

.message-status {
    padding: 5px 9px;
    border-radius: 5px;
    background: #303044;
}

.unread {
    color: #fbbf24;
}

.read {
    color: #86efac;
}
</style>

<div class="messages-heading">
    <h1>Contact Messages</h1>
    <p>View messages submitted by visitors through your website.</p>
</div>

<div class="table-wrapper">

<table class="admin-table">

    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Subject</th>
            <th>Message</th>
            <th>Status</th>
            <th>Date</th>
        </tr>
    </thead>

    <tbody>

    <?php if ($result && mysqli_num_rows($result) > 0): ?>

        <?php while ($message = mysqli_fetch_assoc($result)): ?>

            <tr>

                <td>
                    <?php echo (int)$message["message_id"]; ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($message["name"]); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($message["email"]); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($message["subject"]); ?>
                </td>

                <td class="message-content">
                    <?php echo nl2br(htmlspecialchars($message["message"])); ?>
                </td>

                <td>
                    <?php if ($message["is_read"]): ?>
                        <span class="message-status read">Read</span>
                    <?php else: ?>
                        <span class="message-status unread">Unread</span>
                    <?php endif; ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($message["created_at"]); ?>
                </td>

            </tr>

        <?php endwhile; ?>

    <?php else: ?>

        <tr>
            <td colspan="7">No contact messages found.</td>
        </tr>

    <?php endif; ?>

    </tbody>

</table>

</div>

<?php require_once "includes/admin_footer.php"; ?>
