session_start();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: accounts.php');
    exit();
}

// Debug log request/session for troubleshooting
$dbg = [];
$dbg[] = 'TS=' . date('c');
$dbg[] = 'RemoteAddr=' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
$dbg[] = 'SessionID=' . session_id();
$dbg[] = 'SessionVars=' . json_encode($_SESSION);
$dbg[] = 'POST=' . json_encode($_POST);
error_log(implode(' | ', $dbg) . "\n", 3, __DIR__ . '/accounts_update_debug.log');

if (empty($_SESSION['user_id'])) {
    // not logged in
    header('Location: login.html');
    exit();
}

$first = trim($_POST['first-name'] ?? '');
$last = trim($_POST['last-name'] ?? '');
$email = trim($_POST['email'] ?? '');

if ($first === '' || $last === '' || $email === '') {
    header('Location: accounts.php?error=1');
    exit();
}

// DB config
$servername = 'localhost';
$dbuser = 'root';
$dbpass = '';
$dbname = 'customerdb';

$conn = new mysqli($servername, $dbuser, $dbpass, $dbname);
if ($conn->connect_error) {
    header('Location: accounts.php?error=2');
    exit();
}

$userid = (int)$_SESSION['user_id'];

$stmt = $conn->prepare('UPDATE Users SET firstname = ?, lastname = ?, email = ? WHERE id = ?');
if (!$stmt) {
    $conn->close();
    header('Location: accounts.php?error=3');
    exit();
}

$stmt->bind_param('sssi', $first, $last, $email, $userid);
if ($stmt->execute()) {
    // update session values
    $_SESSION['user_name'] = $first . ' ' . $last;
    $_SESSION['user_email'] = $email;
    $stmt->close();
    $conn->close();
    header('Location: accounts.php?updated=1');
    exit();
} else {
    $stmt->close();
    $conn->close();
    header('Location: accounts.php?error=4');
    exit();
}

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
        <a href="accounts.php" class="hover:text-amber-600 font-medium">Account</a>
     </li>
     <li><span class="mx-2 text-gray-400">/</span></li>
     <li>
        <span class="font-semibold text-maroon-800">Update Info</span>
     </li>
  </ol>
</nav>
