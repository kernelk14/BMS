<?php
require_once __DIR__ . "/config.php";

// Safely start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if form was submitted via POST
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["login"])) {
    $uname = isset($_POST["uname"]) ? trim($_POST["uname"]) : "";
    $password = isset($_POST["passwd"]) ? $_POST["passwd"] : "";

    // Validate inputs aren't empty
    if (empty($uname) || empty($password)) {
        $_SESSION["login_error"] = "Please fill in all fields.";
        header("Location: index.php");
        exit;
    }

    // Prepare statement to prevent SQL Injection
    $stmt = $conn->prepare("SELECT user_id, uname, passwd FROM users WHERE uname = ? LIMIT 1");

    if (!$stmt) {
        $_SESSION["login_error"] = "A system error occurred. Please try again later.";
        header("Location: index.php");
        exit;
    }

    $stmt->bind_param("s", $uname);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();

    // Verify user exists and plain text password matches
    // NOTE: Switch back to password_verify() once you start hashing passwords!
    if ($row && $password === $row["passwd"]) {
        // Prevent session fixation attacks
        session_regenerate_id(true);

        // Set session variables
        $_SESSION["user_id"] = $row["user_id"];
        $_SESSION["uname"] = $row["uname"];

        // Redirect to protected dashboard/home
        header("Location: home.php");
        exit;
    } else {
        // Invalid credentials
        $_SESSION["login_error"] = "Invalid username or password.";
        header("Location: index.php");
        exit;
    }
} else {
    header("Location: index.php");
    exit;
}
?>