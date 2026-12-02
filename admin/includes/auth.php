
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["admin_id"])) {
    header("Location: /nexora-games/admin/login.php");
    exit();
}

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

function admin_verify_csrf() {

    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        $token = $_POST["csrf_token"] ?? "";

        if (!hash_equals($_SESSION["csrf_token"], $token)) {
            http_response_code(403);
            exit("Invalid request token. Please go back and try again.");
        }
    }
}

?>
