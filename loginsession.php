<?php
// Include the database connection
include 'connectdb.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get input data from the form
    $role = $_POST['role'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Initialize variables
    $table = "";
    $usernameField = "";
    $passwordField = "";
    $idField = "";
    $redirectPage = "";

    // Determine the table, fields, and redirect page based on the selected role
    if ($role === 'admin') {
        $table = 'admin';
        $usernameField = 'username_admin';
        $passwordField = 'password_admin';
        $idField = 'adminID'; // Assuming the field is id_admin
        $dutyStationField='dutystation_id';
        $redirectPage = 'homepageadmin.php';
    } elseif ($role === 'user') {
        $table = 'vehicleuser';
        $usernameField = 'username_user';
        $passwordField = 'password_user';
        $dutyStationField='dutystation_id';
        $idField = 'user_id'; // Assuming the field is id_user
        $redirectPage = 'homepageuser.php';
    } elseif ($role === 'driver') {
        $table = 'driver';
        $usernameField = 'username_driver';
        $passwordField = 'password_driver';
        $dutyStationField='dutystation_id';
        $idField = 'driverID'; // Assuming the field is id_driver
        $redirectPage = 'homepagedriver.php';
    } else {
        die("Invalid role selected.");
    }

    // Query the database to retrieve the hashed password and user ID
    $stmt = $conn->prepare("SELECT $passwordField, $idField, $dutyStationField FROM $table WHERE $usernameField = ?");
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Fetch the hashed password and user ID
        $row = $result->fetch_assoc();
        $hashedPassword = $row[$passwordField];
        $userID = $row[$idField]; // Fetch the user ID
        $dutyStationId = $row[$dutyStationField];
        // Verify the password
        if (password_verify($password, $hashedPassword)) {
            // Login successful
            session_start();
            $_SESSION['role'] = $role;
            $_SESSION['username'] = $username;
            $_SESSION['id'] = $userID; // Store the user ID in the session
            $_SESSION['dutystation_id'] = $dutyStationId;

            // Redirect to the respective homepage
            header("Location: $redirectPage");
            exit();
        } else {
            // Invalid password
            echo "<script>alert('Invalid username or password.'); window.history.back();</script>";
        }
    } else {
        // Username not found
        echo "<script>alert('Invalid username or password.'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
} else {
    die("Invalid request method.");
}
?>
