<?php
header('Content-Type: application/json');
require_once '../db.php';

// Validate input
$network = isset($_POST['network']) ? trim($_POST['network']) : '';
$plan_id = isset($_POST['plan_id']) ? intval($_POST['plan_id']) : 0;
$phone_number = isset($_POST['phone_number']) ? trim($_POST['phone_number']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';

if (empty($network) || empty($plan_id) || empty($phone_number) || empty($email)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email address']);
    exit;
}

// Get plan details
$query = "SELECT * FROM data_plans WHERE id = ? AND is_active = 1";
$stmt = $db->prepare($query);
$stmt->bind_param('i', $plan_id);
$stmt->execute();
$result = $stmt->get_result();
$plan = $result->fetch_assoc();

if (!$plan) {
    echo json_encode(['success' => false, 'message' => 'Invalid plan selected']);
    exit;
}

if ($plan['network'] !== $network) {
    echo json_encode(['success' => false, 'message' => 'Plan does not match network']);
    exit;
}

// Generate unique order ID
$order_id = 'ORD-' . strtoupper(uniqid());

// Get amount from plan
$amount = $plan['price'];

// Create order
$query = "INSERT INTO orders (order_id, user_email, network, phone_number, plan_id, amount, status) 
          VALUES (?, ?, ?, ?, ?, ?, 'pending')";
$stmt = $db->prepare($query);
$stmt->bind_param('ssssid', $order_id, $email, $network, $phone_number, $plan_id, $amount);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'order_id' => $order_id, 'message' => 'Order created successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to create order: ' . $db->getConnection()->error]);
}
?>
