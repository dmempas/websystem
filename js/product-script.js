// JavaScript for product page
document.addEventListener('DOMContentLoaded', function() {
    // Add any JavaScript functionality needed for the product page here
    
    // Example: Add hover effects for product images
    const productImages = document.querySelectorAll('.carousel img');
    
    productImages.forEach(img => {
        img.addEventListener('mouseover', function() {
            this.style.boxShadow = '0px 8px 15px rgba(0, 0, 0, 0.3)';
        });
        
        img.addEventListener('mouseout', function() {
            this.style.boxShadow = '0px 4px 6px rgba(0, 0, 0, 0.1)';
        });
    });
});