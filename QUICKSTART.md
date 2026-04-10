# 🚀 QUICK START GUIDE

Get Data Bundles Ghana platform running in **5 minutes**!

## ⚡ TL;DR (Ultra Quick)

```bash
1. Copy all files to: C:\xampp\htdocs\data\
2. Open phpMyAdmin: http://localhost/phpmyadmin
3. Create database "data_bundles"
4. Import database.sql
5. Update config.php with Paystack keys
6. Visit: http://localhost/data/
```

---

## 📋 Step-by-Step (5 Minutes)

### Step 1: Copy Files (1 minute)
```
C:\xampp\htdocs\data\
├── All PHP files (index.php, payment.php, etc.)
├── api/ folder
├── css/ folder
├── js/ folder
└── database.sql
```

### Step 2: Create Database (1 minute)

**Option A: Using phpMyAdmin (Easiest)**
```
1. Open: http://localhost/phpmyadmin
2. Click "New" on left sidebar
3. Database name: data_bundles
4. Click "Create"
5. Select database, go to "SQL" tab
6. Copy-paste content of database.sql
7. Click "Go"
```

**Option B: Using Command Line**
```bash
mysql -u root < database.sql
```

### Step 3: Update Configuration (1 minute)

Open `C:\xampp\htdocs\data\config.php`

Find these lines and update:

```php
// Database (check these match your MySQL setup)
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');          // Add password if your MySQL has one
define('DB_NAME', 'data_bundles');

// Paystack (REQUIRED for payments)
define('PAYSTACK_PUBLIC_KEY', 'pk_test_YOUR_KEY_HERE');    // Get from paystack.com
define('PAYSTACK_SECRET_KEY', 'sk_test_YOUR_KEY_HERE');    // Get from paystack.com
```

### Step 4: Get Paystack Keys (1 minute)

1. Go to: https://paystack.com
2. Create free account
3. Verify email
4. Login → Settings → API Keys
5. Copy Public & Secret keys (with pk_test_ and sk_test_ prefix)
6. Paste into config.php

### Step 5: Test It! (1 minute)

Open in browser: **http://localhost/data/**

You should see:
- ✅ Orange Data Bundles homepage
- ✅ Network selection buttons
- ✅ Data plans forming dynamically
- ✅ Purchase form

---

## 🎯 Quick Test Flow

1. **Homepage**
   - Click "Choose Network" → Select "MTN"
   - Plans should load
   - Fill form with:
     - Network: MTN
     - Plan: Any
     - Phone: 0501234567
     - Email: test@email.com
   - Click "Complete Purchase"

2. **Payment Page**
   - See order summary
   - Click "Pay with Paystack"
   - Paystack popup opens

3. **Paystack Test Card**
   - Card: **4084084084084081**
   - Expiry: **12/25** (any future date)
   - CVV: **123** (any 3 digits)
   - OTP: **123456** (if asked)

4. **Confirmation**
   - See "Payment Successful!" message
   - View order details
   - Get receipt

5. **Dashboard**
   - Go to: http://localhost/data/dashboard.php
   - Enter your email (test@email.com)
   - See your transaction in the table

---

## 🔑 Important Passwords & Keys

### Admin Dashboard
- **URL**: http://localhost/data/admin.php
- **Password**: admin123 (⚠️ Change this!)

### Change Admin Password
1. Open `admin.php`
2. Find: `$admin_password = 'admin123';`
3. Change to: `$admin_password = 'YOUR_STRONG_PASSWORD';`

---

## ✅ Verification Checklist

After setup, verify these work:

- [ ] Homepage loads without errors
- [ ] Can select network and see plans
- [ ] Can fill and submit form
- [ ] Redirected to payment page
- [ ] Paystack button works
- [ ] Can complete test payment
- [ ] Confirmation page displays
- [ ] Can view transactions in dashboard
- [ ] Can view receipt
- [ ] Admin dashboard loads with stats

If any fails, see **Troubleshooting** below ↓

---

## 🐛 Troubleshooting

### ❌ "Connection Error: Connection refused"
**Problem**: MySQL not running
**Solution**: 
```bash
C:\xampp\xampp-control.exe
# Click "Start" next to MySQL
```

### ❌ "database data_bundles not found"
**Problem**: Database wasn't created
**Solution**: Re-run database.sql import (Step 2)

### ❌ Blank page or 500 error
**Problem**: PHP errors
**Solution**: 
```bash
# Check logs:
C:\xampp\apache\logs\error.log
```

### ❌ Paystack button doesn't work
**Problem**: Invalid Paystack keys
**Solution**: 
1. Login to paystack.com
2. Copy keys again (with pk_test_ / sk_test_)
3. Update config.php
4. Refresh browser

### ❌ "Table data_bundles not found"
**Problem**: Database created but tables not imported
**Solution**: Run database.sql import again with phpMyAdmin

### ❌ Can't verify Paystack payment worked
**Problem**: Payment processed but no confirmation
**Solution**: Check database manually:
```bash
# In phpMyAdmin, run:
SELECT * FROM orders ORDER BY created_at DESC LIMIT 1;
```

---

## 📁 File Locations

```
C:\xampp\htdocs\data\
├── index.php                  ← Homepage
├── payment.php                ← Payment page
├── confirmation.php           ← Receipt page
├── dashboard.php              ← Transaction history
├── admin.php                  ← Admin dashboard
├── config.php                 ← ⚙️ UPDATE THIS!
├── database.sql               ← ⚙️ IMPORT THIS!
├── db.php
├── setup.php                  ← Delete after setup
├── README.md                  ← Full documentation
├── TESTING_GUIDE.md           ← Testing procedures
├── FILES.md                   ← File reference
├── css/
│   └── style.css
├── js/
│   └── main.js
└── api/
    ├── get_plans.php
    ├── create_order.php
    ├── process_payment.php
    └── get_transactions.php
```

---

## 🎓 Next Steps

After initial setup works:

1. **Test More Thoroughly**
   - Read: `TESTING_GUIDE.md`
   - Test all features
   - Test on mobile

2. **Customize for Your Business**
   - Change company name (find "Data Bundles Ghana")
   - Update contact email & phone
   - Adjust prices in database
   - Change admin password

3. **Add Features**
   - Integrate real telecom APIs
   - Add SMS notifications
   - Add user registration
   - Create agent system

4. **Deploy to Production**
   - Get web hosting
   - Install SSL certificate (HTTPS)
   - Switch Paystack keys to live mode (pk_live_, sk_live_)
   - Backup database regularly

---

## 📞 Key URLs

| Page | URL |
|------|-----|
| **Home** | http://localhost/data/ |
| **Admin** | http://localhost/data/admin.php |
| **Dashboard** | http://localhost/data/dashboard.php |
| **Setup (delete after)** | http://localhost/data/setup.php |
| **PhpMyAdmin** | http://localhost/phpmyadmin |

---

## 🎉 You're Ready!

Your Data Bundles Ghana platform is ready to use! 

**First test:**
1. Go to: http://localhost/data/
2. Try buying a data bundle
3. Use test Paystack card (see above)
4. View confirmation
5. Check dashboard

---

## 📚 More Info

- **Full Setup**: Read `README.md`
- **Testing**: Read `TESTING_GUIDE.md`
- **File Details**: Read `FILES.md`
- **API Docs**: See README.md → API Endpoints section

---

**Questions?** Check README.md → Troubleshooting section

**Ready to code?** All files are well-commented for easy customization!

---

**Setup Time**: 5 minutes ⏱️  
**Go live**: Ready whenever you want! 🚀
