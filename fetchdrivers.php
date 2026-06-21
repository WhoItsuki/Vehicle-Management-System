<?php
include 'connectdb.php';
session_start();

// Check if session variable is set
if (!isset($_SESSION['dutystation_id'])) {
    echo json_encode(["message" => "Session not set"]);
    exit;
}

$dutystation_id = $_SESSION['dutystation_id'];

// Query to fetch drivers and their assigned vehicles
$sql = "SELECT 
            d.driverID, 
            d.FName_driver, 
            d.username_driver, 
            d.email_driver, 
            d.phoneNum_driver, 
            v.vehicle_name,
            v.vehicle_plate
        FROM 
            driver d
        JOIN 
            vehicle v
        ON 
            v.driver_id = d.driverID
        WHERE d.dutystation_id = ?";

// Prepare the SQL statement
$stmt = $conn->prepare($sql);

if ($stmt) {
    // Bind the parameter
    $stmt->bind_param("s", $dutystation_id);
    
    // Execute the query
    $stmt->execute();
    
    // Get the result
    $result = $stmt->get_result();
    
    $drivers = [];

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $drivers[] = $row;
        }
    } else {
        $drivers = ["message" => "No drivers found"];
    }

    // Close the statement
    $stmt->close();
} else {
    $drivers = ["message" => "Query preparation failed"];
}

// Close the connection
$conn->close();

// Return data as JSON
header('Content-Type: application/json');
echo json_encode($drivers);
?>
