# 📁 Project Files Overview

## Quick Reference

### 🏠 Core Pages (User-Facing)
| File | Purpose | URL |
|------|---------|-----|
| `index.php` | Homepage & purchase form | `/` or `/index.php` |
| `payment.php` | Payment processing page | `/payment.php?order_id=ORD-xxx` |
| `confirmation.php` | Order confirmation | `/confirmation.php?order_id=ORD-xxx` |
| `dashboard.php` | Transaction history | `/dashboard.php` |
| `receipt.php` | Order receipt | `/receipt.php?order_id=ORD-xxx` |

### 🔧 Backend & Configuration
| File | Purpose |
|------|---------|
| `config.php` | Database & Paystack configuration |
| `db.php` | Database connection class |
| `admin.php` | Admin dashboard (protected) |

### 🌐 API Endpoints
| File | Path | Method | Purpose |
|------|------|--------|---------|
| `get_plans.php` | `/api/get_plans.php?network=MTN` | GET | Get data plans for network |
| `create_order.php` | `/api/create_order.php` | POST | Create new order |
| `process_payment.php` | `/api/process_payment.php` | POST | Process Paystack payment |
| `get_transactions.php` | `/api/get_transactions.php?email=user@email.com` | GET | Get user transactions |

### 🎨 Frontend Assets
| File | Purpose |
|------|---------|
| `css/style.css` | Main stylesheet (responsive design) |
| `js/main.js` | Frontend JavaScript functionality |

### 📚 Documentation
| File | Purpose |
|------|---------|
| `README.md` | Project documentation |
| `TESTING_GUIDE.md` | Complete testing guide |
| `database.sql` | Database schema & sample data |
| `.htaccess` | Apache configuration |
| `.gitignore` | Git ignore patterns |
| `FILES.md` | This file |

### 🚀 Setup & Utilities
| File | Purpose |
|------|---------|
| `setup.php` | Installation wizard (delete after setup) |

---

## 📝 File Descriptions

### Core Pages

#### index.php (Homepage)
- **What it does**: Main landing page, purchase form
- **Key sections**:
  - Hero section with marketing message
  - Network selection (MTN, Telecel, AirtelTigo)
  - Dynamic plan selection
  - Phone number & email entry
  - Insurance/safety badges
  - How it works section
  - FAQ section
- **User actions**: Select network → Choose plan → Enter details → Submit

#### payment.php (Payment Page)
- **What it does**: Displays order summary and processes payment
- **Key features**:
  - Order confirmation with details
  - Paystack payment button
  - Security information
  - Support contact info
  - Handles Paystack popup
- **Data needed**: order_id from URL parameter

#### confirmation.php (Success Page)
- **What it does**: Confirms successful payment
- **Key features**:
  - Success message & checkmark
  - Order details summary
  - What happens next steps
  - Print receipt option
  - "Buy more data" button
- **Data needed**: order_id from URL parameter

#### dashboard.php (Transaction History)
- **What it does**: View all purchases for an email
- **Key features**:
  - Email lookup form
  - Statistics cards (total spent, transactions, etc.)
  - Transaction table with all orders
  - Status badges
  - Quick receipt access
- **User interaction**: Enter email → View all transactions

#### receipt.php (Receipt/Invoice)
- **What it does**: Formal receipt for a transaction
- **Key features**:
  - Professional receipt layout
  - Order information
  - Service details
  - Payment information
  - Print-friendly format
- **Data needed**: order_id from URL parameter

### Backend & Configuration

#### config.php (Configuration)
```php
Database settings:
- DB_HOST, DB_USER, DB_PASS, DB_NAME

Paystack settings:
- PAYSTACK_PUBLIC_KEY (from Paystack dashboard)
- PAYSTACK_SECRET_KEY (from Paystack dashboard)

App settings:
- APP_NAME, APP_URL
- ADMIN_EMAIL
- Error reporting settings
```

#### db.php (Database Connection)
- **What it does**: Creates mysqli connection to MySQL
- **Key class**: `Database` with methods:
  - `__construct()`: Connects to database
  - `query()`: Execute SQL query
  - `prepare()`: Prepare statement
  - `escape()`: Escape string
  - `lastId()`: Get last insert ID
  - `close()`: Close connection

#### admin.php (Admin Dashboard)
- **What it does**: View platform statistics & orders
- **Protected by**: Simple password (change in file!)
- **Key features**:
  - Login form
  - Total orders & revenue stats
  - Completed/Pending/Failed count
  - Recent orders table
  - All data plans table
- **Security**: Change password in file!

### API Endpoints

#### get_plans.php
```
Input: ?network=MTN
Output: JSON array of plans for network
Used by: Frontend JavaScript to load plans dynamically
```

#### create_order.php
```
Input: POST {network, plan_id, phone_number, email}
Output: {success, order_id}
Creates: New order in database with status='pending'
```

#### process_payment.php
```
Input: POST {order_id, payment_reference, payment_status, amount}
Output: {success, message}
Updates: Order status to 'paid', records in transactions table
```

#### get_transactions.php
```
Input: ?email=user@email.com
Output: JSON array of user's orders
Used by: Dashboard to show transaction history
Order by: Newest first (DESC)
```

### Frontend Assets

#### css/style.css
- **Size**: ~1500 lines
- **Color scheme**: Orange (#FF6B00) primary, orange (#FFA500) secondary
- **Key classes**:
  - `.hero` - Hero section styling
  - `.card` - Content cards
  - `.btn-primary/.btn-secondary` - Button styles
  - `.status-badge` - Status indicators
  - `.table-container` - Responsive tables
  - `.form-group` - Form styling
- **Breakpoints**: 768px, 480px for responsive design

#### js/main.js
- **Class**: `DataBundlesApp`
- **Key methods**:
  - `loadPlans()` - Fetch plans via API
  - `renderPlans()` - Display plans in UI
  - `handlePurchaseSubmit()` - Create order
  - `loadTransactions()` - Get user transactions
  - `showAlert()` - Display messages
- **Size**: ~200 lines

### Documentation

#### README.md
- Complete setup instructions
- Feature overview
- Installation steps
- Paystack configuration
- API documentation
- Pricing table
- Troubleshooting guide

#### TESTING_GUIDE.md
- Pre-testing checklist
- Unit tests for APIs
- User journey tests
- Validation tests
- Database tests
- Security tests
- Performance tests
- Error scenarios

#### database.sql
- Creates `data_bundles` database
- Tables: users, data_plans, orders, transactions
- Sample data: 15 data plans for 3 networks
- Indexes for performance

### Configuration Files

#### .htaccess
- Removes .php from URLs (optional)
- Prevents directory listing
- Enables gzip compression
- Security headers
- Cache optimization

#### .gitignore
- Ignores: config.php, logs/, uploads/
- Ignores: node_modules/, vendor/
- Ignores: .env, setup.php

---

## 🚀 Workflow: How Files Work Together

### Purchase Workflow
```
1. User visits index.php
2. JavaScript (main.js) loads:
   - Network selection listener → calls loadPlans()
   - Form submission listener → calls handlePurchaseSubmit()
3. loadPlans() makes AJAX call to:
   - api/get_plans.php?network=MTN
   - Returns JSON array of plans
4. renderPlans() displays plans in HTML
5. User clicks "Complete Purchase"
6. handlePurchaseSubmit() posts to:
   - api/create_order.php
   - Returns order_id
7. Redirects to payment.php?order_id=ORD-xxx
8. Paystack popup opens (from Paystack library)
9. On success, calls api/process_payment.php
10. Redirects to confirmation.php
```

### Transaction History Workflow
```
1. User visits dashboard.php
2. Enters email address
3. JavaScript called loadTransactions()
4. Makes AJAX call to api/get_transactions.php?email=user@email.com
5. Returns JSON array of orders
6. renderTransactions() displays in table
7. User clicks receipt → goes to receipt.php
```

### Admin Workflow
```
1. Access admin.php
2. Enter password (must match config in file)
3. Queries database for:
   - ORDER COUNT, SUM(amount) → revenue stats
   - COUNT WHERE status='delivered' → completed count
   - SELECT * FROM orders → recent orders table
   - SELECT * FROM data_plans → all plans table
4. Display stats and tables
```

---

## 📊 Database Structure

### orders table
```sql
- id (int, primary key)
- order_id (varchar, unique) → ORD-xxx format
- user_email (varchar)
- network (varchar) → MTN, Telecel, AirtelTigo
- phone_number (varchar)
- plan_id (int, foreign key → data_plans.id)
- amount (decimal)
- status (enum) → pending, paid, processing, delivered, failed
- payment_reference (varchar) → Paystack reference
- payment_method (varchar) → paystack, etc
- created_at, updated_at (timestamp)
```

### data_plans table
```sql
- id (int, primary key)
- network (varchar) → MTN, Telecel, AirtelTigo
- plan_name (varchar)
- data_size (varchar) → 100MB, 1GB, etc
- price (decimal) → GHS amount
- validity_days (int)
- is_active (boolean)
```

### transactions table
```sql
- id (int, primary key)
- order_id (varchar, foreign key)
- user_email (varchar)
- amount (decimal)
- transaction_type (enum) → purchase, refund
- payment_gateway (varchar) → paystack
- status (enum) → success, failed, pending
- reference (varchar) → payment reference
- created_at (timestamp)
```

---

## 🔄 File Dependencies

```
index.php
├── config.php (for constants)
├── db.php (for database)
├── css/style.css (styling)
└── js/main.js (functionality)
    ├── api/get_plans.php (load plans)
    └── api/create_order.php (create order)

payment.php
├── config.php
├── db.php
├── css/style.css
└── Paystack JavaScript library (external)

confirmation.php
├── db.php (get order details)
├── css/style.css

dashboard.php
├── db.php (get transactions)
├── css/style.css
└── js/main.js (optional, for functionality)

admin.php
├── db.php (get stats & orders)
├── css/style.css
```

---

## 🔒 Security Checklist

**For each PHP file:**
- ✅ Uses prepared statements (prevents SQL injection)
- ✅ Sanitizes user input
- ✅ Validates email format
- ✅ Checks for empty required fields

**For API files:**
- ✅ Returns JSON (not HTML)
- ✅ Has error handling
- ✅ Validates input parameters

**For sensitive files:**
- ⚠️ config.php - Keep out of version control
- ⚠️ admin.php - Change password before production
- ⚠️ setup.php - Delete after setup

---

## 💡 Tips for Customization

| Change | File | Instructions |
|--------|------|--------------|
| Add Network | database.sql | Insert new row in data_plans |
| Change Prices | dashboard.php (edit plans) | Update price column in database |
| Change Colors | css/style.css | Edit :root CSS variables |
| Change Logo | index.php | Replace 📱 emoji with your logo |
| Change Contact | index.php, etc | Find "admin@databundles.com" |
| Add Features | api/ | Create new PHP file in api folder |

---

## 📞 Support Resources

- **Paystack Docs**: https://paystack.com/docs
- **PHP Manual**: https://www.php.net/manual
- **MySQL Docs**: https://dev.mysql.com/doc
- **MDN Web Docs**: https://developer.mozilla.org

---

**Total Files**: 25+  
**Total Lines of Code**: 4000+  
**Last Updated**: April 2026
