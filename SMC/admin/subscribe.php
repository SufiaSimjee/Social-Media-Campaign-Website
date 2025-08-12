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
      $PageActive = 'subscribe';
    include('admin_header.php');
?>

<!-- Html code -->
<h1 class="heading-display">List of Users who have subscribe to the newsletter</h1>
<!-- List -->
<table class="View-Table">
      <thead>
         <tr>
           <th>First Name</th>
           <th>Last Name</th>
           <th>Email</th>
           <th>Subscribe Date</th>
         </tr>
      </thead>
      <tbody>
          <?php
           // Query to retrieve information
           $query = "SELECT SUBSTRING_INDEX(User.FullName, ' ', 1) AS FirstName, 
                             SUBSTRING_INDEX(User.FullName, ' ', -1) AS LastName, 
                             User.Email, Subscribe.SubscribeDate 
                     FROM User 
                     INNER JOIN Subscribe ON User.UserID = Subscribe.UserID";
           $result = mysqli_query($conn, $query);
           
           if(!$result) {
                echo "<script>alert('For some reason cannot display data');</script>";
           } else {
              while ($row = mysqli_fetch_assoc($result)) {
                echo "
                  <tr>
                     <td>{$row['FirstName']}</td>
                     <td>{$row['LastName']}</td>
                     <td>{$row['Email']}</td>
                     <td>{$row['SubscribeDate']}</td>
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