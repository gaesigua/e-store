<?php
/**
 * Authentication API
 * Handles login, signup, and session management
 */

require_once 'config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$action = $_GET['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);

    if ($action === 'login') {
        handleLogin($input);
    } elseif ($action === 'signup') {
        handleSignup($input);
    } elseif ($action === 'logout') {
        handleLogout();
    } else {
        sendJSON(['success' => false, 'message' => 'Invalid action'], 400);
    }
} else {
    sendJSON(['success' => false, 'message' => 'Invalid request method'], 405);
}

function handleLogin($input) {
    global $conn;
    
    $email = $input['email'] ?? '';
    $password = $input['password'] ?? '';
    $role = $input['role'] ?? 'customer';

    if (empty($email) || empty($password)) {
        sendJSON(['success' => false, 'message' => 'Email and password required'], 400);
    }

    $stmt = $conn->prepare("SELECT id, first_name, last_name, email, password, role, phone, address, city, state, postal_code, country, is_blocked FROM users WHERE email = ? AND role = ?");
    $stmt->bind_param("ss", $email, $role);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        sendJSON(['success' => false, 'message' => 'Invalid credentials'], 401);
    }

    $user = $result->fetch_assoc();

    if ($user['is_blocked']) {
        sendJSON(['success' => false, 'message' => 'Account is blocked'], 403);
    }

    if (md5($password) !== $user['password']) {
        sendJSON(['success' => false, 'message' => 'Invalid credentials'], 401);
    }

    // Remove password from response
    unset($user['password']);
    $user['is_blocked'] = (bool)$user['is_blocked'];

    sendJSON([
        'success' => true,
        'message' => 'Login successful',
        'user' => $user
    ]);
}

function handleSignup($input) {
    global $conn;
    
    $first_name = $input['first_name'] ?? '';
    $last_name = $input['last_name'] ?? '';
    $email = $input['email'] ?? '';
    $password = $input['password'] ?? '';
    $role = $input['role'] ?? 'customer';
    $phone = $input['phone'] ?? '';

    if (empty($first_name) || empty($last_name) || empty($email) || empty($password)) {
        sendJSON(['success' => false, 'message' => 'All required fields must be filled'], 400);
    }

    if (strlen($password) < 8) {
        sendJSON(['success' => false, 'message' => 'Password must be at least 8 characters'], 400);
    }

    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    
    if ($stmt->get_result()->num_rows > 0) {
        sendJSON(['success' => false, 'message' => 'Email already exists'], 400);
    }

    // Create user
    $hashedPassword = md5($password);
    $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, email, password, role, phone) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $first_name, $last_name, $email, $hashedPassword, $role, $phone);

    if ($stmt->execute()) {
        $userId = $conn->insert_id;

        // If seller, create seller profile
        if ($role === 'seller') {
            $storeName = $first_name . "'s Store";
            $stmtSeller = $conn->prepare("INSERT INTO sellers (user_id, store_name) VALUES (?, ?)");
            $stmtSeller->bind_param("is", $userId, $storeName);
            $stmtSeller->execute();
        }

        sendJSON([
            'success' => true,
            'message' => 'Account created successfully',
            'user_id' => $userId
        ]);
    } else {
        sendJSON(['success' => false, 'message' => 'Failed to create account'], 500);
    }
}

function handleLogout() {
    session_destroy();
    sendJSON(['success' => true, 'message' => 'Logged out successfully']);
}
?>

?>
