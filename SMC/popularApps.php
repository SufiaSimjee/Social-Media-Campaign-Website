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
          <h1>Secure Online Navigation</h1>
          <p>
          Explore the latest safety techniques to ensure a 
          secure online experience while navigating popular social 
          media platforms. Discover invaluable tips and insights to 
          stay informed and safeguarded in today's digital terrain.
          </p>
        </div>
        <embed
        class="banner__image"
        src="./Assets/img/SocialMediaBanner.png"
        type="image/png"
       >
      </div>
    </section>

    <!-- Social Media Technique -->
    <section class="Customer_SocialMedia" id="Customer_SocialMedia">
    <h2>Social Media Technique</h2>
    <!-- Search Bar -->
    <div class="search-container">
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>#Customer_SocialMedia" method="GET" class="search-form">
        <input type="text" name="search" placeholder="Search techniques..." class="search-input">
       <button type="submit" class="search-button">Search</button>
    </form>
</div>

    <div class="SocialMedia-container">
        <?php
        // Checking if the search query is set
        if (isset($_GET['search'])) {
            // Sanitizing the search query
            $search = mysqli_real_escape_string($conn, $_GET['search']);

            // Constructing the SQL query to search for techniques
            $searchQuery = "SELECT * FROM MediaAppTechnique 
                            WHERE MediaAppName LIKE '%$search%' 
                            OR AboutSocialMedia LIKE '%$search%' 
                            OR PotentialRisks LIKE '%$search%' 
                            OR TechniqueName LIKE '%$search%' 
                            OR AboutTechniques LIKE '%$search%' 
                            OR TechniquesStatus LIKE '%$search%'";

            $result = mysqli_query($conn, $searchQuery);

            // Checking if any results are found
            if (mysqli_num_rows($result) > 0) {
                // Displaying the search results
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<div class='SocialMedia-item'>
                            <div class='SocialMediaView-image'>
                                <img src='./admin/{$row['MediaAppImage_Path']}'>
                            </div>
                            <div class='SocialMediaView-info'>
                                <h3>{$row['MediaAppName']}</h3>
                                <p><strong>About: </strong>{$row['AboutSocialMedia']}</p>
                                <p><strong>Risk: </strong>{$row['PotentialRisks']}</p>
                                <p><strong>Technique Name: </strong>{$row['TechniqueName']}</p>
                                <p><strong>About Technique: </strong>{$row['AboutTechniques']}</p>
                                <p><strong>Status: </strong>{$row['TechniquesStatus']}</p>
                            </div>
                          </div>";
                }
            } else {
                // No results found message
                echo "<p class='No_Result'>No result found.</p>";
            }
        } else {
            // Displaying all techniques if no search query is provided
            $SelectQuery = "SELECT * FROM MediaAppTechnique";
            $ResultQuery = mysqli_query($conn, $SelectQuery);
            if (!$ResultQuery) {
                echo "<script>alert('For some reason cannot display social media technique!Try again later');</script>";
            } else {
                while ($row = $ResultQuery->fetch_assoc()) {
                    echo "<div class='SocialMedia-item'>
                            <div class='SocialMediaView-image'>
                                <img src='./admin/{$row['MediaAppImage_Path']}'>
                            </div>
                            <div class='SocialMediaView-info'>
                                <h3>{$row['MediaAppName']}</h3>
                                <p><strong>About: </strong>{$row['AboutSocialMedia']}</p>
                                <p><strong>Risk: </strong>{$row['PotentialRisks']}</p>
                                <p><strong>Technique Name: </strong>{$row['TechniqueName']}</p>
                                <p><strong>About Technique: </strong>{$row['AboutTechniques']}</p>
                                <p><strong>Status: </strong>{$row['TechniquesStatus']}</p>
                            </div>
                          </div>";
                }
            }
        }
        ?>
    </div>
</section>

    


<?php
   $pageName = "Popular Apps";
  include('Cus_footer.php');
?>
