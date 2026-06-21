<?php
include 'connectdb.php';
session_start();
if(isset($_SESSION['username'])){
    $username = $_SESSION['username'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Drivers List</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="homepage.css">
    <style>
        .container {
            margin-top: 50px;
            margin-bottom: 150px;
            width: 90%;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            align-items: center;
            gap: 10px;
            background-color: white;
            border-radius: 5px;
            font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 0 auto;
            box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.2);
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th, td {
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #f4f4f4;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f1f1f1;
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
        <h2>List Pemandu</h2>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Phone Number</th>
                    <th>Kenderaan</th>
                </tr>
            </thead>
            <tbody id="driversTableBody">
                <!-- Rows will be dynamically loaded here -->
            </tbody>
        </table>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const tableBody = document.getElementById("driversTableBody");

            // Fetch data from the backend
            fetch("fetchdrivers.php")
                .then((response) => {
                    if (!response.ok) {
                        throw new Error("Network response was not ok");
                    }
                    return response.json();
                })
                .then((drivers) => {
                    if (drivers.length === 0) {
                        tableBody.innerHTML = `
                            <tr>
                                <td colspan="5" style="text-align: center;">No drivers found.</td>
                            </tr>
                        `;
                    } else {
                        drivers.forEach((driver) => {
                            const row = document.createElement("tr");

                            row.innerHTML = `
                                <td>${driver.FName_driver}</td>
                                <td>${driver.username_driver}</td>
                                <td>${driver.email_driver}</td>
                                <td>${driver.phoneNum_driver}</td>
                                <td>${driver.vehicle_name}</td>
                            `;
                            tableBody.appendChild(row);
                        });
                    }
                })
                .catch((error) => {
                    console.error("There was an error fetching the drivers:", error);
                    tableBody.innerHTML = `
                        <tr>
                            <td colspan="5" style="text-align: center; color: red;">Error fetching drivers.</td>
                        </tr>
                    `;
                });
        });
    </script>
</body>
</html>
