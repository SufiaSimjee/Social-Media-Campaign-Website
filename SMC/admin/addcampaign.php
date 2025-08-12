<?php 
  session_start();
  include('../dbconnection.php');

  // Checking if admin logged in or not
  if(!isset($_SESSION['AdminUserID'])) {
    echo "<script>alert('To access admin pages. You have to log in first');</script>";
    echo "<script>window.location.href='../login.php';</script>";
  }
?>

<!-- Admin Header -->
<?php 
    $PageActive = 'campaign';
    include('admin_header.php');
?>

<!-- Insert code -->
<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST")  {

      //sanitizing and getting the value
      $campName = mysqli_real_escape_string($conn, $_POST['CampName']); 
      $campDes = mysqli_real_escape_string($conn, $_POST['CampDescription']); 
      $campStart =$_POST['CampStartDate']; 
      $campEnd =$_POST['CampEndDate']; 
      $campStatus = $_POST['CampStatus'];
      $campFee = $_POST['CampFee'];
      $campLocLink = mysqli_real_escape_string($conn, $_POST['CampLoc']); 
      $campAim = mysqli_real_escape_string($conn, $_POST['CampAim']); 
      $campVis = mysqli_real_escape_string($conn, $_POST['CampVision']);
      $campType = $_POST['CampaignType']; 

      // Check if the campaign name already exists 
       $selectCampName = "SELECT * FROM Campaign 
       WHERE CampName = '$campName'";
       $resultCampName= mysqli_query($conn, $selectCampName); 
 
       $oneYearLater = strtotime($campStart . ' +1 year');

       //validating 
       if (mysqli_num_rows($resultCampName) > 0) {
        $error[] = 'Campaign name already exit';
      } 
      else if(strtotime($campStart) < strtotime('today')){
        $error[] = "Start Date cannot be in the past.";
      }

      else if(strtotime($campEnd) < strtotime($campStart)) {
        $error[] = "End Date cannot be less than the Start Date.";
    }
      
      else if(strtotime($campEnd) > $oneYearLater) {
          $error[] = "End Date cannot be more than a year from the Start Date.";
      }

      else if(!filter_var($campLocLink, FILTER_VALIDATE_URL)) {
        $error[] = "Invalid Location. Please enter a valid URL.";
      }

      else {
        //Upload image
        $uploadDirectory = 'UploadCampImage/';
        $campImg = [];

        for ($i = 1; $i <= 4; $i++) {
        $inputName = 'CampImg' . $i;

        if (isset($_FILES[$inputName]) && $_FILES[$inputName]['error'] == UPLOAD_ERR_OK) {
             $imageName = $_FILES[$inputName]['name'];
             $destinationPath = $uploadDirectory . uniqid() . '_' . $imageName;

            if (move_uploaded_file($_FILES[$inputName]['tmp_name'], $destinationPath)) {
                $campImg[] = $destinationPath;
            } else {
                $error[] = "Could not upload $inputName image.";
            }
        }
    }  

    //Insertion code
    $insert_Query = mysqli_query($conn, "INSERT INTO campaign (
      CampName, CampDescription, CampStartDate, CampEndDate,
      CampStatus, CampFees, CampLocation, CampAim, CampVision,
      CampImage1, CampImage2, CampImage3, CampImage4,
      CampaignTypeID )
      VALUES ('$campName','$campDes', '$campStart','$campEnd', 
      '$campStatus', '$campFee','$campLocLink', '$campAim', '$campVis',
      '$campImg[0]','$campImg[1]','$campImg[2]', 
      '$campImg[3]', $campType)"
  );


    if (!$insert_Query) {
      $error[] = 'Could not insert the data' .mysqli_error($conn);
    } else {
      $noterror = 'Successfully added data to the database.';
      }



      }
    }

?>

  <!-- html code -->
  <h1 class="heading-display ">Add Campaign</h1>

  <!-- Form Container -->
<div class="admin-form-container">
    <!-- PHP code to display error message-->
    <?php
                    if(isset($error)){
                      foreach($error as $error){
                        echo '<p id="error-msg">' .$error.'</p>';
                     };
                    }
                  ?> 

    <?php
          if(isset($noterror)) {
             echo '<p id="not-errormsg">' .$noterror. '</p>';
          }
    ?>

    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>"
    method="post" enctype="multipart/form-data">

    <!-- Campaign Name -->
    <input type="text" name="CampName" 
     placeholder="Campaign Name" class="Admin_Input-Camp"
     required> 

        <!-- Campaign Status -->
     <select name="CampStatus" class="Admin_Input-Camp" required>
    <option value="" disabled selected>Campaign Status</option>
    <option value="Available">Available</option>
    <option value="Unavailable">Unavailable</option>
    </select> 

     <!-- Campaign Type -->
     <select name="CampaignType" class="Admin_Input-Camp" required>
      <?php 
        $selectType = "SELECT * FROM CampaignType"; 
        $queryType = mysqli_query($conn, $selectType);

       $countType = mysqli_num_rows($queryType);

       echo "<option value='' disabled selected>Campaign Type</option>";

       for ($i = 0; $i < $countType; $i++) { 
         $row = mysqli_fetch_array($queryType);
         $campTypeID = $row['CampaignTypeID'];
         $campTypeName = $row['CampaignTypeName'];

         echo "<option value='$campTypeID'>$campTypeName</option>";
       }
    ?>
   </select> 

    <!-- Campaign Location -->
  <input type="text" name="CampLoc" 
  placeholder="Location link" class="Admin_Input-Camp"
  required> 

  <!-- Campaign Start Date -->
  <input type="date" name="CampStartDate" placeholder="Start Date"
  class="Admin_Input-Camp" value="<?php echo date('Y-m-d')?>"
  required> 

  <!-- Campaign Fees -->
  <input type="number" name="CampFee" 
  min="1" max="9999" size="4" class="Admin_Input-Camp"
  placeholder="Campaign Fees" required> <br>


   <!-- Campaign End Date -->
   <input type="date" name="CampEndDate" 
  class="Admin_Input-Camp" value="<?php echo date('Y-m-d')?>"
  required> 


  <!-- Campaign Image 1 -->
  <input type="file" name="CampImg1" 
  placeholder="Campaign Image" class="Admin_Input-Camp Admin_Input-file"
  required> 

  <!-- Campaign Image 2 -->
  <input type="file" name="CampImg2" 
  placeholder="Campaign Image" class="Admin_Input-Camp Admin_Input-file"
  required> 

  <!-- Campaign Image 3 -->
  <input type="file" name="CampImg3" 
  placeholder="Campaign Image" class="Admin_Input-Camp Admin_Input-file"
  required> 

  <!-- Campaign Image 4 -->
  <input type="file" name="CampImg4" 
  placeholder="Campaign Image" class="Admin_Input-Camp Admin_Input-file"
  required> <br>

  <!-- Campaign Description -->
  <textarea  name="CampDescription" rows="4" required
  class="Admin_Input-Camp Admin_text"> Description
  </textarea> <br>

  <!-- Campaign Aim -->
  <textarea  name="CampAim" rows="4" required
  class="Admin_Input-Camp Admin_text"> Campaign Aim
  </textarea><br>

   <!-- Campaign Vision -->
  <textarea  name="CampVision" rows="3" required
  class="Admin_Input-Camp Admin_text Admin_text-last"> Campaign Vision
  </textarea> <br>
   
  <div class="Admin_btn-container">
    <input type="submit" value="Add"
    class="Admin_btn" name="CampaignTypeAddbtn">
    <input type="reset" value="Clear"
    class="Admin_btn" name="CampaignTypeClearbtn">
    </div>

    </form>
  </div>


<?php 
    include('admin_footer.php');
?>