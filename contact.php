
<?php
require_once "includes/db.php";

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $subject = trim($_POST["subject"]);
    $message = trim($_POST["message"]);

    if ($name == "" || $email == "" || $subject == "" || $message == "") {
        $error = "Please fill in all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {

        $query = "INSERT INTO messages (name, email, subject, message)
                  VALUES (?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $query);

        mysqli_stmt_bind_param(
            $stmt,
            "ssss",
            $name,
            $email,
            $subject,
            $message
        );

        if (mysqli_stmt_execute($stmt)) {
            $success = "Your message has been sent successfully!";
        } else {
            $error = "Something went wrong. Please try again.";
        }

        mysqli_stmt_close($stmt);
    }
}

require_once "includes/header.php";
?>

<section class="container contact-page">

    <div class="contact-heading">
        <p class="section-tag">GET IN TOUCH</p>
        <h1>Contact <span>Us</span></h1>
        <p>Have a question? Send us a message.</p>
    </div>

    <div class="contact-box">

        <div class="contact-info">
            <h2>Let's Talk</h2>
            <p>
                We would love to hear from you.
                Contact us if you have questions or suggestions.
            </p>

            <p><strong>Email:</strong> support@yousafbhai.com</p>
            <p><strong>Website:</strong> Nexora Games</p>
        </div>

        <div class="contact-form">

            <?php if ($success != ""): ?>
                <p class="success-message">
                    <?php echo htmlspecialchars($success); ?>
                </p>
            <?php endif; ?>

            <?php if ($error != ""): ?>
                <p class="error-message">
                    <?php echo htmlspecialchars($error); ?>
                </p>
            <?php endif; ?>

            <form method="POST" action="">

                <label>Your Name</label>
                <input type="text" name="name" required>

                <label>Email Address</label>
                <input type="email" name="email" required>

                <label>Subject</label>
                <input type="text" name="subject" required>

                <label>Your Message</label>
                <textarea name="message" rows="6" required></textarea>

                <button type="submit" class="register-btn">
                    Send Message
                </button>

            </form>

        </div>

    </div>

</section>

<?php
require_once "includes/footer.php";
?>
