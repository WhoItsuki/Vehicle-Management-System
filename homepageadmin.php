<?php
include 'connectdb.php';
session_start();

if(isset($_SESSION['username'])){
    $username=$_SESSION['username'];
    $id=$_SESSION['id'];
    $dutystation_id=$_SESSION['dutystation_id'];
}
$query1 = "SELECT mc.category_name,d.dutystation_id, SUM(m.maintenance_amount) AS total
           FROM maintenance m
           JOIN maintenancecategory mc ON m.category_id = mc.category_id
           JOIN vehicle v ON v.vehicle_id = m.vehicle_id
           JOIN driver d ON d.driverID = v.driver_id
           WHERE d.dutystation_id = ? AND YEAR(m.maintenance_timestamp) = ?
           GROUP BY mc.category_name";

$stmt1 = $conn->prepare($query1);

// Ambil tahun semasa secara dinamik
$current_year = date('Y');
$stmt1->bind_param("ii", $dutystation_id, $current_year);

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

// Calculate the total maintenance amount for the current year
$query2 = "SELECT SUM(m.maintenance_amount) AS total_amount,v.vehicle_id,d.dutystation_id
           FROM maintenance m
           JOIN maintenancecategory mc ON m.category_id = mc.category_id
           JOIN vehicle v ON v.vehicle_id = m.vehicle_id
           JOIN driver d ON d.driverID=v.driver_id
           WHERE YEAR(m.maintenance_timestamp) = ? AND d.dutystation_id = ?";
$stmt2 = $conn->prepare($query2);

// Get the current year
$current_year = date('Y');
$stmt2->bind_param("ii", $current_year,$dutystation_id);

$stmt2->execute();
$result2 = $stmt2->get_result();
$total_amount = $result2->fetch_assoc()['total_amount'] ?? 0;
$year = date('Y');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage Admin</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="homepage.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> <!-- Include Chart.js -->
</head>
<style>
    .container-choice {
        margin-top: 20px;
        margin-bottom: 150px;
        height: 400px;
        width: 1000px;
        margin-left: auto;
        margin-right: auto;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        gap: 4px;
        background-color: white;
        border-radius: 10px;
        font-family: Arial, Helvetica, sans-serif;
    }

    a {
        border-radius: 10px;
    }

    .first {
        width: 450px;
        height: 50px;
        background-color: rgb(169, 229, 235);
        text-align: center;
        padding: 15px;
        margin-bottom: 10px;
    }

    .first:hover, .second:hover, .third:hover {
        box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
    }

    .second {
        width: 450px;
        height: 50px;
        background-color: rgb(169, 235, 196);
        text-align: center;
        padding: 15px;
        margin-bottom: 10px;
    }

    .third {
        width: 450px;
        height: 50px;
        background-color: rgb(235, 225, 169);
        text-align: center;
        padding: 15px;
        margin-bottom: 10px;
    }

    p {
        font-size: 20px;
        color: black;
    }

    a:visited, a:link {
        text-decoration: none;
    }

    .statistic {
        width: 1000px;
        height: 400px;
        background-color: white;
        border-radius: 10px;
        margin-left: auto;
        margin-right: auto;
        padding: 10px;
        display: flex;
        
    }

    .maintanace-container {
        width: 40%;
        height: 100%;
        text-align: center;
        justify-content: center;
        padding-top:180px;
    }

    .graph-container {
        width: 60%;
        height: auto;
        align-items: center;
        text-align: center;
        justify-content: center;
        padding: 35px;
        padding-left: 130px;
    }
    
</style>
<body>
    <div class="topnav">
        <div class="nav-container">
            <div class="welcome">Selamat datang <?php echo $username?>!</div>
            <div class="nav">
                <div class="items">
                    <a href="homepageadmin.php">
                        <img src="home.png" style="width:32px;height:32px;">
                    </a>
                    <a href="index.php"  id="logoutButton">
                        <img src="logouticon.png" style="width:32px;height:32px;">
                    </a>
                </div>
            </div>
        </div>
    </div>
    <br><br><br><br>
    <div class="statistic">
        <div class="maintanace-container">
            The total maintanance of <?php echo $current_year;?> is RM<?php echo $total_amount;?>
        </div>
        <div class="graph-container">
            <canvas id="myPieChart"></canvas> <!-- Canvas for the pie chart -->
        </div>
    </div>
    <div class="container-choice">
    <a href="kelulusanadmin.php" class="third">
            <p>Kelulusan Tempahan</p>
        </a>
        <a href="vehiclelistadmin.php" class="first">
            <p>Lihat Penyelenggaraan</p>
        </a>
        <a href="rekodtempahanadmin.php" class="second">
            <p>Rekod Tempahan</p>
        </a>
        <a href="driverlistadmin.php" class="third">
            <p>Profil Pemandu</p>
        </a>
        <a href="profileadmin.php" class="first">
            <p>Profil Pengguna</p>
        </a>

    </div>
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
    <script src="javascript/logoutconfirmation.js"></script>
</body>
</html>
