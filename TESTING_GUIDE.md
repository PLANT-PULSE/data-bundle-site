# Testing Guide - Data Bundles Ghana Platform

## 📋 Pre-Testing Checklist

Before testing, ensure:
- [ ] PHP 7.4+ installed
- [ ] MySQL running with `data_bundles` database created
- [ ] Database tables imported from `database.sql`
- [ ] `config.php` updated with database credentials
- [ ] Paystack account created with test keys
- [ ] Paystack test keys added to `config.php`
- [ ] XAMPP/local server running
- [ ] Website accessible at `http://localhost/data/`

## 🧪 Unit Testing

### 1. Database Connection Test
```bash
# Test if database connection works
# Open: http://localhost/data/test-db.php (create this file)

<?php
require_once 'db.php';
echo $db->query("SELECT 1") ? "✓ Database Connected" : "✗ Connection Failed";
?>
```

### 2. API Endpoints Test

#### Test Get Plans API
```
GET http://localhost/data/api/get_plans.php?network=MTN

Expected Response:
{
  "success": true,
  "plans": [
    {
      "id": 1,
      "plan_name": "MTN 100MB",
      "data_size": "100MB",
      "price": "1.00"
    }
  ]
}
```

#### Test Create Order API
```
POST http://localhost/data/api/create_order.php

Body (form-data):
- network: MTN
- plan_id: 1
- phone_number: 0501234567
- email: test@example.com

Expected Response:
{
  "success": true,
  "order_id": "ORD-60a7f8c9",
  "message": "Order created successfully"
}
```

## 🌐 User Journey Testing

### Test Flow 1: Complete Purchase

**Step 1: Visit Homepage**
- [ ] Open `http://localhost/data/`
- [ ] Verify hero section displays
- [ ] Verify benefits cards are visible
- [ ] Check that page is responsive on mobile

**Step 2: Select Network & Plan**
- [ ] Click "Choose Network" section
- [ ] Select "MTN" network
- [ ] Verify plans load dynamically
- [ ] See different plan options appear

**Step 3: Enter Details**
- [ ] Enter phone number: `0501234567`
- [ ] Enter email: `test@yourmail.com`
- [ ] Check terms checkbox
- [ ] Click "Complete Purchase"

**Step 4: Payment Page**
- [ ] Redirected to `payment.php`
- [ ] Verify order summary is correct
- [ ] See "Pay with Paystack" button
- [ ] Confirm amount matches

**Step 5: Paystack Payment (TEST MODE)**
- [ ] Click payment button
- [ ] Paystack popup opens
- [ ] Use test card: **4084084084084081**
- [ ] Expiry: Any future date (e.g., 12/25)
- [ ] CVV: Any 3 digits (e.g., 123)
- [ ] OTP: 123456 (if prompted)

**Step 6: Confirmation**
- [ ] Redirected to `confirmation.php`
- [ ] See success message and checkmark
- [ ] Verify order details displayed
- [ ] See "What Happens Next" section

### Test Flow 2: View Transactions

**Step 1: Access Dashboard**
- [ ] Go to `http://localhost/data/dashboard.php`
- [ ] Enter your email address
- [ ] Click "Search"

**Step 2: View History**
- [ ] See transaction table populated
- [ ] Verify order ID matches
- [ ] Confirm amount is correct
- [ ] Check status badge
- [ ] See date/time

**Step 3: View Receipt**
- [ ] Click "Receipt" button
- [ ] See receipt details page
- [ ] Click "Print Receipt"
- [ ] Verify all information is correct

### Test Flow 3: Admin Dashboard

**Step 1: Access Admin**
- [ ] Go to `http://localhost/data/admin.php`
- [ ] Enter password: `admin123`
- [ ] Click "Login"

**Step 2: View Stats**
- [ ] See total orders count
- [ ] Verify total revenue displayed
- [ ] Check order statistics

**Step 3: View Recent Orders**
- [ ] See order table populated
- [ ] Verify recent purchase appears
- [ ] Check order status

## ✅ Validation Tests

### Form Validation

**Test Empty Fields**
```
1. Leave all fields empty → Should show "required" messages
2. Leave only network empty → Should show validation error
3. Leave only email empty → Should show validation error
4. Leave only phone empty → Should show validation error
```

**Test Invalid Inputs**
```
1. Email: "notanemail" → Should show "Invalid email"
2. Phone: "123" → Should accept (depends on regex)
3. Email: "" → Should show "required"
```

**Test Success Cases**
```
1. All fields valid → Order creates successfully
2. Valid email format → Email accepted
3. Valid phone format → Phone accepted
```

### API Validation

**Test Get Plans**
```
1. GET with no network → Returns error
2. GET with invalid network → Returns 0 plans
3. GET with valid network → Returns plans array
```

**Test Create Order**
```
1. Missing network → Error returned
2. Missing plan_id → Error returned
3. Invalid plan_id → Error returned
4. All fields valid → Order created with ID
```

## 🔄 Database Tests

### Verify Data Creation

After each purchase, check:
```sql
-- Check order was created
SELECT * FROM orders WHERE user_email = 'test@yourmail.com';

-- Check transaction was recorded
SELECT * FROM transactions WHERE user_email = 'test@yourmail.com';

-- Verify order status
SELECT order_id, status, created_at FROM orders ORDER BY created_at DESC LIMIT 1;
```

### Verify Data Integrity

```sql
-- Check all orders have valid plan_id
SELECT o.order_id FROM orders o 
LEFT JOIN data_plans d ON o.plan_id = d.id 
WHERE d.id IS NULL;

-- Check all transactions are linked to orders
SELECT t.id FROM transactions t 
LEFT JOIN orders o ON t.order_id = o.order_id 
WHERE o.order_id IS NULL;
```

## 🎯 Performance Tests

### Response Times
- [ ] Homepage loads in < 2 seconds
- [ ] API endpoints respond in < 1 second
- [ ] Payment redirect completes in < 3 seconds

### Database Queries
- [ ] Get plans query < 100ms
- [ ] Create order query < 200ms
- [ ] Get transactions query < 150ms

## 🔒 Security Tests

### Input Sanitization
```
1. Test SQL injection in phone field:
   - Input: ' OR '1'='1
   - Result: Should be escaped/sanitized

2. Test XSS in email field:
   - Input: <script>alert('xss')</script>
   - Result: Should be escaped in HTML

3. Test path traversal:
   - GET api/create_order.php?email=../../config.php
   - Result: Should fail safely
```

### Payment Security
- [ ] Paystack keys not exposed in HTML/JavaScript
- [ ] Payment reference verified
- [ ] Only verified payments update order status

## 📱 Responsive Testing

Test on different screen sizes:

**Mobile (375px width)**
- [ ] Navigation collapses properly
- [ ] Forms are readable
- [ ] Buttons are clickable (min 44px height)
- [ ] Images scale correctly

**Tablet (768px width)**
- [ ] Navigation adjusts
- [ ] Content grid responsive
- [ ] Tables are readable

**Desktop (1200px width)**
- [ ] Full layout displays
- [ ] Content is centered
- [ ] All features visible

## 🌐 Browser Compatibility

Test on:
- [ ] Chrome (latest)
- [ ] Firefox (latest)
- [ ] Safari (latest)
- [ ] Edge (latest)
- [ ] Opera (latest)

## ⚠️ Error Scenarios

### Test Error Handling

**Database Connection Error**
```
1. Stop MySQL
2. Try to access any page
3. Should show graceful error (not crash)
```

**Invalid Order ID**
```
1. Go to: http://localhost/data/payment.php?order_id=INVALID
2. Should show "Order not found"
```

**Missing Payment Reference**
```
1. Attempt payment processing without reference
2. Should return error
```

## 📊 Test Report Template

```markdown
### Test: [Test Name]
- **Date**: 2024-04-03
- **Tester**: [Your Name]
- **Browser**: Chrome 120
- **Status**: ✅ Pass / ❌ Fail

**Description**: [What was tested]

**Steps**: 
1. ...
2. ...

**Expected Result**: [What should happen]

**Actual Result**: [What actually happened]

**Comments**: [Any notes]
```

## 🚀 Performance Benchmarks

Expected metrics:
```
Page Load Time: < 2 seconds
First Contentful Paint (FCP): < 1.5 seconds
Largest Contentful Paint (LCP): < 2.5 seconds
Cumulative Layout Shift (CLS): < 0.1
Time to Interactive (TTI): < 3 seconds
```

## 🐛 Common Issues & Fixes

### Issue: "Connection Error"
**Fix**: Check MySQL is running, verify credentials in config.php

### Issue: "Order not found" after payment
**Fix**: Check database, verify order_id format, check transaction log

### Issue: Paystack button not working
**Fix**: Check Paystack keys in config.php, verify JavaScript console for errors

### Issue: Email not received
**Fix**: Implement mail service (currently logged only), use SendGrid/AWS SES

### Issue: Data not delivered after payment
**Fix**: Implement telecom API integration to actually deliver data

## ✨ Production Readiness Checklist

Before going live:
- [ ] All tests passed
- [ ] Security tests completed
- [ ] Performance optimized
- [ ] SSL certificate installed (HTTPS)
- [ ] Paystack keys switched to live mode
- [ ] Admin password changed
- [ ] setup.php deleted
- [ ] Error logging configured
- [ ] Backup system in place
- [ ] Telecom API integrated
- [ ] SMS notifications set up
- [ ] Email notifications working
- [ ] Database backups scheduled
- [ ] Monitoring alerts configured

---

**Last Updated**: April 2026  
**Version**: 1.0.0
