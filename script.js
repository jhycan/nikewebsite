// Dark Mode Toggle
function toggleTheme() {
    const currentTheme = document.documentElement.getAttribute('data-theme');
    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
    
    document.documentElement.setAttribute('data-theme', newTheme);
    localStorage.setItem('theme', newTheme);
    
    // Update toggle button icons
    const toggleButtons = document.querySelectorAll('.theme-toggle, .theme-icon');
    toggleButtons.forEach(btn => {
        btn.textContent = newTheme === 'dark' ? '☀️' : '🌙';
    });
    
    const themeText = document.querySelector('.theme-text');
    if(themeText) {
        themeText.textContent = newTheme === 'dark' ? 'Light Mode' : 'Dark Mode';
    }
}

// Load saved theme
document.addEventListener('DOMContentLoaded', function() {
    const savedTheme = localStorage.getItem('theme') || 'light';
    document.documentElement.setAttribute('data-theme', savedTheme);
    
    const toggleButtons = document.querySelectorAll('.theme-toggle, .theme-icon');
    toggleButtons.forEach(btn => {
        btn.textContent = savedTheme === 'dark' ? '☀️' : '🌙';
    });
    
    const themeText = document.querySelector('.theme-text');
    if(themeText) {
        themeText.textContent = savedTheme === 'dark' ? 'Light Mode' : 'Dark Mode';
    }
});

// Profile Tabs
function switchTab(event, tabName) {
    // Hide all tabs
    document.querySelectorAll('.tab-content').forEach(tab => {
        tab.classList.remove('active');
    });
    
    // Remove active class from all buttons
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    
    // Show selected tab
    document.getElementById(tabName).classList.add('active');
    
    // Add active class to clicked button
    event.target.classList.add('active');
}

// Modal Functions
function openModal(type) {
    const modal = document.getElementById(type + 'Modal');
    modal.style.display = 'block';
}

function closeModal(type) {
    const modal = document.getElementById(type + 'Modal');
    modal.style.display = 'none';
}

function switchModal(from, to) {
    closeModal(from);
    openModal(to);
}

// Close modal when clicking outside
window.onclick = function(event) {
    const loginModal = document.getElementById('loginModal');
    const signupModal = document.getElementById('signupModal');
    
    if (event.target == loginModal) {
        loginModal.style.display = 'none';
    }
    if (event.target == signupModal) {
        signupModal.style.display = 'none';
    }
}

// Smooth scrolling for navigation links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        if (this.getAttribute('href') !== '#') {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        }
    });
});

// Add to cart functionality
document.querySelectorAll('.btn-add').forEach(button => {
    button.addEventListener('click', function() {
        const productCard = this.closest('.product-card');
        const productName = productCard.querySelector('h3').textContent;
        
        // Simple alert - can be replaced with actual cart functionality
        alert(productName + ' added to cart!');
        
        // Animation
        this.textContent = 'Added!';
        this.style.background = '#4CAF50';
        
        setTimeout(() => {
            this.textContent = 'Add to Cart';
            this.style.background = '#111';
        }, 2000);
    });
});