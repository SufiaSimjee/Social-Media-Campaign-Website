<?php 
  session_start();
  include('../dbconnection.php');

  // Checking if admin logged in or not
  if(!isset($_SESSION['AdminUserID'])) {
    echo "<script>alert('To access admin dashboard. You have to log in first');</script>";
    echo "<script>window.location.href='../login.php';</script>";
  }
?>

<?php 

   //getting the total social media technique
   $Select_SocialMedia_Query = "SELECT COUNT(*) as MediaTechniqueCount FROM MediaAppTechnique";
   $Result_SocialMedia_Query = mysqli_query($conn, $Select_SocialMedia_Query);

   if ($Result_SocialMedia_Query) {
     $row = mysqli_fetch_assoc($Result_SocialMedia_Query);
     $MediaTechniqueCount = $row['MediaTechniqueCount'];
     mysqli_free_result($Result_SocialMedia_Query);
   }
    else {
      $MediaTechniqueCount = 'N/A';
}

   //getting the total campaign type
    $Select_Type_Query = "SELECT COUNT(*) as TypeCount FROM CampaignType";
    $Result_Type_Query = mysqli_query($conn, $Select_Type_Query);

   if ($Result_Type_Query) {
    $row = mysqli_fetch_assoc($Result_Type_Query);
     $TypeCount = $row['TypeCount'];
     mysqli_free_result($Result_Type_Query);
   }
   else {
     $TypeCount = 'N/A';
  }

  //getting the total campaign type
    $Select_Camp_Query = "SELECT COUNT(*) as CampCount FROM Campaign";
    $Result_Camp_Query = mysqli_query($conn, $Select_Camp_Query);

    if ($Result_Camp_Query) {
      $row = mysqli_fetch_assoc($Result_Camp_Query);
      $CampCount = $row['CampCount'];
      mysqli_free_result($Result_Camp_Query);
    }
  else {
    $CampCount = 'N/A';
  }

  //getting the total subscriber
  $Select_Sub_Query = "SELECT COUNT(*) as SubCount FROM Subscribe";
  $Result_Sub_Query = mysqli_query($conn, $Select_Sub_Query);

 if ($Result_Sub_Query) {
  $row = mysqli_fetch_assoc($Result_Sub_Query);
   $SubCount = $row['SubCount'];
   mysqli_free_result($Result_Sub_Query);
 }
 else {
   $SubCount = 'N/A';
}
   ?>

<?php 
      $PageActive = 'admin';
    include('admin_header.php');
?>
 <section class="admin-content">
    <h1 class="heading-display">Welcome <?php echo $_SESSION['AdminName'] ;?></h1>

    <div class="flex-dashboard">

         <!-- Total Campaign Type -->
         <div class="count-container">
         <h3>Campaign Type</h3>
         <p>
         <?php echo $TypeCount; ?>
         </p>
      </div>

        <!-- Total Campaign -->
       <div class="count-container">
         <h3>Campaign</h3>
         <p>
         <?php echo $CampCount; ?>
         </p>
      </div>

        <!-- Total Social Media Technique -->
        <div class="count-container">
         <h3>Social Media Technique</h3>
         <p>
         <?php echo $MediaTechniqueCount; ?>
         </p>
      </div>

       <!-- Total Subscriber -->
       <div class="count-container">
         <h3>Subscribers</h3>
         <p>
         <?php echo $SubCount; ?>
         </p>
      </div>



    </div>
 </section>
 

<?php 
    include('admin_footer.php');
?>