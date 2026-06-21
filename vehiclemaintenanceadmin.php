    <?php
    // Connect to the database
    include 'connectdb.php';
    session_start();

    // Check if user is logged in
    if (!isset($_SESSION['username'])) {
        echo "User not logged in.";
        exit;
    }

    $driver_username = $_SESSION['username'];
    $id = $_SESSION['id'];

    // Semak jika vehicle_id diterima
    if (!isset($_GET['vehicle_id'])) {
        echo "ID Kenderaan tidak diterima.";
        exit;
    }

    $vehicle_id = $_GET['vehicle_id'];

    // Dapatkan butiran pemandu dan kenderaan berdasarkan vehicle_id
    $query = "SELECT d.FName_driver, v.vehicle_name, v.vehicle_plate
            FROM driver d
            JOIN vehicle v ON v.driver_id = d.driverID
            WHERE v.vehicle_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $vehicle_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $driver = $result->fetch_assoc();


    // Set default month to current month
    $month = $_POST['month'] ?? date('m');  // Gunakan format bulan 2 digit
    $year = $_POST['year'] ?? date('Y');


    // Fetch maintenance amount by category for the selected month
    $query1 = "SELECT mc.category_name, SUM(m.maintenance_amount) AS total
            FROM maintenance m
            JOIN maintenancecategory mc ON m.category_id = mc.category_id
            WHERE m.vehicle_id = ? AND YEAR(m.maintenance_timestamp) = ? AND MONTH(m.maintenance_timestamp) = ?
            GROUP BY mc.category_name";
    $stmt1 = $conn->prepare($query1);
    $stmt1->bind_param("iii", $vehicle_id, $year, $month);
    $stmt1->execute();
    $result1 = $stmt1->get_result();

    $categories = [];
    $totals = [];
    while ($row = $result1->fetch_assoc()) {
        $categories[] = $row['category_name'];
        $totals[] = $row['total'];
    }
    $categories_json = json_encode($categories);
    $totals_json = json_encode($totals);

    // Calculate the total maintenance amount for the selected month
    $query2 = "SELECT SUM(m.maintenance_amount) AS total_amount
            FROM maintenance m
            JOIN maintenancecategory mc ON m.category_id = mc.category_id
            WHERE m.vehicle_id = ? AND YEAR(m.maintenance_timestamp) = ?";
    $stmt2 = $conn->prepare($query2);
    $stmt2->bind_param("ii", $vehicle_id, $year);
    $stmt2->execute();
    $result2 = $stmt2->get_result();
    $total_amount = $result2->fetch_assoc()['total_amount'] ?? 0;

    ?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Maintenance Kenderaan</title>
        <link rel="stylesheet" href="style.css">
        <link rel="stylesheet" href="homepage.css">
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> 
    </head>
    <style>
        
        .container{
            margin-top: 50px;
            margin-bottom: 10px;
            height: 600px;
            width:1000px;
            margin-left: auto;
            margin-right:auto;
            display: flex;
            flex-direction: column;
            padding: 20px;
            align-items: center;
            gap: 4px;
            background-color: white;
            border-radius: 5px;
            font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
            padding:15px;
        }
        .statistic-container{
            display:flex;
            padding:15px;
            width:100%;
            height:60%;
        }
        .vehicle-details{
            width:50%;
            justify-content: center;
            padding-left: 50px;
            text-align: left;
            display: flex;
            flex-direction: column;

        }
        
        .chart-container{
            width:50%;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        .button{
            padding-top:50px;
            padding:50px;
        }
        .update-button{
            display: flex;
            gap:100px;
            color: aliceblue;
            height:40%;
            padding-top:80px;
        }
        
        .button-maintenance,.button-driver,.button-mainhistory{
            padding: 10px;
            background-color: green;
            height: auto;
            width: auto;
            color: white;
            border-radius: 5px;
        }
        a:visited{
            text-decoration: none;
        }
        a:link{
            text-decoration:none;
        }
        .maintenance-container {
            margin-left: auto;
            margin-right:auto;
            margin-top: 10px;
            width: 1000px;
            background-color:rgb(255, 255, 255);
            padding: 30px;
            border-radius: 5px;

        }

        .maintenance-container h3 {
            margin-bottom: 10px;
        }

        .maintenance-container table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .maintenance-container th, .maintenance-container td {
            border: 1px solid #ddd;
            padding: 12px;
        }

        .maintenance-container th {
            background-color: #f2f2f2;
        }

        .maintenance-container tr:hover {
            background-color: #f1f1f1;
        }

        
        
        

    </style>
    <body>
        <div class="topnav">
            <div class="nav-container">
                <div class="welcome">Selamat datang <?php echo $driver_username; ?>!</div>
                <div class="nav">
                    <div class="items">
                        <a href="homepageadmin.php"><img src="home.png" style="width:32px;height:32px;"></a>
                        <a href="index.php" id="logoutButton"><img src="logouticon.png" style="width:32px;height:32px;"></a>
                    </div>
                </div>
            </div>
        </div>

        <br><br><br>

        <div class="container">
            <div class="title">Penyelenggaraan Kenderaan</div>
            <div>
            <form method="post" id="monthForm">
                <label for="monthSelect">Pilih Bulan:</label>
                <select id="monthSelect" name="month" value="<?php echo $month; ?>" onchange="document.getElementById('monthForm').submit();">
                    <option value="1" <?php if ($month == 1) echo 'selected'; ?>>January</option>
                    <option value="2" <?php if ($month == 2) echo 'selected'; ?>>February</option>
                    <option value="3" <?php if ($month == 3) echo 'selected'; ?>>March</option>
                    <option value="4" <?php if ($month == 4) echo 'selected'; ?>>April</option>
                    <option value="5" <?php if ($month == 5) echo 'selected'; ?>>May</option>
                    <option value="6" <?php if ($month == 6) echo 'selected'; ?>>June</option>
                    <option value="7" <?php if ($month == 7) echo 'selected'; ?>>July</option>
                    <option value="8" <?php if ($month == 8) echo 'selected'; ?>>August</option>
                    <option value="9" <?php if ($month == 9) echo 'selected'; ?>>September</option>
                    <option value="10" <?php if ($month == 10) echo 'selected'; ?>>October</option>
                    <option value="11" <?php if ($month == 11) echo 'selected'; ?>>November</option>
                    <option value="12" <?php if ($month == 12) echo 'selected'; ?>>December</option>
                </select>


                <label for="yearSelect">Pilih Tahun:</label>
                <select id="yearSelect" name="year" onchange="document.getElementById('monthForm').submit();">
                    <?php
                        $currentYear = date('Y');
                        for ($year = $currentYear - 5; $year <= $currentYear; $year++) {
                            $selected = ($year == ($_POST['year'] ?? $currentYear)) ? 'selected' : '';
                            echo "<option value=\"$year\" $selected>$year</option>";
                        }
                    ?>
                </select>
            </form>

            </div>

            <div class="statistic-container">
                <div class="vehicle-details">
                    Nama kenderaan: <?php echo $driver['vehicle_name']; ?><br>
                    No. Plat: <?php echo $driver['vehicle_plate']; ?><br>
                    Pemandu: <?php echo $driver['FName_driver']; ?><br>
                    Jumlah penyelenggraan: RM <?php echo $total_amount;?><br>
                </div>
                <div class="chart-container">
                    <canvas id="myPieChart"></canvas>
                </div>
            </div>
        </div>

        <div class="maintenance-container">
            <h1>Rekod Penyelenggaraan</h1><br>
            <table>
                <thead>
                    <tr>
                        <th>Tarikh</th>
                        <th>Kategori</th>
                        <th>Nota</th>
                        <th>Jumlah (RM)</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    // Dapatkan sejarah maintenance berdasarkan driver
                    $queryHistory = "SELECT m.maintenance_timestamp, mc.category_name, m.maintenance_notes, m.maintenance_amount, m.maintenance_id, m.maintenance_receipt, v.vehicle_name
                                    FROM maintenance m
                                    JOIN maintenancecategory mc ON m.category_id = mc.category_id
                                    JOIN vehicle v ON v.vehicle_id = m.vehicle_id
                                    WHERE m.vehicle_id = ?
                                    ORDER BY m.maintenance_timestamp DESC";

                    $stmtHistory = $conn->prepare($queryHistory);
                    $stmtHistory->bind_param("i", $vehicle_id);
                    $stmtHistory->execute();
                    $resultHistory = $stmtHistory->get_result();

                    // Semak jika ada rekod
                    if ($resultHistory->num_rows > 0) {
                        while ($row = $resultHistory->fetch_assoc()) {
                            // Baris utama
                            echo "<tr class='main-row' onclick='toggleDetails(this)'>";
                            echo "<td>" . date('d-m-Y', strtotime($row['maintenance_timestamp'])) . "</td>";
                            echo "<td>" . htmlspecialchars($row['category_name']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['maintenance_notes']) . "</td>";
                            echo "<td>RM " . number_format($row['maintenance_amount'], 2) . "</td>";
                            echo "</tr>";

                            // Baris perincian (tersembunyi secara lalai)
                            echo "<tr class='details-row' style='display: none;'>";
                            echo "<td colspan='4'>";
                            echo "Maintenance ID: {$row['maintenance_id']}<br>Tarikh: {$row['maintenance_timestamp']}<br>Kategori: {$row['category_name']}<br>Maintenance Notes: {$row['maintenance_notes']}<br>";
                            echo "Kenderaan: {$row['vehicle_name']}<br>Receipt: ";

                            if (!empty($row['maintenance_receipt'])) {
                                $imageData = base64_encode($row['maintenance_receipt']);
                                echo "<img src='data:image/jpeg;base64,{$imageData}' alt='Receipt' style='max-width:100px;'>";
                            } else {
                                echo "No image<br>";
                            }

                            echo '<button class="print-button" onclick="printDetails(this)">Print</button>';
                            echo "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4'>Tiada rekod penyelenggaraan.</td></tr>";
                    }
                    ?>

                </tbody>
            </table>
        </div>
        <script>
            function toggleDetails(row) {
                const nextRow = row.nextElementSibling;
                if (nextRow && nextRow.classList.contains('details-row')) {
                    nextRow.style.display = nextRow.style.display === 'none' ? 'table-row' : 'none';
                }
            }

            function printDetails(button) {
                const detailsRow = button.closest('.details-row');
                const printContent = detailsRow.innerHTML;
                const newWindow = window.open('', '_blank');
                newWindow.document.write('<html><body>' + printContent + '</body></html>');
                newWindow.document.close();
                newWindow.print();
            }
        </script>

        <script>
            // Data for the chart
            const categories = <?php echo $categories_json; ?>;
            const totals = <?php echo $totals_json; ?>;

            const ctx = document.getElementById('myPieChart').getContext('2d');
            let myPieChart = new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: categories,
                    datasets: [{
                        data: totals,
                        backgroundColor: [
                            'rgb(255, 99, 132)',
                            'rgb(54, 162, 235)',
                            'rgb(255, 206, 86)',
                            'rgb(75, 192, 192)',
                            'rgb(153, 102, 255)',
                            'rgb(255, 159, 64)'
                        ],
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'top',
                        }
                    }
                }
            });
        </script>
    </body>
    </html>