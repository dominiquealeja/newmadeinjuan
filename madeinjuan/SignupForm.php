<?php
// Clean signup handler
ini_set('display_errors', 0);
error_reporting(0);
session_start();

$servername = 'localhost';
$dbuser = 'root';
$dbpass = '';
$dbname = 'customerdb';

$conn = new mysqli($servername, $dbuser, $dbpass);
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Ensure database and table exist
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // collect and sanitize
    $firstname = isset($_POST['first-name']) ? trim($_POST['first-name']) : '';
    $lastname = isset($_POST['last-name']) ? trim($_POST['last-name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $confirm = isset($_POST['confirm-password']) ? $_POST['confirm-password'] : '';

    // server-side validations
    if ($firstname === '' || $lastname === '' || $email === '' || $password === '') {
        // missing fields
        echo "<script>alert('Please fill in all fields.'); window.location.href = 'signup.html';</script>";
        exit();
    }
    if (strlen($password) < 8) {
        echo "<script>alert('Password must be at least 8 characters.'); window.location.href = 'signup.html';</script>";
        exit();
    }
    if ($confirm !== '' && $password !== $confirm) {
        echo "<script>alert('Passwords do not match.'); window.location.href = 'signup.html';</script>";
        exit();
    }

    $stmt = $conn->prepare('INSERT INTO Users (firstname, lastname, email, password) VALUES (?, ?, ?, ?)');
    if (!$stmt) {
        header('Location: signup.html?error=3');
        exit();
    }

    $hashed = password_hash($password, PASSWORD_BCRYPT);
    $stmt->bind_param('ssss', $firstname, $lastname, $email, $hashed);
    if ($stmt->execute()) {
        $user_id = $conn->insert_id;
        $_SESSION['user_id'] = $user_id;
        $_SESSION['user_name'] = $firstname . ' ' . $lastname;
        $_SESSION['user_email'] = $email;
        $_SESSION['status'] = 'logged_in';
        session_write_close();
        // redirect to index with success flag
        header('Location: index.php?success=1');
        exit();
    } else {
        if ($stmt->errno === 1062) {
            $stmt->close();
            header('Location: signup.html?error=1');
            exit();
        }
        $stmt->close();
        header('Location: signup.html?error=2');
        exit();
    }
}

$conn->close();
?>
<!-- Breadcrumbs -->
<nav aria-label="Breadcrumb" class="mb-4">
    <ol class="flex text-sm text-gray-600 space-x-2">
        <li>
            <a href="index.php" class="hover:text-amber-600 font-medium flex items-center">
                <i class="fas fa-home mr-1"></i> Home
            </a>
        </li>
        <li><span class="mx-2 text-gray-400">/</span></li>
        <li>
            <span class="font-semibold text-maroon-800">Signup</span>
        </li>
    </ol>
</nav>
<?php
session_start();
$servername = "localhost";
$dbuser = "root";
$dbpass = "";
$dbname = "customerdb";

$conn = new mysqli($servername, $dbuser, $dbpass);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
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

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    if(empty($_POST['first-name']) || empty($_POST['last-name']) || empty($_POST['email']) || empty($_POST['password'])) {
        echo "<script>alert('Please fill in all fields.'); window.location.href = 'signup.html';</script>";
        exit();
    }

    $firstname = $_POST['first-name'];
    $lastname = $_POST['last-name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("INSERT INTO Users (firstname, lastname, email, password) VALUES (?, ?, ?, ?)");
    if (!$stmt) {
        header("Location: signup.html?error=3");
        exit();
    }

    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
    $stmt->bind_param("ssss", $firstname, $lastname, $email, $hashed_password);

    if ($stmt->execute()) {
        $user_id = $conn->insert_id;
        $_SESSION['user_id'] = $user_id;
        $_SESSION['user_name'] = $firstname . " " . $lastname;
        $_SESSION['user_email'] = $email;
        $_SESSION['status'] = 'logged_in';
        session_write_close();
        echo '<script>alert("Account created successfully!"); window.location.href = "index.php";</script>';
        exit();
    } else {
        if ($stmt->errno === 1062) {
            $stmt->close();
            header("Location: signup.html?error=1");
            exit();
        } else {
            $stmt->close();
            header("Location: signup.html?error=2");
            exit();
        }
    }
}

$conn->close();
?>