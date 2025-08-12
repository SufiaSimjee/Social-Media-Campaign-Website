<?php
  session_start();
  include('dbconnection.php');

?>

<?php
   include('Cus_header.php');
?>

<!-- Google translate code -->
<div id="google_translate_element"></div>
   <script type="text/javascript">
     function googleTranslateElementInit() {
         new google.translate.TranslateElement({ pageLanguage: 'en' }, 'google_translate_element');
     }
   </script>

   <script type="text/javascript" 
   src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit">
   </script>

   <!-- Html code -->
  <!-- Banner -->
  <section class="Customer_banner">
      <div class="Customer_grid-container">
        <div class="Customer_banner__content">
          <h1>About Our Campaign</h1>
          <p>
            Discover our impactful social media campaigns 
            aimed at safeguarding teenagers online. 
            Delve into their objectives, tactics, and vision, 
            and join us in creating a safer digital environment.
            #OnlineSafety #SMC #SaferEnvironment 
          </p>
        </div>
        <embed
        class="banner__image"
        src="./Assets/img/Information.png"
        type="image/png"
       >
      </div>
    </section>
    
    <!-- Campaign -->
    <section class="Customer_Campaign" id="Customer_Campaign">
        <h2>Social Media Campaign</h2>
        <div class="CustomerCamp-container">
      <?php
      $SelectQuery = "SELECT * FROM Campaign";
      $ResultQuery = mysqli_query($conn, $SelectQuery);
      if (!$ResultQuery) {
          echo "<script>alert('For some reason cannot display campaign!Try again later');</script>";
      } else {
          while ($row = $ResultQuery->fetch_assoc()) {
              echo "  
              <div class='CustomerCamp-item_Campaign'>
                <div class='CustomerCampView-image'>
                  <img src='./admin/{$row['CampImage1']}'>
                    </div>
                   <div class='CustomerCampView-info'>
                      <h3>$row[CampName]</h3>
                      <p ><strong>Aim: </strong>$row[CampAim]</p>
                      <p> <strong>Vision: </strong>$row[CampVision]</p>
                      <a href='details.php?campaign_id={$row['CampaignID']}' class='learn-more-link'>Learn More</a>
                  </div>
              </div>
              ";
          }
      }
      ?>
      </div>
    </section>
   

<?php
   $pageName = "Information";
  include('Cus_footer.php');
?>
