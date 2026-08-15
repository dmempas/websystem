// Function to handle successful login
function handleSuccessfulLogin(username, redirectUrl) {
    // Show welcome message
    alert("Welcome, " + username + "! You have successfully logged in.");
    
    // Redirect to appropriate page based on role
    window.location.href = redirectUrl;
}