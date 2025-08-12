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
    if(isset($_GET['id'])) {
       $id = $_GET['id'];

      $sql = "Select * from CampaignType
              Where CampaignTypeID = $id";

      $result = mysqli_query($conn , $sql);

      if($result) {
         $row = mysqli_fetch_array($result);
      } else {
         $error[] = "Cannot fetch data";
      }
      }

      // Update code
      if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $campaignTypeName = mysqli_real_escape_string($conn, $_POST['CampaignType']); 
        $campaignTypeDescription = mysqli_real_escape_string($conn, $_POST['CampDescription']);
        $id =  mysqli_real_escape_string($conn, $_POST['id']);

        $Update_SQL = "UPDATE CampaignType SET 
                  CampaignTypeName = '$campaignTypeName' ,
                  CampaignDescription = '$campaignTypeDescription'
                  WHERE CampaignTypeID = $id";

        $Result = mysqli_query($conn ,  $Update_SQL);

        if($Result) {
          echo "<script>window.location.href='viewcampaignType.php';</script>";
        } else {
          $error[] = "For some reason could not update the information";
        }
      }
   
    

?>

<!-- Admin Header -->
<?php 
    $PageActive = 'campaignType';
    include('admin_header.php');
?>

<h2 class="heading-display">Edit Campaign Type</h2>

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
    <input type="hidden" name="id" value="<?php echo $row['CampaignTypeID'] ;?>">

     <!-- Campaign Type -->
     <input type="text" name="CampaignType" 
     placeholder="Type Name" class="Admin_Input" value="<?php echo $row['CampaignTypeName'] ;?>"
     required> <br>
     <br>
    
    <!-- Description -->
    <textarea  name="CampDescription" rows="5" required
    class="Admin_Input Admin_text"> <?php echo $row['CampaignDescription'] ;?>
    </textarea> <br>

    <div class="Admin_btn-container">
      <input type="submit" value="Edit" 
      class="Admin_btn" name="Edit">

    </div>

    </form>
  </div>


 

<?php 
    include('admin_footer.php');
?>
