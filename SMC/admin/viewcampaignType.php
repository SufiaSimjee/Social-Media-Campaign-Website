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
    
    // Delete Code
    if(isset($_GET['Delid'])) {
       $id = $_GET['Delid'];
       $Delete_SQl = "Delete from CampaignType
                      where CampaignTypeID = $id";

      $Result_Query = mysqli_query($conn , $Delete_SQl);

      if(!$Result_Query) {
        echo "<script>alert('Error');</script>";
      } else {
        echo "<script>window.location.href='viewcampaignType.php';</script>";
        exit();
    }
    }

?>

<?php 
    $PageActive = 'campaignType';
    include('admin_header.php');
?>

<h2 class="heading-display">View Campaign Type</h2>

<!-- Campaign Type View Code -->
<table class="View-Table">
      <thead>
         <tr>
           <th>Campaign Type</th>
           <th>Description</th>
           <th>Action</th>
         </tr>
      </thead>
      <tbody>
          <?php
           $SelectQuery = "SELECT * FROM CampaignType";
           $ResultQuery = mysqli_query($conn , $SelectQuery);
           
           if(!$ResultQuery) {
            echo "<script>alert('For some reason cannot display data');</script>";
           } else {
              while ($row = $ResultQuery -> fetch_assoc()) {
                echo "
                  <tr>
                     <td>$row[CampaignTypeName]</td>
                     <td>$row[CampaignDescription]</td>
                  <td>
                    <a href='editcampaignType.php?id={$row['CampaignTypeID']} ' class='View_edit-btn'>Edit</a>
                    <a href='viewcampaignType.php?Delid={$row['CampaignTypeID']}' class='View_delete-btn' onclick='return confirm(\"Are you sure you want to delete this item?\");'>Delete</a>
                </td>
                </tr>
                ";
              }

           }
          
          ?>
      </tbody>
  </table>

<?php 
    include('admin_footer.php');
?>
