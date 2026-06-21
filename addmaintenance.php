<?php
include 'connectdb.php';
session_start();

// Check if the driver is logged in
if (!isset($_SESSION['username'])) {
    echo "User not logged in.";
    exit;
}

$driver_username = $_SESSION['username'];
$driver_id = $_SESSION['id'];

// Semak jika borang dihantar
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $vehicle_id = $_POST['vehicle_id'];
    $category_id = $_POST['category_id'];
    $jumlah = $_POST['jumlah'];
    $nota = $_POST['nota'];

    if (isset($_FILES['image_receipt']) && $_FILES['image_receipt']['error'] == UPLOAD_ERR_OK) {
        $image = file_get_contents($_FILES['image_receipt']['tmp_name']);
    } else {
        echo "<script>alert('Sila muat naik gambar resit!'); window.history.back();</script>";
        exit;
    }

    // Masukkan rekod ke dalam pangkalan data
    $query = "INSERT INTO maintenance (vehicle_id, category_id, maintenance_amount, maintenance_notes, maintenance_receipt) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("iisss", $vehicle_id, $category_id, $jumlah, $nota, $image);

    if ($stmt->execute()) {
        echo "<script>alert('Maintenance berjaya ditambah!'); window.location.href='homepagedriver.php';</script>";
    } else {
        echo "<p>Ralat: Tidak dapat menambah rekod maintenance.</p>";
    }
}

// Dapatkan maklumat kenderaan yang ditugaskan kepada pemandu
$query = "SELECT vehicle_id, vehicle_name FROM vehicle WHERE driver_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $driver_id);
$stmt->execute();
$result = $stmt->get_result();
$vehicle = $result->fetch_assoc();

if (!$vehicle) {
    echo "Tiada kenderaan yang ditetapkan.";
    exit;
}
?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah maintenance</title>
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

        .form-group input {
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
            <div class="welcome">Selamat datang <?php echo $driver_username;     ?>!</div>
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
        <form method="POST" enctype="multipart/form-data">
            <!-- Kenderaan -->
            <div class="form-group">
                <label>Kenderaan:</label>
                <input type="text" value="<?php echo htmlspecialchars($vehicle['vehicle_name']); ?>" readonly>
                <input type="hidden" name="vehicle_id" value="<?php echo $vehicle['vehicle_id']; ?>">
            </div>

            <!-- Kategori -->
            <div class="form-group">
                <label>Pilih Kategori:</label>
                <select name="category_id" required>
                    <?php
                    // Dapatkan senarai kategori dari pangkalan data
                    $query = "SELECT category_id, category_name FROM maintenancecategory WHERE driver_id = ?";
                    $stmt = $conn->prepare($query);
                    $stmt->bind_param("i", $driver_id);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    while ($row = $result->fetch_assoc()) {
                        echo "<option value='" . $row['category_id'] . "'>" . htmlspecialchars($row['category_name']) . "</option>";
                    }
                    ?>
                </select>
                <a href="addcategory.php">
                    Tambah/buang kategori
                </a>
            </div>

            <!-- Jumlah -->
            <div class="form-group">
                <label>Jumlah (RM):</label>
                <input type="number" name="jumlah" step="0.01" required>
            </div>

            <!-- Nota -->
            <div class="form-group">
                <label>Nota:</label>
                <input type="text" name="nota" required>
            </div>

            <!-- Gambar Resit -->
            <div class="form-group">
                <label for="image_driver">Gambar Resit:</label>
                <input type="file" name="image_receipt" accept="image/*">
            </div>

            <!-- Butang Hantar -->
            <button type="submit" class="button">Tambah Penyelenggaraan</button>
        </form>


    </div>
</html>
