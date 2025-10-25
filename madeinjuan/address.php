<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "customerdb";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create table with user_id nullable (so guests can save)
$createSql = "CREATE TABLE IF NOT EXISTS Addresses (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) NULL,
    phonenumber VARCHAR(20) NOT NULL,
    address1 VARCHAR(255) NOT NULL,
    address2 VARCHAR(255) NULL,
    city VARCHAR(100) NOT NULL,
    state VARCHAR(100) NOT NULL,
    postal_code VARCHAR(20) NOT NULL,
    country VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES Users(id)
);";
$res = $conn->query($createSql);
if ($res === false) {
    error_log("address.php: create table failed: " . $conn->error . "\n", 3, __DIR__ . '/address_debug.log');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    // Debug log
    $dbg = [];
    $dbg[] = 'TS=' . date('c');
    $dbg[] = 'RemoteAddr=' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
    $dbg[] = 'SessionID=' . session_id();
    $dbg[] = 'Cookie=' . (isset($_COOKIE[session_name()]) ? $_COOKIE[session_name()] : '(not set)');
    $dbg[] = 'SessionVars=' . json_encode($_SESSION);
    error_log(implode(' | ', $dbg) . "\n", 3, __DIR__ . '/address_debug.log');

    $user_id = $_SESSION['user_id'] ?? null; // may be null for guests

    $phonenumber = trim($_POST['phone'] ?? '');
    $address1 = trim($_POST['address1'] ?? '');
    $address2 = trim($_POST['address2'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $state = trim($_POST['state'] ?? '');
    $postalcode = trim($_POST['postalCode'] ?? '');
    $country = trim($_POST['country'] ?? '');
    $firstName = trim($_POST['firstName'] ?? '');
    $lastName = trim($_POST['lastName'] ?? '');

    // Validate names: allow letters, spaces, hyphens and apostrophes only
    $namePattern = '/^[\p{L} \-\']+$/u';
    if ($firstName !== '' && !preg_match($namePattern, $firstName)) {
        if ($isAjax) { header('Content-Type: application/json'); echo json_encode(['ok' => false, 'error' => 'invalid_first_name']); exit(); }
        header('Location: Adress.html?error=invalid_first'); exit();
    }
    if ($lastName !== '' && !preg_match($namePattern, $lastName)) {
        if ($isAjax) { header('Content-Type: application/json'); echo json_encode(['ok' => false, 'error' => 'invalid_last_name']); exit(); }
        header('Location: Adress.html?error=invalid_last'); exit();
    }

    // Basic validation: require phone and address1
    if ($phonenumber === '' || $address1 === '') {
        header('Location: Adress.html?error=1');
        exit();
    }

    if ($user_id) {
        $stmt = $conn->prepare("INSERT INTO Addresses (user_id, phonenumber, address1, address2, city, state, postal_code, country) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param('isssssss', $user_id, $phonenumber, $address1, $address2, $city, $state, $postalcode, $country);
        } else {
            error_log("address.php: prepare failed (with user_id): " . $conn->error . "\n", 3, __DIR__ . '/address_debug.log');
        }
    } else {
        $stmt = $conn->prepare("INSERT INTO Addresses (user_id, phonenumber, address1, address2, city, state, postal_code, country) VALUES (NULL, ?, ?, ?, ?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param('sssssss', $phonenumber, $address1, $address2, $city, $state, $postalcode, $country);
        } else {
            error_log("address.php: prepare failed (guest): " . $conn->error . "\n", 3, __DIR__ . '/address_debug.log');
        }
    }

    $ok = false;
    if ($stmt) {
        $ok = $stmt->execute();
        if (!$ok) {
            error_log("address.php: execute failed: " . $stmt->error . "\n", 3, __DIR__ . '/address_debug.log');
        }
        $stmt->close();
    }

    if ($ok) {
        // log success with inserted id
        $inserted = $conn->insert_id ?? 0;
        error_log("address.php: insert ok - id=" . $inserted . " user_id=" . var_export($user_id, true) . "\n", 3, __DIR__ . '/address_debug.log');
        if ($isAjax) {
            header('Content-Type: application/json');
            echo json_encode(['ok' => true, 'id' => $inserted]);
            exit();
        }
        header('Location: Adress.html?success=1');
        exit();
    }

    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode(['ok' => false, 'error' => 'insert_failed']);
        exit();
    }

    header('Location: Adress.html?error=1');
    exit();
}

// If GET and AJAX, return saved addresses for this user
if ($_SERVER['REQUEST_METHOD'] === 'GET' && !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
    $user_id = $_SESSION['user_id'] ?? null;
    $rows = [];
    if ($user_id) {
        $s = $conn->prepare('SELECT id, phonenumber, address1, address2, city, state, postal_code, country FROM Addresses WHERE user_id = ? ORDER BY created_at DESC');
        if ($s) {
            $s->bind_param('i', $user_id);
            $s->execute();
            $res = $s->get_result();
            while ($r = $res->fetch_assoc()) {
                $rows[] = $r;
            }
            $s->close();
        } else {
            error_log('address.php: select prepare failed: ' . $conn->error . "\n", 3, __DIR__ . '/address_debug.log');
        }
    }

    header('Content-Type: application/json');
    echo json_encode(['ok' => true, 'addresses' => $rows]);
    exit();
}

$conn->close();
session_write_close();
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
        <a href="Adress.html" class="hover:text-amber-600 font-medium">Address</a>
     </li>
     <li><span class="mx-2 text-gray-400">/</span></li>
     <li>
        <span class="font-semibold text-maroon-800">Save Address</span>
     </li>
  </ol>
</nav>
