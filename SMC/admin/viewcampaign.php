<?php 
  session_start();
  include('../dbconnection.php');

  // Checking if admin logged in or not
  if(!isset($_SESSION['AdminUserID'])) {
    echo "<script>alert('To access admin pages. You have to log in first');</script>";
    echo "<script>window.location.href='../login.php';</script>";
  }

?>

<?php 
    $PageActive = 'campaign';
    include('admin_header.php');
?>

<?php 
  //Delete code
  if (isset($_GET['Delid'])) {
    $id = $_GET['Delid'];

    $SelectImagePathQuery = "SELECT CampImage1, CampImage2, CampImage3, CampImage4 FROM Campaign WHERE CampaignID = $id";
    $ImagePathResult = mysqli_query($conn, $SelectImagePathQuery);
    
    // Deleting image from image path
    if ($ImagePathResult) {
        $imagePathsRow = mysqli_fetch_assoc($ImagePathResult);

        foreach ($imagePathsRow as $imagePath) {
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
    }

    $DeleteCampaignSQL = "DELETE FROM Campaign WHERE CampaignID = $id";
    $ResultQuery = mysqli_query($conn, $DeleteCampaignSQL);

    if (!$ResultQuery) {
        echo "<script>alert('Error');</script>";
    } else {
        echo "<script>window.location.href='viewcampaign.php';</script>";
        exit();
    }
}

?>

<h1 class="heading-display ">View Campaign</h1>

<!-- View Code -->
<div class="AdminView-container">
    <?php
    $SelectQuery = "SELECT Campaign.*, CampaignType.CampaignTypeName 
                    FROM Campaign
                    LEFT JOIN CampaignType ON Campaign.CampaignTypeID = CampaignType.CampaignTypeID;
                   ";

    $ResultQuery = mysqli_query($conn, $SelectQuery);

    if (!$ResultQuery) {
        echo "<script>alert('For some reason cannot display data');</script>";
    } else {
        while ($row = $ResultQuery->fetch_assoc()) {
            echo "
            <div class='AdminView-item_Campaign' data-campaign-id='{$row['CampaignID']}'>
                <div class='AdminView-image_Campaign'>";
                
            for ($i = 1; $i <= 4; $i++) {
                echo "
                    <div class='slide'>
                        <img src='{$row['CampImage' . $i]}' alt='Image {$i}' class='media-image'>
                    </div>";
            }

            echo "
                    <a class='prev' onclick='prevSlide({$row['CampaignID']})'>&#10094;</a>
                    <a class='next' onclick='nextSlide({$row['CampaignID']})'>&#10095;</a>
                </div>
               
                <div class='AdminView-info'>
                    <p><strong>Name:</strong>  {$row['CampName']}</p>
                    <p><strong>Campaign Type:</strong> {$row['CampaignTypeName']}</p>
                    <p><strong>Description:</strong>  {$row['CampDescription']}</p>
                    <p><strong>Start Date:</strong>  {$row['CampStartDate']}</p>
                    <p><strong>End Date:</strong> {$row['CampEndDate']}</p>
                    <p><strong>Status:</strong>{$row['CampStatus']}</p>
                    <p><strong>Fees: £</strong>{$row['CampFees']}</p>    
                    <p><strong>Aim:</strong> {$row['CampAim']}</p>
                    <p><strong>Vision:</strong> {$row['CampVision']}</p>
                    <a href='#popup-window' class='Admin_CampLoc_link'>Location</a>
                    <div id='popup-window' class='popup-window'>
                    <a href='#' class='close'>&times;</a>
                    <h2>Location</h2>
                    <iframe src='{$row['CampLocation']}' class='Admin_map'
                     allowfullscreen loading='lazy'></iframe>
                  </div>
                   
                  </div>
                <div class='AdminView-actions'>
                    <a href='editcampaign.php?id={$row['CampaignID']}' class='edit-btn'>Edit</a>
                    <a href='viewcampaign.php?Delid={$row['CampaignID']}' class='delete-btn' onclick='return confirm(\"Are you sure you want to delete this item?\");'>Delete</a>
                </div>
            </div>
            ";
        }
    }
    ?>
</div>



<!-- Javascript code for slideshow -->
 <script>
    const slideIndices = {};

    function showSlides(slideIndex, campaignId) {
       let i;
       const slides = document.querySelectorAll(`.AdminView-item_Campaign[data-campaign-id="${campaignId}"] .slide`);

       if (slideIndex > slides.length) {
         slideIndex = 1;
        }

        if (slideIndex < 1) {
          slideIndex = slides.length;
        }

        for (i = 0; i < slides.length; i++) {
          slides[i].style.display = "none";
        }

      slides[slideIndex - 1].style.display = "block";
      slideIndices[campaignId] = slideIndex;
    }

    function plusSlide(n, campaignId) {
      const currentIndex = slideIndices[campaignId] || 1;
      showSlides(currentIndex + n, campaignId);
     }

    function prevSlide(campaignId) {
       plusSlide(-1, campaignId);
      }

    function nextSlide(campaignId) {
       plusSlide(1, campaignId);
    }

    // Initializing slideshows dynamically
    const campaigns = document.querySelectorAll('.AdminView-item_Campaign');
    campaigns.forEach((campaign) => {
       const campaignId = campaign.getAttribute('data-campaign-id');
       slideIndices[campaignId] = 1; // Initialize slideIndex for each campaign
       showSlides(slideIndices[campaignId], campaignId); // Assuming campaign IDs are unique
    });

 </script>




<?php 
    include('admin_footer.php');
?>


