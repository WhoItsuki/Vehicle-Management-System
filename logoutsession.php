<?php
session_start();  // Start the session

// Destroy all session data
session_unset();  // Clears all session variables
session_destroy();  // Destroys the session

// Optionally, delete the session cookie


// Redirect to the login page or home page
header("Location: index.php");  // Change to your actual login page URL
exit();
?>
