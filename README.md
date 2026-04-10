# Data Bundles Ghana - MVP Platform

A complete mobile data bundle sales platform for Ghana (MTN, Telecel, AirtelTigo) with instant delivery and secure Paystack payment integration.

## 🚀 Features

- **Instant Data Purchase**: Buy mobile data bundles in seconds
- **Multiple Networks**: Support for MTN, Telecel, and AirtelTigo
- **Secure Payments**: Paystack payment gateway integration
- **Transaction History**: Track all your purchases
- **Receipt Generation**: Digital receipts for every transaction
- **Responsive Design**: Works on desktop, tablet, and mobile
- **Real-time Updates**: Instant order status updates

## 📋 Requirements

- **Server**: PHP 7.4+ with MySQLi support
- **Database**: MySQL 5.7+
- **Web Server**: Apache (with mod_rewrite) or Nginx
- **XAMPP/WAMP/LAMP**: Local development stack

## 🛠️ Installation & Setup

### Step 1: Extract Files
Extract all files to your XAMPP htdocs folder:
```
C:\xampp\htdocs\data\
```

### Step 2: Create Database

1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Create a new database called `data_bundles`
3. Select the database and go to the "SQL" tab
4. Open the `database.sql` file content and paste it
5. Click "Go" to execute

Or use command line:
```bash
mysql -u root < database.sql
```

### Step 3: Configure Database Connection

Edit `config.php` and update database credentials if needed:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // Add password if needed
define('DB_NAME', 'data_bundles');
```

### Step 4: Setup Paystack

1. Go to [Paystack](https://paystack.com) and create an account
2. Get your **Public Key** and **Secret Key** from the dashboard
3. Update `config.php`:
```php
define('PAYSTACK_PUBLIC_KEY', 'pk_test_YOUR_KEY_HERE');
define('PAYSTACK_SECRET_KEY', 'sk_test_YOUR_KEY_HERE');
```

### Step 5: Start Server

```bash
# If using XAMPP
cd C:\xampp
xampp-control.exe

# Start Apache and MySQL
# Then visit: http://localhost/data/
```

## 📁 Project Structure

```
data/
├── index.php              # Homepage/Purchase page
├── payment.php            # Payment processing
├── confirmation.php       # Payment confirmation
├── dashboard.php          # Transaction history
├── receipt.php            # Order receipt
├── config.php             # Configuration file
├── db.php                 # Database connection
├── database.sql           # Database schema
├── css/
│   └── style.css          # Main stylesheet
├── js/
│   └── main.js            # Frontend JavaScript
└── api/
    ├── get_plans.php      # Get data plans API
    ├── create_order.php   # Create order API
    ├── process_payment.php # Process payment API
    └── get_transactions.php # Get user transactions API
```

## 🌐 URL Routes

| URL | Purpose |
|-----|---------|
| `/index.php` | Buy data bundles |
| `/payment.php?order_id=ORD-xxx` | Payment page |
| `/confirmation.php?order_id=ORD-xxx` | Order confirmation |
| `/dashboard.php` | View transaction history |
| `/receipt.php?order_id=ORD-xxx` | View order receipt |

## 🔌 API Endpoints

### Get Data Plans
```
GET /api/get_plans.php?network=MTN
Response: { success: true, plans: [...] }
```

### Create Order
```
POST /api/create_order.php
Body: {
  network: "MTN",
  plan_id: 1,
  phone_number: "0501234567",
  email: "user@email.com"
}
Response: { success: true, order_id: "ORD-xxx" }
```

### Get Transactions
```
GET /api/get_transactions.php?email=user@email.com
Response: { success: true, transactions: [...] }
```

### Process Payment
```
POST /api/process_payment.php
Body: {
  order_id: "ORD-xxx",
  payment_reference: "paystack_ref",
  payment_status: "success",
  amount: 10.00
}
Response: { success: true, message: "Payment processed successfully" }
```

## 💰 Pricing Strategy

Current data plans (can be modified in database):

| Network | Bundle | Price | Validity |
|---------|--------|-------|----------|
| MTN | 100MB | GHS 1.00 | 1 day |
| MTN | 500MB | GHS 2.50 | 7 days |
| MTN | 1GB | GHS 4.99 | 7 days |
| MTN | 5GB | GHS 19.99 | 30 days |
| MTN | 10GB | GHS 39.99 | 30 days |

Similar plans available for **Telecel** and **AirtelTigo**.

## 🔐 Security Features

- ✅ Input validation and sanitization
- ✅ Prepared statements (SQL injection prevention)
- ✅ Paystack encryption for payments
- ✅ CSRF protection ready
- ✅ Email validation
- ✅ Phone number validation

## 📊 Database Schema

### Users Table
Stores customer information

### Data Plans Table
All available data bundles

### Orders Table
Customer purchase orders

### Transactions Table
Payment transaction records

## 🚀 Next Steps (Future Enhancements)

1. **Telecom API Integration**
   - Connect to MTN, Telecel, AirtelTigo APIs
   - Automatic data delivery
   - Real-time balance checking

2. **User Authentication**
   - User registration/login
   - Account dashboard
   - Saved payment methods

3. **Agent System**
   - Agent registration
   - Commission tracking
   - Agent dashboard

4. **Admin Panel**
   - Analytics dashboard
   - Sales reports
   - Plan management
   - User management

5. **Advanced Features**
   - Bulk purchases
   - Referral program
   - Auto-top-up
   - API for third-party integration

6. **SMS Notifications**
   - Order confirmation SMS
   - Delivery notification
   - Payment reminders

## 🐛 Troubleshooting

### "Connection Error: Connection refused"
- Make sure MySQL is running
- Check database credentials in `config.php`
- Verify database name is `data_bundles`

### "Paystack button not working"
- Update your Paystack keys in `config.php`
- Check browser console for JavaScript errors
- Ensure Paystack library is loaded

### "Order not found"
- Clear browser cache and cookies
- Check database for orders table
- Verify order ID format

### "Payment not completing"
- Verify Paystack account is in live mode (or test mode properly configured)
- Check internet connection
- Review Paystack dashboard for failed transactions

## 📞 Support

For issues or questions:
- Email: `admin@databundles.com`
- Phone: `+233 XXX XXX XXX`

## 📄 License

This project is for educational and commercial use. Modify as needed for your business.

## 🎯 MVP Goals Achieved

✅ Buy data bundles instantly
✅ Multiple networks (MTN, Telecel, AirtelTigo)
✅ Online payment (Paystack)
✅ Transaction history
✅ Email receipts
✅ Simple, clean UI
✅ Responsive design
✅ Fast & reliable

---

**Version**: 1.0.0 MVP  
**Created**: 2024  
**Last Updated**: April 2026
