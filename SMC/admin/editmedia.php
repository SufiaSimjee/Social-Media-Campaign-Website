<?php 
  session_start();
  include('../dbconnection.php');

  // Checking if admin logged in or not
  if(!isset($_SESSION['AdminUserID'])) {
    echo "<script>alert('To access admin pages. You have to log in first');</script>";
    echo "<script>window.location.href='../login.php';</script>";
  }
?>

<!-- Getting the value -->
<?php 
   if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "SELECT * FROM MediaAppTechnique WHERE MediaAppTechniqueID = $id";

    $result = mysqli_query($conn, $sql);

    if ($result) {
        $row = mysqli_fetch_array($result);
    } else {
        $error[] = "Cannot fetch data";
    }
}

  //updating 
  if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $mediaAppName = mysqli_real_escape_string($conn, $_POST['MediaAppName']);
    $mediaAbout = mysqli_real_escape_string($conn , $_POST['AboutMedia']); 
    $mediaAppRisk = mysqli_real_escape_string($conn, $_POST['MediaAppRisk']); 
    $TechniqueName = mysqli_real_escape_string($conn , $_POST['MediaTechniqueName']);
    $mediaAppTechnique = mysqli_real_escape_string($conn, $_POST['MediaTechnique']); 
    $mediaAppStatus = $_POST['MediaAppStatus'];
    $id =  mysqli_real_escape_string($conn, $_POST['id']);

    if (isset($_FILES['MediaAppImage']) && $_FILES['MediaAppImage']['error'] == UPLOAD_ERR_OK) {
      $userImg = $_FILES['MediaAppImage']['name'];
      $copyFile = 'UploadMediaImage/';
      $fileName = $copyFile . uniqid() . '_' . $userImg;
      $copy = copy($_FILES['MediaAppImage']['tmp_name'], $fileName);

      if (!$copy) {
          $error[] = 'Cannot upload the social media app image';
      } else {
        
          $Sql = "SELECT MediaAppImage_Path FROM MediaAppTechnique WHERE MediaAppTechniqueID = $id";
          $Result = mysqli_query($conn, $Sql);
          $row = mysqli_fetch_array($Result);

          if (!empty($row['MediaAppImage_Path']) && file_exists($row['MediaAppImage_Path'])) {
              unlink($row['MediaAppImage_Path']);
          } 

          
          $Update_SQL = "UPDATE MediaAppTechnique SET 
          MediaAppName = '$mediaAppName',
          MediaAppImage_Path = '$fileName',
          AboutSocialMedia = '$mediaAbout',
          PotentialRisks = '$mediaAppRisk',
          TechniqueName = '$TechniqueName',
          AboutTechniques = '$mediaAppTechnique',
          TechniquesStatus = '$mediaAppStatus'
          WHERE MediaAppTechniqueID = $id";
      

      $Result = mysqli_query($conn ,  $Update_SQL);

    if($Result) {
  echo "<script>window.location.href='viewmedia.php';</script>";
   } else {
  $error[] = "For some reason could not update the information" . mysqli_error($conn);
   }

    }
  }
  
  else {
    $Update_SQL = "UPDATE MediaAppTechnique SET         
    MediaAppName = '$mediaAppName',
    AboutSocialMedia = '$mediaAbout',
    PotentialRisks = '$mediaAppRisk',
    TechniqueName = '$TechniqueName',
    AboutTechniques = '$mediaAppTechnique',
    TechniquesStatus = '$mediaAppStatus'
    WHERE MediaAppTechniqueID = $id";


    $Result = mysqli_query($conn ,  $Update_SQL);

    if($Result) {
      echo "<script>window.location.href='viewmedia.php';</script>";
    } else {
      $error[] = "For some reason could not update the information" . mysqli_error($conn);
    }
  }

  }

?>

<!-- Admin header -->
<?php 
    $PageActive = 'socialmedia';
    include('admin_header.php');
?>

<h2 class="heading-display">Edit Social Media Technique</h2>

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
    <input type="hidden" name="id" value="<?php echo $row['MediaAppTechniqueID'] ;?>">

    <input type="text" name="MediaAppName" 
     placeholder="Social Media App Name" class="Admin_Input" 
     value="<?php echo $row['MediaAppName'] ;?>"
     required> <br>
     <br>

    <input type="file" name="MediaAppImage" 
     placeholder="Social Media App Image" class="Admin_Input Admin_Input-file" 
     > <br> <br>

    <!-- About Social Media -->
    <textarea  name="AboutMedia" rows="5" required
    class="Admin_Input Admin_text"><?php echo $row['AboutSocialMedia'] ?>
    </textarea> <br> <br>

    <!-- Social Media Risk -->
    <textarea name="MediaAppRisk" rows="3" required 
    class="Admin_Input Admin_text"><?php echo $row['PotentialRisks']; ?>
    </textarea><br><br>

     <!-- Technique Name -->
     <input type="text" name="MediaTechniqueName" 
     placeholder="Technique Name" class="Admin_Input"
     value="<?php echo $row['TechniqueName'] ;?>"
     required> <br>
     <br>
      
    <!-- Description -->
    <textarea  name="MediaTechnique" rows="5" required
    class="Admin_Input Admin_text"> <?php echo $row['AboutTechniques'] ;?>
    </textarea> <br> <br>

   <select name="MediaAppStatus" class="Admin_Input" required>
    <option value="" disabled selected>Select Social Media App Technique Status</option>
    <option value="Old" <?php echo ($row['TechniquesStatus'] == 'Old') ? 'selected' : ''; ?>>Old</option>
    <option value="Latest" <?php echo ($row['TechniquesStatus'] == 'Latest') ? 'selected' : ''; ?>>Latest</option>
  </select> <br><br> 
    
    <div class="Admin_btn-container">
      <input type="submit" value="Edit"
      class="Admin_btn" name="CampaignTypeAddbtn">
    </div>

    </form>
  </div>




<?php 
    include('admin_footer.php');
?>
