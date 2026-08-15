document.addEventListener('DOMContentLoaded', function() {
    // Add hover effects for product images
    const productImages = document.querySelectorAll('.image-container img');
    
    productImages.forEach(img => {
        img.addEventListener('mouseover', function() {
            this.style.boxShadow = '0px 8px 15px rgba(0, 0, 0, 0.4)';
        });
        
        img.addEventListener('mouseout', function() {
            this.style.boxShadow = '0px 4px 6px rgba(0, 0, 0, 0.3)';
        });
    });
    
    // Add smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            
            const targetId = this.getAttribute('href');
            if (targetId !== '#') {
                document.querySelector(targetId).scrollIntoView({
                    behavior: 'smooth'
                });
            }
        });
    });
    
    // Add animation for header
    const header = document.querySelector('.header');
    if (header) {
        header.style.opacity = '0';
        header.style.transition = 'opacity 0.5s ease-in-out';
        
        setTimeout(() => {
            header.style.opacity = '1';
        }, 200);
    }
});