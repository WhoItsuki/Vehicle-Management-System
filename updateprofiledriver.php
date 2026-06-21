    <?php
    include 'connectdb.php';
    session_start();

    // Check if the driver is logged in
    if (!isset($_SESSION['username'])) {
        echo "User not logged in.";
        exit;
    }

    $driver_username = $_SESSION['username'];

    // Fetch existing driver details
    $query = "SELECT driverID, FName_driver, username_driver, email_driver, phoneNum_driver, image_driver, dutystation_id, password_driver 
            FROM driver 
            WHERE username_driver = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $driver_username);
    $stmt->execute();
    $result = $stmt->get_result();
    $driver = $result->fetch_assoc();

    // Fetch vehicle details assigned to the driver
    $query1 = "SELECT vehicle_id, vehicle_name, vehicle_plate, vehicle_type, vehicle_image 
            FROM vehicle 
            WHERE driver_id = ?";
    $stmt1 = $conn->prepare($query1);
    $stmt1->bind_param("i", $driver['driverID']);
    $stmt1->execute();
    $result1 = $stmt1->get_result();
    $vehicle = $result1->fetch_assoc();

    if (!$vehicle) {
        // Vehicle does not exist, set empty default values
        $vehicle = [
            'vehicle_id' => '',
            'vehicle_name' => '',
            'vehicle_plate' => '',
            'vehicle_type' => '',
            'vehicle_image' => ''
        ];
    }


    // Fetch duty stations
    $query2 = "SELECT dutystation_id, dutystation_name FROM dutystation";
    $dutystations = $conn->query($query2);

    // Handle form submission for driver profile update
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_driver'])) {
        $FName_driver = $_POST['FName_driver'];
        $username_driver = $_POST['username_driver'];
        $email_driver = $_POST['email_driver'];
        $phoneNum_driver = $_POST['phoneNum_driver'];
        $dutystation_id = $_POST['dutystation_id'];

        // Handle image upload
        if (!empty($_FILES['image_driver']['name'])) {
            $image = file_get_contents($_FILES['image_driver']['tmp_name']);
            $query = "UPDATE driver SET FName_driver = ?, username_driver = ?, email_driver = ?, phoneNum_driver = ?, image_driver = ?, dutystation_id = ? WHERE username_driver = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("sssssis", $FName_driver, $username_driver, $email_driver, $phoneNum_driver, $image, $dutystation_id, $driver_username);
        } else {
            $query = "UPDATE driver SET FName_driver = ?, username_driver = ?, email_driver = ?, phoneNum_driver = ?, dutystation_id = ? WHERE username_driver = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("ssssss", $FName_driver, $username_driver, $email_driver, $phoneNum_driver, $dutystation_id, $driver_username);
        }

        if ($stmt->execute()) {
            echo "<script>alert('Driver profile updated successfully!'); window.location.href='homepagedriver.php';</script>";
        } else {
            echo "<script>alert('Failed to update driver profile. Please try again.');</script>";
        }
    }

    // Handle password update
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_password'])) {
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];

        // Verify current password
        if (password_verify($current_password, $driver['password_driver'])) {
            if ($new_password === $confirm_password) {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $query = "UPDATE driver SET password_driver = ? WHERE username_driver = ?";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("ss", $hashed_password, $driver_username);
                if ($stmt->execute()) {
                    echo "<script>alert('Password updated successfully!'); window.location.href='homepagedriver.php';</script>";
                } else {
                    echo "<script>alert('Failed to update password. Please try again.');</script>";
                }
            } else {
                echo "<script>alert('New password and confirmation do not match.');</script>";
            }
        } else {
            echo "<script>alert('Current password is incorrect.');</script>";
        }
    }

    // Handle form submission for vehicle update or addition
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_vehicle'])) {
        $vehicle_name = $_POST['vehicle_name'];
        $vehicle_plate = $_POST['vehicle_plate'];
        $vehicle_type = $_POST['vehicle_type'];

        // Handle vehicle image upload
        $vehicle_image = !empty($_FILES['vehicle_image']['name']) ? file_get_contents($_FILES['vehicle_image']['tmp_name']) : null;

        if (empty($vehicle['vehicle_id'])) {
            // Vehicle does not exist, insert a new vehicle
            $query = "INSERT INTO vehicle (vehicle_name, vehicle_plate, vehicle_type, vehicle_image, driver_id) VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("sssbi", $vehicle_name, $vehicle_plate, $vehicle_type, $vehicle_image, $driver['driverID']);
        } else {
            // Vehicle exists, update the vehicle details
            if ($vehicle_image) {
                $query = "UPDATE vehicle SET vehicle_name = ?, vehicle_plate = ?, vehicle_type = ?, vehicle_image = ? WHERE vehicle_id = ?";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("sssbi", $vehicle_name, $vehicle_plate, $vehicle_type, $vehicle_image, $vehicle['vehicle_id']);
            } else {
                $query = "UPDATE vehicle SET vehicle_name = ?, vehicle_plate = ?, vehicle_type = ? WHERE vehicle_id = ?";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("sssi", $vehicle_name, $vehicle_plate, $vehicle_type, $vehicle['vehicle_id']);
            }
        }

        if ($stmt->execute()) {
            echo "<script>alert('Vehicle details updated successfully!'); window.location.href='homepagedriver.php';</script>";
        } else {
            echo "<script>alert('Failed to update vehicle details. Please try again.');</script>";
        }
    }

    ?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Kemaskini Profil Pemandu</title>
        <link rel="stylesheet" href="style.css">
        <link rel="stylesheet" href="homepage.css">
        <style>
            .container {
                margin-top: 50px;
                padding: 20px;
                width: 900px;
                background-color: white;
                border-radius: 5px;
                margin-left:auto;
                margin-right:auto;
            }

            .form-group {
                margin-bottom: 20px;
            }

            .form-group label {
                display: block;
                margin-bottom: 8px;
            }

            .form-group input, .form-group select {
                width: 100%;
                padding: 8px;
                border: 1px solid #ccc;
                border-radius: 5px;
            }

            .form-group img {
                max-width: 200px;
                max-height: 250px;
                margin-bottom: 10px;
            }

            .button {
                background-color: green;
                color: white;
                padding: 10px 20px;
                border: none;
                border-radius: 5px;
                cursor: pointer;
            }

            .button:hover {
                background-color: darkgreen;
            }
        </style>
    </head>
    <body>
        <div class="topnav">
            <div class="nav-container">
                <div class="welcome">Selamat datang <?php echo $driver_username; ?>!</div>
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
        </div><br><br><br><br><br>
        <div class="container">
            <h1>Kemaskini Profil Pemandu</h1>
            <form action="updateprofiledriver.php" method="POST" enctype="multipart/form-data">
                <h2>Profil Pemandu</h2>
                <div class="form-group">
                    <label for="FName_driver">Nama Penuh</label>
                    <input type="text" name="FName_driver" value="<?= htmlspecialchars($driver['FName_driver']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="username_driver">Nama Pengguna</label>
                    <input type="text" name="username_driver" value="<?= htmlspecialchars($driver['username_driver']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="email_driver">Email</label>
                    <input type="email" name="email_driver" value="<?= htmlspecialchars($driver['email_driver']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="phoneNum_driver">No. Telefon</label>
                    <input type="text" name="phoneNum_driver" value="<?= htmlspecialchars($driver['phoneNum_driver']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="dutystation_id">Stesen Tugasan</label>
                    <select name="dutystation_id" required>
                        <?php
                        if ($dutystations->num_rows > 0) {
                            while ($row = $dutystations->fetch_assoc()) {
                                $selected = ($driver['dutystation_id'] == $row['id']) ? 'selected' : '';
                                echo "<option value='" . $row['dutystation_id'] . "' $selected>" . htmlspecialchars($row['dutystation_name']) . "</option>";
                            }
                        } else {
                            echo "<option value=''>No duty stations available</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="image_driver">Gambar Profil</label>
                    <?php
                    if (!empty($driver['image_driver'])) {
                        echo '<img src="data:image/jpeg;base64,' . base64_encode($driver['image_driver']) . '" alt="Driver Image">';
                    }
                    ?>
                    <input type="file" name="image_driver" accept="image/*">
                </div>
                <button type="submit" name="update_driver" class="button">Kemaskini Profil Pemandu</button>
            </form>

            <br><br>

            <h2>Kemaskini Kata Laluan</h2>
            <form action="updateprofiledriver.php" method="POST">
                <div class="form-group">
                    <label for="current_password">Kata Laluan Semasa</label>
                    <input type="password" name="current_password" required>
                </div>
                <div class="form-group">
                    <label for="new_password">Kata Laluan Baru</label>
                    <input type="password" name="new_password" required>
                </div>
                <div class="form-group">
                    <label for="confirm_password">Sahkan Kata Laluan Baru</label>
                    <input type="password" name="confirm_password" required>
                </div>
                <button type="submit" name="update_password" class="button">Kemaskini Kata Laluan</button>
            </form>

            <br><br>

            <h2>Kemaskini Maklumat Kenderaan</h2>
            <form action="updateprofiledriver.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="vehicle_name">Nama Kenderaan</label>
                <input type="text" name="vehicle_name" value="<?= htmlspecialchars($vehicle['vehicle_name'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label for="vehicle_plate">Nombor Plat</label>
                <input type="text" name="vehicle_plate" value="<?= htmlspecialchars($vehicle['vehicle_plate'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label for="vehicle_type">Jenis Kenderaan</label>
                <input type="text" name="vehicle_type" value="<?= htmlspecialchars($vehicle['vehicle_type'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label for="vehicle_image">Gambar Kenderaan</label>
                <?php
                if (!empty($vehicle['vehicle_image'])) {
                    echo '<img src="data:image/jpeg;base64,' . base64_encode($vehicle['vehicle_image']) . '" alt="Vehicle Image">';
                }
                ?>
        <input type="file" name="vehicle_image" accept="image/*">
    </div>

                <button type="submit" name="update_vehicle" class="button">Kemaskini Maklumat Kenderaan</button>
            </form>
        </div>
    </body>
    </html>
