<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMC</title>
    <link rel="stylesheet" href="./Assets/css/style.css">
</head>
<body>
    
<header class="Customer_header">
    <nav class="Customer_Navbar">
      <div class="Customer_logo">
        <h2>SMC</h2>
            <button class="hamburger" id="hamburger">
              <span class="line"></span>
              <span class="line"></span>
              <span class="line"></span>
          </button>
      </div>
        <ul class="Customer_Nav-list" id="navList">
            <li><a href="home.php">Home</a></li>
            <li><a href="information.php">Information</a></li>
            <li><a href="popularApps.php">Popular Apps</a></li>
            <li><a href="parentSupport.php">Parents Support</a></li>

            <!-- Drop Down list -->
            <li class="Customer_dropdown">
              <a href="#" class="Customer_dropbtn">
                Livestreaming
                <span class="arrow-up">&#9650;</span>
                <span class="arrow-down">&#9660;</span>
              </a>
                <div class="Customer_dropdown-content">
                   <a href="livestreaming.php">About Livestreaming</a>
                   <a href="livestreaming.php#RiskOfLivestreaming">Risk of Livestreaming</a>
                   <a href="livestreaming.php#SafeLivestreaming">Safety Tips</a>
                </div>
            </li>

            <li><a href="contact.php">Contact</a></li>

            <!-- Drop down list -->
            <li class="Customer_dropdown">
              <a href="#" class="Customer_dropbtn">
                Legislation & Guidance
                <span class="arrow-up">&#9650;</span>
                <span class="arrow-down">&#9660;</span>
              </a>
                <div class="Customer_dropdown-content">
                  <a href="legislation.php">About</a>
                   <a href="legislation.php#legislation">Relevant Legislation</a>
                   <a href="legislation.php#Guidance">Guidance</a>       
                </div>
           </li>
            <!-- <li><a href="login.php">Login</a></li> -->
            <?php
             if(isset($_SESSION['CustomerUserID'])) {
               echo '<li><a href="logout.php" class="UserLog">Logout</a></li>';
             } else {
               echo '<li><a href="login.php" class="UserLog">Login</a></li>';
             }
           ?>
        </ul>
    </nav>
</header>



<!-- Collapse Menu -->
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const navList = document.getElementById('navList');
    const hamburger = document.getElementById('hamburger');

    hamburger.addEventListener('click', function () {
      navList.classList.toggle('show');
    });
  });
</script>
