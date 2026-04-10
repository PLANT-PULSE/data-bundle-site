<?php
require_once 'db.php';

$order_id = isset($_GET['order_id']) ? $_GET['order_id'] : null;

if (!$order_id) {
    die('Invalid order ID');
}

// Get order and plan details
$query = "SELECT o.*, d.data_size, d.validity_days, d.description FROM orders o 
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
    <title>Receipt - Data Bundles Ghana</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        @media print {
            header, footer, .no-print {
                display: none;
            }
            body {
                background: white;
            }
        }
    </style>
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
            <section class="card">
                <!-- Header -->
                <div style="text-align: center; margin-bottom: 2rem; border-bottom: 2px solid var(--border-color); padding-bottom: 1rem;">
                    <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">📱</div>
                    <h1 style="color: var(--primary-color); margin: 0; font-size: 1.5rem;">DATA BUNDLES GHANA</h1>
                    <p style="color: var(--text-light); margin: 0.5rem 0 0 0; font-size: 0.9rem;">Transaction Receipt</p>
                </div>

                <!-- Order Details -->
                <div style="margin-bottom: 2rem;">
                    <h3 style="color: var(--text-dark); margin-bottom: 1rem; border-bottom: 2px solid var(--border-color); padding-bottom: 0.5rem;">Order Information</h3>
                    
                    <div style="display: grid; gap: 0.75rem;">
                        <div style="display: flex; justify-content: space-between; padding-bottom: 0.75rem; border-bottom: 1px solid var(--border-color);">
                            <span style="color: var(--text-light);">Order ID:</span>
                            <strong style="color: var(--text-dark); font-family: monospace;"><?php echo htmlspecialchars($order['order_id']); ?></strong>
                        </div>

                        <div style="display: flex; justify-content: space-between; padding-bottom: 0.75rem; border-bottom: 1px solid var(--border-color);">
                            <span style="color: var(--text-light);">Date:</span>
                            <strong style="color: var(--text-dark);"><?php echo date('F d, Y H:i A', strtotime($order['created_at'])); ?></strong>
                        </div>

                        <div style="display: flex; justify-content: space-between; padding-bottom: 0.75rem; border-bottom: 1px solid var(--border-color);">
                            <span style="color: var(--text-light);">Email:</span>
                            <strong style="color: var(--text-dark);"><?php echo htmlspecialchars($order['user_email']); ?></strong>
                        </div>
                    </div>
                </div>

                <!-- Service Details -->
                <div style="margin-bottom: 2rem;">
                    <h3 style="color: var(--text-dark); margin-bottom: 1rem; border-bottom: 2px solid var(--border-color); padding-bottom: 0.5rem;">Service Details</h3>
                    
                    <div style="display: grid; gap: 0.75rem;">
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
                            <span style="color: var(--text-light);">Validity:</span>
                            <strong style="color: var(--text-dark);"><?php echo htmlspecialchars($order['validity_days']); ?> days</strong>
                        </div>

                        <div style="display: flex; justify-content: space-between; padding-bottom: 0.75rem; border-bottom: 1px solid var(--border-color);">
                            <span style="color: var(--text-light);">Description:</span>
                            <strong style="color: var(--text-dark);"><?php echo htmlspecialchars($order['description']); ?></strong>
                        </div>
                    </div>
                </div>

                <!-- Payment Details -->
                <div style="margin-bottom: 2rem;">
                    <h3 style="color: var(--text-dark); margin-bottom: 1rem; border-bottom: 2px solid var(--border-color); padding-bottom: 0.5rem;">Payment Details</h3>
                    
                    <div style="display: grid; gap: 0.75rem;">
                        <div style="display: flex; justify-content: space-between; padding-bottom: 0.75rem; border-bottom: 1px solid var(--border-color);">
                            <span style="color: var(--text-light);">Payment Method:</span>
                            <strong style="color: var(--text-dark);"><?php echo htmlspecialchars($order['payment_method'] ? ucfirst($order['payment_method']) : 'N/A'); ?></strong>
                        </div>

                        <div style="display: flex; justify-content: space-between; padding-bottom: 0.75rem; border-bottom: 1px solid var(--border-color);">
                            <span style="color: var(--text-light);">Amount:</span>
                            <strong style="color: var(--primary-color); font-size: 1.2rem;">GHS <?php echo number_format($order['amount'], 2); ?></strong>
                        </div>

                        <div style="display: flex; justify-content: space-between; padding-bottom: 0.75rem; border-bottom: 1px solid var(--border-color);">
                            <span style="color: var(--text-light);">Status:</span>
                            <span class="status-badge status-<?php echo $order['status']; ?>" style="padding: 0.5rem 0.75rem;">
                                <?php echo ucfirst(str_replace('_', ' ', $order['status'])); ?>
                            </span>
                        </div>

                        <?php if ($order['payment_reference']): ?>
                            <div style="display: flex; justify-content: space-between; padding-bottom: 0.75rem; border-bottom: 1px solid var(--border-color); margin-top: 1rem;">
                                <span style="color: var(--text-light);">Payment Reference:</span>
                                <strong style="color: var(--text-dark); font-family: monospace; font-size: 0.85rem;"><?php echo htmlspecialchars($order['payment_reference']); ?></strong>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Footer Note -->
                <div style="background: var(--bg-light); padding: 1rem; border-radius: 4px; text-align: center; margin-bottom: 1rem;">
                    <p style="color: var(--text-light); margin: 0; font-size: 0.9rem;">
                        ✓ This is a machine-generated receipt. No further confirmation is required.
                    </p>
                </div>

                <!-- Support -->
                <div style="text-align: center; padding-top: 1rem; border-top: 2px solid var(--border-color);">
                    <p style="color: var(--text-light); margin: 0.5rem 0; font-size: 0.9rem;">
                        Need help? Contact us at <strong>support@databundles.com</strong>
                    </p>
                </div>
            </section>

            <!-- Print Button -->
            <div style="text-align: center; margin-top: 1.5rem; no-print" class="no-print">
                <button onclick="window.print()" class="btn btn-primary" style="cursor: pointer;">
                    🖨️ Print Receipt
                </button>
                <a href="dashboard.php?email=<?php echo urlencode($order['user_email']); ?>" class="btn btn-secondary" style="margin-left: 1rem;">
                    Back to Transactions
                </a>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <p>&copy; 2024 Data Bundles Ghana. All rights reserved.</p>
    </footer>
</body>
</html>
