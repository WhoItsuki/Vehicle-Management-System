    <?php
    include 'connectdb.php';
    session_start();

    if(isset($_SESSION['username'])){
        $username=$_SESSION['username'];
        $id=$_SESSION['id'];
    }



    ?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Homepage</title>
        <link rel="stylesheet" href="style.css">
        <link rel="stylesheet" href="homepage.css">
    </head>
    <style>
        
        .container{
            margin-top: 50px;
            margin-bottom: 150px;
            height: 500px;
            width:900px;
            margin-left: auto;
            margin-right:auto;
            display: flex;
            flex-direction: column;
            padding:20px;
            align-items: center;
            gap: 4px;
            background-color: white;
            border-radius: 5px;
            font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
        }
        table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }

        .details-row {
            display: none;
            background-color: #f9f9f9;
        }

        .details-row td {
            padding: 10px;
            font-style: italic;
        }

        
        
        

    </style>
    <body>
        <div class="topnav">
            <div class="nav-container">
                <div class="welcome">Selamat datang <?php echo $username;?>!</div>
                <div class="nav">
                    <div class="items">
                        <a href="homepageuser.php">
                            <img class="exit&home" src="home.png" style="width:32px;height:32px;">
                        </a>
                        <a href="index.php"  id="logoutButton">
                            <img class="exit&home" src="logouticon.png" style="width:32px;height:32px;">
                        </a>
                    </div>
                </div>
            </div>
        </div>
            
        </div>
        <br><br><br>

        <div class="container">
            <h1>Sejarah Pesanan</h1>
            <table id="vehicleTable">
                <thead>
                    <tr>
                        <th>Tujuan Perjalanan</th>
                        <th>Kenderaan</th>
                        <th>Timestamp</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $sql = "SELECT 
                        vf.form_id, 
                        vf.user_id, 
                        vf.form_travelPurpose, 
                        vf.form_timestamp, 
                        vf.form_dateFrom,
                        vf.form_dateUntil,
                        vf.form_status, 
                        vf.form_waitingPlace,
                        vf.kelulusan_admin,
                        vf.vehicle_id,
                        u.username_user,
                        u.FName_user,
                        u.phoneNum_user,
                        u.email_user,
                        v.vehicle_id,
                        v.vehicle_name 
                    FROM vehicleform vf
                    JOIN vehicleuser u ON vf.user_id = u.user_id
                    JOIN vehicle v ON vf.vehicle_id = v.vehicle_id
                    WHERE vf.kelulusan_admin = 'Lulus'     
                    AND vf.user_id = ?
                    ORDER BY vf.form_timestamp DESC";
            
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $id);  // Use the duty station from session
            $stmt->execute();
            $result = $stmt->get_result();
            
                        
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr class='data-row' data-form-id='{$row['form_id']}' data-user-id='{$row['user_id']}'>";
                                echo "<td>{$row['form_travelPurpose']}</td>";
                                echo "<td>{$row['vehicle_name']}</td>";
                                echo "<td>{$row['form_timestamp']}</td>";
                                echo "<td>{$row['kelulusan_admin']}</td>";
                                echo "</tr>";

                                // Hidden row for details
                                echo "<tr class='details-row'>";
                                echo "<td colspan='4'>Form ID: {$row['form_id']}<br>Tarikh borang: {$row['form_timestamp']}<br>Nama pemohon: {$row['FName_user']}<br>Username pemohon: {$row['username_user']}<br>Email pemohon: {$row['email_user']}<br>No. telefon pemohon: {$row['phoneNum_user']}
                                <br>Tarikh mula: {$row['form_dateFrom']}<br>Sehingga: {$row['form_dateUntil']}<br>Tempat menunggu: {$row['form_waitingPlace']}  <br>";
                                echo '<button class="print-button" onclick="printDetails(this)">Print</button></td>';
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4'>No records found</td></tr>";
                        }
                        
                        
                    ?>
                </tbody>
            </table>
        </div>
        <script>
        function printDetails(button) {
            const details = button.parentElement.innerHTML;
            const printableWindow = window.open('', '_blank');
            printableWindow.document.write('<html><head><title>Print Order Details</title></head><body>');
            printableWindow.document.write('<h2>Order Details</h2>');
            printableWindow.document.write(details);
            printableWindow.document.write('</body></html>');
            printableWindow.document.close();
            printableWindow.print();
        }
        </script>


        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const dataRows = document.querySelectorAll('.data-row');

                dataRows.forEach(row => {
                    row.addEventListener('click', () => {
                        const detailsRow = row.nextElementSibling;

                        if (detailsRow.classList.contains('details-row')) {
                            detailsRow.style.display = detailsRow.style.display === 'table-row' ? 'none' : 'table-row';
                        }
                    });
                });
            });
        </script>

        <script src="javascript/logoutconfirmation.js"></script>
    </body>
</html>