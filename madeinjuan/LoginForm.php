<?php
// LoginForm.php - single, clean login handler
// Handles: normal login POST (email/password) and guest POST (guest=true)
ini_set('display_errors', 0);
session_start();

$servername = "localhost";
$dbuser = "root";
$dbpass = "";
$dbname = "customerdb";

// Connect to MySQL (server)
$conn = new mysqli($servername, $dbuser, $dbpass);
if ($conn->connect_error) {
    // Fail early - XAMPP environment should have MySQL running
    error_log('LoginForm: DB connection error: ' . $conn->connect_error);
    die('Database connection error');
}

// Ensure DB and Users table exist (safe to call on every request)
$conn->query("CREATE DATABASE IF NOT EXISTS `$dbname`");
$conn->select_db($dbname);
$conn->query("CREATE TABLE IF NOT EXISTS Users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    firstname VARCHAR(50) NOT NULL,
    lastname VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    address1 VARCHAR(255) NULL,
    address2 VARCHAR(255) NULL
)");

// Handle guest mode first
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['guest']) && $_POST['guest'] === 'true') {
    $_SESSION['status'] = 'guest';
    // Redirect to home
    header('Location: index.php');
    exit();
}

// Handle login POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    // Missing fields
    if ($email === '' || $password === '') {
        header('Location: login.html?error=3');
        exit();
    }

    // Prepare and execute lookup
    $stmt = $conn->prepare('SELECT id, firstname, lastname, email, password FROM Users WHERE email = ? LIMIT 1');
    if (!$stmt) {
        error_log('LoginForm: prepare failed: ' . $conn->error);
        header('Location: login.html?error=2');
        exit();
    }
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($id, $firstname, $lastname, $email_db, $hash);
        $stmt->fetch();

        if (password_verify($password, $hash)) {
            // Successful login
            $_SESSION['user_id'] = $id;
            $_SESSION['user_name'] = $firstname . ' ' . $lastname;
            $_SESSION['user_email'] = $email_db;
            $_SESSION['status'] = 'logged_in';

            $stmt->close();
            $conn->close();
            session_write_close();
            header('Location: index.php');
            exit();
        } else {
            // Wrong password
            $stmt->close();
            $conn->close();
            header('Location: login.html?error=1');
            exit();
        }
    } else {
        // No account with that email
        $stmt->close();
        $conn->close();
        header('Location: login.html?error=2');
        exit();
    }
}

$conn->close();
session_write_close();
?>