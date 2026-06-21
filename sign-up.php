

    <!DOCTYPE html>
    <html lang="en">
    <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Sign Up with Google</title>
      <link rel="stylesheet" href="login.css">
      <script src="https://accounts.google.com/gsi/client" async defer></script>
      <style>
        /* Basic styles for the page */
        

        button:hover {
          background-color: #45a049;
        }

        /* Styles for role selection */
        .role-selection {
          display: flex;
          justify-content: space-around;
          margin: 20px 0;
          padding: 10px 0;
          background-color: #f9f9f9;
        }

        .role-selection label {
          font-size: 16px;
          display: flex;
          align-items: center;
        }

        .role-selection input[type="radio"] {
          margin-right: 8px;
          accent-color: #4CAF50;
        }

        .role-selection label:hover {
          cursor: pointer;
          text-decoration: underline;
        }

        /* Google Sign-In Button */
        .g_id_signin {
          margin-top: 20px;
        }

        /* Link to Login Page */
        p {
          margin-top: 20px;
        }

        p a {
          color: #4CAF50;
          text-decoration: none;
        }

        p a:hover {
          text-decoration: underline;
        }

        /* Multi-select styling */
        select[multiple] {
          height: 150px;
        }
        .container{
            margin-top:150px;
        }

      </style>
    </head>
    <body>
      <div class="container">
        <div class="form-box">
          <h2>Daftar sebagai pengguna baru</h2>
          <!-- Sign Up Form -->
          <form method="POST" action="signupsession.php">
            <input name="name" id="name" type="text" placeholder="Full Name" required>
            <input name="email" id="email" type="email" placeholder="Email Address" required>
            <input name="username" id="username" type="text" placeholder="Username" required>
            <input name="password" id="password" type="password" placeholder="Password" required>
            <input name="confirm-password" id="confirm-password" type="password" placeholder="Confirm Password" required>
            
            <!-- Phone Number -->
            <input name="phone" id="phone" type="tel" placeholder="Phone Number" required>

            <!-- Duty Station (Multi-Select) -->
            <label for="duty-station">Select Duty Station(s):</label><br><br>
            <select name="duty_station" id="duty-station" required>
              <?php include 'signupsession.php'; ?>
            </select>

            <!-- Role Selection -->
            <div class="role-selection">
              <label>
                <input type="radio" name="role" value="user" checked> User
              </label>
              <label>
                <input type="radio" name="role" value="admin"> Admin
              </label>
              <label>
                <input type="radio" name="role" value="driver"> Driver
              </label>
            </div>

            <button type="submit">Daftar</button>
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
              data-text="signup_with"
              data-size="large">
          </div>

          <!-- Link to the Login Page -->
          <p>Sudah ada akaun? <a href="index.php">Log In</a></p>
        </div>
      </div>

      
    </body>
    </html>
