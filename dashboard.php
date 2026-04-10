<?php
session_start();
require_once 'db.php';

$email = isset($_GET['email']) ? $_GET['email'] : '';
$error = '';
$transactions = [];
$stats = [
    'total_spent' => 0,
    'total_purchases' => 0,
    'successful_purchases' => 0,
    'pending_purchases' => 0
];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    
    if (empty($email)) {
        $error = 'Please enter your email address';
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address';
    }
}

if (!empty($email) && empty($error)) {
    // Get transactions
    $query = "SELECT o.*, d.data_size FROM orders o 
              LEFT JOIN data_plans d ON o.plan_id = d.id 
              WHERE o.user_email = ? 
              ORDER BY o.created_at DESC";
    $stmt = $db->prepare($query);
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        $transactions[] = $row;
    }
    
    // Calculate stats
    $stats['total_purchases'] = count($transactions);
    
    foreach ($transactions as $transaction) {
        $stats['total_spent'] += $transaction['amount'];
        
        if ($transaction['status'] == 'delivered' || $transaction['status'] == 'paid') {
            $stats['successful_purchases']++;
        } else if ($transaction['status'] == 'pending') {
            $stats['pending_purchases']++;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Transactions - Data Bundles Ghana</title>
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
        <!-- Email Lookup -->
        <section class="card" style="margin-bottom: 2rem;">
            <h2 style="color: var(--primary-color); margin-bottom: 1.5rem;">Transaction History</h2>
            
            <form method="POST" style="display: grid; grid-template-columns: 1fr auto; gap: 1rem; margin-bottom: 1.5rem;">
                <div>
                    <input type="email" name="email" placeholder="Enter your email address" value="<?php echo htmlspecialchars($email); ?>" required style="padding: 0.75rem; border: 1px solid var(--border-color); border-radius: 4px; width: 100%; font-size: 1rem;">
                    <?php if (!empty($error)): ?>
                        <p class="error-message"><?php echo htmlspecialchars($error); ?></p>
                    <?php endif; ?>
                </div>
                <button type="submit" class="btn btn-primary" style="height: fit-content;">Search</button>
            </form>

            <input type="hidden" id="userEmail" value="<?php echo htmlspecialchars($email); ?>">
        </section>

        <?php if (!empty($email) && empty($error)): ?>
            <!-- Stats -->
            <section class="stats-grid" style="margin-bottom: 2rem;">
                <div class="stat-card">
                    <h3>Total Transactions</h3>
                    <div class="number"><?php echo $stats['total_purchases']; ?></div>
                </div>
                <div class="stat-card">
                    <h3>Total Spent</h3>
                    <div class="number">GHS <?php echo number_format($stats['total_spent'], 2); ?></div>
                </div>
                <div class="stat-card">
                    <h3>Successful</h3>
                    <div class="number"><?php echo $stats['successful_purchases']; ?></div>
                </div>
                <div class="stat-card">
                    <h3>Pending</h3>
                    <div class="number"><?php echo $stats['pending_purchases']; ?></div>
                </div>
            </section>

            <!-- Transactions Table -->
            <?php if (!empty($transactions)): ?>
                <section class="table-container">
                    <table id="transactionsTable">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Network</th>
                                <th>Phone Number</th>
                                <th>Data Bundle</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($transactions as $transaction): ?>
                                <tr>
                                    <td>
                                        <code style="background: var(--bg-light); padding: 0.25rem 0.5rem; border-radius: 2px; font-size: 0.85rem;">
                                            <?php echo substr(htmlspecialchars($transaction['order_id']), 0, 8); ?>...
                                        </code>
                                    </td>
                                    <td><?php echo htmlspecialchars($transaction['network']); ?></td>
                                    <td><?php echo htmlspecialchars($transaction['phone_number']); ?></td>
                                    <td><?php echo htmlspecialchars($transaction['data_size']); ?></td>
                                    <td><strong>GHS <?php echo number_format($transaction['amount'], 2); ?></strong></td>
                                    <td>
                                        <span class="status-badge status-<?php echo $transaction['status']; ?>">
                                            <?php echo ucfirst(str_replace('_', ' ', $transaction['status'])); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($transaction['created_at'])); ?></td>
                                    <td>
                                        <a href="receipt.php?order_id=<?php echo urlencode($transaction['order_id']); ?>" class="btn" style="padding: 0.5rem 1rem; font-size: 0.9rem; background-color: var(--primary-color); color: white; text-decoration: none; border-radius: 4px;">
                                            Receipt
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </section>
            <?php elseif ($email): ?>
                <section class="card" style="text-align: center;">
                    <p style="color: var(--text-light); font-size: 1.1rem;">No transactions found for this email address.</p>
                    <a href="index.php" class="btn btn-primary" style="margin-top: 1rem;">Start Buying Data</a>
                </section>
            <?php endif; ?>
        <?php endif; ?>

        <!-- No Email Entered -->
        <?php if (empty($email) && $_SERVER['REQUEST_METHOD'] == 'GET'): ?>
            <section class="card" style="text-align: center;">
                <p style="color: var(--text-light); font-size: 1.1rem;">
                    👆 Enter your email address above to view your transaction history
                </p>
            </section>
        <?php endif; ?>
    </main>

    <!-- Footer -->
    <footer>
        <p>&copy; 2024 Data Bundles Ghana. All rights reserved.</p>
    </footer>

    <script src="js/main.js"></script>
</body>
</html>
