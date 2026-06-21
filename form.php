<?php
include 'connectdb.php';
include 'addpesanan.php';

if (isset($_SESSION['username'])) {
    $username = $_SESSION['username'];
    $id = $_SESSION['id'];

    // Get the user's duty station ID
    $userDutyStationSql = "SELECT dutystation_id FROM vehicleuser WHERE user_id = '$id'"; 
    $userDutyStationResult = $conn->query($userDutyStationSql);
    
    if ($userDutyStationResult->num_rows > 0) {
        $userDutyStation = $userDutyStationResult->fetch_assoc()['dutystation_id'];
    }
}

$vehicleList = [];
// Fetch vehicles available in the user's duty station
$sql = "
    SELECT v.vehicle_id, v.vehicle_name 
    FROM vehicle v
    JOIN driver d ON v.driver_id = d.driverID
    WHERE d.dutystation_id = '$userDutyStation'
";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $vehicleList[] = $row; // Store each vehicle in an array
    }
} else {
    echo "<script>alert('No vehicles available for your duty station.');</script>";
}

// Fetch all duty stations
$dutyStationList = [];
$dutyStationSql = "SELECT dutystation_id, dutystation_name FROM dutystation"; 
$dutyStationResult = $conn->query($dutyStationSql);

if ($dutyStationResult->num_rows > 0) {
    while ($row = $dutyStationResult->fetch_assoc()) {
        $dutyStationList[] = $row; // Store each duty station in an array
    }
} else {
    echo "<script>alert('No duty stations available.');</script>";
}

// Fetch the duty station name based on dutystation_id
$dutyStationName = '';
$dutyStationQuery = "SELECT dutystation_name FROM dutystation WHERE dutystation_id = ?";
$dutyStationStmt = $conn->prepare($dutyStationQuery);
$dutyStationStmt->bind_param('i', $dutystation_id);
$dutyStationStmt->execute();
$dutyStationResult = $dutyStationStmt->get_result();

if ($dutyStationResult->num_rows > 0) {
    $row = $dutyStationResult->fetch_assoc();
    $dutyStationName = $row['dutystation_name'];
} else {
    echo "<script>alert('Duty station not found.'); window.location.href='homepageuser.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Kenderaan</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            padding: 20px;
        }

        .form-container {
            width: 800px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            padding: 50px;
            margin-top: 50px;
        }

        .title {
            text-align: center;
            font-size: 24px;
            font-weight: bold;
        }

        .form-content {
            display: none;
        }

        .form-content.active {
            display: block;
        }

        .user-details {
            margin: 20px;
        }

        .user-details label {
            display: block;
            margin-bottom: 10px;
        }

        .user-details input,
        .user-details select {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 5px;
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

        .kegunaan {
            display: flex;
        }
    </style>
</head>
<body>
    <div class="topnav">
        <div class="nav-container">
            <div class="welcome">Pesan Kenderaan</div>
            <div class="nav">
                <div class="items">
                    <a href="homepageuser.php">
                        <img src="home.png" style="width:32px;height:32px;">
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="form-container">
            <!-- Step 1: Maklumat Peribadi -->
            <div id="tab1" class="form-content active">
                <h2 class="title">Maklumat Peribadi</h2>
                <form action="addpesanan.php" method="POST">
                    <div class="user-details">
                        <label for="name">Name:</label>
                        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>" required readonly>
                        <label for="position">Email:</label>
                        <input type="text" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required readonly>
                        <label for="dutystation">Duty station:</label>
                        <input type="text" id="dutystation" name="dutystation" value="<?php echo htmlspecialchars($dutyStationName); ?>" required readonly>
                        <label for="phoneNo">Phone No.:</label>
                        <input type="text" id="phoneNo" name="phoneNo" value="<?php echo htmlspecialchars($phoneNo); ?>" readonly>
                    </div>
                    <div class="buttons">
                        <a class="button" onclick="showTab('tab2')">Next</a>
                    </div>
                </form>
            </div>

            <!-- Step 2: Maklumat Pesanan -->
            <div id="tab2" class="form-content">
                <h2 class="title">Maklumat Tempahan</h2>
                <form action="addpesanan.php" method="POST">
                    <div class="user-details">
                        <div class="kegunaan">
                            <label>Kegunaan:</label>
                            <input type="radio" id="rasmi" name="kegunaan" value="rasmi">
                            <label for="rasmi">Rasmi</label>
                            <input type="radio" id="tidakrasmi" name="kegunaan" value="tidak-rasmi">
                            <label for="tidakrasmi">Tidak Rasmi</label>
                        </div>

                        <label for="tujuan">Tujuan perjalanan:</label>
                        <input type="text" id="tujuan" name="tujuan" required>

                        <label for="penumpang">Nama penumpang (jika ada):</label>
                        <input type="text" id="penumpang" name="penumpang">

                        <label for="tarikhmula">Tarikh:</label>
                        <label for="tarikhmula">Dari:</label>
                        <input type="date" id="tarikhmula" name="tarikhmula" required>

                        <label for="tarikhakhir">Hingga:</label>
                        <input type="date" id="tarikhakhir" name="tarikhakhir" required>

                        <label for="tempatmenunggu">Tempat menunggu:</label>
                        <input type="text" id="tempatmenunggu" name="tempatmenunggu" required>

                        <!-- Duty Station Dropdown -->
                        

                        <!-- Vehicle Dropdown (only available if vehicle is in the user's duty station) -->
                        <label for="vehicle">Pilih kenderaan:</label>
                        <select id="vehicle" name="vehicle" required>
                            <?php foreach ($vehicleList as $vehicle): ?>
                                <option value="<?php echo htmlspecialchars($vehicle['vehicle_id']); ?>">
                                    <?php echo htmlspecialchars($vehicle['vehicle_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="buttons">
                        <a class="button" onclick="showTab('tab1')">Back</a>
                        <button type="submit" class="button">Confirm</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function showTab(tabId) {
            const tabs = document.querySelectorAll('.form-content');
            tabs.forEach(tab => tab.classList.remove('active'));
            document.getElementById(tabId).classList.add('active');
        }
    </script>
</body>
</html>
