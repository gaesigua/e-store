<?php
/**
 * Users API
 * Handles user management and profiles
 */

require_once 'config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit();
}

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

// Backward-compatible routing for frontend calls that omit action.
if ($action === '') {
    if ($method === 'GET') {
        if (isset($_GET['role']) && $_GET['role'] === 'all') {
            $action = 'get_all';
        } elseif (isset($_GET['id'])) {
            $action = 'get_profile';
        }
    } elseif ($method === 'POST') {
        $rawInput = json_decode(file_get_contents('php://input'), true) ?: [];
        if (isset($rawInput['email']) && isset($rawInput['password']) && isset($rawInput['first_name'])) {
            $action = 'register';
        } elseif (isset($rawInput['email']) && isset($rawInput['password'])) {
            $action = 'login';
        } elseif (isset($rawInput['is_blocked']) && isset($rawInput['user_id'])) {
            $action = 'block_user';
        } else {
            $action = 'update_profile';
        }
    }
}

switch ($action) {
    case 'register':
        if ($method === 'POST') {
            registerUser();
        }
        break;

    case 'login':
        if ($method === 'POST') {
            loginUser();
        }
        break;

    case 'get_profile':
        if ($method === 'GET') {
            getUserProfile();
        }
        break;

    case 'update_profile':
        if ($method === 'POST') {
            updateUserProfile();
        }
        break;

    case 'get_all':
        if ($method === 'GET') {
            getAllUsers();
        }
        break;

    case 'update_role':
        if ($method === 'POST') {
            updateUserRole();
        }
        break;

    case 'block_user':
        if ($method === 'POST') {
            blockUser();
        }
        break;

    default:
        errorResponse('Invalid action', 404);
}

// Register new user
function registerUser() {
    global $conn;
    
    $data = json_decode(file_get_contents("php://input"), true);
    
    if (!isset($data['email']) || !isset($data['password']) || !isset($data['first_name'])) {
        errorResponse('Missing required fields');
    }

    $email = $conn->real_escape_string($data['email']);
    $password = md5($data['password']);
    $first_name = $conn->real_escape_string($data['first_name']);
    $last_name = $conn->real_escape_string($data['last_name'] ?? '');
    $phone = $conn->real_escape_string($data['phone'] ?? '');
    $role = $data['role'] ?? 'customer';

    // Check if email exists
    $check = $conn->query("SELECT id FROM users WHERE email = '$email'");
    if ($check->num_rows > 0) {
        errorResponse('Email already registered', 409);
    }

    // Insert user
    $query = "INSERT INTO users (first_name, last_name, email, password, role, phone) 
              VALUES ('$first_name', '$last_name', '$email', '$password', '$role', '$phone')";

    if ($conn->query($query)) {
        $user_id = $conn->insert_id;
        
        // If seller, create seller profile
        if ($role === 'seller') {
            $store_name = $conn->real_escape_string($data['store_name'] ?? "Store");
            $conn->query("INSERT INTO sellers (user_id, store_name) VALUES ($user_id, '$store_name')");
        }

        successResponse('User registered successfully', [
            'id' => $user_id,
            'email' => $email,
            'role' => $role
        ]);
    } else {
        errorResponse('Registration failed: ' . $conn->error);
    }
}

// Login user
function loginUser() {
    global $conn;
    
    $data = json_decode(file_get_contents("php://input"), true);
    
    if (!isset($data['email']) || !isset($data['password'])) {
        errorResponse('Email and password required');
    }

    $email = $conn->real_escape_string($data['email']);
    $password = md5($data['password']);

    $query = "SELECT id, first_name, last_name, email, role, is_blocked FROM users 
              WHERE email = '$email' AND password = '$password'";
    $result = $conn->query($query);

    if ($result->num_rows === 0) {
        errorResponse('Invalid email or password', 401);
    }

    $user = $result->fetch_assoc();

    if ($user['is_blocked']) {
        errorResponse('User account is blocked', 403);
    }

    successResponse('Login successful', $user);
}

// Get user profile
function getUserProfile() {
    global $conn;
    
    $user_id = $_GET['id'] ?? null;

    if (!$user_id) {
        errorResponse('User ID required');
    }

    $query = "SELECT id, first_name, last_name, email, role, phone, address, city, state, postal_code, country, created_at 
              FROM users WHERE id = " . intval($user_id);
    $result = $conn->query($query);

    if ($result->num_rows === 0) {
        errorResponse('User not found', 404);
    }

    successResponse('User profile retrieved', $result->fetch_assoc());
}

// Update user profile
function updateUserProfile() {
    global $conn;

    $data = json_decode(file_get_contents("php://input"), true);
    $user_id = $_GET['id'] ?? ($data['user_id'] ?? null);

    if (!$user_id) {
        errorResponse('User ID required');
    }

    $user_id = intval($user_id);
    $updates = [];

    if (isset($data['first_name'])) $updates[] = "first_name = '" . $conn->real_escape_string($data['first_name']) . "'";
    if (isset($data['last_name'])) $updates[] = "last_name = '" . $conn->real_escape_string($data['last_name']) . "'";
    if (isset($data['phone'])) $updates[] = "phone = '" . $conn->real_escape_string($data['phone']) . "'";
    if (isset($data['address'])) $updates[] = "address = '" . $conn->real_escape_string($data['address']) . "'";
    if (isset($data['city'])) $updates[] = "city = '" . $conn->real_escape_string($data['city']) . "'";
    if (isset($data['state'])) $updates[] = "state = '" . $conn->real_escape_string($data['state']) . "'";
    if (isset($data['postal_code'])) $updates[] = "postal_code = '" . $conn->real_escape_string($data['postal_code']) . "'";
    if (isset($data['country'])) $updates[] = "country = '" . $conn->real_escape_string($data['country']) . "'";

    if (empty($updates)) {
        errorResponse('No fields to update');
    }

    $query = "UPDATE users SET " . implode(', ', $updates) . " WHERE id = $user_id";

    if ($conn->query($query)) {
        successResponse('Profile updated successfully');
    } else {
        errorResponse('Update failed: ' . $conn->error);
    }
}

// Get all users (Admin only)
function getAllUsers() {
    global $conn;
    
    $query = "SELECT id, first_name, last_name, email, role, is_blocked, created_at FROM users";
    $result = $conn->query($query);

    if (!$result) {
        errorResponse('Query failed: ' . $conn->error);
    }

    $users = [];
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }

    successResponse('Users retrieved', $users);
}

// Update user role (Admin only)
function updateUserRole() {
    global $conn;
    
    $data = json_decode(file_get_contents("php://input"), true);
    $user_id = $_GET['id'] ?? null;

    if (!$user_id || !isset($data['role'])) {
        errorResponse('User ID and role required');
    }

    $user_id = intval($user_id);
    $role = $conn->real_escape_string($data['role']);

    $query = "UPDATE users SET role = '$role' WHERE id = $user_id";

    if ($conn->query($query)) {
        successResponse('User role updated');
    } else {
        errorResponse('Update failed: ' . $conn->error);
    }
}

// Block user (Admin only)
function blockUser() {
    global $conn;

    $data = json_decode(file_get_contents("php://input"), true);
    $user_id = $_GET['id'] ?? ($data['user_id'] ?? null);
    $block_status = $data['is_blocked'] ?? true;

    if (!$user_id) {
        errorResponse('User ID required');
    }

    $user_id = intval($user_id);
    $block_status = $block_status ? 1 : 0;

    $query = "UPDATE users SET is_blocked = $block_status WHERE id = $user_id";

    if ($conn->query($query)) {
        successResponse($block_status ? 'User blocked' : 'User unblocked');
    } else {
        errorResponse('Update failed: ' . $conn->error);
    }
}

?>
