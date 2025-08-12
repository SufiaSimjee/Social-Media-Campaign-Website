<?php
  session_start();
  include('dbconnection.php');

  //  if(isset($_COOKIE['User'])) {
  //    $cookieName = $_COOKIE['User'];
  //    echo "<script>window.alert('Welcome  $cookieName')</script>";
  //  }
?>

<?php
   include('Cus_header.php');
?>

<div class="Home_container">
  <!-- Html code -->
    <div class="main_content">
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
      <!-- Banner -->
      <section class="Customer_banner">
          <div class="Customer_grid-container">
            <div class="Customer_banner__content">
              <h1>About Us</h1>
              <p>
               Welcome to SMC! We're all about making social media
               safe for teens. Let's create a positive and secure
                digital space together. #OnlineSafety #SMC
              </p>
              <p>Subscribe to our monthly newsletter</p>
              <?php
              // Checking if user is logged in
             if (isset($_SESSION['CustomerUserID'])) {
                echo '<button onclick="subscribe()" class="subBtn">Subscribe</button>';
              } else {
            // Redirecting to login page if user is not logged in
            echo '<button onclick="redirectToLogin()" class="subBtn">Subscribe</button>';
           }
        ?>
            </div>
            <embed
            class="banner__image"
            src="./Assets/img/Home.png"
            type="image/png"
           >
          </div>
        </section>
        <!-- Introducing visitors to the campaign -->
        <section class="Customer_Campaign" id="Customer_Campaign">
        <h2>Social Media Campaign</h2>
        <p class="Camp-Content">
          At SMC, we offer campaigns designed specifically for teenagers,
          to help them navigate social media carefully.
        </p>
        <p class="Camp-Content">
          To view more campaigns like this,
          go to our <strong>Information</strong> page.
        </p>
        <div class="CustomerCamp-container">
        <?php
        $SelectQuery = "SELECT * FROM Campaign";
        $ResultQuery = mysqli_query($conn, $SelectQuery);
        $counter = 0;
        if (!$ResultQuery) {
            echo "<script>alert('For some reason cannot display campaign! Try again later');</script>";
        } else {
            while ($row = $ResultQuery->fetch_assoc()) {
                echo "
                <div class='CustomerCamp-item_Campaign'>
                    <div class='CustomerCampView-image'>
                        <img src='./admin/{$row['CampImage1']}'>
                    </div>
                    <div class='CustomerCampView-info'>
                        <h3>{$row['CampName']}</h3>
                        <p><strong>Aim: </strong>{$row['CampAim']}</p>
                        <p><strong>Vision: </strong>{$row['CampVision']}</p>
                        <a href='details.php?campaign_id={$row['CampaignID']}' class='learn-more-link'>Learn More</a>
                    </div>
                </div>
                ";
                $counter++;
                if ($counter >= 2) {
                    break;
                }
            }
        }
        ?>
        </div>
         </section>
      <!-- Popular Social Media platform and their risk -->
      <section class="Customer_SocialMedia-home" id="Customer_SocialMedia">
      <h2>Danger of Social Media Apps </h2>
      <p class="Social-Content">
        On our <strong>Popular Apps </strong>page,
        you can search for and view popular social media apps and techniques
        for safeguarding against these risks.
      </p>
      <div class="search-container">
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>#Customer_SocialMedia" method="GET" class="search-form">
          <input type="text" name="search" placeholder="Enter Social Media Name" class="search-input">
          <button type="submit" class="search-button">Search</button>
        </form>
      </div>
      <div class="SocialMedia-container">
        <?php
        // Checking if the search query is set
        if (isset($_GET['search'])) {
          // Retrieving the search query
          $search_query = mysqli_real_escape_string($conn, $_GET['search']);
          // Performing the search query
          $search_query = '%' . $search_query . '%';
          $search_query = htmlspecialchars($search_query);
          $search_results = mysqli_query($conn, "SELECT * FROM MediaAppTechnique
          WHERE MediaAppName LIKE '$search_query' OR PotentialRisks
          LIKE '$search_query' GROUP BY MediaAppName");
          // Displaying the search results
          while ($row = mysqli_fetch_assoc($search_results)) {
            echo "
            <div class='SocialMedia-item-home'>
              <div class='SocialMediaView-image'>
                <img src='./admin/{$row['MediaAppImage_Path']}' class='media-image'>
              </div>
              <div class='SocialMediaView-info'>
                <h3>{$row['MediaAppName']}</h3>
                <p><strong>Description:</strong> {$row['AboutSocialMedia']}</p>
                <p><strong>Potential Risk:</strong> {$row['PotentialRisks']}</p>
              </div>
            </div>
            ";
          }
        } else {
          // If no search query, displaying all social media apps
          $SelectQuery = "SELECT * FROM MediaAppTechnique GROUP BY MediaAppName";
          $ResultQuery = mysqli_query($conn, $SelectQuery);
          if (!$ResultQuery) {
            echo "<script>alert('For some reason cannot display data');</script>";
          } else {
            while ($row = $ResultQuery->fetch_assoc()) {
              echo "
              <div class='SocialMedia-item-home'>
                <div class='SocialMediaView-image'>
                  <img src='./admin/{$row['MediaAppImage_Path']}' class='media-image'>
                </div>
                <div class='SocialMediaView-info'>
                  <h3>{$row['MediaAppName']}</h3>
                  <p><strong>Description:</strong> {$row['AboutSocialMedia']}</p>
                  <p><strong>Potential Risk:</strong> {$row['PotentialRisks']}</p>
                </div>
              </div>
              ";
            }
          }
        }
        ?>
      </div>
        </section>
      <!-- How to stay safe online -->
        <section class="Home_Safe-Online">
        <h2>How to Stay Safe Online</h2>
           <div class="Container_home-safe-online">
            <!-- Zip it box -->
             <div class="Container_Safe-Online">
               <div class="Safety_img">
                <img src="./Assets/img/ZipIT.webp" alt="Zip it photo">
               </div>
               <div class="Safety_content">
                  <h3>Zip IT</h3>
                  <p>Keep Your personal stuff such as location
                    private and think about what u say
                    and do online.
                  </p>
               </div>
             </div>
             <!-- Block IT -->
             <div class="Container_Safe-Online">
               <div class="Safety_img">
                <img src="./Assets/img/BlockIT.webp" alt="Block it photo">
               </div>
               <div class="Safety_content">
                  <h3>Block IT</h3>
                  <p>Block people who sends nasty messages
                    and don't open unknown links and
                    attachment.
                   </p>
               </div>
             </div>
             <!-- Flag it -->
             <div class="Container_Safe-Online">
               <div class="Safety_img">
                <img src="./Assets/img/FlagIT.webp" alt="Flag it photo">
               </div>
               <div class="Safety_content">
                  <h3>Flag IT</h3>
                  <p>Flag Up with someone you trust if
                    anything upset you or someone ask to
                    meet you offline.
                   </p>
               </div>
             </div>
           </div>
        </section>
        
        <!-- Youtube section -->
         <section class="Youtube_Section">
          <h2>Watch Video on how to stay safe online for teenagers</h2>
            <!-- video -->
             <div class="Container_Home-Youtube">
             <iframe class="Home_Youtube-video"
             src="https://www.youtube.com/embed/HxySrSbSY7o?si=pBU8o2xzS8A7YP53"
              title="YouTube video player"
               allow="accelerometer; autoplay; clipboard-write;
               encrypted-media; gyroscope;
               picture-in-picture;
               web-share" allowfullscreen>
              </iframe>
             </div>
        </section>
    </div>
  
    <!-- Right side bar content -->
    <div class="sidebar">
      <section>
      <div class="side_content">
          <h3>Understanding Teen Brain and Social Media</h3>
          <p>
            Adolescents navigating the realm of social media encounter a pivotal
            period of cognitive and emotional development. This juncture witnesses
            a delicate interplay between the adolescent brain's plasticity and the
            omnipresence of digital platforms. In this dynamic landscape, teenagers
            are both creators and consumers, shaping and being shaped by the
            digital narrative.
          </p>
         </div>
         </section>
    </div>
</div>


<!-- Javascript Code for newsletter subscription -->
<script>
    function redirectToLogin() {
      window.alert('login first to subscribe');
      window.location.href = 'login.php';
    }

    function subscribe() {
        <?php
        if (isset($_SESSION['CustomerUserID'])) {
            $userID = $_SESSION['CustomerUserID']; 
            $subscribeDate = date('Y-m-d'); 

            // Checking if the user is already subscribed
            $checkQuery = "SELECT * FROM Subscribe WHERE UserID = '$userID'";
            $checkResult = mysqli_query($conn, $checkQuery);

            if (mysqli_num_rows($checkResult) > 0) { 
              echo 'alert("You have already subscribed to our newsletter!");';
            } else {

            $insertQuery = "INSERT INTO Subscribe (UserID, SubscribeDate) VALUES ('$userID', '$subscribeDate')";
            $result = mysqli_query($conn, $insertQuery);

            if ($result) {
                echo 'alert("Thank you for subscribing to our newsletter! Your subscription has been confirmed, and you\'re now part of our community.");';
            } else {
                echo 'alert("An error occurred. Please try again later.");';
            }
        }
      } 
        ?>
    }
</script>


<?php
   $pageName = "Home";
  include('Cus_footer.php');
?>
