<?php
// Start of PHP Section
include 'connectdb.php';
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login with Google</title>
  <link rel="stylesheet" href="login.css">
  <script src="https://accounts.google.com/gsi/client" async defer></script>
</head>
<style> 
  .form {
    margin-bottom: 20px;
  }
  select {
    width: 100%;
    padding: 10px;
    margin-top: 10px;
    margin-bottom: 20px;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
  }
</style>
<body>
  <div class="container">
    <div class="form-box">
      <h2>Log Masuk</h2>
      <!-- Manual Login Form -->
      <form action="loginsession.php" class="form" method="post">

      <!-- Role Selection -->
      <select name="role" id="role" required>
          <option value="">Pilih peranan</option>
          <option name="user" value="user">Pengguna</option>
          <option name="admin" value="admin">Admin</option>
          <option name="driver" value="driver">Pemandu</option>
        </select>

        <input name="username" id="username" type="text" placeholder="Username" required>
        <input name="password" id="password" type="password" placeholder="Password" required>

        <button type="submit">Log Masuk</button>
      </form>
      
      <!-- Google Sign-In Button -->
      <div id="g_id_onload"
          data-client_id="781014574910-nbtcajlsupgene1ucmh0am4umi160u13.apps.googleusercontent.com"
          data-callback="handleCredentialResponse">
      </div>
      <div class="g_id_signin"
          data-type="standard"
          data-shape="rectangular"
          data-theme="outline"
          data-text="signin_with"
          data-size="large">
      </div>

      <!-- Link to the Sign Up Page -->
      <p>Tiada akaun ? <a href="sign-up.php">Daftar baru</a></p>
    </div>
  </div>


</body>
</html>
