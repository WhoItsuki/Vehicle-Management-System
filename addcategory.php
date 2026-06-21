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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['add_category'])) {
        // Ambil input dari borang
        $category = trim($_POST['category']);

        // Semak jika input tidak kosong
        if (!empty($category)) {
            // Semak jika kategori sudah wujud untuk pengguna yang sama
            $checkQuery = "SELECT * FROM maintenancecategory WHERE category_name = ? AND driver_id = ?";
            $stmt = $conn->prepare($checkQuery);
            $stmt->bind_param("si", $category, $driver_id);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                echo "<script>alert('Kategori sudah wujud');</script>";
            } else {
                // Masukkan kategori ke dalam pangkalan data
                $insertQuery = "INSERT INTO maintenancecategory (category_name, driver_id) VALUES (?, ?)";
                $stmt = $conn->prepare($insertQuery);
                $stmt->bind_param("si", $category, $driver_id);

                if ($stmt->execute()) {
                    echo "<p>Kategori berjaya ditambah!</p>";
                } else {
                    echo "<p>Ralat: Tidak dapat menambah kategori.</p>";
                }
            }
        } else {
            echo "<p>Sila masukkan nama kategori.</p>";
        }
    }

    // Fungsi Delete Kategori
    if (isset($_POST['delete_category'])) {
        $category_id = $_POST['category_id'];

        $deleteQuery = "DELETE FROM maintenancecategory WHERE category_id = ? AND driver_id = ?";
        $stmt = $conn->prepare($deleteQuery);
        $stmt->bind_param("ii", $category_id, $driver_id);

        if ($stmt->execute()) {
            echo "<p>Kategori berjaya dipadam!</p>";
        } else {
            echo "<p>Ralat: Tidak dapat memadam kategori.</p>";
        }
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
            padding: 30px;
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
        ul {
            list-style-type: none;
            padding: 0;
        }

        ul li {
            margin-bottom: 10px;
        }

        button {
            margin-left: 10px;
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
    <h1>Tambah kategori</h1><br>
    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label>Tambah kategori:</label>
            <input type="text" name="category" placeholder="Minyak etc.">
        </div>                     
        <button type="submit" name="add_category" class="button">Tambah kategori</button>
    </form><br><br><br>

    <h2>Senarai Kategori</h2><br>
    <ul>
        <?php
        // Papar kategori yang wujud
        $query = "SELECT * FROM maintenancecategory WHERE driver_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $driver_id);
        $stmt->execute();
        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            echo "<li>" . htmlspecialchars($row['category_name']) . " 
                <form method='POST' style='display:inline;'>
                    <input type='hidden' name='category_id' value='" . $row['category_id'] . "'>
                    <button type='submit' name='delete_category' class='button' style='background-color:red;'>Padam</button>
                </form>
            </li>";
        }
        ?>
    </ul>
</div>

</body>
</html>
