<?php
session_start();
require_once 'db.php';

$order_id = isset($_GET['order_id']) ? $_GET['order_id'] : null;

if (!$order_id) {
    die('Invalid order ID');
}

// Get order details
$query = "SELECT o.*, d.data_size, d.validity_days FROM orders o 
          LEFT JOIN data_plans d ON o.plan_id = d.id 
          WHERE o.order_id = ?";
$stmt = $db->prepare($query);
$stmt->bind_param('s', $order_id);
$stmt->execute();
$result = $stmt->get_result();
$order = $result->fetch_assoc();

if (!$order) {
    die('Order not found');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Confirmed - Data Bundles Ghana</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Header -->
    <header>
        <nav class="navbar container">
            <div class="logo">📱 Data Bundles Ghana</div>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="dashboard.php">My Transactions</a></li>
            </ul>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="container" style="margin: 2rem 0;">
        <div style="max-width: 600px; margin: 0 auto;">
            <!-- Success Message -->
            <section class="card" style="text-align: center; border-top: 4px solid var(--success-color);">
                <div style="font-size: 4rem; margin-bottom: 1rem;">✅</div>
                <h1 style="color: var(--success-color); margin-bottom: 1rem;">Payment Successful!</h1>
                <p style="color: var(--text-light); font-size: 1.1rem; margin-bottom: 1.5rem;">Your data bundle is being processed and will arrive shortly.</p>

                <!-- Order Details -->
                <div style="background: var(--bg-light); padding: 1.5rem; border-radius: 4px; margin: 1.5rem 0; text-align: left;">
                    <h3 style="color: var(--text-dark); margin-bottom: 1rem; border-bottom: 2px solid var(--border-color); padding-bottom: 0.5rem;">Order Details</h3>
                    
                    <div style="display: grid; gap: 0.75rem;">
                        <div style="display: flex; justify-content: space-between; padding-bottom: 0.75rem; border-bottom: 1px solid var(--border-color);">
                            <span style="color: var(--text-light);">Order ID:</span>
                            <strong style="color: var(--text-dark); font-family: monospace;"><?php echo htmlspecialchars($order['order_id']); ?></strong>
                        </div>

                        <div style="display: flex; justify-content: space-between; padding-bottom: 0.75rem; border-bottom: 1px solid var(--border-color);">
                            <span style="color: var(--text-light);">Network:</span>
                            <strong style="color: var(--text-dark);"><?php echo htmlspecialchars($order['network']); ?></strong>
                        </div>

                        <div style="display: flex; justify-content: space-between; padding-bottom: 0.75rem; border-bottom: 1px solid var(--border-color);">
                            <span style="color: var(--text-light);">Data Bundle:</span>
                            <strong style="color: var(--text-dark);"><?php echo htmlspecialchars($order['data_size']); ?></strong>
                        </div>

                        <div style="display: flex; justify-content: space-between; padding-bottom: 0.75rem; border-bottom: 1px solid var(--border-color);">
                            <span style="color: var(--text-light);">Phone Number:</span>
                            <strong style="color: var(--text-dark);"><?php echo htmlspecialchars($order['phone_number']); ?></strong>
                        </div>

                        <div style="display: flex; justify-content: space-between; padding-bottom: 0.75rem; border-bottom: 1px solid var(--border-color);">
                            <span style="color: var(--text-light);">Amount Paid:</span>
                            <strong style="color: var(--primary-color);">GHS <?php echo number_format($order['amount'], 2); ?></strong>
                        </div>

                        <div style="display: flex; justify-content: space-between; padding-bottom: 0.75rem;">
                            <span style="color: var(--text-light);">Status:</span>
                            <span class="status-badge status-<?php echo $order['status']; ?>">
                                <?php echo ucfirst($order['status']); ?>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- What Happens Next -->
                <div style="background: #D1ECF1; padding: 1.5rem; border-radius: 4px; margin: 1.5rem 0; text-align: left; border-left: 4px solid #0C5460;">
                    <h3 style="color: #0C5460; margin: 0 0 1rem 0;">What Happens Next?</h3>
                    <ul style="color: #0C5460; padding-left: 1.5rem; margin: 0;">
                        <li>Your data bundle will arrive within <strong>2-5 minutes</strong></li>
                        <li>You'll receive a confirmation SMS from <?php echo htmlspecialchars($order['network']); ?></li>
                        <li>A receipt will be sent to <strong><?php echo htmlspecialchars($order['user_email']); ?></strong></li>
                        <li>Data will be valid for <strong><?php echo htmlspecialchars($order['validity_days']); ?> days</strong></li>
                    </ul>
                </div>

                <!-- Action Buttons -->
                <div class="btn-group" style="margin: 1.5rem 0;">
                    <a href="dashboard.php" class="btn btn-primary">View My Transactions</a>
                    <a href="index.php" class="btn btn-secondary">Buy More Data</a>
                </div>

                <!-- Support -->
                <div style="background: #FFF3CD; padding: 1rem; border-radius: 4px; text-align: center; border-left: 4px solid #FFC107;">
                    <p style="color: #856404; margin: 0;">
                        Having issues? Contact: <strong>support@databundles.com</strong>
                    </p>
                </div>
            </section>

            <!-- Print Receipt -->
            <div style="text-align: center; margin-top: 1.5rem;">
                <button onclick="window.print()" class="btn btn-secondary" style="cursor: pointer;">
                    🖨️ Print Receipt
                </button>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <p>&copy; 2024 Data Bundles Ghana. All rights reserved.</p>
        <p>Transaction ID: <?php echo htmlspecialchars($order['order_id']); ?></p>
    </footer>
</body>
</html>
