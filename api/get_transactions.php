<?php
header('Content-Type: application/json');
require_once '../db.php';

$email = isset($_GET['email']) ? trim($_GET['email']) : '';

if (empty($email)) {
    echo json_encode(['success' => false, 'message' => 'Email is required']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email address']);
    exit;
}

// Get transactions for email
$query = "SELECT o.order_id, o.user_email, o.network, o.phone_number, o.amount, o.status, o.created_at, d.data_size
          FROM orders o
          LEFT JOIN data_plans d ON o.plan_id = d.id
          WHERE o.user_email = ?
          ORDER BY o.created_at DESC
          LIMIT 100";
$stmt = $db->prepare($query);
$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();

$transactions = [];
while ($row = $result->fetch_assoc()) {
    $transactions[] = $row;
}

echo json_encode(['success' => true, 'transactions' => $transactions]);
?>
