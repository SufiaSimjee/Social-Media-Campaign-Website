<?php
  session_start();
  include('dbconnection.php');
?>

<?php
     if ($_SERVER["REQUEST_METHOD"] == "POST")  {

      //sanitizing and getting the value
      $name = mysqli_real_escape_string($conn, $_POST['Name']); 
      $title = mysqli_real_escape_string($conn, $_POST['Title']); 
      $description = mysqli_real_escape_string($conn, $_POST['Description']);  
  
      //inserting the data
      $insert_Query = mysqli_query($conn, "INSERT INTO ParentTips (
                                   TipTitle, TipDescription,
                                   PostDate, Name) 
                                   VALUES (
                                  '$title', '$description',
                                   NOW(), '$name' )");
  
  
      if (!$insert_Query) {
           echo '<script>alert("Could not upload the tip. Please try again.");</script>';
      } 
      }
?>

<?php
   include('Cus_header.php');
?>

<!-- Google translate code -->
<div id="google_translate_element"></div>
   <script type="text/javascript">
     function googleTranslateElementInit() {
         new google.translate.TranslateElement({ pageLanguage: 'en' }, 'google_translate_element');
     }
   </script>

   <script type="text/javascript" 
   src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit">
  </script>

<!-- Html code -->
  <!-- Banner -->
  <section class="Customer_banner">
      <div class="Customer_grid-container">
        <div class="Customer_banner__content">
          <h1>Parent Support</h1>
          <p>      
          Explore Top Tips from Parents Worldwide, 
          to help teenagers navigate Social Media Responsibly!
          Let's unite to foster a safer digital environment.
          Feel free to contribute your own suggestions to this endeavor.
          </p>
        </div>
        <embed
        class="banner__image"
        src="./Assets/img/Parent_Banner.png"
        type="image/png"
       >
      </div>
    </section>

    <!-- Tips form -->
    <section class="Customer_Tips">
        <h2>Share Your Tips</h2>

        <div class="Customer_Tips-Container">
         <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>"
          method="post" enctype="multipart/form-data">

            <input type="text" name="Name" placeholder="Name(Optional)">
            <br>

            <input type="text" name="Title" placeholder="Title" required>
            <br>

            <textarea  name="Description" placeholder="Description" required></textarea>
            <br>
            <input type="submit" value="Send" name="Contact_Submit"><br>

            <input type="reset" value="Clear"><br>
        </form>
       </div>
    </section>

    <!-- Parent Top tips -->
    <section class="Tip_Section">
     <h2>Top Tips Shared by Parents</h2>
      <div class="CustomerTipsView-container">
      <?php
      $SelectQuery = "SELECT * FROM ParentTips";
      $ResultQuery = mysqli_query($conn, $SelectQuery);
      if (!$ResultQuery) {
          echo "<script>alert('For some reason cannot display tips');</script>";
      } else {
          while ($row = $ResultQuery->fetch_assoc()) {
            $postedBy = !empty($row['Name']) ? " by $row[Name]" : "";
              echo "  
              <div class='CustomerTipsView-item'>
                   <div class='CustomerTipView-info'>
                      <h3>$row[TipTitle]</h3>
                      <p class='Post_Time'>Posted On: $row[PostDate]  $postedBy</p>
                      <p> $row[TipDescription]</p>
                  </div>
              </div>
              ";
          }
      }
      ?>
      </div>
    </section>


<?php
   $pageName = "Parents Support";
  include('Cus_footer.php');
?>
