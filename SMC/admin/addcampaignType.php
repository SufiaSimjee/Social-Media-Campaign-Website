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
     if ($_SERVER["REQUEST_METHOD"] == "POST") {
         
       //Sanitizing and getting the input value
       $campaignTypeName = mysqli_real_escape_string($conn, $_POST['CampaignType']); 
       $campaignTypeDescription = mysqli_real_escape_string($conn, $_POST['CampDescription']);

      // Check if the campaigntype name already exists 
      $selectTypeName = "SELECT * FROM CampaignType 
      WHERE CampaignTypeName = '$campaignTypeName'";
      $resultTypeName= mysqli_query($conn, $selectTypeName); 


      if (mysqli_num_rows($resultTypeName) > 0) {
       $error[] = 'Campaign Type already exists!';
     } else {
         // Insert campaign type data into the database
         $insert_Query = mysqli_query($conn, "INSERT INTO CampaignType (
                         CampaignTypeName, CampaignDescription) 
                         VALUES (
                         '$campaignTypeName', '$campaignTypeDescription')
                         ");
        
         if (!$insert_Query) {
              $error[] = 'Could not insert the data';
        } else {
              $noterror = 'Successfully added to the database.';
        }

     }
    }
?>

<!-- Admin Header -->
<?php 
    $PageActive = 'campaignType';
    include('admin_header.php');
?>

<!-- Html code -->
  <h1 class="heading-display ">Add Campaign Types</h1>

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

     <!-- Campaign Type -->
     <input type="text" name="CampaignType" 
     placeholder="Type Name" class="Admin_Input"
     required> <br>
     <br>
    
    <!-- Description -->
    <textarea  name="CampDescription" rows="5" required
    class="Admin_Input Admin_text"> Description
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