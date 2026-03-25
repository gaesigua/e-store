<?php
/**
 * Orders API
 * Handles order management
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
        $action = 'create_order';
    } elseif ($method === 'PUT') {
        $action = 'update_order_status';
    } elseif ($method === 'GET') {
        if (isset($_GET['id'])) {
            $action = 'get_order';
        } else {
            $action = 'list_orders';
        }
    }
}

switch ($action) {
    case 'create_order':
        if ($method === 'POST') {
            createOrder();
        }
        break;

    case 'get_order':
        if ($method === 'GET') {
            getOrder();
        }
        break;

    case 'list_orders':
        if ($method === 'GET') {
            listOrders();
        }
        break;

    case 'update_order_status':
        if ($method === 'POST') {
            updateOrderStatus();
        }
        break;

    case 'add_to_cart':
        if ($method === 'POST') {
            addToCart();
        }
        break;

    case 'get_cart':
        if ($method === 'GET') {
            getCart();
        }
        break;

    case 'remove_from_cart':
        if ($method === 'DELETE') {
            removeFromCart();
        }
        break;

    case 'clear_cart':
        if ($method === 'DELETE') {
            clearCart();
        }
        break;

    default:
        errorResponse('Invalid action', 404);
}

// Create order
function createOrder() {
    global $conn;
    
    $data = json_decode(file_get_contents("php://input"), true);
    
    if (!isset($data['user_id']) || !isset($data['items'])) {
        errorResponse('Missing required fields');
    }

    $user_id = intval($data['user_id']);
    $items = $data['items'];
    $total = 0;
    $order_number = 'ORD-' . date('Ymd') . '-' . uniqid();

    // Calculate total
    foreach ($items as $item) {
        $total += floatval($item['price']) * intval($item['quantity']);
    }

    // Insert order
    $shipping_address = $conn->real_escape_string($data['shipping_address'] ?? '');
    $billing_address = $conn->real_escape_string($data['billing_address'] ?? '');
    $payment_method = $conn->real_escape_string($data['payment_method'] ?? 'card');

    $query = "INSERT INTO orders (order_number, user_id, total_amount, shipping_address, billing_address, payment_method) 
              VALUES ('$order_number', $user_id, $total, '$shipping_address', '$billing_address', '$payment_method')";

    if (!$conn->query($query)) {
        errorResponse('Failed to create order: ' . $conn->error);
    }

    $order_id = $conn->insert_id;

    // Insert order items
    foreach ($items as $item) {
        $product_id = intval($item['product_id']);
        $seller_id = intval($item['seller_id']);
        $product_name = $conn->real_escape_string($item['name']);
        $product_price = floatval($item['price']);
        $quantity = intval($item['quantity']);
        $subtotal = $product_price * $quantity;

        $item_query = "INSERT INTO order_items (order_id, product_id, seller_id, product_name, product_price, quantity, subtotal) 
                      VALUES ($order_id, $product_id, $seller_id, '$product_name', $product_price, $quantity, $subtotal)";

        if (!$conn->query($item_query)) {
            errorResponse('Failed to add order items: ' . $conn->error);
        }

        // Update product stock
        $update_stock = "UPDATE products SET quantity_in_stock = quantity_in_stock - $quantity WHERE id = $product_id";
        $conn->query($update_stock);
    }

    // Clear user's cart
    $conn->query("DELETE FROM shopping_cart WHERE user_id = $user_id");

    successResponse('Order created successfully', [
        'order_id' => $order_id,
        'order_number' => $order_number,
        'total' => $total
    ]);
}

// Get single order
function getOrder() {
    global $conn;
    
    $order_id = $_GET['id'] ?? null;

    if (!$order_id) {
        errorResponse('Order ID required');
    }

    $order_id = intval($order_id);
    $query = "SELECT * FROM orders WHERE id = $order_id";
    $result = $conn->query($query);

    if ($result->num_rows === 0) {
        errorResponse('Order not found', 404);
    }

    $order = $result->fetch_assoc();

    // Get order items
    $items_query = "SELECT * FROM order_items WHERE order_id = $order_id";
    $items_result = $conn->query($items_query);
    $order['items'] = [];
    while ($item = $items_result->fetch_assoc()) {
        $order['items'][] = $item;
    }

    successResponse('Order retrieved', $order);
}

// List user's orders
function listOrders() {
    global $conn;

    $user_id = $_GET['user_id'] ?? null;
    $seller_user_id = $_GET['seller_id'] ?? null;
    $limit = intval($_GET['limit'] ?? 0);
    $status = $_GET['status'] ?? null;

    // Seller dashboard: list orders containing this seller's items.
    if ($seller_user_id) {
        $seller_user_id = intval($seller_user_id);
        $query = "SELECT DISTINCT o.*
                  FROM orders o
                  JOIN order_items oi ON oi.order_id = o.id
                  JOIN sellers s ON s.id = oi.seller_id
                  WHERE s.user_id = $seller_user_id";

        if ($status) {
            $status = $conn->real_escape_string($status);
            $query .= " AND o.status = '$status'";
        }

        $query .= " ORDER BY o.created_at DESC";
        if ($limit > 0) {
            $query .= " LIMIT $limit";
        }

        $result = $conn->query($query);
        $orders = [];
        while ($row = $result->fetch_assoc()) {
            $orders[] = $row;
        }

        successResponse('Orders retrieved', $orders);
    }

    // Admin dashboard recent orders or all orders.
    if (!$user_id) {
        $query = "SELECT * FROM orders";

        if ($status) {
            $status = $conn->real_escape_string($status);
            $query .= " WHERE status = '$status'";
        }

        $query .= " ORDER BY created_at DESC";
        if ($limit > 0) {
            $query .= " LIMIT $limit";
        }

        $result = $conn->query($query);
        $orders = [];
        while ($row = $result->fetch_assoc()) {
            $orders[] = $row;
        }

        successResponse('Orders retrieved', $orders);
    }

    $user_id = intval($user_id);
    $query = "SELECT * FROM orders WHERE user_id = $user_id";

    if ($status) {
        $status = $conn->real_escape_string($status);
        $query .= " AND status = '$status'";
    }

    $query .= " ORDER BY created_at DESC";

    $result = $conn->query($query);
    $orders = [];
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }

    successResponse('Orders retrieved', $orders);
}

// Update order status
function updateOrderStatus() {
    global $conn;

    $data = json_decode(file_get_contents("php://input"), true);
    $order_id = $_GET['id'] ?? ($data['order_id'] ?? null);

    if (!$order_id || !isset($data['status'])) {
        errorResponse('Order ID and status required');
    }

    $order_id = intval($order_id);
    $status = $conn->real_escape_string($data['status']);

    $query = "UPDATE orders SET status = '$status' WHERE id = $order_id";

    if ($conn->query($query)) {
        successResponse('Order status updated');
    } else {
        errorResponse('Update failed: ' . $conn->error);
    }
}

// Add to cart
function addToCart() {
    global $conn;
    
    $data = json_decode(file_get_contents("php://input"), true);
    
    if (!isset($data['user_id']) || !isset($data['product_id'])) {
        errorResponse('Missing required fields');
    }

    $user_id = intval($data['user_id']);
    $product_id = intval($data['product_id']);
    $quantity = intval($data['quantity'] ?? 1);

    // Check if product exists and has stock
    $product_check = $conn->query("SELECT quantity_in_stock FROM products WHERE id = $product_id");
    if ($product_check->num_rows === 0) {
        errorResponse('Product not found', 404);
    }

    $product = $product_check->fetch_assoc();
    if ($product['quantity_in_stock'] < $quantity) {
        errorResponse('Insufficient stock', 400);
    }

    // Check if already in cart
    $cart_check = $conn->query("SELECT id, quantity FROM shopping_cart WHERE user_id = $user_id AND product_id = $product_id");

    if ($cart_check->num_rows > 0) {
        // Update quantity
        $cart_item = $cart_check->fetch_assoc();
        $new_quantity = $cart_item['quantity'] + $quantity;
        $update = $conn->query("UPDATE shopping_cart SET quantity = $new_quantity WHERE user_id = $user_id AND product_id = $product_id");
    } else {
        // Insert new item
        $insert = $conn->query("INSERT INTO shopping_cart (user_id, product_id, quantity) VALUES ($user_id, $product_id, $quantity)");
    }

    successResponse('Item added to cart');
}

// Get user's cart
function getCart() {
    global $conn;
    
    $user_id = $_GET['user_id'] ?? null;

    if (!$user_id) {
        errorResponse('User ID required');
    }

    $user_id = intval($user_id);
    $query = "SELECT sc.id, sc.product_id, sc.quantity, p.name, p.price, p.emoji_icon, p.quantity_in_stock, s.id as seller_id, s.store_name 
              FROM shopping_cart sc 
              JOIN products p ON sc.product_id = p.id 
              JOIN sellers s ON p.seller_id = s.id 
              WHERE sc.user_id = $user_id 
              ORDER BY sc.added_at DESC";

    $result = $conn->query($query);
    $cart_items = [];
    $total = 0;

    while ($item = $result->fetch_assoc()) {
        $item['subtotal'] = floatval($item['price']) * intval($item['quantity']);
        $total += $item['subtotal'];
        $cart_items[] = $item;
    }

    successResponse('Cart retrieved', [
        'items' => $cart_items,
        'total' => $total,
        'item_count' => count($cart_items)
    ]);
}

// Remove from cart
function removeFromCart() {
    global $conn;
    
    $user_id = $_GET['user_id'] ?? null;
    $product_id = $_GET['product_id'] ?? null;

    if (!$user_id || !$product_id) {
        errorResponse('User ID and Product ID required');
    }

    $user_id = intval($user_id);
    $product_id = intval($product_id);

    $query = "DELETE FROM shopping_cart WHERE user_id = $user_id AND product_id = $product_id";

    if ($conn->query($query)) {
        successResponse('Item removed from cart');
    } else {
        errorResponse('Removal failed: ' . $conn->error);
    }
}

// Clear entire cart
function clearCart() {
    global $conn;
    
    $user_id = $_GET['user_id'] ?? null;

    if (!$user_id) {
        errorResponse('User ID required');
    }

    $user_id = intval($user_id);
    $query = "DELETE FROM shopping_cart WHERE user_id = $user_id";

    if ($conn->query($query)) {
        successResponse('Cart cleared');
    } else {
        errorResponse('Clear failed: ' . $conn->error);
    }
}

?>
