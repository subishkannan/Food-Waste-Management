<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401); // Unauthorized
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit();
}

// Allow only POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); // Method Not Allowed
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
    exit();
}


$food_type       = isset($_POST['food_type']) ? sanitizeInput($_POST['food_type']) : null;
$quantity        = isset($_POST['quantity']) ? sanitizeInput($_POST['quantity']) : null;
$pickup_address  = isset($_POST['pickup_address']) ? sanitizeInput($_POST['pickup_address']) : null;
$preferred_time  = isset($_POST['preferred_time']) ? sanitizeInput($_POST['preferred_time']) : null;
$user_id         = $_SESSION['user_id'];


if (empty($food_type) || empty($quantity) || empty($pickup_address) || empty($preferred_time)) {
    http_response_code(400); // Bad Request
    echo json_encode(['status' => 'error', 'message' => 'All fields are required']);
    exit();
}


$stmt = $conn->prepare("
    INSERT INTO donations (user_id, food_type, quantity, pickup_address, preferred_time) 
    VALUES (?, ?, ?, ?, ?)
");

if ($stmt === false) {
    http_response_code(500); 
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $conn->error]);
    exit();
}

$stmt->bind_param("issss", $user_id, $food_type, $quantity, $pickup_address, $preferred_time);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Donation submitted successfully']);
} else {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Donation submission failed: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
