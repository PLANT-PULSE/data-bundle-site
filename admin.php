<?php
session_start();
require_once 'db.php';

// Enhanced authentication
$admin_password = 'admin123'; // Change this!
$logged_in = false;
$current_view = $_GET['view'] ?? 'dashboard';
$action = $_POST['action'] ?? null;

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin.php');
    exit;
}

// Login
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['admin_password'])) {
    if ($_POST['admin_password'] === $admin_password) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['login_time'] = time();
    }
}

if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in']) {
    $logged_in = true;
}

// Helper function to get stats
function getStats($db) {
    $stats = [];
    
    $query = "SELECT COUNT(*) as count, SUM(amount) as total FROM orders";
    $result = $db->query($query);
    $row = $result->fetch_assoc();
    $stats['total_orders'] = $row['count'] ?? 0;
    $stats['total_revenue'] = $row['total'] ?? 0;
    
    $query = "SELECT COUNT(*) as count FROM orders WHERE status IN ('delivered', 'paid')";
    $result = $db->query($query);
    $stats['completed_orders'] = $result->fetch_assoc()['count'] ?? 0;
    
    $query = "SELECT COUNT(*) as count FROM orders WHERE status = 'pending'";
    $result = $db->query($query);
    $stats['pending_orders'] = $result->fetch_assoc()['count'] ?? 0;
    
    $query = "SELECT COUNT(*) as count FROM orders WHERE status = 'failed'";
    $result = $db->query($query);
    $stats['failed_orders'] = $result->fetch_assoc()['count'] ?? 0;
    
    $query = "SELECT COUNT(*) as count FROM orders WHERE status = 'processing'";
    $result = $db->query($query);
    $stats['processing_orders'] = $result->fetch_assoc()['count'] ?? 0;
    
    $query = "SELECT COUNT(*) as count FROM users";
    $result = $db->query($query);
    $stats['total_users'] = $result->fetch_assoc()['count'] ?? 0;
    
    $query = "SELECT COUNT(*) as count FROM users WHERE user_type = 'agent'";
    $result = $db->query($query);
    $stats['total_agents'] = $result->fetch_assoc()['count'] ?? 0;
    
    $query = "SELECT COUNT(*) as count FROM transactions WHERE status = 'success'";
    $result = $db->query($query);
    $stats['successful_transactions'] = $result->fetch_assoc()['count'] ?? 0;
    
    $query = "SELECT COUNT(*) as count FROM transactions WHERE status = 'failed'";
    $result = $db->query($query);
    $stats['failed_transactions'] = $result->fetch_assoc()['count'] ?? 0;
    
    $query = "SELECT COUNT(*) as count FROM transactions WHERE status = 'pending'";
    $result = $db->query($query);
    $stats['pending_transactions'] = $result->fetch_assoc()['count'] ?? 0;
    
    // Today's stats
    $query = "SELECT COUNT(*) as count, SUM(amount) as total FROM orders WHERE DATE(created_at) = CURDATE()";
    $result = $db->query($query);
    $row = $result->fetch_assoc();
    $stats['today_orders'] = $row['count'] ?? 0;
    $stats['today_revenue'] = $row['total'] ?? 0;
    
    return $stats;
}

$stats = getStats($db);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Data Bundles Ghana</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .admin-container {
            display: flex;
            min-height: calc(100vh - 70px);
        }
        .sidebar {
            width: 260px;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 2rem 0;
            position: fixed;
            height: calc(100vh - 70px);
            overflow-y: auto;
        }
        .sidebar a {
            display: block;
            padding: 1rem 1.5rem;
            color: white;
            text-decoration: none;
            border-left: 4px solid transparent;
            transition: all 0.3s ease;
        }
        .sidebar a:hover,
        .sidebar a.active {
            background: rgba(255,255,255,0.1);
            border-left-color: white;
        }
        .content {
            margin-left: 260px;
            flex: 1;
            padding: 2rem;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .stat-card h3 {
            color: var(--text-light);
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
        }
        .stat-card .number {
            font-size: 2rem;
            font-weight: bold;
            color: var(--primary-color);
        }
        .stat-card.success .number { color: var(--success-color); }
        .stat-card.warning .number { color: #FF9800; }
        .stat-card.danger .number { color: var(--danger-color); }
        
        .card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            padding: 1.5rem;
            margin-bottom: 2rem;
        }
        .card h2 {
            margin-bottom: 1.5rem;
            color: var(--primary-color);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        thead {
            background: var(--bg-light);
        }
        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }
        th {
            font-weight: 600;
            color: var(--primary-color);
        }
        tbody tr:hover {
            background: var(--bg-light);
        }
        
        .status-badge {
            display: inline-block;
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }
        .status-paid,
        .status-delivered,
        .status-success {
            background: #D4EDDA;
            color: #155724;
        }
        .status-pending {
            background: #FFF3CD;
            color: #856404;
        }
        .status-processing {
            background: #D1ECF1;
            color: #0C5460;
        }
        .status-failed {
            background: #F8D7DA;
            color: #721C24;
        }
        
        .search-box {
            margin-bottom: 1.5rem;
        }
        .search-box input {
            padding: 0.8rem;
            border: 1px solid var(--border-color);
            border-radius: 4px;
            width: 100%;
            font-size: 1rem;
        }
        
        .filter-controls {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }
        .filter-controls select {
            padding: 0.8rem;
            border: 1px solid var(--border-color);
            border-radius: 4px;
            font-size: 1rem;
        }
        
        .btn-small {
            padding: 0.4rem 0.8rem;
            font-size: 0.85rem;
            border: none;
            background: var(--primary-color);
            color: white;
            border-radius: 4px;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        .btn-small:hover {
            background: var(--secondary-color);
        }
        
        .metric-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
            margin-bottom: 1rem;
        }
        .metric {
            text-align: center;
        }
        .metric-label {
            color: var(--text-light);
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }
        .metric-value {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--primary-color);
        }
        
        @media (max-width: 768px) {
            .admin-container {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }
            .content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <nav class="navbar container">
            <div class="logo">📱 Admin Panel - Data Bundles Ghana</div>
            <ul class="nav-links">
                <li><a href="index.php">← Go to Website</a></li>
                <?php if ($logged_in): ?>
                    <li><a href="?logout=1">Logout</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <div class="admin-container">
        <?php if ($logged_in): ?>
        <!-- Sidebar Navigation -->
        <aside class="sidebar">
            <a href="admin.php?view=dashboard" class="<?php echo $current_view === 'dashboard' ? 'active' : ''; ?>">📊 Dashboard</a>
            <a href="admin.php?view=orders" class="<?php echo $current_view === 'orders' ? 'active' : ''; ?>">📦 Orders</a>
            <a href="admin.php?view=transactions" class="<?php echo $current_view === 'transactions' ? 'active' : ''; ?>">💳 Transactions</a>
            <a href="admin.php?view=users" class="<?php echo $current_view === 'users' ? 'active' : ''; ?>">👥 Users</a>
            <a href="admin.php?view=agents" class="<?php echo $current_view === 'agents' ? 'active' : ''; ?>">🤝 Agents</a>
            <a href="admin.php?view=plans" class="<?php echo $current_view === 'plans' ? 'active' : ''; ?>">📋 Plans</a>
            <a href="admin.php?view=reports" class="<?php echo $current_view === 'reports' ? 'active' : ''; ?>">📈 Reports</a>
            <a href="admin.php?view=settings" class="<?php echo $current_view === 'settings' ? 'active' : ''; ?>">⚙️ Settings</a>
        </aside>

        <!-- Main Content -->
        <main class="content">
        <?php endif; ?>

        <?php if (!$logged_in): ?>
            <!-- Login Form -->
            <div style="max-width: 400px; margin: 3rem auto;">
                <div class="card">
                    <h2 style="text-align: center; color: var(--primary-color); margin-bottom: 2rem;">🔐 Admin Login</h2>
                    
                    <form method="POST">
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="admin_password" placeholder="Enter admin password" required autofocus>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-block" style="width: 100%; padding: 1rem;">Login</button>
                    </form>
                    
                    <p style="color: var(--text-light); text-align: center; margin-top: 1.5rem; font-size: 0.9rem;">
                        ⚠️ Default: admin123 (Change in admin.php)
                    </p>
                </div>
            </div>
        <?php else: ?>
            <!-- DASHBOARD VIEW -->
            <?php if ($current_view === 'dashboard'): ?>
                <h1 style="color: var(--primary-color); margin-bottom: 2rem;">📊 Dashboard</h1>
                
                <!-- Key Statistics -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <h3>Total Orders</h3>
                        <div class="number"><?php echo $stats['total_orders']; ?></div>
                    </div>
                    <div class="stat-card success">
                        <h3>Total Revenue</h3>
                        <div class="number">GHS <?php echo number_format($stats['total_revenue'], 2); ?></div>
                    </div>
                    <div class="stat-card success">
                        <h3>Completed</h3>
                        <div class="number"><?php echo $stats['completed_orders']; ?></div>
                    </div>
                    <div class="stat-card warning">
                        <h3>Processing</h3>
                        <div class="number"><?php echo $stats['processing_orders']; ?></div>
                    </div>
                    <div class="stat-card warning">
                        <h3>Pending</h3>
                        <div class="number"><?php echo $stats['pending_orders']; ?></div>
                    </div>
                    <div class="stat-card danger">
                        <h3>Failed</h3>
                        <div class="number"><?php echo $stats['failed_orders']; ?></div>
                    </div>
                </div>

                <!-- Today's Performance -->
                <div class="card">
                    <h2>📅 Today's Performance</h2>
                    <div class="metric-row">
                        <div class="metric">
                            <div class="metric-label">Today's Orders</div>
                            <div class="metric-value"><?php echo $stats['today_orders']; ?></div>
                        </div>
                        <div class="metric">
                            <div class="metric-label">Today's Revenue</div>
                            <div class="metric-value">GHS <?php echo number_format($stats['today_revenue'], 2); ?></div>
                        </div>
                        <div class="metric">
                            <div class="metric-label">Total Users</div>
                            <div class="metric-value"><?php echo $stats['total_users']; ?></div>
                        </div>
                        <div class="metric">
                            <div class="metric-label">Active Agents</div>
                            <div class="metric-value"><?php echo $stats['total_agents']; ?></div>
                        </div>
                    </div>
                </div>

                <!-- Transaction Stats -->
                <div class="card">
                    <h2>💳 Transaction Status</h2>
                    <div class="metric-row">
                        <div class="metric">
                            <div class="metric-label">Successful</div>
                            <div class="metric-value" style="color: var(--success-color);"><?php echo $stats['successful_transactions']; ?></div>
                        </div>
                        <div class="metric">
                            <div class="metric-label">Failed</div>
                            <div class="metric-value" style="color: var(--danger-color);"><?php echo $stats['failed_transactions']; ?></div>
                        </div>
                        <div class="metric">
                            <div class="metric-label">Pending</div>
                            <div class="metric-value" style="color: #FF9800;"><?php echo $stats['pending_transactions']; ?></div>
                        </div>
                    </div>
                </div>

                <!-- Recent Orders -->
                <div class="card">
                    <h2>📦 Recent Orders (Last 20)</h2>
                    
                    <div style="overflow-x: auto;">
                        <table>
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Network</th>
                                    <th>Phone</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = "SELECT * FROM orders ORDER BY created_at DESC LIMIT 20";
                                $result = $db->query($query);
                                
                                if ($result->num_rows > 0) {
                                    while ($order = $result->fetch_assoc()):
                                ?>
                                    <tr>
                                        <td><code style="background: var(--bg-light); padding: 0.25rem 0.5rem; border-radius: 2px; font-size: 0.85rem;"><?php echo htmlspecialchars(substr($order['order_id'], 0, 10)); ?></code></td>
                                        <td><?php echo htmlspecialchars($order['user_email']); ?></td>
                                        <td><?php echo htmlspecialchars($order['network']); ?></td>
                                        <td><?php echo htmlspecialchars($order['phone_number']); ?></td>
                                        <td>GHS <?php echo number_format($order['amount'], 2); ?></td>
                                        <td><span class="status-badge status-<?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></span></td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>
                                    </tr>
                                <?php
                                    endwhile;
                                } else {
                                    echo '<tr><td colspan="7" style="text-align: center; color: var(--text-light);">No orders yet</td></tr>';
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            <!-- ORDERS VIEW -->
            <?php elseif ($current_view === 'orders'): ?>
                <h1 style="color: var(--primary-color); margin-bottom: 2rem;">📦 All Orders</h1>
                
                <div class="card">
                    <div class="filter-controls">
                        <input type="text" id="searchBox" placeholder="🔍 Search by Order ID, Email, or Phone..." style="flex: 1; cursor: text;">
                        <select id="statusFilter">
                            <option value="">All Status</option>
                            <option value="pending">Pending</option>
                            <option value="paid">Paid</option>
                            <option value="processing">Processing</option>
                            <option value="delivered">Delivered</option>
                            <option value="failed">Failed</option>
                        </select>
                        <select id="networkFilter">
                            <option value="">All Networks</option>
                            <option value="MTN">MTN</option>
                            <option value="Telecel">Telecel</option>
                            <option value="AirtelTigo">AirtelTigo</option>
                        </select>
                    </div>
                    
                    <div style="overflow-x: auto;">
                        <table id="ordersTable">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer Email</th>
                                    <th>Network</th>
                                    <th>Phone</th>
                                    <th>Plan</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Payment Method</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = "SELECT o.*, p.plan_name FROM orders o LEFT JOIN data_plans p ON o.plan_id = p.id ORDER BY o.created_at DESC";
                                $result = $db->query($query);
                                
                                if ($result->num_rows > 0) {
                                    while ($order = $result->fetch_assoc()):
                                ?>
                                    <tr>
                                        <td><code style="background: var(--bg-light); padding: 0.25rem 0.5rem; border-radius: 2px; font-size: 0.85rem;"><?php echo htmlspecialchars($order['order_id']); ?></code></td>
                                        <td><?php echo htmlspecialchars($order['user_email']); ?></td>
                                        <td><?php echo htmlspecialchars($order['network']); ?></td>
                                        <td><?php echo htmlspecialchars($order['phone_number']); ?></td>
                                        <td><?php echo htmlspecialchars($order['plan_name'] ?? 'N/A'); ?></td>
                                        <td>GHS <?php echo number_format($order['amount'], 2); ?></td>
                                        <td><span class="status-badge status-<?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></span></td>
                                        <td><?php echo htmlspecialchars($order['payment_method'] ?? 'N/A'); ?></td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>
                                    </tr>
                                <?php
                                    endwhile;
                                } else {
                                    echo '<tr><td colspan="9" style="text-align: center; color: var(--text-light);">No orders found</td></tr>';
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            <!-- TRANSACTIONS VIEW -->
            <?php elseif ($current_view === 'transactions'): ?>
                <h1 style="color: var(--primary-color); margin-bottom: 2rem;">💳 All Transactions</h1>
                
                <div class="card">
                    <div class="filter-controls">
                        <input type="text" id="txnSearchBox" placeholder="🔍 Search by Order ID or Reference..." style="flex: 1;">
                        <select id="txnStatusFilter">
                            <option value="">All Status</option>
                            <option value="success">Success</option>
                            <option value="failed">Failed</option>
                            <option value="pending">Pending</option>
                        </select>
                        <select id="txnTypeFilter">
                            <option value="">All Types</option>
                            <option value="purchase">Purchase</option>
                            <option value="refund">Refund</option>
                        </select>
                    </div>
                    
                    <div style="overflow-x: auto;">
                        <table id="transactionsTable">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>User Email</th>
                                    <th>Amount</th>
                                    <th>Type</th>
                                    <th>Gateway</th>
                                    <th>Status</th>
                                    <th>Reference</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = "SELECT * FROM transactions ORDER BY created_at DESC";
                                $result = $db->query($query);
                                
                                if ($result->num_rows > 0) {
                                    while ($txn = $result->fetch_assoc()):
                                ?>
                                    <tr>
                                        <td><code style="background: var(--bg-light); padding: 0.25rem 0.5rem; border-radius: 2px; font-size: 0.85rem;"><?php echo htmlspecialchars($txn['order_id'] ?? 'N/A'); ?></code></td>
                                        <td><?php echo htmlspecialchars($txn['user_email'] ?? 'N/A'); ?></td>
                                        <td>GHS <?php echo number_format($txn['amount'] ?? 0, 2); ?></td>
                                        <td><?php echo ucfirst($txn['transaction_type']); ?></td>
                                        <td><?php echo htmlspecialchars($txn['payment_gateway'] ?? 'N/A'); ?></td>
                                        <td><span class="status-badge status-<?php echo $txn['status']; ?>"><?php echo ucfirst($txn['status']); ?></span></td>
                                        <td><code style="background: var(--bg-light); padding: 0.25rem 0.5rem; border-radius: 2px; font-size: 0.85rem;"><?php echo htmlspecialchars(substr($txn['reference'] ?? 'N/A', 0, 15)); ?></code></td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($txn['created_at'])); ?></td>
                                    </tr>
                                <?php
                                    endwhile;
                                } else {
                                    echo '<tr><td colspan="8" style="text-align: center; color: var(--text-light);">No transactions found</td></tr>';
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            <!-- USERS VIEW -->
            <?php elseif ($current_view === 'users'): ?>
                <h1 style="color: var(--primary-color); margin-bottom: 2rem;">👥 All Users</h1>
                
                <div class="card">
                    <div class="filter-controls">
                        <input type="text" id="userSearchBox" placeholder="🔍 Search by Email, Name, or Phone..." style="flex: 1;">
                        <select id="userTypeFilter">
                            <option value="">All Types</option>
                            <option value="customer">Customer</option>
                            <option value="agent">Agent</option>
                        </select>
                    </div>
                    
                    <div style="overflow-x: auto;">
                        <table id="usersTable">
                            <thead>
                                <tr>
                                    <th>Full Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Type</th>
                                    <th>Orders</th>
                                    <th>Total Spent</th>
                                    <th>Date Joined</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = "SELECT u.*, COUNT(o.id) as order_count, COALESCE(SUM(o.amount), 0) as total_spent 
                                         FROM users u 
                                         LEFT JOIN orders o ON u.email = o.user_email 
                                         GROUP BY u.id 
                                         ORDER BY u.created_at DESC";
                                $result = $db->query($query);
                                
                                if ($result->num_rows > 0) {
                                    while ($user = $result->fetch_assoc()):
                                ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($user['full_name'] ?? 'N/A'); ?></td>
                                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                                        <td><?php echo htmlspecialchars($user['phone_number'] ?? 'N/A'); ?></td>
                                        <td><span class="status-badge" style="background: <?php echo $user['user_type'] === 'agent' ? '#D1ECF1' : '#E7F3FF'; ?>; color: <?php echo $user['user_type'] === 'agent' ? '#0C5460' : '#004085'; ?>;"><?php echo ucfirst($user['user_type']); ?></span></td>
                                        <td><?php echo $user['order_count']; ?></td>
                                        <td>GHS <?php echo number_format($user['total_spent'], 2); ?></td>
                                        <td><?php echo date('d/m/Y', strtotime($user['created_at'])); ?></td>
                                    </tr>
                                <?php
                                    endwhile;
                                } else {
                                    echo '<tr><td colspan="7" style="text-align: center; color: var(--text-light);">No users found</td></tr>';
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            <!-- AGENTS VIEW -->
            <?php elseif ($current_view === 'agents'): ?>
                <h1 style="color: var(--primary-color); margin-bottom: 2rem;">🤝 Agents Management</h1>
                
                <div class="card">
                    <div class="filter-controls">
                        <input type="text" id="agentSearchBox" placeholder="🔍 Search by Email or Name..." style="flex: 1;">
                    </div>
                    
                    <div style="overflow-x: auto;">
                        <table id="agentsTable">
                            <thead>
                                <tr>
                                    <th>Full Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Sales</th>
                                    <th>Sales Total</th>
                                    <th>Commission (5%)</th>
                                    <th>Date Joined</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = "SELECT u.*, COUNT(o.id) as sales_count, COALESCE(SUM(o.amount), 0) as sales_total 
                                         FROM users u 
                                         LEFT JOIN orders o ON u.email = o.user_email 
                                         WHERE u.user_type = 'agent'
                                         GROUP BY u.id 
                                         ORDER BY sales_total DESC";
                                $result = $db->query($query);
                                
                                if ($result->num_rows > 0) {
                                    while ($agent = $result->fetch_assoc()):
                                        $commission = $agent['sales_total'] * 0.05;
                                ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($agent['full_name'] ?? 'N/A'); ?></td>
                                        <td><?php echo htmlspecialchars($agent['email']); ?></td>
                                        <td><?php echo htmlspecialchars($agent['phone_number'] ?? 'N/A'); ?></td>
                                        <td><?php echo $agent['sales_count']; ?></td>
                                        <td>GHS <?php echo number_format($agent['sales_total'], 2); ?></td>
                                        <td><strong>GHS <?php echo number_format($commission, 2); ?></strong></td>
                                        <td><?php echo date('d/m/Y', strtotime($agent['created_at'])); ?></td>
                                    </tr>
                                <?php
                                    endwhile;
                                } else {
                                    echo '<tr><td colspan="7" style="text-align: center; color: var(--text-light);">No agents found</td></tr>';
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            <!-- PLANS VIEW -->
            <?php elseif ($current_view === 'plans'): ?>
                <h1 style="color: var(--primary-color); margin-bottom: 2rem;">📋 Data Plans</h1>
                
                <div class="card">
                    <div class="filter-controls">
                        <select id="planNetworkFilter">
                            <option value="">All Networks</option>
                            <option value="MTN">MTN</option>
                            <option value="Telecel">Telecel</option>
                            <option value="AirtelTigo">AirtelTigo</option>
                        </select>
                    </div>
                    
                    <div style="overflow-x: auto;">
                        <table id="plansTable">
                            <thead>
                                <tr>
                                    <th>Network</th>
                                    <th>Plan Name</th>
                                    <th>Data Size</th>
                                    <th>Price</th>
                                    <th>Validity</th>
                                    <th>Times Purchased</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = "SELECT p.*, COUNT(o.id) as times_purchased 
                                         FROM data_plans p 
                                         LEFT JOIN orders o ON p.id = o.plan_id 
                                         GROUP BY p.id
                                         ORDER BY p.network, p.price";
                                $result = $db->query($query);
                                
                                if ($result->num_rows > 0) {
                                    while ($plan = $result->fetch_assoc()):
                                ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($plan['network']); ?></td>
                                        <td><?php echo htmlspecialchars($plan['plan_name']); ?></td>
                                        <td><?php echo htmlspecialchars($plan['data_size']); ?></td>
                                        <td>GHS <?php echo number_format($plan['price'], 2); ?></td>
                                        <td><?php echo $plan['validity_days']; ?> days</td>
                                        <td><?php echo $plan['times_purchased']; ?></td>
                                        <td><span class="status-badge" style="background: <?php echo $plan['is_active'] ? '#D4EDDA' : '#F8D7DA'; ?>; color: <?php echo $plan['is_active'] ? '#155724' : '#721C24'; ?>;"><?php echo $plan['is_active'] ? 'Active' : 'Inactive'; ?></span></td>
                                    </tr>
                                <?php
                                    endwhile;
                                } else {
                                    echo '<tr><td colspan="7" style="text-align: center; color: var(--text-light);">No plans found</td></tr>';
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            <!-- REPORTS VIEW -->
            <?php elseif ($current_view === 'reports'): ?>
                <h1 style="color: var(--primary-color); margin-bottom: 2rem;">📈 Reports & Analytics</h1>
                
                <div class="stats-grid">
                    <div class="stat-card success">
                        <h3>Conversion Rate</h3>
                        <div class="number"><?php echo $stats['total_users'] > 0 ? round(($stats['completed_orders'] / max($stats['total_orders'], 1)) * 100) : 0; ?>%</div>
                    </div>
                    <div class="stat-card">
                        <h3>Avg Order Value</h3>
                        <div class="number">GHS <?php echo $stats['total_orders'] > 0 ? number_format($stats['total_revenue'] / $stats['total_orders'], 2) : '0.00'; ?></div>
                    </div>
                    <div class="stat-card">
                        <h3>Avg Revenue/User</h3>
                        <div class="number">GHS <?php echo $stats['total_users'] > 0 ? number_format($stats['total_revenue'] / $stats['total_users'], 2) : '0.00'; ?></div>
                    </div>
                    <div class="stat-card danger">
                        <h3>Failure Rate</h3>
                        <div class="number"><?php echo $stats['total_orders'] > 0 ? round(($stats['failed_orders'] / $stats['total_orders']) * 100) : 0; ?>%</div>
                    </div>
                </div>

                <!-- Network Performance -->
                <div class="card">
                    <h2>Network Performance</h2>
                    
                    <div style="overflow-x: auto;">
                        <table>
                            <thead>
                                <tr>
                                    <th>Network</th>
                                    <th>Total Orders</th>
                                    <th>Total Revenue</th>
                                    <th>Success Orders</th>
                                    <th>Failed Orders</th>
                                    <th>Success %</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = "SELECT 
                                         network,
                                         COUNT(*) as total_orders,
                                         SUM(amount) as total_revenue,
                                         COUNT(CASE WHEN status IN ('paid', 'delivered') THEN 1 END) as success_orders,
                                         COUNT(CASE WHEN status = 'failed' THEN 1 END) as failed_orders
                                         FROM orders
                                         GROUP BY network
                                         ORDER BY total_revenue DESC";
                                $result = $db->query($query);
                                
                                if ($result->num_rows > 0) {
                                    while ($network = $result->fetch_assoc()):
                                        $success_rate = $network['total_orders'] > 0 ? ($network['success_orders'] / $network['total_orders']) * 100 : 0;
                                ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($network['network']); ?></td>
                                        <td><?php echo $network['total_orders']; ?></td>
                                        <td>GHS <?php echo number_format($network['total_revenue'] ?? 0, 2); ?></td>
                                        <td><?php echo $network['success_orders']; ?></td>
                                        <td><?php echo $network['failed_orders']; ?></td>
                                        <td><strong><?php echo round($success_rate); ?>%</strong></td>
                                    </tr>
                                <?php
                                    endwhile;
                                } else {
                                    echo '<tr><td colspan="6" style="text-align: center; color: var(--text-light);">No data</td></tr>';
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Top Plans -->
                <div class="card">
                    <h2>🏆 Top Selling Plans</h2>
                    
                    <div style="overflow-x: auto;">
                        <table>
                            <thead>
                                <tr>
                                    <th>Plan</th>
                                    <th>Network</th>
                                    <th>Sales</th>
                                    <th>Revenue</th>
                                    <th>Avg Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = "SELECT 
                                         p.plan_name,
                                         p.network,
                                         COUNT(o.id) as sales,
                                         SUM(o.amount) as revenue,
                                         AVG(o.amount) as avg_price
                                         FROM data_plans p
                                         LEFT JOIN orders o ON p.id = o.plan_id
                                         GROUP BY p.id
                                         ORDER BY sales DESC
                                         LIMIT 10";
                                $result = $db->query($query);
                                
                                if ($result->num_rows > 0) {
                                    while ($plan = $result->fetch_assoc()):
                                ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($plan['plan_name']); ?></td>
                                        <td><?php echo htmlspecialchars($plan['network']); ?></td>
                                        <td><?php echo $plan['sales'] ?? 0; ?></td>
                                        <td>GHS <?php echo number_format($plan['revenue'] ?? 0, 2); ?></td>
                                        <td>GHS <?php echo number_format($plan['avg_price'] ?? 0, 2); ?></td>
                                    </tr>
                                <?php
                                    endwhile;
                                } else {
                                    echo '<tr><td colspan="5" style="text-align: center; color: var(--text-light);">No data</td></tr>';
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            <!-- SETTINGS VIEW -->
            <?php elseif ($current_view === 'settings'): ?>
                <h1 style="color: var(--primary-color); margin-bottom: 2rem;">⚙️ Settings</h1>
                
                <div class="card">
                    <h2>System Information</h2>
                    <div class="metric-row">
                        <div class="metric">
                            <div class="metric-label">PHP Version</div>
                            <div class="metric-value" style="font-size: 1rem; color: var(--text-dark);"><?php echo phpversion(); ?></div>
                        </div>
                        <div class="metric">
                            <div class="metric-label">Server</div>
                            <div class="metric-value" style="font-size: 1rem; color: var(--text-dark);"><?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown'; ?></div>
                        </div>
                        <div class="metric">
                            <div class="metric-label">Database</div>
                            <div class="metric-value" style="font-size: 1rem; color: var(--text-dark);">MySQL <?php echo $db->query("SELECT VERSION()")->fetch_row()[0]; ?></div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <h2>⚠️ Security Notice</h2>
                    <p style="color: var(--text-light); margin-bottom: 1rem;">
                        The admin panel currently uses a simple password. For production, consider implementing:
                    </p>
                    <ul style="color: var(--text-light); margin-left: 2rem; margin-bottom: 1rem;">
                        <li>✓ Hashed passwords</li>
                        <li>✓ Multi-factor authentication (MFA)</li>
                        <li>✓ IP whitelist/blacklist</li>
                        <li>✓ Session timeout</li>
                        <li>✓ Activity logging</li>
                        <li>✓ HTTPS enforcement</li>
                    </ul>
                    <p style="color: var(--danger-color); font-weight: 600;">
                        ⚠️ Current Password: <code style="background: #FFF3CD; padding: 0.25rem 0.5rem;">admin123</code>
                        <br>Please change this immediately in admin.php!
                    </p>
                </div>

            <?php endif; ?>

        </main>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer style="margin-top: 2rem; padding: 1rem; text-align: center; color: var(--text-light); border-top: 1px solid var(--border-color);">
        <p>&copy; <?php echo date('Y'); ?> Data Bundles Ghana Admin Panel. All rights reserved.</p>
    </footer>

    <script>
        // Search and filter functionality
        function setupTableFilter(tableId, searchInputId, filterInputId) {
            const table = document.getElementById(tableId);
            const searchInput = document.getElementById(searchInputId);
            const filterInput = document.getElementById(filterInputId);
            
            if (!table) return;
            
            function filterTable() {
                const searchTerm = searchInput ? searchInput.value.toLowerCase() : '';
                const filterTerm = filterInput ? filterInput.value.toLowerCase() : '';
                
                table.querySelectorAll('tbody tr').forEach(row => {
                    const text = row.textContent.toLowerCase();
                    const showSearch = !searchTerm || text.includes(searchTerm);
                    const showFilter = !filterTerm || text.includes(filterTerm);
                    row.style.display = (showSearch && showFilter) ? '' : 'none';
                });
            }
            
            if (searchInput) searchInput.addEventListener('keyup', filterTable);
            if (filterInput) filterInput.addEventListener('change', filterTable);
        }
        
        // Setup filters for each table
        setupTableFilter('ordersTable', 'searchBox', 'statusFilter');
        setupTableFilter('transactionsTable', 'txnSearchBox', 'txnStatusFilter');
        setupTableFilter('usersTable', 'userSearchBox', 'userTypeFilter');
        setupTableFilter('agentsTable', 'agentSearchBox', null);
        setupTableFilter('plansTable', null, 'planNetworkFilter');
    </script>
</body>
</html>
