<?php
/**
 * Database Configuration
 * Handles connection to MySQL/MariaDB database
 */

// Keep API responses machine-readable during errors.
ini_set('display_errors', '0');
mysqli_report(MYSQLI_REPORT_OFF);

function sendJSON($data, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function successResponse($message, $data = null) {
    sendJSON([
        'success' => true,
        'message' => $message,
        'data' => $data
    ]);
}

function errorResponse($message, $statusCode = 400) {
    sendJSON([
        'success' => false,
        'message' => $message
    ], $statusCode);
}

// Enable CORS
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$dbHost = getenv('DB_HOST') ?: 'localhost';
$dbUser = getenv('DB_USER') ?: 'root';
$dbName = getenv('DB_NAME') ?: 'fruitshop';

// Try env-configured password first, then common local defaults.
$dbPassCandidates = [];
$envPass = getenv('DB_PASS');
if ($envPass !== false) {
    $dbPassCandidates[] = $envPass;
}
$dbPassCandidates[] = '';
$dbPassCandidates[] = 'root';
$dbPassCandidates[] = 'password';
$dbPassCandidates = array_values(array_unique($dbPassCandidates));

$conn = null;
$lastError = 'Unknown database connection error';

foreach ($dbPassCandidates as $dbPass) {
    $candidate = @new mysqli($dbHost, $dbUser, $dbPass, $dbName);
    if (!$candidate->connect_error) {
        $conn = $candidate;
        break;
    }
    $lastError = $candidate->connect_error;
}

if (!$conn) {
    sendJSON([
        'success' => false,
        'message' => 'Database connection failed. Set DB credentials in api/config.php or environment variables (DB_HOST, DB_USER, DB_PASS, DB_NAME).',
        'details' => $lastError
    ], 500);
}

// Set charset to utf8mb4
$conn->set_charset('utf8mb4');
