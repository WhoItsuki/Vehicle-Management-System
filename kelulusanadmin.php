    <?php
    include 'connectdb.php';
    session_start();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Sanitize the incoming data
        $form_id = isset($_POST['form_id']) ? $_POST['form_id'] : '';
        $status = isset($_POST['kelulusan_admin']) ? $_POST['kelulusan_admin'] : '';

        if ($form_id && $status) {
            // Prepare the SQL update query
            $sql = "UPDATE vehicleform SET kelulusan_admin = ? WHERE form_id = ?";
            
            if ($stmt = $conn->prepare($sql)) {
                $stmt->bind_param("si", $status, $form_id);

                // Execute the query
                if ($stmt->execute()) {
                    echo '<script>alert("Status updated successfully!")</script>';
                } else {
                    echo "Error updating status: " . $conn->error;
                }

                // Close the statement and connection
                $stmt->close();
            } else {
                echo "Error preparing statement: " . $conn->error;
            }
        } else {
            echo "Invalid input data.";
        }    
    }
    if (isset($_SESSION['username'])) {
        $driver_username = $_SESSION['username'];
        $id=$_SESSION['id'];
        $dutystation_id=$_SESSION['dutystation_id'];
    }
    ?>


    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Pelulusan Pesanan</title>
        <link rel="stylesheet" href="style.css">
        <link rel="stylesheet" href="homepage.css">
    </head>
    <style>
        .container {
            margin-bottom: 150px;
            width: 900px;
            margin-left: auto;
            margin-right: auto;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            background-color: white;
            border-radius: 5px;
            font-family:Arial, Helvetica, sans-serif;
            padding: 20px;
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

        .status-select {
            cursor: pointer;
        }
    </style>
    <body>
        <div class="topnav">
            <div class="nav-container">
                <div class="welcome">Selamat datang <?php echo $driver_username;    ?>!</div>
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
            <h1>Pesanan Terkini</h1>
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
                    WHERE vf.kelulusan_admin != 'Lulus'     
                    AND u.dutystation_id = ?";
            
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $dutystation_id);  // Use the duty station from session
            $stmt->execute();
            $result = $stmt->get_result();
            
                        
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr class='data-row' data-form-id='{$row['form_id']}' data-user-id='{$row['user_id']}'>";
                                echo "<td>{$row['form_travelPurpose']}</td>";
                                echo "<td>{$row['vehicle_name']}</td>";
                                echo "<td>{$row['form_timestamp']}</td>";
                                echo "<td>";
                                echo '<form method="POST"  class="status-form">';
                                echo "<input type='hidden' name='form_id' value='{$row['form_id']}'>";
                                echo "<select name='kelulusan_admin' class='status-select'>";
                                echo "<option value='Pending'" . ($row['kelulusan_admin'] == 'Pending' ? ' selected' : '') . ">Pending</option>";
                                echo "<option value='Lulus'" . ($row['kelulusan_admin'] == 'Lulus' ? ' selected' : '') . ">Lulus</option>";
                                echo "<option value='Tolak'" . ($row['ke'] == 'Tolak' ? ' selected' : '') . ">Tolak</option>";
                                echo "</select>";
                                echo "</form>";
                                echo "</td>";
                                echo "</tr>";

                                // Hidden row for details
                                echo "<tr class='details-row'>";
                                echo "<td colspan='4'>Form ID: {$row['form_id']}<br>Nama pemohon: {$row['FName_user']}<br>Username pemohon: {$row['username_user']}<br>Email pemohon: {$row['email_user']}<br>No. telefon pemohon: {$row['phoneNum_user']}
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

                    const statusSelect = row.querySelector('.status-select');
                    const form = row.querySelector('.status-form');
                    
                    statusSelect.addEventListener('change', () => {
                        form.submit(); // Submit the form when the status is changed
                    });
                });
            });
        </script>
    </body>
    </html>
