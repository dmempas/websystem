// Common JavaScript functions for subcategory pages

// Function to handle "Buy Now" button click
function proceedToOrder() {
    const quantity = document.getElementById('quantity').value;
    const productName = document.querySelector('h2').textContent;
    
    // Redirect to order page with product info
    window.location.href = `order.php?product=${encodeURIComponent(productName)}&quantity=${quantity}`;
}

// Function to validate quantity input
function validateQuantity(input) {
    // Ensure quantity is at least 1
    if (input.value < 1) {
        input.value = 1;
    }
}

// Add event listeners when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // Add quantity validation to all quantity inputs
    const quantityInputs = document.querySelectorAll('input[type="number"]');
    quantityInputs.forEach(input => {
        input.addEventListener('change', function() {
            validateQuantity(this);
        });
    });
});