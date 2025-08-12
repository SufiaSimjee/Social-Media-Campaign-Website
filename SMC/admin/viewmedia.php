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
    $PageActive = 'socialmedia';
    include('admin_header.php');
?>

<?php

//Delete code
 if (isset($_GET['Delid'])) {
    $id = $_GET['Delid'];

    $SelectFilePathQuery = "SELECT MediaAppImage_Path FROM MediaAppTechnique WHERE MediaAppTechniqueID = $id";
    $FilePathResult = mysqli_query($conn, $SelectFilePathQuery);
    
    // Image delete code
    if ($FilePathResult) {
        $filePathRow = mysqli_fetch_assoc($FilePathResult);
        $filePath = $filePathRow['MediaAppImage_Path'];

        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }

    $Delete_SQl = "DELETE FROM MediaAppTechnique WHERE MediaAppTechniqueID = $id";
    $Result_Query = mysqli_query($conn, $Delete_SQl);

    if (!$Result_Query) {
        echo "<script>alert('Error');</script>";
    } else {
        echo "<script>window.location.href='viewmedia.php';</script>";
        exit();
    }
}
?>

<h1 class="heading-display ">View Social Media Technique</h1>
 
<!-- View Code -->
<div class="AdminView-container">
    <?php
    $SelectQuery = "SELECT * FROM MediaAppTechnique";
    $ResultQuery = mysqli_query($conn, $SelectQuery);

    if (!$ResultQuery) {
        echo "<script>alert('For some reason cannot display data');</script>";
    } else {
        
        while ($row = $ResultQuery->fetch_assoc()) {
            echo "
            <div class='AdminView-item'>
            <div class='AdminView-image'>
            <img src='{$row['MediaAppImage_Path']}' class='media-image'>
           </div>
                <div class='AdminView-info'>
                    <p><strong>Social Media Name:</strong>  $row[MediaAppName]</p>
                    <p><strong>Description:</strong>  $row[AboutSocialMedia]</p>
                    <p><strong>Potential Risk:</strong> $row[PotentialRisks]</p>
                    <p><strong>Technique Name:</strong>  $row[TechniqueName]</p>
                    <p><strong>About Technique:</strong>  $row[AboutTechniques]</p>
                    <p><strong>Status:</strong>$row[TechniquesStatus]</p>
                </div>
                <div class='AdminView-actions'>
                    <a href='editmedia.php?id={$row['MediaAppTechniqueID']}' class='edit-btn'>Edit</a>
                    <a href='viewmedia.php?Delid={$row['MediaAppTechniqueID']}' class='delete-btn' onclick='return confirm(\"Are you sure you want to delete this item?\");'>Delete</a>
                </div>
            </div>
            ";
        }
    }
    ?>
</div>

<?php 
    include('admin_footer.php');
?>