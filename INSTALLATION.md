❌ INSTALLATION CHECKLIST

Follow these steps to get your Data Bundles Ghana platform running:

### ✅ STEP 1: Database Setup (2 minutes)
- [ ] Open phpMyAdmin: http://localhost/phpmyadmin
- [ ] Click "New" and create database named: data_bundles
- [ ] Select the database, go to "SQL" tab
- [ ] Copy all content from database.sql file
- [ ] Paste into SQL editor and click "Go"
- [ ] Verify tables were created (users, orders, data_plans, transactions)

### ✅ STEP 2: Configure Database Connection (1 minute)
- [ ] Open: config.php
- [ ] Verify database credentials:
  - DB_HOST: localhost
  - DB_USER: root
  - DB_PASS: (leave empty if no password, or add your MySQL password)
  - DB_NAME: data_bundles
- [ ] Save the file

### ✅ STEP 3: Setup Paystack Account (2 minutes)
- [ ] Go to https://paystack.com
- [ ] Create a free business account
- [ ] Verify your email
- [ ] Login and go to: Settings → API Keys
- [ ] Copy your Public Key (starts with pk_test_)
- [ ] Copy your Secret Key (starts with sk_test_)

### ✅ STEP 4: Update Paystack Keys (1 minute)
- [ ] Open: config.php
- [ ] Find these lines:
  define('PAYSTACK_PUBLIC_KEY', 'pk_test_YOUR_KEY_HERE');
  define('PAYSTACK_SECRET_KEY', 'sk_test_YOUR_KEY_HERE');
- [ ] Replace YOUR_KEY_HERE with actual keys from Paystack
- [ ] Save the file

### ✅ STEP 5: Start Your Servers (1 minute)
- [ ] Open: C:\xampp\xampp-control.exe
- [ ] Click "Start" for Apache
- [ ] Click "Start" for MySQL
- [ ] Wait for them to turn green

### ✅ STEP 6: Test the Platform (5 minutes)
- [ ] Open browser and go to: http://localhost/data/
- [ ] You should see the orange Data Bundles homepage
- [ ] Click "Choose Network" and select MTN
- [ ] Verify plans load
- [ ] Fill in test form:
  * Network: MTN
  * Plan: Any (e.g., 100MB)
  * Phone: 0501234567
  * Email: test@email.com
- [ ] Click "Complete Purchase"
- [ ] You should see payment page
- [ ] Click "Pay with Paystack"
- [ ] Use test card: 4084084084084081
- [ ] Enter future expiry date (e.g., 12/25)
- [ ] Enter any 3-digit CVV (e.g., 123)
- [ ] Enter OTP: 123456 (if asked)
- [ ] You should see confirmation page

### ✅ STEP 7: Verify in Admin (2 minutes)
- [ ] Go to: http://localhost/data/admin.php
- [ ] Login with password: admin123
- [ ] You should see:
  * Total orders: 1
  * Total revenue: 4.99 (or whatever you bought)
  * The order in the recent orders table

### ✅ STEP 8: Check Dashboard (1 minute)
- [ ] Go to: http://localhost/data/dashboard.php
- [ ] Enter email: test@email.com
- [ ] Click "Search"
- [ ] Verify your transaction appears in the table

### ✅ STEP 9: Change Admin Password (IMPORTANT!)
- [ ] Open: admin.php
- [ ] Find line: $admin_password = 'admin123';
- [ ] Change to a strong password
- [ ] Save the file

### ✅ STEP 10: Delete Setup File (IMPORTANT!)
- [ ] Delete: setup.php (no longer needed)
- [ ] This is a security precaution

---

## 📁 PROJECT STRUCTURE

data/
├── index.php              ← HOMEPAGE (What users see first)
├── payment.php            ← Payment processing
├── confirmation.php       ← Order confirmation
├── dashboard.php          ← Transaction history
├── receipt.php            ← Receipt/Invoice
├── admin.php              ← Admin dashboard (PASSWORD PROTECTED)
├── config.php             ← ⚙️ DATABASE & PAYSTACK CONFIG
├── db.php                 ← Database connection
├── database.sql           ← 📊 DATABASE SCHEMA
├── css/style.css          ← Styling
├── js/main.js             ← Frontend functionality
├── api/                   ← API ENDPOINTS
│   ├── get_plans.php
│   ├── create_order.php
│   ├── process_payment.php
│   └── get_transactions.php
├── README.md              ← Full documentation
├── QUICKSTART.md          ← Quick setup guide
├── TESTING_GUIDE.md       ← Testing procedures
├── FILES.md               ← File reference
└── setup.php              ← Setup wizard (DELETE AFTER SETUP)

---

## 🎯 IMPORTANT URLS

Homepage:         http://localhost/data/
Admin Panel:      http://localhost/data/admin.php
Dashboard:        http://localhost/data/dashboard.php
PhpMyAdmin:       http://localhost/phpmyadmin
Paystack:         https://paystack.com

---

## 🔐 DEFAULT CREDENTIALS

Admin Password:  admin123 (⚠️ CHANGE THIS!)
Test Card:       4084084084084081
Test Expiry:     12/25 (any future date)
Test CVV:        123 (any 3 digits)
Test OTP:        123456

---

## 📚 DOCUMENTATION

Read these files (in order):
1. QUICKSTART.md      ← Start here for 5-minute setup
2. README.md          ← Full project documentation
3. TESTING_GUIDE.md   ← Testing instructions
4. FILES.md           ← Detailed file reference

---

## 🚀 QUICK SUMMARY

✅ Copy all files to C:\xampp\htdocs\data\
✅ Create database "data_bundles" in phpMyAdmin
✅ Import database.sql
✅ Update config.php with database & Paystack info
✅ Start Apache & MySQL
✅ Visit http://localhost/data/
✅ Test with a purchase
✅ Check admin dashboard
✅ Change admin password
✅ Delete setup.php

---

## ✨ NEXT STEPS AFTER SETUP

1. Customize for your business
   - Change company name
   - Update contact info
   - Adjust data plans & prices

2. Integrate with telecom APIs
   - MTN, Telecel, AirtelTigo
   - For instant data delivery

3. Setup email notifications
   - SendGrid, AWS SES, or similar
   - Send receipts to customers

4. Add more features
   - User registration/login
   - Agent/reseller system
   - SMS notifications

5. Deploy to production
   - Buy web hosting
   - Install SSL certificate
   - Switch Paystack to live keys
   - Setup regular backups

---

## ❓ COMMON ISSUES

❌ "Connection refused"
→ Make sure MySQL is running (click Start in xampp-control.exe)

❌ "Table not found"
→ Make sure you imported database.sql into data_bundles database

❌ Paystack not working
→ Check your keys in config.php match Paystack dashboard

❌ Admin password wrong
→ Check admin.php file for the password (case sensitive!)

❌ Order not showing up
→ Check database: SELECT * FROM orders;
→ In phpMyAdmin SQL tab

---

## 📞 NEED HELP?

1. Read the README.md file - has troubleshooting section
2. Read TESTING_GUIDE.md - has common issues
3. Check phpMyAdmin for database issues
4. Check browser console (F12) for JavaScript errors
5. Check Apache error log: C:\xampp\apache\logs\error.log

---

## ✅ YOU'RE ALL SET!

Your complete Data Bundles Ghana MVP is ready.

Start at: http://localhost/data/

Enjoy! 🎉

---

Status: READY TO GO ✅
Created: April 2026
Version: 1.0.0 MVP
