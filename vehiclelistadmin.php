    <?php
    include 'connectdb.php';
    session_start();

    if (isset($_SESSION['username'])) {
        $username = $_SESSION['username'];
        $id = $_SESSION['id'];
        $dutystation_id = $_SESSION['dutystation_id'];

        
    } else {
        echo "User not logged in.";
        exit;
    }
    ?>


    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Senarai Kenderaan</title>
        <link rel="stylesheet" href="style.css">
        <link rel="stylesheet" href="homepage.css">
    </head>
    <style>
        .container {
            margin-bottom: 150px;
            height: auto;
            width: 1000px;
            margin-left: auto;
            margin-right: auto;
            display: flex;
            flex-direction: column;
            padding: 20px;
            align-items: center;
            gap: 20px;
            background-color: white;
            border-radius: 5px;
            font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 12px;
            text-align: left;
        }
        tr:hover {
            background-color: #f1f1f1;
            cursor: pointer;
        }
    </style>
    <body>
        <div class="topnav">
            <div class="nav-container">
                <div class="welcome">Selamat datang <?php echo $username;?>!</div>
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
        </div>
        <br><br><br><br><br>
        <div class="container">
            <div class="title">
                <h2>Senarai Kenderaan</h2>
            </div>
            
            <table id="vehicleTable">
                <thead>
                    <tr>
                        <th>Nama Kenderaan</th>
                        <th>No Plat</th>
                        
                    </tr>
                </thead>
                <tbody>
                    <!-- Data will be dynamically populated here -->
                    <?php
                        $query = "SELECT
                        v.vehicle_id,
                        v.vehicle_name,
                        v.vehicle_plate
                    FROM vehicle v
                    JOIN driver d ON d.driverID = v.driver_id
                    JOIN dutystation ds ON ds.dutystation_id = d.dutystation_id
                    WHERE ds.dutystation_id = ?";

                    $stmt = $conn->prepare($query);
                    $stmt->bind_param("i", $dutystation_id);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    $vehicles = [];
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr onclick=\"window.location.href='vehiclemaintenanceadmin.php?vehicle_id={$row['vehicle_id']}'\">";
                            echo "<td>{$row['vehicle_name']}</td>";
                            echo "<td>{$row['vehicle_plate']}</td>";
                            echo "</tr>";
                        }       
                    }

                    
                    
                    ?>
                </tbody>
            </table>

            <div class="statistic-container">
                <canvas id="myPieChart"></canvas>
            </div>
        </div>

        <script src="javascript/logoutconfirmation.js"></script>
    </body>
    </html>
