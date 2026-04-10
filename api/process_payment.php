<?php
header('Content-Type: application/json');
require_once '../config.php';
require_once '../db.php';

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

$order_id = isset($input['order_id']) ? trim($input['order_id']) : '';
$payment_reference = isset($input['payment_reference']) ? trim($input['payment_reference']) : '';
$payment_status = isset($input['payment_status']) ? trim($input['payment_status']) : '';
$amount = isset($input['amount']) ? floatval($input['amount']) : 0;

if (empty($order_id) || empty($payment_reference)) {
    echo json_encode(['success' => false, 'message' => 'Missing required parameters']);
    exit;
}

// Get order details
$query = "SELECT * FROM orders WHERE order_id = ?";
$stmt = $db->prepare($query);
$stmt->bind_param('s', $order_id);
$stmt->execute();
$result = $stmt->get_result();
$order = $result->fetch_assoc();

if (!$order) {
    echo json_encode(['success' => false, 'message' => 'Order not found']);
    exit;
}

// Verify payment with Paystack (optional - in production, verify via Paystack API)
// For now, we'll accept the payment if status is success

$new_status = 'pending';
if ($payment_status == 'success' || $payment_status == 'true') {
    $new_status = 'paid';
    
    // In production, here you would:
    // 1. Call Paystack API to verify the transaction
    // 2. Process the data delivery (call telecom API)
    // 3. Send SMS/Email to user
    // 4. Update order status to "delivered"
}

// Update order with payment info
$query = "UPDATE orders SET 
          status = ?, 
          payment_reference = ?, 
          payment_method = 'paystack',
          updated_at = CURRENT_TIMESTAMP
          WHERE order_id = ?";
$stmt = $db->prepare($query);
$stmt->bind_param('sss', $new_status, $payment_reference, $order_id);
$stmt->execute();

// Record transaction
$query = "INSERT INTO transactions (order_id, user_email, amount, payment_gateway, status, reference) 
          VALUES (?, ?, ?, 'paystack', 'success', ?)";
$stmt = $db->prepare($query);
$stmt->bind_param('ssds', $order_id, $order['user_email'], $order['amount'], $payment_reference);
$stmt->execute();

echo json_encode(['success' => true, 'message' => 'Payment processed successfully', 'order_id' => $order_id]);
?>
