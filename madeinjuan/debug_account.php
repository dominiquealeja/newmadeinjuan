// Debug page - show session, cookies and DB row for current user
session_start();
header('Content-Type: text/plain; charset=utf-8');

echo "DEBUG PAGE - accounts debug\n";
echo "===========================\n\n";

echo "Session ID: " . session_id() . "\n";
echo "Session vars:\n";
print_r($_SESSION);

echo "\nCookie PHPSESSID: ";
echo isset($_COOKIE[session_name()]) ? $_COOKIE[session_name()] : "(not set)";
echo "\n\n";

if (!empty($_SESSION['user_id'])) {
    $userid = (int)$_SESSION['user_id'];
    echo "Looking up user id: $userid\n";

    // DB config (match SignupForm.php)
    $servername = 'localhost';
    $dbuser = 'root';
    $dbpass = '';
    $dbname = 'customerdb';

    $conn = new mysqli($servername, $dbuser, $dbpass, $dbname);
    if ($conn->connect_error) {
        echo "DB connection error: " . $conn->connect_error . "\n";
        exit;
    }

    $stmt = $conn->prepare('SELECT id, firstname, lastname, email, created_at FROM Users WHERE id = ? LIMIT 1');
    if ($stmt) {
        $stmt->bind_param('i', $userid);
        $stmt->execute();
        $stmt->bind_result($id, $first, $last, $email, $created_at);
        if ($stmt->fetch()) {
            echo "DB row:\n";
            echo " id: $id\n";
            echo " firstname: $first\n";
            echo " lastname: $last\n";
            echo " email: $email\n";
            echo " created_at: $created_at\n";
        } else {
            echo "No DB row found for id $userid\n";
        }
        $stmt->close();
    } else {
        echo "DB prepare failed: " . $conn->error . "\n";
    }
    $conn->close();
} else {
    echo "No user_id in session. You're not logged in.\n";
}

echo "\nHints:\n";
echo " - If session vars are set but DB row missing, signup didn't insert or used a different DB/user.\n";
echo " - If session vars empty, session not set (cookie blocked or signup failed).\n";
echo " - If cookie not set, check browser cookies and that headers are not sent before session_start().\n";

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
            <span class="font-semibold text-maroon-800">Debug Account</span>
        </li>
    </ol>
</nav>
