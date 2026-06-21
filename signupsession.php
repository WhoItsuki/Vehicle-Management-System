<?php
// Database connection
include 'connectdb.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $phone = $_POST['phone'];
    $role = $_POST['role'];
    $dutyStation = $_POST['duty_station']; // This should now be the selected dutystation_id

    // Hash the password for security
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    // Validate the selected duty station
    $sql = "SELECT dutystation_id FROM dutystation WHERE dutystation_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $dutyStation);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 0) {
        echo "<script>
                alert('Invalid duty station selected.');
                window.history.back();
              </script>";
        exit();
    }
    $stmt->close();

    // Check and insert based on role
    if ($role === 'user') {
        $sql = "SELECT user_id FROM vehicleuser WHERE username_user = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            echo "<script>
                    alert('Username is already taken in the user table. Please choose a different one.');
                    window.history.back();
                  </script>";
        } else {
            $sql = "INSERT INTO vehicleuser (FName_user, email_user, username_user, password_user, phoneNum_user, dutystation_id)
                    VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssssi", $name, $email, $username, $hashedPassword, $phone, $dutyStation);

            if ($stmt->execute()) {
                header("Location: index.php");
                exit();
            } else {
                echo "Error: " . $stmt->error;
            }
        }
        $stmt->close();
    } elseif ($role === 'admin') {
        $sql = "SELECT adminID FROM admin WHERE username_admin = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            echo "<script>
                    alert('Username is already taken in the admin table. Please choose a different one.');
                    window.history.back();
                  </script>";
        } else {
            $sql = "INSERT INTO admin (FName_admin, email_admin, username_admin, password_admin, phoneNum_admin, dutystation_id)
                    VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssssi", $name, $email, $username, $hashedPassword, $phone, $dutyStation);

            if ($stmt->execute()) {
                header("Location: index.php");
                exit();
            } else {
                echo "Error: " . $stmt->error;
            }
        }
        $stmt->close();
    } elseif ($role === 'driver') {
        $sql = "SELECT driverID FROM driver WHERE username_driver = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            echo "<script>
                    alert('Username is already taken in the driver table. Please choose a different one.');
                    window.history.back();
                  </script>";
        } else {
            $sql = "INSERT INTO driver (FName_driver, email_driver, username_driver, password_driver, phoneNum_driver, dutystation_id)
                    VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssssi", $name, $email, $username, $hashedPassword, $phone, $dutyStation);

            if ($stmt->execute()) {
                header("Location: index.php");
                exit();
            } else {
                echo "Error: " . $stmt->error;
            }
        }
        $stmt->close();
    } else {
        echo "<script>
                alert('Invalid role selected.');
                window.history.back();
              </script>";
    }
}

// Generate dropdown options for duty stations
$sql = "SELECT dutystation_id, dutystation_name FROM dutystation";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<option value='" . $row['dutystation_id'] . "'>" . htmlspecialchars($row['dutystation_name']) . "</option>";
    }
} else {
    echo "<option value=''>No Duty Stations Available</option>";
}

$conn->close();
?>
