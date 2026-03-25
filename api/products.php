<?php
/**
 * Products API
 * Handles product CRUD operations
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
    if ($method === 'POST') {
        $action = 'create';
    } elseif ($method === 'DELETE') {
        $action = 'delete';
    } elseif ($method === 'GET') {
        if (isset($_GET['id'])) {
            $action = 'get';
        } elseif (isset($_GET['seller_id'])) {
            $action = 'seller_products';
        } elseif (isset($_GET['search']) || isset($_GET['q'])) {
            $action = 'search';
        } else {
            $action = 'list';
        }
    }
}

switch ($action) {
    case 'create':
        if ($method === 'POST') {
            createProduct();
        }
        break;

    case 'get':
        if ($method === 'GET') {
            getProduct();
        }
        break;

    case 'list':
        if ($method === 'GET') {
            listProducts();
        }
        break;

    case 'update':
        if ($method === 'POST') {
            updateProduct();
        }
        break;

    case 'delete':
        if ($method === 'DELETE') {
            deleteProduct();
        }
        break;

    case 'seller_products':
        if ($method === 'GET') {
            getSellerProducts();
        }
        break;

    case 'search':
        if ($method === 'GET') {
            searchProducts();
        }
        break;

    default:
        errorResponse('Invalid action', 404);
}

// Create product (Seller only)
function createProduct() {
    global $conn;
    
    $data = json_decode(file_get_contents("php://input"), true);
    
    if (!isset($data['seller_id']) || !isset($data['name']) || !isset($data['price'])) {
        errorResponse('Missing required fields');
    }

    $seller_id = intval($data['seller_id']);
    $name = $conn->real_escape_string($data['name']);
    $price = floatval($data['price']);
    $quantity = intval($data['quantity_in_stock'] ?? 0);
    $description = $conn->real_escape_string($data['description'] ?? '');
    $emoji = $conn->real_escape_string($data['emoji_icon'] ?? '🍎');
    $category = $conn->real_escape_string($data['category'] ?? 'fruits');

    // Accept both sellers.id and users.id from frontend.
    $resolvedSellerId = resolveSellerId($seller_id);
    if (!$resolvedSellerId) {
        errorResponse('Seller not found', 404);
    }

    $query = "INSERT INTO products (seller_id, name, description, price, quantity_in_stock, emoji_icon, category) 
              VALUES ($resolvedSellerId, '$name', '$description', $price, $quantity, '$emoji', '$category')";

    if ($conn->query($query)) {
        successResponse('Product created successfully', ['id' => $conn->insert_id]);
    } else {
        errorResponse('Creation failed: ' . $conn->error);
    }
}

// Get single product
function getProduct() {
    global $conn;
    
    $product_id = $_GET['id'] ?? null;

    if (!$product_id) {
        errorResponse('Product ID required');
    }

    $product_id = intval($product_id);
    $query = "SELECT p.*, s.store_name FROM products p 
              LEFT JOIN sellers s ON p.seller_id = s.id 
              WHERE p.id = $product_id AND p.is_active = TRUE";
    $result = $conn->query($query);

    if ($result->num_rows === 0) {
        errorResponse('Product not found', 404);
    }

    successResponse('Product retrieved', $result->fetch_assoc());
}

// List all products with pagination
function listProducts() {
    global $conn;
    
    $page = intval($_GET['page'] ?? 1);
    $limit = intval($_GET['limit'] ?? 20);
    $offset = ($page - 1) * $limit;

    // Get total count
    $count_result = $conn->query("SELECT COUNT(*) as total FROM products WHERE is_active = TRUE");
    $total = $count_result->fetch_assoc()['total'];

    $query = "SELECT p.*, s.store_name FROM products p 
              LEFT JOIN sellers s ON p.seller_id = s.id 
              WHERE p.is_active = TRUE 
              ORDER BY p.created_at DESC 
              LIMIT $limit OFFSET $offset";
    $result = $conn->query($query);

    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }

    // Frontend expects data to be a plain array.
    successResponse('Products retrieved', $products);
}

// Update product
function updateProduct() {
    global $conn;
    
    $data = json_decode(file_get_contents("php://input"), true);
    $product_id = $_GET['id'] ?? null;

    if (!$product_id) {
        errorResponse('Product ID required');
    }

    $product_id = intval($product_id);
    $updates = [];

    if (isset($data['name'])) $updates[] = "name = '" . $conn->real_escape_string($data['name']) . "'";
    if (isset($data['price'])) $updates[] = "price = " . floatval($data['price']);
    if (isset($data['quantity_in_stock'])) $updates[] = "quantity_in_stock = " . intval($data['quantity_in_stock']);
    if (isset($data['description'])) $updates[] = "description = '" . $conn->real_escape_string($data['description']) . "'";
    if (isset($data['category'])) $updates[] = "category = '" . $conn->real_escape_string($data['category']) . "'";

    if (empty($updates)) {
        errorResponse('No fields to update');
    }

    $query = "UPDATE products SET " . implode(', ', $updates) . " WHERE id = $product_id";

    if ($conn->query($query)) {
        successResponse('Product updated successfully');
    } else {
        errorResponse('Update failed: ' . $conn->error);
    }
}

// Delete product (soft delete)
function deleteProduct() {
    global $conn;
    $input = json_decode(file_get_contents('php://input'), true) ?: [];

    $product_id = $_GET['id'] ?? ($input['product_id'] ?? null);

    if (!$product_id) {
        errorResponse('Product ID required');
    }

    $product_id = intval($product_id);
    $query = "UPDATE products SET is_active = FALSE WHERE id = $product_id";

    if ($conn->query($query)) {
        successResponse('Product deleted successfully');
    } else {
        errorResponse('Deletion failed: ' . $conn->error);
    }
}

// Get seller's products
function getSellerProducts() {
    global $conn;
    
    $seller_id = $_GET['seller_id'] ?? null;

    if (!$seller_id) {
        errorResponse('Seller ID required');
    }

    $seller_id = intval($seller_id);
    $resolvedSellerId = resolveSellerId($seller_id);
    if (!$resolvedSellerId) {
        errorResponse('Seller not found', 404);
    }

    $query = "SELECT * FROM products WHERE seller_id = $resolvedSellerId ORDER BY created_at DESC";
    $result = $conn->query($query);

    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }

    successResponse('Seller products retrieved', $products);
}

// Search products
function searchProducts() {
    global $conn;

    $rawSearch = $_GET['q'] ?? ($_GET['search'] ?? '');
    $search_term = $conn->real_escape_string($rawSearch);
    $category = $_GET['category'] ?? null;

    if (strlen($search_term) < 2) {
        errorResponse('Search term too short');
    }

    $query = "SELECT p.*, s.store_name FROM products p 
              LEFT JOIN sellers s ON p.seller_id = s.id 
              WHERE p.is_active = TRUE AND (p.name LIKE '%$search_term%' OR p.description LIKE '%$search_term%')";

    if ($category) {
        $category = $conn->real_escape_string($category);
        $query .= " AND p.category = '$category'";
    }

    $query .= " ORDER BY p.name ASC";

    $result = $conn->query($query);
    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }

    successResponse('Search results', $products);
}

function resolveSellerId($sellerOrUserId) {
    global $conn;

    $sellerOrUserId = intval($sellerOrUserId);
    if ($sellerOrUserId <= 0) {
        return null;
    }

    $sellerResult = $conn->query("SELECT id FROM sellers WHERE id = $sellerOrUserId LIMIT 1");
    if ($sellerResult && $sellerResult->num_rows > 0) {
        return $sellerOrUserId;
    }

    $userResult = $conn->query("SELECT id FROM sellers WHERE user_id = $sellerOrUserId LIMIT 1");
    if ($userResult && $userResult->num_rows > 0) {
        $row = $userResult->fetch_assoc();
        return intval($row['id']);
    }

    return null;
}

?>
