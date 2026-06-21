<?php
include "connectdb.php";
session_start();

// Ensure that the user is logged in
if (isset($_SESSION['username'])) {
    $username = $_SESSION['username'];
    $userID = $_SESSION['id']; // Get user ID from session

    // Fetch user details from the database
    $stmt = $conn->prepare("SELECT FName_user,email_user, dutyStation_id, phoneNum_user FROM vehicleuser WHERE user_id = ?");
    $stmt->bind_param('i', $userID);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Fetch the data from the database
        $row = $result->fetch_assoc();
        $name = $row['FName_user'];
        $email = $row['email_user'];
        $dutystation_id = $row['dutyStation_id']; // Now we get the duty station ID
        $phoneNo = $row['phoneNum_user'];
    } else {
        // Handle the case where user data is not found
        echo "<script>alert('User data not found.'); window.location.href='index.php';</script>";
        exit();
    }

    $stmt->close();
} else {
    echo "<script>alert('You need to log in first.'); window.location.href='index.php';</script>";
    exit();
}

if (!isset($_SESSION['id'])) {
    header("Location: ../index.php");
    exit();
}

// Retrieve user ID from session
$user_id = $_SESSION['id'];

// Fetch available vehicles in the same duty station
$vehicleList = [];
$vehicleQuery = "
    SELECT v.vehicle_id, v.vehicle_name 
    FROM vehicle v
    JOIN driver d ON v.driver_id     = d.driverID
    WHERE d.dutystation_id = ?"; // Use the user's duty station ID to filter

$vehicleStmt = $conn->prepare($vehicleQuery);
$vehicleStmt->bind_param('i', $dutystation_id); // Use the duty station ID
$vehicleStmt->execute();
$vehicleResult = $vehicleStmt->get_result();

if ($vehicleResult->num_rows > 0) {
    while ($row = $vehicleResult->fetch_assoc()) {
        $vehicleList[] = $row; // Store available vehicles
    }
} else {
    echo "<script>alert('No vehicles available in your duty station.'); window.location.href='homepageuser.php';</script>";
    exit();
}

$vehicleStmt->close();

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $kegunaan = isset($_POST['kegunaan']) ? $_POST['kegunaan'] : null;
    $tujuan = trim($_POST['tujuan']);
    $penumpang = trim($_POST['penumpang']);
    $tarikhmula = $_POST['tarikhmula'];
    $tarikhakhir = $_POST['tarikhakhir'];
    $tempatmenunggu = trim($_POST['tempatmenunggu']);
    $vehicle = $_POST['vehicle'];

    // Validate required fields
    if (empty($kegunaan) || empty($tujuan) || empty($tarikhmula) || empty($tarikhakhir) || empty($tempatmenunggu) || empty($vehicle)) {
        echo "<script>alert('Please complete all required fields.'); window.history.back();</script>";
        exit();
    }

    // Check if `tarikhmula` is before `tarikhakhir`
    if ($tarikhmula > $tarikhakhir) {
        echo "<script>alert('The start date cannot be after the end date.'); window.history.back();</script>";
        exit();
    }

    // Check if the selected vehicle is available in the same duty station
    $isVehicleInSameStation = false;
    foreach ($vehicleList as $availableVehicle) {
        if ($availableVehicle['vehicle_id'] == $vehicle) {
            $isVehicleInSameStation = true;
            break;
        }
    }

    if (!$isVehicleInSameStation) {
        echo "<script>alert('The selected vehicle is not available in your duty station.'); window.history.back();</script>";
        exit();
    }

    // Prepare SQL statement for inserting the record
    $sql = "INSERT INTO vehicleform (user_id, form_use, form_travelPurpose, form_passeger, form_dateFrom, form_dateUntil, form_waitingPlace, vehicle_id)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    if ($stmt) {
        // Bind parameters
        $stmt->bind_param("issssssi", $user_id, $kegunaan, $tujuan, $penumpang, $tarikhmula, $tarikhakhir, $tempatmenunggu, $vehicle);

        // Execute the query
        if ($stmt->execute()) {
            echo "<script>alert('Pesanan successfully submitted!'); window.location.href='homepageuser.php';</script>";
        } else {
            echo "<script>alert('Error: Could not save the pesanan. Please try again.'); window.history.back();</script>";
        }

        // Close the statement
        $stmt->close();
    } else {
        echo "<script>alert('Error: Failed to prepare the database statement.'); window.history.back();</script>";
    }
}
?>
