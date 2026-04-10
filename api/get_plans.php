<?php
header('Content-Type: application/json');
require_once '../db.php';

$network = isset($_GET['network']) ? trim($_GET['network']) : '';

if (empty($network)) {
    echo json_encode(['success' => false, 'message' => 'Network is required']);
    exit;
}

// Get plans for network
$query = "SELECT id, network, plan_name, data_size, price, validity_days, description 
          FROM data_plans 
          WHERE network = ? AND is_active = 1 
          ORDER BY price ASC";
$stmt = $db->prepare($query);
$stmt->bind_param('s', $network);
$stmt->execute();
$result = $stmt->get_result();

$plans = [];
while ($row = $result->fetch_assoc()) {
    $plans[] = $row;
}

if (empty($plans)) {
    echo json_encode(['success' => false, 'message' => 'No plans available for this network']);
    exit;
}

echo json_encode(['success' => true, 'plans' => $plans]);
?>
