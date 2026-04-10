// Main JavaScript for Data Bundles Platform

class DataBundlesApp {
    constructor() {
        this.init();
    }
    
    init() {
        this.registerEventListeners();
        this.initializeIfDashboard();
    }
    
    registerEventListeners() {
        // Purchase form
        const purchaseForm = document.getElementById('purchaseForm');
        if (purchaseForm) {
            purchaseForm.addEventListener('submit', (e) => this.handlePurchaseSubmit(e));
        }
        
        // Modal close buttons
        document.querySelectorAll('.close-btn').forEach(btn => {
            btn.addEventListener('click', (e) => this.closeModal(e));
        });
        
        // Network selection
        const networkSelects = document.querySelectorAll('input[name="network"]');
        networkSelects.forEach(select => {
            select.addEventListener('change', (e) => this.loadPlans(e.target.value));
        });
    }
    
    initializeIfDashboard() {
        if (document.getElementById('transactionsTable')) {
            this.loadTransactions();
        }
    }
    
    // Load data plans
    loadPlans(network) {
        const planSelector = document.getElementById('planSelector');
        if (!planSelector) return;
        
        // Show loading state
        planSelector.innerHTML = '<div class="spinner"></div>';
        
        fetch(`api/get_plans.php?network=${network}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    this.renderPlans(data.plans);
                } else {
                    this.showAlert('Error loading plans', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                this.showAlert('Failed to load plans', 'error');
            });
    }
    
    // Render available plans
    renderPlans(plans) {
        const planSelector = document.getElementById('planSelector');
        if (!planSelector) return;
        
        if (plans.length === 0) {
            planSelector.innerHTML = '<p>No plans available for this network</p>';
            return;
        }
        
        let html = '';
        plans.forEach((plan, index) => {
            const checked = index === 0 ? 'checked' : '';
            html += `
                <label class="plan-option">
                    <input type="radio" name="plan_id" value="${plan.id}" ${checked}>
                    <div class="plan-details">
                        <h4>${plan.data_size}</h4>
                        <p>${plan.description}</p>
                    </div>
                    <div class="plan-price">GHS ${parseFloat(plan.price).toFixed(2)}</div>
                </label>
            `;
        });
        
        planSelector.innerHTML = html;
    }
    
    // Handle purchase form submission
    handlePurchaseSubmit(e) {
        e.preventDefault();
        
        const form = e.target;
        const formData = new FormData(form);
        
        // Validation
        if (!formData.get('network')) {
            this.showAlert('Please select a network', 'error');
            return;
        }
        
        if (!formData.get('plan_id')) {
            this.showAlert('Please select a plan', 'error');
            return;
        }
        
        if (!formData.get('phone_number')) {
            this.showAlert('Please enter a phone number', 'error');
            return;
        }
        
        if (!formData.get('email')) {
            this.showAlert('Please enter your email', 'error');
            return;
        }
        
        // Show loading state
        const submitBtn = form.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<div class="spinner" style="width: 20px; height: 20px; margin-right: 10px; display: inline-block;"></div> Processing...';
        
        // Submit order
        fetch('api/create_order.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'Complete Purchase';
            
            if (data.success) {
                this.showAlert('Order created! Redirecting to payment...', 'success');
                // Redirect to payment page
                setTimeout(() => {
                    window.location.href = `payment.php?order_id=${data.order_id}`;
                }, 2000);
            } else {
                this.showAlert(data.message || 'Error creating order', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'Complete Purchase';
            this.showAlert('Failed to create order', 'error');
        });
    }
    
    // Load transactions for dashboard
    loadTransactions() {
        const email = document.getElementById('userEmail');
        if (!email) return;
        
        fetch(`api/get_transactions.php?email=${email.value}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    this.renderTransactions(data.transactions);
                } else {
                    this.showAlert('Error loading transactions', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                this.showAlert('Failed to load transactions', 'error');
            });
    }
    
    // Render transactions in table
    renderTransactions(transactions) {
        const tbody = document.querySelector('#transactionsTable tbody');
        if (!tbody) return;
        
        if (transactions.length === 0) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center">No transactions yet</td></tr>';
            return;
        }
        
        let html = '';
        transactions.forEach(transaction => {
            const date = new Date(transaction.created_at).toLocaleDateString();
            const statusClass = `status-${transaction.status}`;
            
            html += `
                <tr>
                    <td>${transaction.order_id}</td>
                    <td>${transaction.network}</td>
                    <td>${transaction.phone_number}</td>
                    <td>GHS ${parseFloat(transaction.amount).toFixed(2)}</td>
                    <td><span class="status-badge ${statusClass}">${transaction.status.charAt(0).toUpperCase() + transaction.status.slice(1)}</span></td>
                    <td>${date}</td>
                </tr>
            `;
        });
        
        tbody.innerHTML = html;
    }
    
    // Show alert messages
    showAlert(message, type = 'info') {
        const alertBox = document.createElement('div');
        alertBox.className = `alert alert-${type}`;
        alertBox.textContent = message;
        
        const container = document.querySelector('main') || document.body;
        container.insertBefore(alertBox, container.firstChild);
        
        // Auto-remove after 5 seconds
        setTimeout(() => {
            alertBox.remove();
        }, 5000);
    }
    
    // Close modal
    closeModal(e) {
        const modal = e.target.closest('.modal');
        if (modal) {
            modal.classList.remove('active');
        }
    }
    
    // Utility for currency formatting
    static formatCurrency(amount) {
        return `GHS ${parseFloat(amount).toFixed(2)}`;
    }
    
    // Validate email
    static validateEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }
    
    // Validate phone number (basic)
    static validatePhoneNumber(phone) {
        const re = /^[\d\s\-\+\(\)]{10,15}$/;
        return re.test(phone);
    }
}

// Initialize app when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    new DataBundlesApp();
});
