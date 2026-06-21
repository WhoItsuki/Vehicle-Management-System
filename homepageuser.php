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
    <title>Homepage Pengguna</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="homepage.css">
</head>
<style>
    
    .container-choice{
        margin-top: 70px;
        margin-bottom: 150px;
        height: 400px;
        width:1000px;
        margin-left: auto;
        margin-right:auto;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        gap: 4px;
        background-color: white;
        border-radius: 10px;
        font-family: Arial, Helvetica, sans-serif;
    }

    a{
        border-radius: 10px;
        
    }

    .first{
        width: 450px;
        height: 50px;
        background-color: rgb(169, 229, 235);
        text-align: center;
        padding: 15px;
        margin-bottom:10px;
       
    }
    .first:hover{
        box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
    }
    .second:hover{
        box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
    }
    .third:hover{
        box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
    }
    .second{
        width: 450px;
        height: 50px;
        background-color: rgb(169, 235, 196);
        text-align: center;
        padding: 15px;
        margin-bottom:10px;
    }

    .third{
        width: 450px;
        height: 50px;
        background-color: rgb(235, 225, 169);
        text-align: center;
        padding: 15px;
        margin-bottom:10px;
    }

    p{
        size:25px;
        color:black;
    }

    a:visited{
        text-decoration: none;
    }
    a:link{
        text-decoration:none;
    }
    
    
    
    

</style>
<body>
    <div class="topnav">
        <div class="nav-container">
            <div class="welcome">Selamat datang <?php echo $username;?>!</div>
            <div class="nav">
                <div class="items">
                    <a href="homepageuser.php">
                        <img src="home.png" style="width:32px;height:32px;">
                    </a>
                    <a href="index.php"  id="logoutButton">
                        <img src="logouticon.png" style="width:32px;height:32px;">
                    </a>
                </div>
            </div>
        </div>
    </div>
        
    </div>
    <br><br><br>
    <div  class="statistic">

    </div>
    <div class="container-choice">
        <a href="form.php" class="first">
            <p>Tempahan Kenderaan</p>
        </a>
        
        <a href="rekodtempahan.php" class="second">
            <p>Rekod Tempahan</p>
        </a>
        <a href="driverlistuser.php" class="third">
            <p>Profil Pemandu</p>
        </a>
        <a href="profileuser.php" class="first">
            <p>Profil Pengguna</p>
        </a>
        
    </div>

    <script src="javascript/logoutconfirmation.js"></script>
    
</body>
</html>