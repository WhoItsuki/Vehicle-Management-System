<?php
include 'connectdb.php';
session_start();

// Fetch driver profile based on session username
if (isset($_SESSION['username'])) {
    $driver_username = $_SESSION['username'];
    
    // Query to fetch driver details along with duty station name using JOIN
    $query = "SELECT driver.driverID, driver.FName_driver, driver.username_driver, driver.email_driver, 
                     driver.phoneNum_driver, driver.image_driver, driver.dutystation_id, 
                     dutystation.dutystation_name
              FROM driver
              LEFT JOIN dutystation ON driver.dutystation_id = dutystation.dutystation_id
              WHERE driver.username_driver = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $driver_username);
    $stmt->execute();
    $result = $stmt->get_result();
    $driver = $result->fetch_assoc();
    
    // Fetch vehicle details
    $query1 = "SELECT vehicle_name, vehicle_plate, vehicle_type, vehicle_image
               FROM vehicle
               WHERE driver_id = ?";
    $stmt1 = $conn->prepare($query1);
    $stmt1->bind_param("i", $driver['driverID']);
    $stmt1->execute();
    $result1 = $stmt1->get_result();
    $vehicle = $result1->fetch_assoc();

    // Set default values if no vehicle found
    if (!$vehicle) {
        $vehicle = [
            'vehicle_name' => 'Belum didaftar',
            'vehicle_plate' => 'Belum didaftar',
            'vehicle_type' => 'Belum didaftar',
        ];
    }
} else {
    echo "User not logged in.";
    exit;
}

// Set default profile image if none is provided
$profile_image = !empty($driver['image_driver']) ? $driver['image_driver'] : "image/defaultpp.jpg";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Pemandu</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="homepage.css">
    <style>
        body {
            font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
        }

        .container {
            margin-top: 50px;
            margin-bottom: 150px;
            height: auto;
            width: 900px;
            margin-left: auto;
            margin-right: auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            background-color: white;
            border-radius: 5px;
            padding: 30px;
            text-align: left;
        }

        .profile-info {
            padding-top: 40px;
            display: flex;
            width: 100%;
            align-items: center;
            justify-content: center;
        }

        .profile-image img {
            width: 200px;
            height: 250px;
            border-radius: 5px;
            object-fit: cover;
        }

        .profile-image {
            width: 50%;
            margin-left: 70px;
        }

        .profile-details {
            width: 50%;
            line-height: 1.8;
        }

        .buttons {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
            gap: 40px;
        }

        .buttons .button {
            background-color: green;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
        }

        .buttons .button:hover {
            background-color: darkgreen;
        }
    </style>
</head>
<body>
    <div class="topnav">
        <div class="nav-container">
            <div class="welcome">Selamat datang <?php echo $driver_username;?>!</div>
            <div class="nav">
                <div class="items">
                    <a href="homepagedriver.php">
                        <img src="home.png" style="width:32px;height:32px;">
                    </a>
                    <a href="index.php" id="logoutButton">
                        <img src="logouticon.png" style="width:32px;height:32px;">
                    </a>
                </div>
            </div>
        </div>
    </div>
    <br><br><br>

    <div class="container">
        <div class="title">
            <h1>Profil Pemandu</h1>
        </div>
        <div class="profile-info">
            <div class="profile-image">
                <?php
                if (!empty($driver['image_driver'])) {
                    $imageData = base64_encode($driver['image_driver']);
                    echo '<img src="data:image/jpeg;base64,' . $imageData . '" alt="Driver Image">';
                } else {
                    echo '<img src="image/defaultpp.jpg" alt="Default Profile Image">';
                }
                ?>
            </div>
            <div class="profile-details">
                Nama penuh: <?= htmlspecialchars($driver['FName_driver']) ?><br>
                Username: <?= htmlspecialchars($driver['username_driver']) ?><br>
                Email: <?= htmlspecialchars($driver['email_driver']) ?><br>
                No. telefon: <?= htmlspecialchars($driver['phoneNum_driver']) ?><br>
                Stesen bertugas: <?= htmlspecialchars($driver['dutystation_name']) ?><br> <!-- Display dutystation_name -->
                Jenis kenderaan: <?= htmlspecialchars($vehicle['vehicle_type']) ?><br>
                Nama kenderaan: <?= htmlspecialchars($vehicle['vehicle_name']) ?><br>
                No. Plat: <?= htmlspecialchars($vehicle['vehicle_plate']) ?><br>
            </div>
        </div>
        <div class="buttons">
            <a href="updateprofiledriver.php" class="button">Kemaskini Profil</a>
        </div>
    </div>

    <script src="javascript/logoutconfirmation.js"></script>
</body>
</html>
