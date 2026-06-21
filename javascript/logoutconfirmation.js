document.getElementById('logoutButton').addEventListener('click', function() {
    // Show confirmation dialog
    const userConfirmed = window.confirm("Are you sure you want to log out?");
    
    if (userConfirmed) {
        window.location.href = 'logoutsession.php';    
        alert("You have logged out.");
        // Add your logout functionality here (e.g., redirecting to login page or clearing sessionStorage).
        // Example:
        // window.location.href = 'login.html'; // Redirect to login page
    } else {
        alert("Logout canceled.");
    }
});
