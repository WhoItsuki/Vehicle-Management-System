<?php
include 'connectdb.php';
session_start();

// Fetch driver profile based on session username
if (isset($_SESSION['username'])) {
    $username = $_SESSION['username'];
    $id = $_SESSION['id'];
    
    // Query to fetch driver details along with duty station name using JOIN
    $query = "SELECT
                u.username_user,
                u.email_user,
                u.phoneNum_user,
                u.FName_user,
                u.user_image,
                ds.dutystation_name
              FROM vehicleuser u
              JOIN dutystation ds ON ds.dutystation_id = u.dutystation_id
              WHERE user_id = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    
} else {
    echo "User not logged in.";
    exit;
}

// Set default profile image if none is provided
$profile_image = !empty($user['user_image']) ? $user['user_image'] : "image/defaultpp.jpg";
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
            <div class="welcome">Selamat datang <?php echo $username;?>!</div>
            <div class="nav">
                <div class="items">
                    <a href="homepageuser.php">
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
            <h1>Profil Pengguna</h1>
        </div>
        <div class="profile-info">
            <div class="profile-image">
                <?php
                if (!empty($user['user_image'])) {
                    $imageData = base64_encode($user['user_image']);
                    echo '<img src="data:image/jpeg;base64,' . $imageData . '" alt="Driver Image">';
                } else {
                    echo '<img src="image/defaultpp.jpg" alt="Default Profile Image">';
                }
                ?>
            </div>
            <div class="profile-details">
                Nama penuh: <?= htmlspecialchars($user['FName_user']) ?><br>
                Username: <?= htmlspecialchars($user['username_user']) ?><br>
                Email: <?= htmlspecialchars($user['email_user']) ?><br>
                No. Telefon: <?= htmlspecialchars($user['phoneNum_user']) ?><br>
                Stesen bertugas: <?= htmlspecialchars($user['dutystation_name']) ?><br> <!-- Display dutystation_name -->
                
            </div>
        </div>
        <div class="buttons">
            <a href="updateprofileuser.php" class="button">Kemaskini Profil</a>
        </div>
    </div>

    <script src="javascript/logoutconfirmation.js"></script>
</body>
</html>
