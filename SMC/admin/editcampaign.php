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
   //getting the value
   if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "SELECT c.*, t.CampaignTypeID, t.CampaignTypeName 
            FROM Campaign c 
            LEFT JOIN CampaignType t ON c.CampaignTypeID = t.CampaignTypeID 
            WHERE c.CampaignID = $id;
            ";

    $result = mysqli_query($conn, $sql);

    if ($result) {
        $row = mysqli_fetch_array($result);
        $date = $row['CampStartDate'];
        $endDate = $row['CampEndDate'];
        $today = date('m/d/Y');
    } else {
        $error[] = "Cannot fetch data";
    }
}
  
  //updating
  if ($_SERVER["REQUEST_METHOD"] == "POST") {

      // Checking if any of the image files are being uploaded
      $imageFields = array('CampImage1', 'CampImage2', 'CampImage3', 'CampImage4');
      $uploadedImages = array();

      foreach ($imageFields as $imageField) {
       if (isset($_FILES[$imageField]) && $_FILES[$imageField]['error'] == UPLOAD_ERR_OK) {
         $imageName = $_FILES[$imageField]['name'];
         $copyFile = 'UploadCampImage/';
         $fileName = $copyFile . uniqid() . '_' . $imageName;
         $copy = copy($_FILES[$imageField]['tmp_name'], $fileName);

         if (!$copy) {
            $error[] = "Cannot upload $imageField image";
         } else {
            // Store the uploaded image path
            $uploadedImages[$imageField] = $fileName;
         }
    }
}

  // If image uploads are successful, update the corresponding database fields
   if (empty($error)) {
    $id = mysqli_real_escape_string($conn, $_POST['id']);

    $campName = mysqli_real_escape_string($conn, $_POST['CampName']);
    $campDes = mysqli_real_escape_string($conn, $_POST['CampDescription']);
    $campStart = $_POST['CampStartDate'];
    $campEnd = $_POST['CampEndDate'];
    $campStatus = $_POST['CampStatus'];
    $campFee = $_POST['CampFee'];
    $campLocLink = mysqli_real_escape_string($conn, $_POST['CampLoc']);
    $campAim = mysqli_real_escape_string($conn, $_POST['CampAim']);
    $campVis = mysqli_real_escape_string($conn, $_POST['CampVision']);
    $campType = $_POST['CampaignType'];

    // Update Query for non-image fields
    $updateSQL = "UPDATE Campaign SET 
                  CampName = '$campName',
                  CampDescription = '$campDes',
                  CampStartDate = '$campStart',
                  CampEndDate = '$campEnd',
                  CampStatus = '$campStatus',
                  CampFees = $campFee,
                  CampLocation = '$campLocLink',
                  CampAim = '$campAim',
                  CampVision = '$campVis',
                  CampaignTypeID = $campType";

    // Update Query for each image field
    foreach ($uploadedImages as $imageField => $filePath) {
        // Delete old image file
        $selectImageSQL = "SELECT $imageField FROM Campaign WHERE CampaignID = $id";
        $selectImageResult = mysqli_query($conn, $selectImageSQL);

        if(!$selectImageResult) {
           echo 'dont have a value';

        }else {
          $row = mysqli_fetch_array($selectImageResult);
        }
       

        if (!empty($row[$imageField]) && file_exists($row[$imageField])) {
            unlink($row[$imageField]);
        }

        $updateSQL .= ", $imageField = '$filePath'";
    }

    $updateSQL .= " WHERE CampaignID = $id";

    $updateResult = mysqli_query($conn, $updateSQL);

    if ($updateResult) {
        echo "<script>window.location.href='viewcampaign.php';</script>";
    } else {
        $error[] = "For some reason could not update the information: " . mysqli_error($conn);
    }
} else {
    $error[] = "Image upload error";
}

  }
   

?>

<?php 
    $PageActive = 'campaign';
    include('admin_header.php');
?>


<h2 class="heading-display">Edit Campaign </h2>

 <!-- Form Container -->
 <div class="admin-form-container">
    <!-- PHP code to display error -->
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

    <!-- Hidden -->
    <input type="hidden" name="id" value="<?php echo $row['CampaignID'] ;?>">

    <!-- Campaign Name -->
    <input type="text" name="CampName" 
     placeholder="Campaign Name" class="Admin_Input-Camp"
     value="<?php echo $row['CampName'] ;?>"
     required> 

     <!-- Campaign Status -->
    <select name="CampStatus" class="Admin_Input-Camp" required>
    <option value="" disabled selected>Campaign Status</option>
    <option value="Available" <?php echo ($row['CampStatus'] == 'Available') ? 'selected' : ''; ?>>Available</option>
    <option value="Unavailable" <?php echo ($row['CampStatus'] == 'Unavailable') ? 'selected' : ''; ?>>Unavailable</option>
    </select> 

     <!-- Campaign Type -->
     <select name="CampaignType" class="Admin_Input-Camp" required>
      <?php 
        $selectType = "SELECT * FROM CampaignType"; 
        $queryType = mysqli_query($conn, $selectType);

       $countType = mysqli_num_rows($queryType);

       echo "<option value='' disabled selected>Campaign Type</option>";

       for ($i = 0; $i < $countType; $i++) { 
         $TypeRow = mysqli_fetch_array($queryType);
         $campTypeID = $TypeRow['CampaignTypeID'];
         $campTypeName = $TypeRow['CampaignTypeName'];
        
         $selected = ($campTypeID == $row['CampaignTypeID']) ? 'selected' : '';

         echo "<option value='$campTypeID' $selected>$campTypeName</option>";
       }
    ?>
   </select> 

  <!-- Campaign Location -->
  <input type="text" name="CampLoc" 
  placeholder="Location link" class="Admin_Input-Camp" 
  value="<?php echo $row['CampLocation'] ;?>"
  required> 

   <!-- Campaign Start Date -->
  <input type="date" name="CampStartDate" placeholder="Start Date"
  class="Admin_Input-Camp"   value="<?php echo ($date !== $today) ? $date : NULL; ?>"
  required> 

 
  <!-- Campaign Fees -->
  <input type="number" name="CampFee" 
  min="1" max="9999" size="4" class="Admin_Input-Camp"
  placeholder="Campaign Fees" 
  value="<?php echo $row['CampFees'] ;?>"
  required> 

   <!-- Campaign End Date -->
   <input type="date" name="CampEndDate" 
  class="Admin_Input-Camp" value="<?php echo ($endDate !== $today) ? $endDate : NULL; ?>"
  required> 

  <!-- Campaign Image 1 -->
  <input type="file" name="CampImage1" 
  placeholder="Campaign Image" class="Admin_Input-Camp Admin_Input-file"
  > 

  <!-- Campaign Image 2 -->
  <input type="file" name="CampImage2" 
  placeholder="Campaign Image" class="Admin_Input-Camp Admin_Input-file"
  > 

  <!-- Campaign Image 3 -->
  <input type="file" name="CampImage3" 
  placeholder="Campaign Image" class="Admin_Input-Camp Admin_Input-file"
  > 

  <!-- Campaign Image 4 -->
  <input type="file" name="CampImage4" 
  placeholder="Campaign Image" class="Admin_Input-Camp Admin_Input-file"
  > <br>

  <!-- Campaign Description -->
  <textarea  name="CampDescription" rows="4" required
  class="Admin_Input-Camp Admin_text"> <?php echo $row['CampDescription'] ;?>
  </textarea> 
   <br>
  <!-- Campaign Aim -->
  <textarea  name="CampAim" rows="4" required
  class="Admin_Input-Camp Admin_text"> <?php echo $row['CampAim'] ;?>
  </textarea><br>

   <!-- Campaign Vision -->
  <textarea  name="CampVision" rows="3" required
  class="Admin_Input-Camp Admin_text Admin_text-last"> <?php echo $row['CampVision'] ;?>
  </textarea> <br>
   
  <div class="Admin_btn-container">
    <input type="submit" value="Edit"
    class="Admin_btn" name="Clearbtn">
    </div>

    </form>
  </div>


<?php 
    include('admin_footer.php');
?>