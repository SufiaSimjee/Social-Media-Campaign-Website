<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SMC</title>
  <link rel="stylesheet" href="../Assets/css/style.css">
</head>
<body>
  
  <!-- admin navigation bar -->
  <div class="flex-container">
   <header class="admin_header">
   <nav class="admin_sideNavigation-bar">
     <h2>SMC</h2>
        <ul class="admin-navlist">
          <li><a href="admin.php"  <?php echo ($PageActive === 'admin') ? ' class="active"' : ''; ?>>
          Dashboard</a></li>

          <li><a href="subscribe.php"  <?php echo ($PageActive === 'subscribe') ? ' class="active"' : ''; ?>>
           Subscriber
          </a></li>

          <button class="dropdown-btn ">
            Campaign Type <span>&#5169;</span>
          </button>
          <div class="dropdown-container">
            <a href="addcampaignType.php">Add</a>
            <a href="viewcampaignType.php">View</a>
          </div>

          <button class="dropdown-btn ">
            Campaign <span>&#5169;</span>
          </button>
          <div class="dropdown-container">
            <a href="addcampaign.php">Add</a>
            <a href="viewcampaign.php">View</a>
          </div>

          <button class="dropdown-btn ">
            Media Technique <span>&#5169;</span>
          </button>
          <div class="dropdown-container">
            <a href="addmedia.php">Add</a>
            <a href="viewmedia.php">View</a>
          </div>
  
          <li><a href="../logout.php">Log Out</a></li>
        </ul>
      </nav>
      </header>

      <!-- Right Side Content -->
      <section class="flex-content"> 


     <!-- Dropdown Content using js-->
      <script>
        var dropdown = document.getElementsByClassName("dropdown-btn");
        var i;
         for (i = 0; i < dropdown.length; i++) {
         dropdown[i].addEventListener("click", function() {
        var dropdownContent = this.nextElementSibling;
        var arrowSpan = this.querySelector('span');
        if (dropdownContent.style.display === "block") {
          dropdownContent.style.display = "none";
          arrowSpan.innerHTML = "&#5169;";
        } else {
          dropdownContent.style.display = "block";  
          arrowSpan.innerHTML = "&#5167;";
       }
      });
    }

  </script>