<?php
session_start();
require_once 'db.php';

// Get all networks
$networks_query = "SELECT DISTINCT network FROM data_plans WHERE is_active = 1 ORDER BY network";
$networks_result = $db->query($networks_query);
$networks = [];

while ($row = $networks_result->fetch_assoc()) {
    $networks[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sortohdatahub- Buy Cheap Mobile Data</title>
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
                <li><a href="#contact">Contact</a></li>
            </ul>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h1>🚀 Cheap Mobile Data for Ghana</h1>
            <p>Get instant data bundles for MTN, Telecel & AirtelTigo</p>
            <div>
                <span class="badge">✅ Instant Delivery</span>
                <span class="badge">💰 Cheapest Prices</span>
                <span class="badge">🔒 Secure Payments</span>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <main class="container">
        <!-- Benefits -->
        <section class="content-grid" style="margin-bottom: 3rem;">
            <div class="card">
                <h3>⚡ Ultra Fast</h3>
                <p>Get your data instantly after payment. No waiting, no delays!</p>
            </div>
            <div class="card">
                <h3>💵 Best Prices</h3>
                <p>Lowest data rates in Ghana. Save money on every purchase!</p>
            </div>
            <div class="card">
                <h3>🛡️ Safe & Secure</h3>
                <p>All payments secured with Paystack. 100% safe transactions.</p>
            </div>
        </section>

        <!-- Purchase Form -->
        <section class="purchase-section">
            <h2>Buy Data Bundle</h2>
            
            <form id="purchaseForm" method="POST">
                <!-- Network Selection -->
                <div class="form-group">
                    <label>📡 Choose Network</label>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1rem;">
                        <?php foreach ($networks as $network): ?>
                            <label style="display: flex; align-items: center; padding: 0.75rem; border: 2px solid var(--border-color); border-radius: 4px; cursor: pointer; transition: all 0.3s;">
                                <input type="radio" name="network" value="<?php echo $network['network']; ?>" required style="margin-right: 0.5rem; width: auto; cursor: pointer;">
                                <span><?php echo $network['network']; ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Plan Selection -->
                <div class="form-group">
                    <label>📦 Select Data Plan</label>
                    <div id="planSelector" class="plan-selector">
                        <p class="text-center" style="color: var(--text-light);">Select a network first</p>
                    </div>
                </div>

                <!-- Phone Number -->
                <div class="form-group">
                    <label>📞 Phone Number</label>
                    <input type="tel" name="phone_number" placeholder="e.g., 0501234567" required>
                    <small style="color: var(--text-light);">Enter the phone number you want to receive data on</small>
                </div>

                <!-- Email Address -->
                <div class="form-group">
                    <label>📧 Email Address</label>
                    <input type="email" name="email" placeholder="your@email.com" required>
                    <small style="color: var(--text-light);">We'll send your receipt here</small>
                </div>

                <!-- Terms -->
                <div class="form-group" style="display: flex; align-items: center;">
                    <input type="checkbox" id="terms" name="terms" required style="width: auto; margin-right: 0.5rem;">
                    <label for="terms" style="margin: 0;">I agree to the terms and conditions</label>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary btn-block">
                    Complete Purchase
                </button>
            </form>
        </section>

        <!-- How It Works -->
        <section style="margin: 3rem 0;">
            <h2 style="text-align: center; color: var(--primary-color); margin-bottom: 2rem;">How It Works</h2>
            <div class="content-grid">
                <div class="card" style="text-align: center;">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">1️⃣</div>
                    <h3>Choose Network & Plan</h3>
                    <p>Select your network and data bundle size</p>
                </div>
                <div class="card" style="text-align: center;">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">2️⃣</div>
                    <h3>Enter Phone Number</h3>
                    <p>Your phone number where you want the data</p>
                </div>
                <div class="card" style="text-align: center;">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">3️⃣</div>
                    <h3>Pay Securely</h3>
                    <p>Complete payment via Paystack</p>
                </div>
                <div class="card" style="text-align: center;">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">4️⃣</div>
                    <h3>Get Data Instantly</h3>
                    <p>Data arrives on your phone in seconds</p>
                </div>
            </div>
        </section>

        <!-- FAQ -->
        <section style="margin: 3rem 0; background: white; padding: 2rem; border-radius: 8px;">
            <h2 style="color: var(--primary-color); margin-bottom: 1.5rem;">❓ Frequently Asked Questions</h2>
            <div style="display: grid; gap: 1.5rem;">
                <div>
                    <h4 style="color: var(--text-dark); margin-bottom: 0.5rem;">How long does delivery take?</h4>
                    <p style="color: var(--text-light);">Data is delivered instantly after payment confirmation, usually within seconds.</p>
                </div>
                <div>
                    <h4 style="color: var(--text-dark); margin-bottom: 0.5rem;">What payment methods do you accept?</h4>
                    <p style="color: var(--text-light);">We accept all payment methods supported by Paystack including credit cards, mobile money, and bank transfers.</p>
                </div>
                <div>
                    <h4 style="color: var(--text-dark); margin-bottom: 0.5rem;">Can I get a refund?</h4>
                    <p style="color: var(--text-light);">Refunds are processed only if data was not delivered. Contact support with your order ID.</p>
                </div>
                <div>
                    <h4 style="color: var(--text-dark); margin-bottom: 0.5rem;">Is my payment secure?</h4>
                    <p style="color: var(--text-light);">Yes! We use Paystack which uses bank-level 256-bit encryption to protect your data.</p>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer id="contact">
        <p>&copy; 2024 Data Bundles Ghana. All rights reserved.</p>
        <p>📧 Email: prospersortoh1@gmail.com | 📞 Phone: 0256521696</p>
        <p>Powered by <strong>sortohdatahub - Ghana's #1 Data Provider</strong></p>
    </footer>

    <script src="js/main.js"></script>
</body>
</html>
