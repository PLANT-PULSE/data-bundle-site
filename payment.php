<?php
session_start();
require_once 'config.php';
require_once 'db.php';

// Get order ID from URL
$order_id = isset($_GET['order_id']) ? $_GET['order_id'] : null;

if (!$order_id) {
    die('Invalid order ID');
}

// Get order details
$query = "SELECT * FROM orders WHERE order_id = ?";
$stmt = $db->prepare($query);
$stmt->bind_param('s', $order_id);
$stmt->execute();
$result = $stmt->get_result();
$order = $result->fetch_assoc();

if (!$order) {
    die('Order not found');
}

// Get plan details
$query = "SELECT * FROM data_plans WHERE id = ?";
$stmt = $db->prepare($query);
$stmt->bind_param('i', $order['plan_id']);
$stmt->execute();
$result = $stmt->get_result();
$plan = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - Data Bundles Ghana</title>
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
            <section class="card">
                <h2 style="color: var(--primary-color); margin-bottom: 1.5rem;">Complete Your Payment</h2>

                <!-- Order Summary -->
                <div style="background: var(--bg-light); padding: 1.5rem; border-radius: 4px; margin-bottom: 1.5rem;">
                    <h3 style="color: var(--text-dark); margin-bottom: 1rem; border-bottom: 2px solid var(--border-color); padding-bottom: 0.5rem;">Order Summary</h3>
                    
                    <div style="display: flex; justify-content: space-between; margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px solid var(--border-color);">
                        <span style="color: var(--text-light);">Network:</span>
                        <strong style="color: var(--text-dark);"><?php echo htmlspecialchars($order['network']); ?></strong>
                    </div>

                    <div style="display: flex; justify-content: space-between; margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px solid var(--border-color);">
                        <span style="color: var(--text-light);">Data Plan:</span>
                        <strong style="color: var(--text-dark);"><?php echo htmlspecialchars($plan['data_size']); ?></strong>
                    </div>

                    <div style="display: flex; justify-content: space-between; margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px solid var(--border-color);">
                        <span style="color: var(--text-light);">Phone Number:</span>
                        <strong style="color: var(--text-dark);"><?php echo htmlspecialchars($order['phone_number']); ?></strong>
                    </div>

                    <div style="display: flex; justify-content: space-between; font-size: 1.2rem;">
                        <span style="color: var(--text-light);">Total Amount:</span>
                        <strong style="color: var(--primary-color);">GHS <?php echo number_format($order['amount'], 2); ?></strong>
                    </div>
                </div>

                <!-- Payment Methods -->
                <div style="margin-bottom: 1.5rem;">
                    <h3 style="color: var(--text-dark); margin-bottom: 1rem;">Select Payment Method</h3>
                    
                    <div style="display: grid; gap: 0.75rem;">
                        <label style="display: flex; align-items: center; padding: 1rem; border: 2px solid var(--border-color); border-radius: 4px; cursor: pointer;">
                            <input type="radio" name="payment_method" value="paystack" checked style="width: auto; margin-right: 1rem;">
                            <div>
                                <strong>Paystack</strong>
                                <p style="font-size: 0.85rem; color: var(--text-light); margin: 0;">Credit/Debit Card, Mobile Money, Bank Transfer</p>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Demo Payment Button (Testing Mode) -->
                <button class="btn btn-primary btn-block" id="testPaymentBtn" style="margin-bottom: 1rem;">
                    Complete Test Payment - GHS <?php echo number_format($order['amount'], 2); ?>
                </button>

                <!-- Terms -->
                <div style="font-size: 0.9rem; color: var(--text-light); text-align: center;">
                    <p>🔒 Testing mode - No real payment required</p>
                    <p>Click the button above to simulate payment and see receipt</p>
                </div>
            </section>

            <!-- Support -->
            <section class="card" style="margin-top: 1.5rem; background: #FFF3CD; border-left: 4px solid #FFC107;">
                <h3 style="color: #856404; margin: 0;">Need Help?</h3>
                <p style="color: #856404; margin: 0.5rem 0 0 0;">Contact support: <strong>support@databundles.com</strong></p>
            </section>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <p>&copy; 2024 Data Bundles Ghana. All rights reserved.</p>
    </footer>

    <!-- Test Payment Script (No Paystack) -->
    <script>
        const orderId = '<?php echo htmlspecialchars($order_id); ?>';
        const amount = <?php echo $order['amount'] * 100; ?>; // Convert to kobo
        const email = '<?php echo htmlspecialchars($order['user_email']); ?>';
        const phone = '<?php echo htmlspecialchars($order['phone_number']); ?>';

        document.getElementById('testPaymentBtn').addEventListener('click', function() {
            const btn = this;
            btn.disabled = true;
            btn.textContent = 'Processing...';

            // Simulate payment processing
            fetch('api/process_payment.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    order_id: orderId,
                    payment_reference: 'TEST_' + Date.now(),
                    payment_status: 'success',
                    amount: amount / 100
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Redirect to confirmation page
                    window.location.href = 'confirmation.php?order_id=' + orderId;
                } else {
                    btn.disabled = false;
                    btn.textContent = 'Complete Test Payment - GHS <?php echo number_format($order['amount'], 2); ?>';
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                btn.disabled = false;
                btn.textContent = 'Complete Test Payment - GHS <?php echo number_format($order['amount'], 2); ?>';
                alert('Payment failed: ' + error.message);
            });
        });
    </script>
</body>
</html>
