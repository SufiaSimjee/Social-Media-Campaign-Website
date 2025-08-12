<?php 
  session_start();
  include('../dbconnection.php');

  // Checking if admin logged in or not
  if(!isset($_SESSION['AdminUserID'])) {
    echo "<script>alert('To access admin pages. You have to log in first');</script>";
    echo "<script>window.location.href='../login.php';</script>";
  }
?>

<!-- Insert Code -->
<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST")  {

      //sanitizing and getting the value
      $mediaAppName = mysqli_real_escape_string($conn, $_POST['MediaAppName']);
      $mediaAbout = mysqli_real_escape_string($conn , $_POST['AboutMedia']); 
      $mediaAppRisk = mysqli_real_escape_string($conn, $_POST['MediaAppRisk']); 
      $TechniqueName = mysqli_real_escape_string($conn , $_POST['MediaTechniqueName']);
      $mediaAppTechnique = mysqli_real_escape_string($conn, $_POST['MediaTechnique']); 
      $mediaAppStatus = $_POST['MediaAppStatus'];

      //Upload image
        if (isset($_FILES['MediaAppImage']) && $_FILES['MediaAppImage']['error'] == UPLOAD_ERR_OK) {
          $userImg = $_FILES['MediaAppImage']['name'];
          $copyFile = 'UploadMediaImage/';
          $fileName = $copyFile . uniqid() . '_' . $userImg;
          $copy = copy($_FILES['MediaAppImage']['tmp_name'], $fileName);
          
          if(!$copy) {
              $error[] =  'Could not upload the social media app image';
          }
        }

        //inserting the data
        $insert_Query = mysqli_query($conn, "INSERT INTO MediaAppTechnique (
                                    MediaAppName, MediaAppImage_Path,
                                    AboutSocialMedia,PotentialRisks,
                                    TechniqueName,AboutTechniques,
                                    TechniquesStatus
                                    ) 
                                    VALUES (
                                    '$mediaAppName', '$fileName',
                                    '$mediaAbout', '$mediaAppRisk',
                                    '$TechniqueName', '$mediaAppTechnique',
                                    '$mediaAppStatus')
                                  ");
      
         if (!$insert_Query) {
           $error[] = 'Could not insert the data';
         } else {
         $noterror = 'Successfully added to the database.';
         }
       }
   
    
?>

<!-- Admin header -->
<?php 
    $PageActive = 'socialmedia';
    include('admin_header.php');
?>

<!-- Html code -->
<h1 class="heading-display ">Add Social Media Technique</h1>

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

    <input type="text" name="MediaAppName" 
     placeholder="Social Media App Name" class="Admin_Input"
     required> <br>
     <br>

    <input type="file" name="MediaAppImage" 
     placeholder="Social Media App Image" class="Admin_Input Admin_Input-file"
     required> <br> <br>

    <!-- About Social Media -->
    <textarea  name="AboutMedia" rows="5" required
    class="Admin_Input Admin_text">About Social Media
    </textarea> <br> <br>

    <!-- Social Media Risk -->
    <textarea  name="MediaAppRisk" rows="3" required
    class="Admin_Input Admin_text"> Potential Risk
    </textarea> <br> <br>

    <!-- Technique Name -->
    <input type="text" name="MediaTechniqueName" 
     placeholder="Technique Name" class="Admin_Input"
     required> <br>
     <br>
    
    <!-- Description -->
    <textarea  name="MediaTechnique" rows="5" required
    class="Admin_Input Admin_text">About Technique
    </textarea> <br> <br>

    <!-- Technique Status -->
    <select name="MediaAppStatus" class="Admin_Input" required>
    <option value="" disabled selected>Social Media App Technique Status</option>
    <option value="Old">Old</option>
     <option value="Latest">Latest</option>
    </select> <br> 
    
    <div class="Admin_btn-container">
      <input type="submit" value="Add"
      class="Admin_btn" name="MediaAppBtn">
      <input type="reset" value="Clear"
      class="Admin_btn" name="MediaAppClearbtn">
    </div>

    </form>
  </div>

<?php 
    include('admin_footer.php');
?>