<?php
  session_start();
  include('dbconnection.php');

  if(isset($_GET['campaign_id'])) {
    $campaign_id = $_GET['campaign_id'];

    $SelectQuery = "SELECT Campaign.*, CampaignType.CampaignTypeName 
                    FROM Campaign
                    LEFT JOIN CampaignType ON Campaign.CampaignTypeID = CampaignType.CampaignTypeID
                    WHERE Campaign.CampaignID = $campaign_id";
    $ResultQuery = mysqli_query($conn, $SelectQuery);

    if (!$ResultQuery) {
      echo "<script>alert('Failed to fetch campaign details! Try again later');</script>";
     } else {
     $row = mysqli_fetch_assoc($ResultQuery);
}
  } else {
     echo "<script>window.alert('First select the campaign to view its detail')</script>";
     echo "<script>window.location.href='information.php#Customer_Campaign';</script>";
  }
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
<!-- Campaign Details -->
 <section class="campaign_details">
    <h2><?php echo $row['CampName']; ?> Campaign Details</h2>

    <div class="slideshow-container">
    <div class="campaign-images">
        <img class="slide" src="./admin/<?php echo $row['CampImage1']; ?>" alt="Campaign Image1">
        <img class="slide" src="./admin/<?php echo $row['CampImage2']; ?>" alt="Campaign Image2">
        <img class="slide" src="./admin/<?php echo $row['CampImage3']; ?>" alt="Campaign Image3">
        <img class="slide" src="./admin/<?php echo $row['CampImage4']; ?>" alt="Campaign Image4">
    </div> 
   </div>
        <div class="campaign-description">
            <h3>Description</h3>
            <p><?php echo $row['CampDescription']; ?></p>
        </div>
        <div class="campaign-info">
            <h3>Details</h3>
            <p><strong>Start Date:</strong> <?php echo $row['CampStartDate']; ?></p>
            <p><strong>End Date:</strong> <?php echo $row['CampEndDate']; ?></p>
            <p><strong>Status:</strong> <?php echo $row['CampStatus']; ?></p>
            <p><strong>Fees:</strong> $<?php echo $row['CampFees']; ?></p>
        </div>
        <div class="campaign-location">
        <h3>Location</h3>
            <iframe src="<?php echo $row['CampLocation']; ?>"  
            class="map"
            allowfullscreen="" loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade">
          </iframe>
        </div>

      <!-- Participate button -->
      <div class="participation-button_Container">
       <a href="participate.php?campaign_id=<?php echo $row['CampaignID']; ?>"
        class="participate_btn">Participate</a>
    </div>
    </section>

<!-- Javascript code for slideshow -->
<script>
    let slideIndex = 0;
    showSlides();

    function showSlides() {
        let slides = document.getElementsByClassName("slide");
        for (let i = 0; i < slides.length; i++) {
            slides[i].style.display = "none";
        }
        slideIndex++;
        if (slideIndex > slides.length) { slideIndex = 1 }
        slides[slideIndex - 1].style.display = "block";
        setTimeout(showSlides, 2000); 
    }
</script>

<?php
   $pageName = "Information";
  include('Cus_footer.php');
?>
