/**
 * Handles the "Buy Now" button click by redirecting to the order page
 * with the product information as query parameters
 */
function proceedToOrder() {
    const quantity = parseInt(document.getElementById("quantity").value) || 1;
    
    // Get product details from the page
    const productName = document.querySelector("h2").innerText;
    const priceText = document.querySelector("p strong:contains('Price')").parent().text();
    const price = parseFloat(priceText.match(/₱(\d+\.\d+)/)[1]);
    
    // Get product image
    const productImage = document.querySelector(".content img").src;
    
    // Calculate total
    const total = quantity * price;
    
    // Redirect to order page with query parameters
    window.location.href = `../order.php?product=${encodeURIComponent(productName)}&quantity=${quantity}&price=${price}&total=${total}&image=${encodeURIComponent(productImage)}`;
}

// Improved version with error handling
function safelyProceedToOrder() {
    try {
        const quantity = parseInt(document.getElementById("quantity").value) || 1;
        if (quantity <= 0) {
            alert("Please enter a valid quantity");
            return;
        }
        
        // Get product details from the page
        const productName = document.querySelector(".content h2").innerText;
        
        // Extract price using a more reliable method
        const priceElement = document.querySelector("p:contains('Price')");
        const priceText = priceElement ? priceElement.innerText : "";
        const priceMatch = priceText.match(/₱(\d+(?:\.\d+)?)/);
        
        if (!priceMatch) {
            console.error("Could not extract price from:", priceText);
            alert("Error processing order. Please try again.");
            return;
        }
        
        const price = parseFloat(priceMatch[1]);
        
        // Get product image
        const productImageElement = document.querySelector(".content img");
        const productImage = productImageElement ? productImageElement.src : "";
        
        // Calculate total
        const total = quantity * price;
        
        // Redirect to order page with query parameters
        window.location.href = `../order.php?product=${encodeURIComponent(productName)}&quantity=${quantity}&price=${price}&total=${total}&image=${encodeURIComponent(productImage)}`;
    } catch (error) {
        console.error("Error processing order:", error);
        alert("An error occurred while processing your order. Please try again.");
    }
}