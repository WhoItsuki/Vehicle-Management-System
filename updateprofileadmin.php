<?php
include 'connectdb.php';
session_start();

// Check if the driver is logged in
if (!isset($_SESSION['username'])) {
    echo "User not logged in.";
    exit;
}

$username = $_SESSION['username'];

// Fetch existing driver details
$query = "SELECT *
          FROM admin
          WHERE username_admin = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$admin = $result->fetch_assoc();

// Fetch duty stations
$query2 = "SELECT dutystation_id, dutystation_name FROM dutystation";
$dutystations = $conn->query($query2);

// Handle form submission for driver profile update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_admin'])) {
    $FName = $_POST['FName'];
    $username = $_POST['username'];
    $email= $_POST['email'];
    $phoneNum = $_POST['phoneNum'];
    $dutystation_id = $_POST['dutystation_id'];

    // Handle image upload
    if (!empty($_FILES['image_driver']['name'])) {
        $image = file_get_contents($_FILES['image_driver']['tmp_name']);
        $query = "UPDATE admin SET FName_admin = ?, username_admin = ?, email_admin = ?, phoneNum_admin = ?, admin_image = ?, dutystation_id = ? WHERE username_admin = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ssbssis", $FName, $username, $email, $phoneNum, $image, $dutystation_id, $username);
    } else {
        $query = "UPDATE admin SET FName_admin = ?, username_admin = ?, email_admin = ?, phoneNum_admin = ?, dutystation_id = ? WHERE username_admin = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ssssss", $FName, $username, $email, $phoneNum, $dutystation_id, $username);
    }

    if ($stmt->execute()) {
        echo "<script>alert('Profile updated successfully!'); window.location.href='homepageadmin.php';</script>";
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
    if (password_verify($current_password, $user['password_user'])) {
        if ($new_password === $confirm_password) {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $query = "UPDATE admin SET password_admin = ? WHERE username_admin = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("ss", $hashed_password, $username);
            if ($stmt->execute()) {
                echo "<script>alert('Password updated successfully!'); window.location.href='homepageadmin.php';</script>";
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
            <div class="welcome">Selamat datang <?php echo $username; ?>!</div>
            <div class="nav">
                <div class="items">
                    <a href="homepageadmin.php">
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
        <h1>Kemaskini Profil Pengguna</h1>
        <form method="POST" enctype="multipart/form-data">
            <h2>Profil Pengguna</h2>
            <div class="form-group">
                <label for="FName_driver">Nama Penuh</label>
                <input type="text" name="FName" value="<?= htmlspecialchars($admin['FName_admin']) ?>" required>
            </div>
            <div class="form-group">
                <label for="username_driver">Nama Pengguna</label>
                <input type="text" name="username" value="<?= htmlspecialchars($admin['username_admin']) ?>" required>
            </div>
            <div class="form-group">
                <label for="email_driver">Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($admin['email_admin']) ?>" required>
            </div>
            <div class="form-group">
                <label for="phoneNum_driver">No. Telefon</label>
                <input type="text" name="phoneNum" value="<?= htmlspecialchars($admin['phoneNum_admin']) ?>" required>
            </div>
            <div class="form-group">
                <label for="dutystation_id">Stesen Tugasan</label>
                <select name="dutystation_id" required>
                    <?php
                    if ($dutystations->num_rows > 0) {
                        while ($row = $dutystations->fetch_assoc()) {
                            $selected = ($admin['dutystation_id'] == $row['id']) ? 'selected' : '';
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
                if (!empty($admin['admin_image'])) {
                    echo '<img src="data:image/jpeg;base64,' . base64_encode($admin['admin_image']) . '" alt="Driver Image">';
                }
                ?>
                <input type="file" name="image_driver" accept="image/*">
            </div>
            <button type="submit" name="update_admin" class="button">Kemaskini Profil</button>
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

    </div>
</body>
</html>
